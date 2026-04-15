@extends('layouts.app')
@section('title', 'Users')
@section('body')

@include('layouts.sidebar_admin')
<div class="main">
    @include('layouts.topbar')
    <div class="content">
        @if(session('success'))
            <div class="success-msg">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="success-msg text-danger">{{ $errors->first() }}</div>
        @endif

        {{-- Table punya admin --}}
        <div class="card card-spaced">
            <div class="flex-between mb-8">
                <div>
                    <div class="card-title mb-2">Admin Accounts Table</div>
                    <div class="hint">Add, delete, update admin. 4 character of email and number of row.</div>
                </div>
                <div class="flex">
                    <a href="{{ route('admin.users.export', 'admin') }}" class="btn">Export Excel</a>
                    <button onclick="openAddUser('admin')">Add</button>
                </div>
            </div>
            <table>
                <thead>
                    <tr><th>#</th><th>Name</th><th>Email</th><th>Action</th></tr>
                </thead>
                <tbody>
                    @forelse($admins as $i => $u)
                    <tr>
                        <td>{{ $admins->firstItem() + $i }}</td>
                        <td>{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>
                        <td>
                            <button class="btn-small" onclick="openEditUser({{ $u->id }}, '{{ addslashes($u->name) }}', '{{ addslashes($u->email) }}')">Edit</button>
                            <form action="{{ route('admin.users.destroy', $u) }}" method="POST" class="inline" onsubmit="return confirm('Delete this user?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-small">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center">No admin accounts.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="pagination">{{ $admins->links() }}</div>
        </div>

        {{-- Table punya operator --}}
        <div class="card">
            <div class="flex-between mb-8">
                <div>
                    <div class="card-title mb-2">Operator Accounts Table</div>
                    <div class="hint">Add, delete, update operators. 4 character of email and number of row.</div>
                </div>
                <div class="flex">
                    <a href="{{ route('admin.users.export', 'operator') }}" class="btn">Export Excel</a>
                    <button onclick="openAddUser('operator')">Add</button>
                </div>
            </div>
            <table>
                <thead>
                    <tr><th>#</th><th>Name</th><th>Email</th><th>Action</th></tr>
                </thead>
                <tbody>
                    @forelse($operators as $i => $u)
                    <tr>
                        <td>{{ $operators->firstItem() + $i }}</td>
                        <td>{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>
                        <td>
                            <form action="{{ route('admin.users.destroy', $u) }}" method="POST" class="inline" onsubmit="return confirm('Delete this user?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-small">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center">No operator accounts.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="pagination">{{ $operators->links() }}</div>
        </div>
    </div>
</div>

<!-- Add User Modal -->
<div class="modal-overlay" id="addUserModal">
    <div class="modal-box">
        <div class="modal-title">Add Account Forms</div>
        <div class="hint hint-spacing">Please fill all input form with right value.</div>
        <form action="{{ route('admin.users.store') }}" method="POST">
            @csrf
            <input type="hidden" name="role" id="addUserRole" value="admin">
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" placeholder="Name Fullname">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" placeholder="name@gmail.com">
            </div>
            <div class="form-group">
                <label>Role</label>
                <select name="role" id="addUserRoleSelect">
                    <option value="admin">admin</option>
                    <option value="operator">operator</option>
                </select>
            </div>
            <div class="flex-end mt-12">
                <button type="button" onclick="document.getElementById('addUserModal').classList.remove('active')">Cancel</button>
                <button type="submit">Submit</button>
            </div>
        </form>
    </div>
</div>

<!-- Edit User Modal -->
<div class="modal-overlay" id="editUserModal">
    <div class="modal-box">
        <div class="modal-title">Edit Account Forms</div>
        <div class="hint mb-10">Please fill all input form with right value.</div>
        <form id="editUserForm" method="POST">
            @csrf @method('PUT')
            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" id="eUserName">
            </div>
            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" id="eUserEmail">
            </div>
            <div class="form-group">
                <label>New Password <span class="hint">optional</span></label>
                <input type="password" name="new_password" placeholder="">
            </div>
            <div class="flex-end mt-12">
                <button type="button" onclick="document.getElementById('editUserModal').classList.remove('active')">Cancel</button>
                <button type="submit">Submit</button>
            </div>
        </form>
    </div>
</div>

<script>
function openAddUser(role) {
    document.getElementById('addUserRoleSelect').value = role;
    document.getElementById('addUserModal').classList.add('active');
}
function openEditUser(id, name, email) {
    document.getElementById('editUserForm').action = '/admin/users/' + id;
    document.getElementById('eUserName').value  = name;
    document.getElementById('eUserEmail').value = email;
    document.getElementById('editUserModal').classList.add('active');
}
</script>
@endsection
