@extends('layouts.app')
@section('title', 'Items')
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
                        <div class="card-title card-title-sm">
                            <Items class="card-title card-title-sm">Items Table
                        </div>
                        <div class="hint">Add, delete, update items</div>
                    </div>
                    <div class="flex">
                        <a href="{{ route('admin.items.export') }}" class="btn">Export Excel</a>
                        <button onclick="document.getElementById('addItemModal').classList.add('active')">Add</button>
                    </div>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Category</th>
                            <th>Name</th>
                            <th>Total</th>
                            <th>Repair</th>
                            <th>Lending</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($items as $i => $item)
                            <tr>
                                <td>{{ $items->firstItem() + $i }}</td>
                                <td>{{ $item->category->name }}</td>
                                <td>{{ $item->name }}</td>
                                <td>{{ $item->total }}</td>
                                <td>{{ $item->repair > 0 ? $item->repair : '-' }}</td>
                                <td>
                                    @if($item->lending_total > 0)
                                        <a href="{{ route('admin.items.lendings', $item) }}">{{ $item->lending_total }}</a>
                                    @else
                                        0
                                    @endif
                                </td>
                                <td>
                                    <button class="btn-small" onclick="openEditItem(
                                        {{ $item->id }},
                                        '{{ addslashes($item->name) }}',
                                        {{ $item->category_id }},
                                        {{ $item->total }},
                                        {{ $item->repair }}
                                    )">Edit</button>
                                    <form action="{{ route('admin.items.destroy', $item) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Delete this item?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-small">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center">No items found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="pagination">{{ $items->withQueryString()->links() }}</div>
            </div>
        </div>
    </div>

    <!-- Add Item Modal -->
    <div class="modal-overlay" id="addItemModal">
        <div class="modal-box">
            <div class="modal-title">Add Item Forms</div>
            <div class="hint hint-spacing">Please fill all input form with right value.</div>
            <form action="{{ route('admin.items.store') }}" method="POST">
                @csrf
                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="name" placeholder="Item Name">
                </div>
                <div class="form-group">
                    <label>Category</label>
                    <select name="category_id">
                        <option value="">Pick Category</option>
                        @foreach(\App\Models\Category::all() as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Total</label>
                    <input type="number" name="total" min="0" value="0">
                </div>
                <div class="flex-end mt-12">
                    <button type="button"
                        onclick="document.getElementById('addItemModal').classList.remove('active')">Cancel</button>
                    <button type="submit">Submit</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Item Modal -->
    <div class="modal-overlay" id="editItemModal">
        <div class="modal-box">
            <div class="modal-title">Edit Item Forms</div>
            <div class="hint hint-spacing">Please fill all input form with right value.</div>
            <form id="editItemForm" method="POST">
                @csrf @method('PUT')
                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="name" id="eItemName">
                </div>
                <div class="form-group">
                    <label>Category</label>
                    <select name="category_id" id="eItemCategory">
                        @foreach(\App\Models\Category::all() as $cat)
                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group">
                    <label>Total</label>
                    <input type="number" name="total" id="eItemTotal" min="0">
                </div>
                <div class="form-group">
                    <label>New Broke Item <span class="hint">(currently: <span id="eItemRepair">0</span>)</span></label>
                    <input type="number" name="new_broke_item" id="eItemNewBroke" min="0" value="0" placeholder="0">
                </div>
                <div class="flex-end mt-12">
                    <button type="button"
                        onclick="document.getElementById('editItemModal').classList.remove('active')">Cancel</button>
                    <button type="submit">Update</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditItem(id, name, catId, total, repair) {
            document.getElementById('editItemForm').action = '/admin/items/' + id;
            document.getElementById('eItemName').value = name;
            document.getElementById('eItemTotal').value = total;
            document.getElementById('eItemRepair').textContent = repair;
            document.getElementById('eItemNewBroke').value = 0;
            var sel = document.getElementById('eItemCategory');
            for (var i = 0; i < sel.options.length; i++) {
                if (parseInt(sel.options[i].value) === catId) { sel.selectedIndex = i; break; }
            }
            document.getElementById('editItemModal').classList.add('active');
        }
    </script>
@endsection