@extends('layouts.app')
@section('title', 'Inventory Management of SMK Wikrama')
@section('body')
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <title>Inventory Management of SMK Wikrama</title>
        @push('styles')
            <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
        @endpush
    </head>

    <body>
        <div class="topbar">
            <button onclick="openModal()">Login</button>
        </div>

        <div class="textlanding">
            <div class="text-landing h1">
                <h1>Inventory Management of SMK Wikrama</h1>
            </div>
        </div>

        <!-- Login Modal -->
        <div class="modal-login {{ $errors->any() ? 'active' : '' }}" id="loginModal">
            <div class="modal-box">
                <div class="modal-title">Login</div>
                <form action="{{ route('login') }}" method="POST" id="loginForm">
                    @csrf
                    @if($errors->has('login'))
                        <div class="error mb-10"">{{ $errors->first('login') }}</div>
                    @endif
                    
                    <div class="form-group">
                        <label>Email</label>
                        <input type="text" name="email" id="email" value="{{ old('email') }}" autocomplete="email">
                        <div class="error" id="emailError">
                            @error('email')
                                {{ $message }}
                            @enderror
                        </div>
                    </div>

                    <div class="form-group">
                        <label>Password</label>
                        <input type="password" name="password" id="password">
                        <div class="error" id="passwordError">
                            @error('password')
                                {{ $message }}
                            @enderror
                        </div>
                    </div>

                    <div class="flex-end">
                        <button type="button" onclick="closeModal()">Cancel</button>
                        <button type="submit">Submit</button>
                    </div>
                </form>
            </div>
        </div>

        <script>
            function openModal() {
                document.getElementById('loginModal').classList.add('active');
            }
            function closeModal() {
                document.getElementById('loginModal').classList.remove('active');
            }

            document.getElementById('loginForm').addEventListener('submit', function (e) {
                var email = document.getElementById('email').value.trim();
                var password = document.getElementById('password').value;
                var emailErr = document.getElementById('emailError');
                var passErr = document.getElementById('passwordError');
                emailErr.textContent = '';
                passErr.textContent = '';

                if (!email) {
                    e.preventDefault();
                    emailErr.textContent = 'Please fill in your email first.';
                    return;
                }
                if (!password) {
                    e.preventDefault();
                    passErr.textContent = 'Please fill in your password first.';
                    return;
                }
            });
        </script>
    </body>

    </html>
@endsection