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

						<form class="forms-sample" method="POST" action="{{ route('admin.change.logo') }}" enctype="multipart/form-data">
							<div class="form-group">
                @csrf
								<label for="name">Name <span class="text-danger"> *</span></label>
								<input type="text" class="form-control" id="name" placeholder="Name"
									name='name' value="{{ $info->name }}">
								@error('name')
									<p class="text-danger">{{ $message }}</p>
								@enderror()
							</div>
							
							
              <div class="form-group">
								<label for="logo">Logo <span class="text-danger"> *</span></label>
								<input type="file" class="form-control" id="logo" placeholder="Total Amount"
									name='logo' >
								@error('logo')
									<p class="text-danger">{{ $message }}</p>
								@enderror()
								<div class="mt-2">
									<img src="{{ asset('storage/logo/' . $info->logo) }}" alt="" width="200px">
								</div>
								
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