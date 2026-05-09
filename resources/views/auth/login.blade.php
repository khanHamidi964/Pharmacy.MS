


@php


$logo_name = App\Models\LogoName::get()->first();


@endphp

<style>
    body{
        background-image: url("{{ asset('assets/images/auth/image5.webp') }}") !important;
        object-fit: contain;
    }
</style>
@extends('layouts.app')

@section('content')
<div class="card col-lg-4 mx-auto">
      @if (session()->has('error'))
        <div class="d-flex justify-content-end" id="">
          <div class="text-center alert alert-warning" id="message">{{ session()->get('error') }}
            <span class="text-danger"
              onclick="document.getElementById('message').style.display = 'none'; "
              style="cursor: pointer; margin-left:10px; font-size:18px" class="ml-4 "> X</span>
          </div>
        </div>
        @endif
    <div class="card-body px-5 py-5">
        
        <div class="d-flex justify-content-center">
            <img src="{{ asset('storage/logo/' . $logo_name->logo) }}" alt="" width="150px">
        </div>
        <h3 class="card-title text-center mb-3">Login in {{ $logo_name->name }}</h3>
        <hr>
        <form method="POST" action="{{route('check.login.user')}}">
            @csrf
            <div class="form-group">
                <label>Email *</label>
                <input type="text" class="form-control p_input" name="email" value="{{old('email')}}">
                @error('email')
              <div class="text-danger"> {{ $message }} </div>
          @enderror
            </div>
           
            <div class="form-group">
                <label>Password *</label>
                <input type="text" class="form-control p_input" name="password">
                @error('password')
              <div class="text-danger"> {{ $message }} </div>
          @enderror
            </div>
            <div class="form-group d-flex align-items-center justify-content-between">
                <div class="form-check">
                    <label class="form-check-label">
                        <input type="checkbox" class="form-check-input"> Remember me </label>
                </div>
                {{-- <a href="{{ route('forgot.password') }}" class="forgot-pass">Forgot password</a> --}}
            </div>
            <div class="text-center">
                <button type="submit" class="btn btn-primary btn-block enter-btn">Login</button>
            </div>
           
            {{-- <p class="sign-up">Don't have an Account?<a href="#"> Sign Up</a></p> --}}
        </form>
    </div>
</div>
@endsection
