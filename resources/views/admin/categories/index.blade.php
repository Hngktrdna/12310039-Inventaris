@extends('layouts.app')
@section('title', 'Categories')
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

            <div class="card">
                <div class="flex-between mb-10">
                    <div>
                        <div class="card-title mb-4">Categories Table</div>
                        <div class="hint">Add, delete, update categories</div>
                    </div>
                    <button onclick="document.getElementById('addModal').classList.add('active')">Add</button>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Name</th>
                            <th>Division PJ</th>
                            <th>Total Items</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $i => $cat)
                            <tr>
                                <td>{{ $categories->firstItem() + $i }}</td>
                                <td>{{ $cat->name }}</td>
                                <td>{{ $cat->division_pj }}</td>
                                <td>{{ $cat->items_count }}</td>
                                <td>
                                    <button class="btn-small"
                                        onclick="openEdit({{ $cat->id }}, '{{ addslashes($cat->name) }}', '{{ addslashes($cat->division_pj) }}')">Edit</button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">No data found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="pagination">{{ $categories->withQueryString()->links() }}</div>
            </div>
        </div>
    </div>

    <!-- Add Modal -->
    <div class="modal-overlay" id="addModal">
        <div class="modal-box">
            <div class="modal-title">Add Category Forms</div>
            <div class="hint hint-spacing">Please fill all input form with right value.</div>
            <form action="{{ route('admin.categories.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="name" placeholder="Alat Dapur" value="{{ old('name') }}">
                </div>
                <div class="form-group">
                    <label>Division PJ</label>
                    <select name="division_pj">
                        <option value="">Select Division PJ</option>
                        <option value="Sarana">Sarana</option>
                        <option value="Sarjpras">Sarjpras</option>
                        <option value="Tata Usaha">Tata Usaha</option>
                        <option value="Beta">Beta</option>
                    </select>
                </div>
                <div class="flex-end mt-12">
                    <button type="button"
                        onclick="document.getElementById('addModal').classList.remove('active')">Cancel</button>
                    <button type="submit">Submit</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Modal -->
    <div class="modal-overlay" id="editModal">
        <div class="modal-box">
            <div class="modal-title">Edit Category Forms</div>
            <div class="hint hint-spacing">Please fill all input form with right value.</div>
            <form id="editForm" method="POST">
                @csrf
                @method('PUT')
                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="name" id="editName">
                </div>
                <div class="form-group">
                    <label>Division PJ</label>
                    <select name="division_pj" id="editDivision">
                        <option value="">Select Division PJ</option>
                        <option value="Sarana">Sarana</option>
                        <option value="Sarjpras">Sarjpras</option>
                        <option value="Tata Usaha">Tata Usaha</option>
                        <option value="Beta">Beta</option>
                    </select>
                </div>
                <div class="flex-end mt-12">
                    <button type="button"
                        onclick="document.getElementById('editModal').classList.remove('active')">Cancel</button>
                    <button type="submit">Update</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEdit(id, name, division) {
            document.getElementById('editForm').action = '/admin/categories/' + id;
            document.getElementById('editName').value = name;
            var sel = document.getElementById('editDivision');
            for (var i = 0; i < sel.options.length; i++) {
                if (sel.options[i].value === division) { sel.selectedIndex = i; break; }
            }
            document.getElementById('editModal').classList.add('active');
        }

        @if($errors->any() && old('_token'))
            document.getElementById('addModal').classList.add('active');
        @endif
    </script>
@endsection