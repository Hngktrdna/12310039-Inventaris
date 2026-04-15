@extends('layouts.app')
@section('title', 'Admin Dashboard')
@section('body')
    @include('layouts.sidebar_admin')
    <div class="main">
        @include('layouts.topbar')
        <div class="content">
            @if(session('success'))
                <div class="success-msg">{{ session('success') }}</div>
            @endif

            <div class="card-title title-lg">Dashboard</div>

            <table class="table-auto">
                <thead>
                    <tr>
                        <th>Metric</th>
                        <th>Total</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>Categories</td>
                        <td>{{ $totalCategories }}</td>
                    </tr>
                    <tr>
                        <td>Items</td>
                        <td>{{ $totalItems }}</td>
                    </tr>
                    <tr>
                        <td>Users</td>
                        <td>{{ $totalUsers }}</td>
                    </tr>
                    <tr>
                        <td>Active Lendings</td>
                        <td>{{ $totalLendings }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection