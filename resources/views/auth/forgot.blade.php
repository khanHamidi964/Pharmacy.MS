@php


$logo_name = App\Models\LogoName::get()->first();


@endphp
@extends('layouts.app')

@section('content')
<div class="card col-lg-4 mx-auto">
    @include('admin.error')
    <div class="card-body px-5 py-5">
        <div class="d-flex justify-content-center">
            <img src="{{ asset('storage/logo/' . $logo_name->logo) }}" alt="" width="150px">
        </div>
        <h3 class="card-title text-center mb-3">Forgot Password</h3>
        <hr>
        <form method="POST" action="{{route('forgot.password.reset')}}">
            @csrf
            <div class="form-group">
                <label>Email *</label>
                <input type="text" class="form-control p_input" name="email" value="{{old('email')}}">
            </div>

            <div class="form-group  align-items-center justify-content-between">

                Login? <a href="{{ route('user.login') }}" class="forgot-pass">Login Account </a>
            </div>
            <div class="text-center">
                <button type="submit" class="btn btn-primary btn-block enter-btn">forgot</button>
            </div>


        </form>
    </div>
</div>
@endsection
