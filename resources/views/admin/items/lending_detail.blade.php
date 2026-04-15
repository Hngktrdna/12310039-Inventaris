@extends('layouts.app')
@section('title', 'Lending Detail - ' . $item->name)
@section('body')
    @include('layouts.sidebar_admin')
    <div class="main">
        @include('layouts.topbar')
        <div class="content">
            <div class="flex-between mb-12">
                <div class="card-title card-title-no-margin">Lending Table &mdash; {{ $item->name }}</div>
                <a href="{{ route('admin.items.index') }}" class="btn">Back</a>
            </div>

            <div class="hint mb-8">Refund: <a href="{{ route('admin.items.index') }}">lending</a></div>

            <table>
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Total</th>
                        <th>Name</th>
                        <th>Ket.</th>
                        <th>Date</th>
                        <th>Returned</th>
                        <th>Edited By</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($lendings as $i => $l)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $l->total }}</td>
                            <td>{{ $l->borrower_name }}</td>
                            <td>{{ $l->notes ?? '-' }}</td>
                            <td>{{ $l->date->format('d F, Y') }}</td>
                            <td>
                                @if($l->return_date)
                                    {{ $l->return_date->format('d F, Y') }}
                                @else
                                    <span class="text-danger">not returned</span>
                                @endif
                            </td>
                            <td>{{ $l->editor->name }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center">No lending records.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection