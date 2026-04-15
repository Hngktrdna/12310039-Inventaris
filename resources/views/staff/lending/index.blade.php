@extends('layouts.app')
@section('title', 'Lending')
@section('body')
    @include('layouts.sidebar_staff')
    <div class="main">
        @include('layouts.topbar')
        <div class="content">
            @if(session('success'))
                <div class="success-msg">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="success-msg text-danger">{{ session('error') }}</div>
            @endif
            @if($errors->any())
                <div class="success-msg text-danger">{{ $errors->first() }}</div>
            @endif

            <div class="card">
                <div class="flex-between mb-8">
                    <div>
                        <div class="card-title mb-2">Lending Table</div>
                        <div class="hint">Record new lending item</div>
                    </div>
                    <div class="flex">
                        <a href="{{ route('staff.lending.export') }}" class="btn">Export Excel</a>
                        <button onclick="document.getElementById('addLendingModal').classList.add('active')">Add</button>
                    </div>
                </div>


                <table>
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Item</th>
                            <th>Total</th>
                            <th>Name</th>
                            <th>Ket.</th>
                            <th>Date</th>
                            <th>Returned</th>
                            <th>Edited By</th>
                            <th>Returned By</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($lendings as $i => $l)
                            <tr>
                                <td>{{ $lendings->firstItem() + $i }}</td>
                                <td>{{ $l->item->name }}</td>
                                <td>{{ $l->total }}</td>
                                <td>{{ $l->borrower_name }}</td>
                                <td>{{ $l->notes ?? '-' }}</td>
                                <td>{{ $l->date->format('d F, Y') }}</td>
                                <td>
                                    @if($l->return_date)
                                        {{ $l->return_date->format('d F, Y') }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $l->editor->name }}</td>
                                <td>{{ optional($l->returnedBy)->name ?? '-' }}</td>
                                <td>
                                    @if(!$l->return_date)
                                        <form action="{{ route('staff.lending.return', $l) }}" method="POST" class="inline"
                                            onsubmit="return confirm('Confirm return?')">
                                            @csrf
                                            <button type="submit" class="btn-small">Returned</button>
                                        </form>
                                    @endif
                                    <form action="{{ route('staff.lending.destroy', $l) }}" method="POST" class="inline"
                                        onsubmit="return confirm('Delete this lending?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn-small">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="10" class="text-center">No lending records.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
                <div class="pagination">{{ $lendings->withQueryString()->links() }}</div>
            </div>
        </div>
    </div>

    <!-- Modal Add Lending -->
    <div class="modal-overlay" id="addLendingModal">
        <div class="modal-box modal-lg">
            <div class="modal-title">Lending Form</div>
            <div class="hint hint-spacing">Please fill all input form with right value.</div>
            <form action="{{ route('staff.lending.store') }}" method="POST" id="lendingForm">
                @csrf

                <div class="form-group">
                    <label>Name</label>
                    <input type="text" name="borrower_name" placeholder="Borrower name" required>
                </div>
                <div class="form-group">
                    <label>Notes</label>
                    <input type="text" name="notes" placeholder="Optional notes">
                </div>
                <div class="form-group">
                    <label>Date</label>
                    <input type="date" name="date" value="{{ date('Y-m-d') }}" required>
                </div>

                <hr>
                <div id="itemRows">
                    <div class="item-row">
                        <div class="flex">
                            <div class="flex-2">
                                <label class="label-sm">Items</label>
                                <select name="items[0][item_id]" class="item-select" required>
                                    <option value="">Select Items</option>
                                    @foreach(\App\Models\Item::with('category')->get() as $item)
                                        <option value="{{ $item->id }}" data-available="{{ $item->available }}">
                                            {{ $item->name }} ({{ $item->category->name }}) [Avail: {{ $item->available }}]
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="flex-1">
                                <label class="label-sm">Total</label>
                                <input type="number" name="items[0][total]" min="1" value="1" required>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="totalExceedError" class="text-danger hidden">Total item more than available!
                </div>

                <button type="button" onclick="addItemRow()" class="mt-4">+ More</button>

                <div class="flex-end mt-14">
                    <button type="submit">Submit</button>
                    <button type="button"
                        onclick="document.getElementById('addLendingModal').classList.remove('active')">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        var rowIndex = 1;
        var allItems = @json($items);

        function addItemRow() {
            var container = document.getElementById('itemRows');
            var div = document.createElement('div');
            div.className = 'item-row';
            div.className = 'item-row';

            var opts = '<option value="">Select Items</option>';
            allItems.forEach(function (item) {
                opts += '<option value="' + item.id + '" data-available="' + item.available + '">' +
                    item.name + ' (' + item.category + ') [Avail: ' + item.available + ']</option>';
            });

            div.innerHTML = '<div class="flex">' +
                '<div class="flex-2"><label class="label-sm">Items</label>' +
                '<select name="items[' + rowIndex + '][item_id]" class="item-select" required>' + opts + '</select></div>' +
                '<div class="flex-1"><label class="label-sm">Total</label>' +
                '<input type="number" name="items[' + rowIndex + '][total]" min="1" value="1" required></div>' +
                '<div class="align-end"><button type="button" onclick="this.closest(\'.item-row\').remove()">x</button></div>' +
                '</div>';

            container.appendChild(div);
            rowIndex++;
        }

        // Validasi total item tidak boleh lebih dari available
        document.getElementById('lendingForm').addEventListener('submit', function (e) {
            var rows = document.querySelectorAll('.item-row');
            var valid = true;
            rows.forEach(function (row) {
                var sel = row.querySelector('.item-select');
                var total = parseInt(row.querySelector('input[type=number]').value) || 0;
                var avail = sel.options[sel.selectedIndex] ? parseInt(sel.options[sel.selectedIndex].dataset.available) : 0;
                if (sel.value && total > avail) { valid = false; }
            });
            if (!valid) {
                e.preventDefault();
                document.getElementById('totalExceedError').style.display = 'block';
            }
        });
    </script>
@endsection