@extends('admin.layouts.app')

@section('content')
	<div class="content-wrapper">
		<div class="page-header">
			<h3 class="page-title"> Update Account </h3>
			<nav aria-label="breadcrumb">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
					<li class="breadcrumb-item active" aria-current="page">Account</li>
				</ol>
			</nav>
		</div>
		<div class="row">
			<div class="col-md-12 grid-margin stretch-card">
				<div class="card">
           @if (session()->has('success'))
        <div class="d-flex justify-content-end" id="">
          <div class="text-center alert alert-success" id="message">{{ session()->get('success') }}
            <span class="text-danger"
              onclick="document.getElementById('message').style.display = 'none'; "
              style="cursor: pointer; margin-left:10px; font-size:18px" class="ml-4 "> X</span>
          </div>
        </div>
        @endif
					<div class="card-body">

						<form class="forms-sample" method="POST" action="{{ route('admin.change.account') }}" enctype="multipart/form-data">
							<div class="form-group">
                @csrf
								<label for="name">Name <span class="text-danger"> *</span></label>
								<input type="text" class="form-control" id="name" placeholder="Name"
									name='name' value="{{ Auth::user()->name }}">
								@error('name')
									<p class="text-danger">{{ $message }}</p>
								@enderror()
							</div>
							
							<div class="form-group">
								<label for="email">Email <span class="text-danger"> *</span></label>
								<input type="text" class="form-control" id="email" placeholder="Total Amount"
									name='email' value="{{ Auth::user()->email}}">
								@error('email')
									<p class="text-danger">{{ $message }}</p>
								@enderror()
							</div>
              <div class="form-group">
								<label for="profile">Profile <span class="text-danger"> *</span></label>
								<input type="file" class="form-control" id="profile" placeholder="Total Amount"
									name='profile' >
								@error('profile')
									<p class="text-danger">{{ $message }}</p>
								@enderror()

								
								
								<div class="mt-2">
									<img src="{{ asset('storage/profile/' . Auth::user()->profile) }}" alt="" width="200px">
								</div>
								
							</div>
              

							<button type="submit" class="btn btn-primary mr-2">Update</button>
							<a class="btn btn-danger" href="{{ route('admin.dashboard') }}">Cancel</a>
						</form>
					</div>
				</div>
			</div>
		</div>

    	<div class="row">
			<div class="col-md-12 grid-margin stretch-card">
				<div class="card">
           @if (session()->has('message'))
        <div class="d-flex justify-content-end" id="">
          <div class="text-center alert alert-warning" id="message">{{ session()->get('message') }}
            <span class="text-danger"
              onclick="document.getElementById('message').style.display = 'none'; "
              style="cursor: pointer; margin-left:10px; font-size:18px" class="ml-4 "> X</span>
          </div>
        </div>
        @endif
					<div class="card-body">
						<form class="forms-sample" method="POST" action="{{ route('admin.user.change.password') }}">
							<div class="form-group">
                @csrf
								<label for="current_password">Current Password <span class="text-danger"> *</span></label>
								<input type="text" class="form-control" id="current_password" placeholder="Enter Current Password"
									name='current_password' value="{{ old('current_password') }}">
								@error('current_password')
									<p class="text-danger">{{ $message }}</p>
								@enderror()
							</div>
							
							<div class="form-group">
								<label for="password">New Password <span class="text-danger"> *</span></label>
								<input type="text" class="form-control" id="password" placeholder="Enter New Password"
									name='password' value="{{ old('password') }}">
								@error('password')
									<p class="text-danger">{{ $message }}</p>
								@enderror()
							</div>
              <div class="form-group">
								<label for="confirm_password">Confirm Password <span class="text-danger"> *</span></label>
								<input type="text" class="form-control" id="confirm_password" placeholder="Enter Confirm Passwore"
									name='password_confirmation' value="{{ old('confirm_password') }}">
								@error('confirm_password')
									<p class="text-danger">{{ $message }}</p>
								@enderror()
							</div>
              

							<button type="submit" class="btn btn-primary mr-2">Update</button>
							<a class="btn btn-danger" href="{{ route('admin.dashboard') }}">Cancel</a>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
@endsection


@push('scripts')



@endpush