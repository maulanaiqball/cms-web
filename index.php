<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Sistem Manajemen Blog (CMS)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background-color: #f4f6f9; }
        .sidebar { background: #fff; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.05); padding: 15px; }
        .sidebar .nav-link { color: #555; padding: 10px 15px; border-radius: 5px; margin-bottom: 5px; cursor: pointer; }
        .sidebar .nav-link.active { background-color: #e8f5e9; color: #2e7d32; font-weight: bold; border-left: 4px solid #4caf50; }
        .content-card { background: #fff; border-radius: 8px; box-shadow: 0 0 10px rgba(0,0,0,0.05); padding: 20px; }
        .header { background-color: #2c3e50; color: white; padding: 15px 20px; margin-bottom: 20px; }
    </style>
</head>
<body>

<div class="header d-flex align-items-center">
    <h4 class="m-0">Sistem Manajemen Blog (CMS)<br><small class="fs-6 text-light">Blog Keren</small></h4>
</div>

<div class="container-fluid px-4">
    <div class="row">
        <div class="col-md-2">
            <div class="sidebar">
                <p class="text-muted small fw-bold mb-2">MENU UTAMA</p>
                <div class="nav flex-column" id="menuNav">
                    <a class="nav-link active" onclick="loadView('penulis')">Kelola Penulis</a>
                    <a class="nav-link" onclick="loadView('artikel')">Kelola Artikel</a>
                    <a class="nav-link" onclick="loadView('kategori')">Kelola Kategori</a>
                </div>
            </div>
        </div>

        <div class="col-md-10">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5 id="viewTitle">Data Penulis</h5>
                <button class="btn btn-success" id="btnAdd" onclick="showModal()">+ Tambah Data</button>
            </div>
            <div class="content-card">
                <div class="table-responsive">
                    <table class="table table-hover align-middle" id="dataTable">
                        <thead id="tableHead"></thead>
                        <tbody id="tableBody"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="formModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="modalTitle">Tambah Data</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <form id="mainForm">
            <input type="hidden" id="form_id" name="id">
            <div id="formContent"></div>
        </form>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="button" class="btn btn-success" onclick="saveData()">Simpan Data</button>
      </div>
    </div>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    let currentView = 'penulis';
    const formModal = new bootstrap.Modal(document.getElementById('formModal'));

    // Inisialisasi tampilan awal
    document.addEventListener('DOMContentLoaded', () => loadView('penulis'));

    // Navigasi Asynchronous [cite: 74]
    function loadView(view) {
        currentView = view;
        document.querySelectorAll('.nav-link').forEach(el => el.classList.remove('active'));
        event.target.classList.add('active');
        
        let title = view === 'penulis' ? 'Data Penulis' : (view === 'artikel' ? 'Data Artikel' : 'Data Kategori Artikel');
        document.getElementById('viewTitle').innerText = title;
        document.getElementById('btnAdd').innerText = '+ Tambah ' + (view.charAt(0).toUpperCase() + view.slice(1));
        
        fetchData();
    }

    // Mengambil data berdasarkan menu aktif
    function fetchData() {
        let endpoint = `ambil_${currentView}.php`;
        fetch(endpoint)
            .then(res => res.json())
            .then(data => renderTable(data));
    }

    // Merender tabel secara dinamis
    function renderTable(data) {
        const thead = document.getElementById('tableHead');
        const tbody = document.getElementById('tableBody');
        thead.innerHTML = ''; tbody.innerHTML = '';

        if (currentView === 'penulis') { // [cite: 77]
            thead.innerHTML = `<tr><th>FOTO</th><th>NAMA</th><th>USERNAME</th><th>PASSWORD</th><th>AKSI</th></tr>`;
            data.forEach(row => {
                let fotoPath = `uploads_penulis/${row.foto}`;
                let passMask = row.password.substring(0, 15) + '...';
                tbody.innerHTML += `<tr>
                    <td><img src="${fotoPath}" width="40" height="40" class="rounded"></td>
                    <td>${row.nama_depan} ${row.nama_belakang}</td>
                    <td><span class="badge bg-primary">${row.user_name}</span></td>
                    <td class="text-muted">${passMask}</td>
                    <td>
                        <button class="btn btn-sm btn-primary" onclick="editData(${row.id})">Edit</button>
                        <button class="btn btn-sm btn-danger" onclick="deleteData(${row.id})">Hapus</button>
                    </td>
                </tr>`;
            });
        } else if (currentView === 'kategori') { // [cite: 109]
            thead.innerHTML = `<tr><th>NAMA KATEGORI</th><th>KETERANGAN</th><th>AKSI</th></tr>`;
            data.forEach(row => {
                tbody.innerHTML += `<tr>
                    <td><span class="badge bg-primary">${row.nama_kategori}</span></td>
                    <td>${row.keterangan}</td>
                    <td>
                        <button class="btn btn-sm btn-primary" onclick="editData(${row.id})">Edit</button>
                        <button class="btn btn-sm btn-danger" onclick="deleteData(${row.id})">Hapus</button>
                    </td>
                </tr>`;
            });
        } else if (currentView === 'artikel') { // [cite: 84]
            thead.innerHTML = `<tr><th>GAMBAR</th><th>JUDUL</th><th>KATEGORI</th><th>PENULIS</th><th>TANGGAL</th><th>AKSI</th></tr>`;
            data.forEach(row => {
                let imgPath = `uploads_artikel/${row.gambar}`;
                tbody.innerHTML += `<tr>
                    <td><img src="${imgPath}" width="50" class="rounded"></td>
                    <td>${row.judul}</td>
                    <td><span class="badge bg-info text-dark">${row.nama_kategori}</span></td>
                    <td>${row.nama_depan} ${row.nama_belakang}</td>
                    <td class="small text-muted">${row.hari_tanggal}</td>
                    <td>
                        <button class="btn btn-sm btn-primary" onclick="editData(${row.id})">Edit</button>
                        <button class="btn btn-sm btn-danger" onclick="deleteData(${row.id})">Hapus</button>
                    </td>
                </tr>`;
            });
        }
    }

    // Menampilkan Modal Form dinamis
    function showModal(id = null) {
        document.getElementById('mainForm').reset();
        document.getElementById('form_id').value = id ? id : '';
        const formContent = document.getElementById('formContent');
        
        let title = id ? 'Edit ' : 'Tambah ';
        document.getElementById('modalTitle').innerText = title + currentView;

        if (currentView === 'penulis') {
            formContent.innerHTML = `
                <div class="row mb-3">
                    <div class="col"><label>Nama Depan</label><input type="text" name="nama_depan" id="f_nd" class="form-control" required></div>
                    <div class="col"><label>Nama Belakang</label><input type="text" name="nama_belakang" id="f_nb" class="form-control" required></div>
                </div>
                <div class="mb-3"><label>Username</label><input type="text" name="user_name" id="f_user" class="form-control" required></div>
                <div class="mb-3"><label>${id ? 'Password Baru (kosongkan jika tidak diganti)' : 'Password'}</label><input type="password" name="password" id="f_pass" class="form-control" ${id ? '' : 'required'}></div>
                <div class="mb-3"><label>${id ? 'Foto Profil (kosongkan jika tidak diganti)' : 'Foto Profil'}</label><input type="file" name="foto" id="f_foto" class="form-control" accept="image/jpeg, image/png"></div>
            `;
        } else if (currentView === 'kategori') {
            formContent.innerHTML = `
                <div class="mb-3"><label>Nama Kategori</label><input type="text" name="nama_kategori" id="f_kat" class="form-control" required></div>
                <div class="mb-3"><label>Keterangan</label><textarea name="keterangan" id="f_ket" class="form-control" rows="3"></textarea></div>
            `;
        } else if (currentView === 'artikel') {
            // Load dropdown data terlebih dahulu [cite: 104, 105]
            formContent.innerHTML = `
                <div class="mb-3"><label>Judul</label><input type="text" name="judul" id="f_jud" class="form-control" required></div>
                <div class="row mb-3">
                    <div class="col"><label>Penulis</label><select name="id_penulis" id="f_pen" class="form-select"></select></div>
                    <div class="col"><label>Kategori</label><select name="id_kategori" id="f_kat_art" class="form-select"></select></div>
                </div>
                <div class="mb-3"><label>Isi Artikel</label><textarea name="isi" id="f_isi" class="form-control" rows="4" required></textarea></div>
                <div class="mb-3"><label>${id ? 'Gambar (kosongkan jika tidak diganti)' : 'Gambar'}</label><input type="file" name="gambar" class="form-control" accept="image/jpeg, image/png" ${id ? '' : 'required'}></div>
            `;
            loadDropdowns();
        }

        if (id) {
            fetch(`ambil_satu_${currentView}.php?id=${id}`)
                .then(res => res.json())
                .then(data => {
                    if (currentView === 'penulis') {
                        document.getElementById('f_nd').value = data.nama_depan;
                        document.getElementById('f_nb').value = data.nama_belakang;
                        document.getElementById('f_user').value = data.user_name;
                    } else if (currentView === 'kategori') {
                        document.getElementById('f_kat').value = data.nama_kategori;
                        document.getElementById('f_ket').value = data.keterangan;
                    } else if (currentView === 'artikel') {
                        // setTimeout untuk memastikan dropdown sudah ter-load sebelum di-set valuenya
                        setTimeout(() => {
                            document.getElementById('f_jud').value = data.judul;
                            document.getElementById('f_pen').value = data.id_penulis;
                            document.getElementById('f_kat_art').value = data.id_kategori;
                            document.getElementById('f_isi').value = data.isi;
                        }, 200);
                    }
                });
        }
        formModal.show();
    }

    function loadDropdowns() {
        fetch('ambil_penulis.php').then(r=>r.json()).then(data => {
            let options = ''; data.forEach(d => options += `<option value="${d.id}">${d.nama_depan} ${d.nama_belakang}</option>`);
            document.getElementById('f_pen').innerHTML = options;
        });
        fetch('ambil_kategori.php').then(r=>r.json()).then(data => {
            let options = ''; data.forEach(d => options += `<option value="${d.id}">${d.nama_kategori}</option>`);
            document.getElementById('f_kat_art').innerHTML = options;
        });
    }

    function editData(id) { showModal(id); }

    function saveData() {
        const form = document.getElementById('mainForm');
        const formData = new FormData(form);
        const id = document.getElementById('form_id').value;
        const endpoint = id ? `update_${currentView}.php` : `simpan_${currentView}.php`;

        fetch(endpoint, { method: 'POST', body: formData })
            .then(res => res.json())
            .then(data => {
                if(data.status === 'success') {
                    formModal.hide();
                    fetchData();
                } else {
                    alert("Gagal: " + (data.message || 'Error server'));
                }
            });
    }

    function deleteData(id) {
        if(confirm('Hapus data ini? Data yang dihapus tidak dapat dikembalikan.')) { // Konfirmasi hapus [cite: 82, 107, 112]
            const formData = new FormData();
            formData.append('id', id);
            fetch(`hapus_${currentView}.php`, { method: 'POST', body: formData })
                .then(res => res.json())
                .then(data => {
                    if(data.status === 'success') fetchData();
                    else alert(data.message);
                });
        }
    }
</script>
</body>
</html>