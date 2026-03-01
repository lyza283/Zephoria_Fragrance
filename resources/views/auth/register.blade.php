@extends('layouts.app')

@section('content')
<div class="container" style="padding-top: 3rem;">
    <div class="col-md-8 mx-auto">
        <div class="card shadow-lg border-0 rounded-4" style="background-color: #FFF0F6;">
            <div class="card-header text-center" style="background: linear-gradient(135deg, #FF69B4 0%, #B8005C 100%); color: #fff; font-weight: bold; font-size: 1.5rem;">
                {{ __('Register') }}
            </div>

            <div class="card-body">
                <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" id="registrationForm">
                    @csrf

                    <!-- Step 1: Account Information -->
                    <div id="step1">
                        <h5 class="mb-4" style="color: #B8005C;">Account Information</h5>
                        
                        <!-- Email -->
                        <div class="row mb-3">
                            <label for="email" class="col-md-4 col-form-label text-md-end" style="color: #B8005C;">{{ __('Email') }}</label>
                            <div class="col-md-6">
                                <div class="input-group">
                                    <span class="input-group-text" style="background-color: #FFD1EC; border-color: #FF69B4; color: #B8005C;">
                                        <i class="fas fa-envelope text-white"></i>
                                    </span>
                                    <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autofocus style="border-color: #FF69B4;">
                                </div>
                                @error('email')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <!-- Password -->
                        <div class="row mb-3">
                            <label for="password" class="col-md-4 col-form-label text-md-end" style="color: #B8005C;">{{ __('Password') }}</label>
                            <div class="col-md-6">
                                <div class="input-group">
                                    <span class="input-group-text" style="background-color: #FFD1EC; border-color: #FF69B4; color: #B8005C;">
                                        <i class="fas fa-lock text-white"></i>
                                    </span>
                                    <input id="password" type="password" class="form-control @error('password') is-invalid @enderror" name="password" required style="border-color: #FF69B4;">
                                </div>
                                @error('password')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <!-- Confirm Password -->
                        <div class="row mb-3">
                            <label for="password-confirm" class="col-md-4 col-form-label text-md-end" style="color: #B8005C;">{{ __('Confirm Password') }}</label>
                            <div class="col-md-6">
                                <div class="input-group">
                                    <span class="input-group-text" style="background-color: #FFD1EC; border-color: #FF69B4; color: #B8005C;">
                                        <i class="fas fa-check-circle text-white"></i>
                                    </span>
                                    <input id="password-confirm" type="password" class="form-control" name="password_confirmation" required style="border-color: #FF69B4;">
                                </div>
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-6 offset-md-4">
                                <button type="button" class="btn w-100 text-white" style="background-color: #FF69B4; border-color: #FF69B4;" onclick="nextStep()">
                                    Continue <i class="bi bi-arrow-right"></i>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Step 2: Personal Information -->
                    <div id="step2" style="display: none;">
                        <h5 class="mb-4" style="color: #B8005C;">Personal Information</h5>
                        
                        <!-- Profile Image -->
                        <div class="row mb-3">
                            <label for="profile_image" class="col-md-4 col-form-label text-md-end" style="color: #B8005C;">
                                <i class="bi bi-person-circle"></i> {{ __('Profile Image') }}
                            </label>
                            <div class="col-md-6">
                                <input id="profile_image" type="file" class="form-control @error('profile_image') is-invalid @enderror" name="profile_image" style="border-color: #5C7C89;">
                                @error('profile_image')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <!-- Title -->
                        <div class="row mb-3">
                            <label for="title" class="col-md-4 col-form-label text-md-end" style="color: #242424;">{{ __('Title') }}</label>
                            <div class="col-md-6">
                                <select id="title" class="form-select @error('title') is-invalid @enderror" name="title" required style="border-color: #5C7C89;">
                                    <option value="Mr." {{ old('title') == 'Mr.' ? 'selected' : '' }}>Mr.</option>
                                    <option value="Mrs." {{ old('title') == 'Mrs.' ? 'selected' : '' }}>Mrs.</option>
                                    <option value="Ms." {{ old('title') == 'Ms.' ? 'selected' : '' }}>Ms.</option>
                                    <option value="Mx." {{ old('title') == 'Mx.' ? 'selected' : '' }}>Mx.</option>
                                </select>
                                @error('title')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <!-- First Name -->
                        <div class="row mb-3">
                            <label for="fname" class="col-md-4 col-form-label text-md-end" style="color: #242424;">{{ __('First Name') }}</label>
                            <div class="col-md-6">
                                <input id="fname" type="text" class="form-control @error('fname') is-invalid @enderror" name="fname" value="{{ old('fname') }}" required style="border-color: #5C7C89;">
                                @error('fname')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <!-- Last Name -->
                        <div class="row mb-3">
                            <label for="lname" class="col-md-4 col-form-label text-md-end" style="color: #242424;">{{ __('Last Name') }}</label>
                            <div class="col-md-6">
                                <input id="lname" type="text" class="form-control @error('lname') is-invalid @enderror" name="lname" value="{{ old('lname') }}" required style="border-color: #5C7C89;">
                                @error('lname')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <!-- Address -->
                        <div class="row mb-3">
                            <label for="addressline" class="col-md-4 col-form-label text-md-end" style="color: #242424;">{{ __('Address') }}</label>
                            <div class="col-md-6">
                                <input id="addressline" type="text" class="form-control @error('addressline') is-invalid @enderror" name="addressline" value="{{ old('addressline') }}" required style="border-color: #5C7C89;">
                                @error('addressline')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <!-- Town -->
                        <div class="row mb-3">
                            <label for="town" class="col-md-4 col-form-label text-md-end" style="color: #242424;">{{ __('Town/City') }}</label>
                            <div class="col-md-6">
                                <input id="town" type="text" class="form-control @error('town') is-invalid @enderror" name="town" value="{{ old('town') }}" required style="border-color: #5C7C89;">
                                @error('town')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <!-- Phone -->
                        <div class="row mb-3">
                            <label for="phone" class="col-md-4 col-form-label text-md-end" style="color: #242424;">{{ __('Phone Number') }}</label>
                            <div class="col-md-6">
                                <input id="phone" type="text" class="form-control @error('phone') is-invalid @enderror" name="phone" value="{{ old('phone') }}" required style="border-color: #5C7C89;">
                                @error('phone')
                                    <span class="invalid-feedback" role="alert"><strong>{{ $message }}</strong></span>
                                @enderror
                            </div>
                        </div>

                        <div class="row mb-0">
                            <div class="col-md-6 offset-md-4 d-flex justify-content-between">
                                <button type="button" class="btn" style="border-color: #1F4959; color: #1F4959;" onclick="prevStep()">
                                    <i class="bi bi-arrow-left"></i> Back
                                </button>
                                <button type="submit" class="btn text-white" style="background-color: #1F4959; border-color: #1F4959;">
                                    <i class="bi bi-check-circle"></i> {{ __('Register') }}
                                </button>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<style>
.btn:hover {
    background-color: #011425 !important;
    border-color: #011425 !important;
    color: #FFFFFF !important;
}
.form-control:focus, .form-select:focus {
    border-color: #1F4959;
    box-shadow: 0 0 0 0.25rem rgba(31, 73, 89, 0.25);
}
.input-group-text {
    color: #FFFFFF;
}
</style>

<script>
    function nextStep() {
        // Validate step 1 fields first
        const email = document.getElementById('email').value;
        const password = document.getElementById('password').value;
        const passwordConfirm = document.getElementById('password-confirm').value;

        if (!email || !password || !passwordConfirm) {
            alert('Please fill all account information fields');
            return;
        }

        if (password !== passwordConfirm) {
            alert('Passwords do not match');
            return;
        }

        document.getElementById('step1').style.display = 'none';
        document.getElementById('step2').style.display = 'block';
    }

    function prevStep() {
        document.getElementById('step2').style.display = 'none';
        document.getElementById('step1').style.display = 'block';
    }
</script>
@endsection