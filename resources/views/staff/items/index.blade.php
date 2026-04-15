@extends('layouts.app')
@section('title', 'Items')
@section('body')

    @include('layouts.sidebar_staff')

    <div class="main">
        @include('layouts.topbar')

        <div class="content">
            <div class="card-title mb-10">Items Table</div>

            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Category</th>
                        <th>Name</th>
                        <th>Total</th>
                        <th>Available</th>
                        <th>Lending Total</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($items as $i => $item)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $item->category->name }}</td>
                            <td>{{ $item->name }}</td>
                            <td>{{ $item->total }}</td>
                            <td>{{ $item->available }}</td>
                            <td>{{ $item->lending_total > 0 ? $item->lending_total : 0 }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No items.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

@endsection