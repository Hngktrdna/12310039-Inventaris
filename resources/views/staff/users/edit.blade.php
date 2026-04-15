@extends('layouts.app')
@section('title', 'Edit Profile')
@section('body')

    @include('layouts.sidebar_staff')

    <div class="main">
        @include('layouts.topbar')

        <div class="content">
            @if(session('success'))
                <div class="success-msg">{{ session('success') }}</div>
            @endif

            @if($errors->any())
                <div class="success-msg text-danger">{{ $errors->first() }}</div>
            @endif

            <div class="card card-sm">
                <div class="card-title">Edit Account Forms</div>
                <div class="hint mb-12">Please fill all input form with right value.</div>

                <form action="{{ route('staff.users.update') }}" method="POST">
                    @csrf @method('PUT')

                    <div class="form-group">
                        <label>Name</label>
                        <input type="text" name="name" value="{{ old('name', $user->name) }}" required>
                    </div>

                    <div class="form-group">
                        <label>Email</label>
                        <input type="email" name="email" value="{{ old('email', $user->email) }}" required>
                    </div>

                    <div class="form-group">
                        <label>New Password <span class="hint">optional</span></label>
                        <input type="password" name="new_password">
                    </div>

                    <div class="flex-end mt-12">
                        <button type="button" onclick="history.back()">Cancel</button>
                        <button type="submit">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

@endsection