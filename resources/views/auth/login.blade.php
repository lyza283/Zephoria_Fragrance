@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-lg border-0 rounded-lg" style="background-color: #FFF0F6;">
                <div class="card-header text-white text-center py-4" style="background: linear-gradient(135deg, #FF69B4 0%, #B8005C 100%);">
                    <h3 class="font-weight-bold mb-0">{{ __('Login') }}</h3>
                </div>

                <div class="card-body p-4">
                    <form method="POST" action="{{ route('login') }}">
                        @csrf

                        <div class="mb-4">
                            <label for="email" class="form-label fw-semibold" style="color: #B8005C;">{{ __('Email Address') }}</label>
                            <div class="input-group">
                                <span class="input-group-text" style="background-color: #FFD1EC; border-color: #FF69B4; color: #B8005C;">
                                    <i class="fas fa-envelope text-white"></i>
                                </span>
                                <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="Enter your email" style="border-color: #FF69B4;">
                                @error('email')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label fw-semibold" style="color: #B8005C;">{{ __('Password') }}</label>
                            <div class="input-group">
                                <span class="input-group-text" style="background-color: #FFD1EC; border-color: #FF69B4; color: #B8005C;">
                                    <i class="fas fa-lock text-white"></i>
                                </span>
                                <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required autocomplete="current-password" placeholder="Enter your password" style="border-color: #FF69B4;">
                                @error('password')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-4">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="remember" id="remember" {{ old('remember') ? 'checked' : '' }} style="border-color: #FF69B4;">
                                <label class="form-check-label" for="remember" style="color: #B8005C;">
                                    {{ __('Remember Me') }}
                                </label>
                            </div>
                        </div>

                        <div class="d-grid gap-2 mb-3">
                            <button type="submit" class="btn btn-lg text-white" style="background-color: #FF69B4; border-color: #FF69B4;">
                                {{ __('Login') }}
                            </button>
                        </div>

                        <div class="text-center">
                            @if (Route::has('password.request'))
                                <a class="text-decoration-none" href="{{ route('password.request') }}" style="color: #B8005C;">
                                    {{ __('Forgot Your Password?') }}
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
                
                @if (Route::has('register'))
                <div class="card-footer text-center py-3" style="background-color: #FFB6D5; color: #B8005C;">
                    <div class="small">
                        <a href="{{ route('register') }}" class="text-decoration-none" style="color: #B8005C;">Need an account? Sign up!</a>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
.btn:hover {
    background-color: #011425 !important;
    border-color: #011425 !important;
}
.form-control:focus {
    border-color: #1F4959;
    box-shadow: 0 0 0 0.25rem rgba(31, 73, 89, 0.25);
}
.form-check-input:checked {
    background-color: #1F4959;
    border-color: #1F4959;
}
</style>
@endsection