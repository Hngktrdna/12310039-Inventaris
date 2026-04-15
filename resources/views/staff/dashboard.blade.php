@extends('layouts.app')
@section('title', 'Staff Dashboard')
@section('body')
    @include('layouts.sidebar_staff')

    <div class="main">
        @include('layouts.topbar')

        <div class="content">
            @if(session('success'))
                <div class="success-msg">{{ session('success') }}</div>
            @endif

            <div class="card-title title-lg">Dashboard</div>

            <table class="table-auto-sm">
                <thead>
                    <tr>
                        <th>Metric</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Total Items</td>
                        <td>{{ $totalItems }}</td>
                    </tr>
                    <tr>
                        <td>Active Lendings</td>
                        <td>{{ $activelendings }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection