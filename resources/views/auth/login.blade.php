@extends('layouts.auth')
@section('title','Login')
@section('content')
  <div class="row authentication mx-0">

      <div class="col-xxl-7 col-xl-7 col-lg-12">
          <div class="row justify-content-center align-items-center h-100">
              <div class="col-xxl-6 col-xl-7 col-lg-7 col-md-7 col-sm-8 col-12">
                  <div class="p-5">
                      <div class="mb-3">
                          {{-- <a href="index.html">
                                <img src="{{ asset('build/assets/images/brand-logos/desktop-logo.png') }}" alt="" class="authentication-brand desktop-logo">

                          <img src="{{ asset('build/assets/images/brand-logos/desktop-dark.png') }}" alt="" class="authentication-brand desktop-dark">

                          </a> --}}
                      </div>
                      <p class="h5 fw-semibold mb-2">Sign In</p>
                      <p class="mb-3 text-muted op-7 fw-normal">Welcome back !</p>

                      <form method="POST" action="{{ route('login') }}">
                          @csrf

                          <div class="row gy-3">
                              <div class="col-12">
                                  <label for="email" class="form-label text-default">Email</label>
                                  <input type="email" class="form-control form-control-lg @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required autocomplete="email" autofocus placeholder="Email">

                                  @error('email')
                                  <span class="invalid-feedback" role="alert">
                                      <strong>{{ $message }}</strong>
                                  </span>
                                  @enderror
                              </div>
                              <div class="col-12">
                                  @if (Route::has('password.request'))


                                  <label for="password" class="form-label text-default d-block">Password<a href="{{ route('password.request') }}" class="float-end text-danger">Forget password?</a></label>
                                  @endif
                                  <div class="input-group">
                                      <input type="password" class="form-control form-control-lg @error('password') is-invalid @enderror" id="password" name="password" required autocomplete="current-password" placeholder="Password">
                                      <button class="btn btn-light" type="button" onclick="createpassword('password',this)" id="button-addon2"><i class="ri-eye-off-line align-middle"></i></button>
                                  </div>

                                  @error('password')
                                  <span class="invalid-feedback" role="alert">
                                      <strong>{{ $message }}</strong>
                                  </span>
                                  @enderror
                              </div>
                              <div class="col-12 d-grid mt-2">
                                  <button type="submit" class="btn btn-lg btn-primary">Sign In</button>
                              </div>
                          </div>
                      </form>
                  </div>
              </div>
          </div>
      </div>

      <div class="col-xxl-5 col-xl-5 col-lg-5 d-xl-block d-none px-0">
          <div class="authentication-cover">
              <div class="aunthentication-cover-content rounded">
                  <div class="swiper keyboard-control">
                      <div class="swiper-wrapper">
                          <div class="swiper-slide">
                              <div class="text-fixed-white text-center p-5 d-flex align-items-center justify-content-center">
                                  <div>
                                      <div class="mb-5">
                                          <img src="{{ asset('build/assets/images/authentication/2.png') }}" class="authentication-image" alt="">

                                      </div>
                                      <h6 class="fw-semibold text-fixed-white">Sign In</h6>
                                      <p class="fw-normal fs-14 op-7"> Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ipsa eligendi expedita aliquam quaerat nulla voluptas facilis. Porro rem voluptates possimus, ad, autem quae culpa architecto, quam labore blanditiis at ratione.</p>
                                  </div>
                              </div>
                          </div>
                          <div class="swiper-slide">
                              <div class="text-fixed-white text-center p-5 d-flex align-items-center justify-content-center">
                                  <div>
                                      <div class="mb-5">
                                          <img src="{{ asset('build/assets/images/authentication/3.png') }}" class="authentication-image" alt="">

                                      </div>
                                      <h6 class="fw-semibold text-fixed-white">Sign In</h6>
                                      <p class="fw-normal fs-14 op-7"> Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ipsa eligendi expedita aliquam quaerat nulla voluptas facilis. Porro rem voluptates possimus, ad, autem quae culpa architecto, quam labore blanditiis at ratione.</p>
                                  </div>
                              </div>
                          </div>
                          <div class="swiper-slide">
                              <div class="text-fixed-white text-center p-5 d-flex align-items-center justify-content-center">
                                  <div>
                                      <div class="mb-5">
                                          <img src="{{ asset('build/assets/images/authentication/2.png') }}" class="authentication-image" alt="">

                                      </div>
                                      <h6 class="fw-semibold text-fixed-white">Sign In</h6>
                                      <p class="fw-normal fs-14 op-7"> Lorem ipsum dolor sit amet, consectetur adipisicing elit. Ipsa eligendi expedita aliquam quaerat nulla voluptas facilis. Porro rem voluptates possimus, ad, autem quae culpa architecto, quam labore blanditiis at ratione.</p>
                                  </div>
                              </div>
                          </div>
                      </div>
                      <div class="swiper-button-next"></div>
                      <div class="swiper-button-prev"></div>
                      <div class="swiper-pagination"></div>
                  </div>
              </div>
          </div>
      </div>

  </div>


@endsection


  