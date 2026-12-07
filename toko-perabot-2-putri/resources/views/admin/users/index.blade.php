@extends('admin.template')
@section('title','Kelola Users')
@push('styles')
<link rel="stylesheet" href="https://cdn.datatables.net/2.1.8/css/dataTables.dataTables.min.css">
@endpush
@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <h2 class="mb-1">Manajemen Users</h2>
        <p class="text-muted mb-0">Kelola pengguna melalui Laravel API dan Sanctum.</p>
    </div>
    <button class="btn btn-primary" id="addUserButton">+ Tambah User</button>
</div>
<div class="card border-0 shadow-sm">
    <div class="card-body">
    <div id="usersMessage"></div>
    <div class="table-responsive">
        <table id="usersTable" class="table table-striped w-100">
        <thead>
            <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Address</th>
            <th>Role</th>
            <th>Aksi</th>
            </tr>
        </thead>
        <tbody></tbody>
    </table>
</div>
</div>
</div>

<div class="modal fade" id="userModal" tabindex="-1" aria-hidden="true">
 <div class="modal-dialog"><div class="modal-content">
  <form id="userForm">
   <div class="modal-header"><h5 class="modal-title" id="userModalTitle">Tambah User</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
   <div class="modal-body">
    <input type="hidden" id="userId">
    <div class="mb-3">
        <label class="form-label">Nama</label>
        <input class="form-control" id="userName" required maxlength="255"></div>
    <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" class="form-control" id="userEmail" required></div>
    <div class="mb-3">
        <label class="form-label">Password <small class="text-muted">(wajib saat tambah, kosongkan saat tidak ingin mengganti)</small></label>
        <input type="password" class="form-control" id="userPassword" minlength="8"></div>
    <div class="mb-3">
        <label class="form-label">Phone</label>
        <input class="form-control" id="userPhone"></div>
    <div class="mb-3">
        <label class="form-label">Address</label>
        <input class="form-control" id="userAddress"></div>
    <div class="mb-3">
        <label class="form-label">Role</label>
        <select class="form-select" id="userRole">
            <option value="user">User</option>
            <option value="admin">Admin</option>
        </select>
    </div>
   </div>
   <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button><button class="btn btn-primary" type="submit">Simpan</button></div>
  </form>
 </div></div>
</div>
@endsection
@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/2.1.8/js/dataTables.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', () => {
    const token = document.querySelector('meta[name="api-token"]')?.content;
    const message = document.getElementById('usersMessage');
    const modal = new bootstrap.Modal(document.getElementById('userModal'));
    let table;

    async function api(url, options = {}) {
        const response = await fetch(url, {
            ...options,
            headers: {
                'Accept': 'application/json',
                'Content-Type': 'application/json',
                'Authorization': 'Bearer ' + token,
                ...(options.headers || {})
            }
        });
        const body = await response.json().catch(() => ({}));
        if (!response.ok) throw new Error(body.message || 'Permintaan API gagal (' + response.status + ').');
        return body;
    }
    function notify(text, type='success') {
        message.innerHTML = '<div class="alert alert-' + type + '">' + text + '</div>';
    }
    async function loadUsers() {
        try {
            const result = await api('/api/users-list');
            const rows = (result.data || []).map(user => [
                user.id, $('<div>').text(user.name).html(), $('<div>').text(user.email).html(),
                $('<div>').text(user.phone || '-').html(), $('<div>').text(user.address || '-').html(),
                $('<div>').text(user.role || 'user').html(),
                '<button class="btn btn-sm btn-warning me-1 edit-user" data-id="' + user.id + '">Edit</button>' +
                '<button class="btn btn-sm btn-danger delete-user" data-id="' + user.id + '">Hapus</button>'
            ]);
            if (table) { table.clear().rows.add(rows).draw(); }
            else {
                table = new DataTable('#usersTable', {
                    data: rows,
                    columns: [{title:'ID'},{title:'Name'},{title:'Email'},{title:'Phone'},{title:'Address'},{title:'Role'},{title:'Aksi', orderable:false}],
                    pageLength: 10
                });
            }
        } catch (error) { notify(error.message, 'danger'); }
    }

    document.getElementById('addUserButton').addEventListener('click', () => {
        document.getElementById('userForm').reset();
        document.getElementById('userId').value = '';
        document.getElementById('userModalTitle').textContent = 'Tambah User';
        document.getElementById('userPassword').required = true;
        modal.show();
    });

    document.getElementById('usersTable').addEventListener('click', async event => {
        const edit = event.target.closest('.edit-user');
        const del = event.target.closest('.delete-user');
        if (edit) {
            try {
                const user = (await api('/api/users/' + edit.dataset.id)).data;
                document.getElementById('userId').value = user.id;
                document.getElementById('userName').value = user.name || '';
                document.getElementById('userEmail').value = user.email || '';
                document.getElementById('userPassword').value = '';
                document.getElementById('userPassword').required = false;
                document.getElementById('userPhone').value = user.phone || '';
                document.getElementById('userAddress').value = user.address || '';
                document.getElementById('userRole').value = user.role || 'user';
                document.getElementById('userModalTitle').textContent = 'Edit User';
                modal.show();
            } catch (error) { notify(error.message, 'danger'); }
        }
        if (del && confirm('Yakin ingin menghapus user ini?')) {
            try { await api('/api/users/' + del.dataset.id, {method:'DELETE'}); notify('User berhasil dihapus.'); loadUsers(); }
            catch (error) { notify(error.message, 'danger'); }
        }
    });

    document.getElementById('userForm').addEventListener('submit', async event => {
        event.preventDefault();
        const id = document.getElementById('userId').value;
        const data = {
            name: document.getElementById('userName').value,
            email: document.getElementById('userEmail').value,
            phone: document.getElementById('userPhone').value,
            address: document.getElementById('userAddress').value,
            role: document.getElementById('userRole').value
        };
        const password = document.getElementById('userPassword').value;
        if (password) data.password = password;
        try {
            await api(id ? '/api/users/' + id : '/api/users', {method: id ? 'PUT' : 'POST', body: JSON.stringify(data)});
            modal.hide(); notify(id ? 'User berhasil diperbarui.' : 'User berhasil ditambahkan.'); loadUsers();
        } catch (error) { notify(error.message, 'danger'); }
    });

    if (!token) { notify('Token API tidak ditemukan. Logout lalu login kembali.', 'danger'); return; }
    loadUsers();
});
</script>
@endpush
