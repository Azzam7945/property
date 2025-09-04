@extends('layouts.auth')
@section('title','Reset Password')
@section('content')
  <div class="container-lg">
      <div class="row justify-content-center align-items-center authentication authentication-basic h-100">
          <div class="col-xxl-4 col-xl-5 col-lg-5 col-md-6 col-sm-8 col-12">
              <div class="my-5 d-flex justify-content-center">
                  <a href="index.html">
                      <img src="{{ asset('build/assets/images/brand-logos/desktop-logo.png') }}" alt="logo" class="desktop-logo">

                      <img src="build/assets/images/brand-logos/desktop-dark.png" alt="logo" class="desktop-dark">
                  </a>
              </div>
               <div class="card-body">
                   <p class="h5 fw-semibold mb-2 text-center">Reset Password</p>
                   <p class="mb-4 text-muted op-7 fw-normal text-center">Hello Jhon !</p>
                   <form method="POST" action="{{ route('password.email') }}">
                       @csrf

                       <div class="row mb-3">
                           <label for="email" class="form-control-label">{{ __('Email Address') }}</label>

                           <div class="col-md-12">
                               <input id="email" type="email" class="form-control @error('email') is-invalid @enderror" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus>

                               @error('email')
                               <span class="invalid-feedback" role="alert">
                                   <strong>{{ $message }}</strong>
                               </span>
                               @enderror
                           </div>
                       </div>

                       <div class="row mb-0">
                           <div class="col-md-6 offset-md-4">
                               <button type="submit" class="btn btn-primary">
                                   {{ __('Send Reset Link') }}
                               </button>
                           </div>
                       </div>
                   </form>

               </div>

          </div>
      </div>
  </div>


@endsection
  