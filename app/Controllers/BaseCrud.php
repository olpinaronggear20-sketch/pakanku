<?php

namespace App\Controllers;

use CodeIgniter\Exceptions\PageNotFoundException;

/**
 * Controller dasar CRUD generik untuk tabel master.
 * Controller turunan cukup mengisi konfigurasi field.
 */
abstract class BaseCrud extends BaseController
{
    protected string $modelClass;
    protected string $title;
    protected string $icon  = 'bi-collection';
    protected string $route;
    protected string $pk;
    protected string $prefix;
    protected array $fields = [];

    protected $model;

    public function __construct()
    {
        $this->model = new $this->modelClass();
    }

    /** Query dasar (bisa di-override untuk JOIN) */
    protected function query()
    {
        return $this->model;
    }

    /** Kolom yang dicari oleh kotak pencarian */
    protected function searchColumns(): array
    {
        $t    = $this->model->getTable();
        $cols = [$t . '.' . $this->pk];
        foreach ($this->fields as $f) {
            if (in_array($f['type'] ?? 'text', ['text', 'textarea'], true)) {
                $cols[] = $t . '.' . $f['name'];
            }
        }

        return $cols;
    }

    /** Filter tambahan non-field: ['nama' => ['label' => '...', 'options' => [nilai => teks]]] */
    protected function extraFilters(): array
    {
        return [];
    }

    protected function applyExtraFilter($builder, string $name, string $value): void
    {
    }

    /** Data tabel dengan pencarian + filter dari query string */
    protected function rows(): array
    {
        $m = $this->query();
        $t = $this->model->getTable();

        $q = trim((string) $this->request->getGet('q'));
        if ($q !== '') {
            $m->groupStart();
            foreach ($this->searchColumns() as $i => $col) {
                $i === 0 ? $m->like($col, $q) : $m->orLike($col, $q);
            }
            $m->groupEnd();
        }

        foreach ($this->fields as $f) {
            if (($f['type'] ?? '') === 'select') {
                $v = (string) $this->request->getGet($f['name']);
                if ($v !== '') {
                    $m->where($t . '.' . $f['name'], $v);
                }
            }
        }
        foreach (array_keys($this->extraFilters()) as $name) {
            $v = (string) $this->request->getGet($name);
            if ($v !== '') {
                $this->applyExtraFilter($m, $name, $v);
            }
        }

        return $m->orderBy($t . '.' . $this->pk)->findAll();
    }

    /** Pilihan untuk field bertipe select: ['nama_field' => [id => label]] */
    protected function options(): array
    {
        return [];
    }

    protected function ctx(array $extra = []): array
    {
        return array_merge([
            'title'   => $this->title,
            'pageTitle' => 'Data ' . $this->title,
            'pageSub'   => 'Kelola data ' . strtolower($this->title) . ' usaha pakan ternak',
            'icon'    => $this->icon,
            'route'   => $this->route,
            'pk'      => $this->pk,
            'fields'  => $this->fields,
            'options' => $this->options(),
            'extra'   => $this->extraFilters(),
            'filter'  => $this->request->getGet() ?: [],
        ], $extra);
    }

    public function index()
    {
        return view('crud/index', $this->ctx(['rows' => $this->rows()]));
    }

    public function create()
    {
        return view('crud/form', $this->ctx(['row' => null, 'kode' => $this->nextCode()]));
    }

    public function store()
    {
        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data            = $this->collect();
        $data[$this->pk] = $this->nextCode();

        try {
            $this->model->insert($data);
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }

        return redirect()->to($this->route)->with('success', $this->title . ' berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $row = $this->model->find($id);
        if (! $row) {
            throw PageNotFoundException::forPageNotFound();
        }

        return view('crud/form', $this->ctx(['row' => $row, 'kode' => $id]));
    }

    public function update($id)
    {
        if (! $this->model->find($id)) {
            throw PageNotFoundException::forPageNotFound();
        }
        if (! $this->validate($this->rules())) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        try {
            $this->model->update($id, $this->collect());
        } catch (\Throwable $e) {
            return redirect()->back()->withInput()->with('error', 'Gagal memperbarui data: ' . $e->getMessage());
        }

        return redirect()->to($this->route)->with('success', $this->title . ' berhasil diperbarui.');
    }

    public function delete($id)
    {
        try {
            $ok = $this->model->delete($id);
        } catch (\Throwable $e) {
            $ok = false;
        }

        if ($ok === false) {
            return redirect()->to($this->route)->with('error', 'Data tidak dapat dihapus karena masih dipakai oleh data lain.');
        }

        return redirect()->to($this->route)->with('success', 'Data berhasil dihapus.');
    }

    // ---------------------------------------------------------------

    protected function collect(): array
    {
        $data = [];
        foreach ($this->fields as $f) {
            $v = $this->request->getPost($f['name']);
            $data[$f['name']] = is_string($v) ? trim($v) : $v;
            if (($f['type'] ?? 'text') === 'number' || ($f['type'] ?? '') === 'money') {
                $data[$f['name']] = (int) $data[$f['name']];
            }
        }

        return $data;
    }

    protected function rules(): array
    {
        $rules = [];
        foreach ($this->fields as $f) {
            $type = $f['type'] ?? 'text';
            $r    = ($f['required'] ?? true) ? ['required'] : ['permit_empty'];
            if (in_array($type, ['number', 'money'], true)) {
                $r[] = 'integer';
                $r[] = 'greater_than_equal_to[0]';
            }
            if ($type === 'text') {
                $r[] = 'max_length[' . ($f['max'] ?? 100) . ']';
            }
            $rules[$f['name']] = ['label' => $f['label'], 'rules' => implode('|', $r)];
        }

        return $rules;
    }

    protected function nextCode(): string
    {
        $len = strlen($this->prefix) + 1;
        $row = db_connect()
            ->query("SELECT MAX(CAST(SUBSTRING({$this->pk}, {$len}) AS UNSIGNED)) AS n FROM " . $this->model->getTable())
            ->getRow();

        return $this->prefix . str_pad((string) (((int) ($row->n ?? 0)) + 1), 2, '0', STR_PAD_LEFT);
    }

    /** Helper untuk membuat opsi select dari sebuah model */
    protected function pairs(string $table, string $id, string $label): array
    {
        $out = [];
        foreach (db_connect()->table($table)->orderBy($label)->get()->getResultArray() as $r) {
            $out[$r[$id]] = $r[$label];
        }

        return $out;
    }
}
