document.addEventListener('DOMContentLoaded', () => {
  // sidebar mobile
  const sb = document.getElementById('sidebar'), bd = document.getElementById('backdrop'), mb = document.getElementById('menuBtn');
  const toggle = () => { sb.classList.toggle('open'); bd.classList.toggle('show'); };
  if (mb) { mb.addEventListener('click', toggle); bd.addEventListener('click', toggle); }

  // filter dropdown langsung terapkan
  document.querySelectorAll('[data-autosubmit]').forEach(el => el.addEventListener('change', () => el.form.submit()));

  // pencarian tabel (client-side, jika ada)
  document.querySelectorAll('[data-filter]').forEach(inp => {
    inp.addEventListener('input', () => {
      const q = inp.value.toLowerCase();
      document.querySelectorAll(inp.dataset.filter + ' tbody tr').forEach(tr => {
        tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
      });
    });
  });

  // konfirmasi hapus
  document.querySelectorAll('.form-delete').forEach(f => {
    f.addEventListener('submit', e => {
      e.preventDefault();
      Swal.fire({
        title: 'Hapus data?', text: 'Data ' + f.dataset.name + ' akan dihapus.', icon: 'warning',
        showCancelButton: true, confirmButtonText: 'Ya, hapus', cancelButtonText: 'Batal',
        confirmButtonColor: '#dc2626', cancelButtonColor: '#94a3b8', reverseButtons: true
      }).then(r => { if (r.isConfirmed) f.submit(); });
    });
  });

  // alert sukses hilang otomatis
  document.querySelectorAll('.auto-hide').forEach(a => setTimeout(() => bootstrap.Alert.getOrCreateInstance(a).close(), 4000));
});
