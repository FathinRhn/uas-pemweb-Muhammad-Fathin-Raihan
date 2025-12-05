@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center align-items-center" style="min-height: 80vh;">
        <div class="col-md-5">
            <div class="card shadow">
                <div class="card-body p-5">
                    <h2 class="text-center mb-4 text-orange">Login</h2>

                    {{-- Error dari controller --}}
                    @if (session('error'))
                        <div class="alert alert-danger">
                            {{ session('error') }}
                        </div>
                    @endif

                    {{-- Pesan setelah berhasil register --}}
                    @if (session('registered'))
                        <div class="alert alert-success">
                            Registration successful! Please login.
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" id="loginForm">
                        @csrf

                        <div class="mb-3">
                            <label for="username" class="form-label">Username or Email</label>
                            <input type="text"
                                   class="form-control"
                                   id="username"
                                   name="username"
                                   value="{{ old('username') }}"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">Password</label>
                            <input type="password"
                                   class="form-control"
                                   id="password"
                                   name="password"
                                   required>
                        </div>

                        <button type="submit" class="btn btn-orange w-100 mb-3">
                            Login
                        </button>

                        <p class="text-center mb-0">
                            Don't have an account?
                            <a href="{{ route('registerPage') }}" class="text-orange">Register here</a>
                        </p>
                    </form>

                </div>
            </div>
        </div>
    </div>
</div>
@endsection
