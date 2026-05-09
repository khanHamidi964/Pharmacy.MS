@extends('admin.layouts.app')

@section('content')
	<div class="content-wrapper">
		<div class="page-header">
			<h3 class="page-title"> Add New Supplier </h3>
			<nav aria-label="breadcrumb">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><a href="{{ route('admin.suppliers') }}">Suppliers</a></li>
					<li class="breadcrumb-item active" aria-current="page">add supplier</li>
				</ol>
			</nav>
		</div>
		<div class="row">
			<div class="col-md-12 grid-margin stretch-card">
				<div class="card">
					<div class="card-body">
						<form class="forms-sample" method="POST" action="{{ route('admin.supplier.store') }}">
							@csrf
							<div class="form-group">
								<label for="supplier_name">Supplier Name <span class="text-danger"> *</span></label>
								<input type="text" class="form-control" id="supplier_name" placeholder="Supplier name"
									name='supplier_name' value="{{ old('supplier_name') }}">
								@error('supplier_name')
									<p class="text-danger">{{ $message }}</p>
								@enderror()
							</div>
							<div class="form-group">
								<label for="supplier_email">Supplier Email <span class="text-danger"> *</span></label>
								<input type="email" class="form-control" id="supplier_email" placeholder="Supplier email"
									name='supplier_email' value="{{ old('supplier_email') }}">
								@error('supplier_email')
									<p class="text-danger">{{ $message }}</p>
								@enderror()
							</div>
							<div class="form-group">
								<label for="supplier_contact">Supplier Contact <span class="text-danger"> *</span></label>
								<input type="text" class="form-control" id="supplier_contact" placeholder="Supplier contact"
									name='supplier_contact' value="{{ old('supplier_contact') }}">
								@error('supplier_contact')
									<p class="text-danger">{{ $message }}</p>
								@enderror()
							</div>
              <div class="form-group">
								<label for="supplier_address">Supplier Address</label>
								<input type="text" class="form-control" id="supplier_address" placeholder="Supplier address"
									name='supplier_address' value="{{ old('supplier_address') }}">
								@error('supplier_address')
									<p class="text-danger">{{ $message }}</p>
								@enderror()
							</div>

							<button type="submit" class="btn btn-primary mr-2">Add</button>
							<a class="btn btn-danger" href="{{ route('admin.suppliers') }}">Cancel</a>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
@endsection
