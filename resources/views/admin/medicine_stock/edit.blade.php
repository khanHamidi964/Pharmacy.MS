@extends('admin.layouts.app')

@section('content')
	<div class="content-wrapper">
		<div class="page-header">
			<h3 class="page-title"> Edit Medicine Stock</h3>
			<nav aria-label="breadcrumb">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><a href="{{ route('admin.medicines') }}">Medicines Stock</a></li>
					<li class="breadcrumb-item active" aria-current="page">edit medicine stock</li>
				</ol>
			</nav>
		</div>
		<div class="row">
			<div class="col-md-12 grid-margin stretch-card">
				<div class="card">
					<div class="card-body">
						<form class="forms-sample" method="POST" action="{{ route('admin.medicine.stock.update') }}">
							@csrf
							<input type="hidden" value="{{ $medicine_stock->id }}" name="medicine_stock_id">
							<div class="form-group">
								<label for="medicine_idFor">Medicine Id <span class="text-danger"> *</span></label>
								<select name="medicine_id" id="" class="form-control">
									<option value="">Select the medicine</option>
									@foreach ($medicines as $medicine)
										<option value="{{ $medicine->id }}"
											@if ( $medicine_stock->medicine_id == $medicine->id) selected @endif>{{ $medicine->name }}</option>
									@endforeach
								</select>
								@error('medicine_id')
									<p class="text-danger">{{ $message }}</p>
								@enderror()
							</div>
							<div class="form-group">
								<label for="batch_id">Batch_id <span class="text-danger"> *</span></label>
								<input type="text" class="form-control" id="batch_id" placeholder="Batch_id"
									name='batch_id' value="{{ $medicine_stock->batch_id }}">
								@error('batch_id')
									<p class="text-danger">{{ $message }}</p>
								@enderror()
							</div>
							<div class="form-group">
								<label for="expiry_date">Expiry Date <span class="text-danger"> *</span></label>
								<input type="date" class="form-control" id="expiry_date" placeholder="Expiry date"
									name="expiry_date" value="{{ $medicine_stock->expiry_date }}">
								@error('expiry_date')
									<p class="text-danger">{{ $message }}</p>
								@enderror()
							</div>

							<div class="form-group">
								<label for="quantity">Quantity <span class="text-danger"> *</span> </label>
								<input type="number" class="form-control" id="quantity" placeholder="Quantity"
									name="quantity" value="{{ $medicine_stock->quantity }}">
								@error('quantity')
									<p class="text-danger">{{ $message }}</p>
								@enderror()
							</div>
							<div class="form-group">
								<label for="mrp">MRP <span class="text-danger"> *</span> </label>
								<input type="text" class="form-control" id="mrp" placeholder="mrp" name="mrp"
									value="{{ $medicine_stock->mrp }}">
								@error('mrp')
									<p class="text-danger">{{ $message }}</p>
								@enderror()
							</div>
							<div class="form-group">
								<label for="rate">Rate <span class="text-danger"> *</span></label>
								<input type="text" class="form-control" id="rate" placeholder="rate" name="rate"
									value="{{ $medicine_stock->rate }}">
								@error('rate')
									<p class="text-danger">{{ $message }}</p>
								@enderror()
							</div>

							<button type="submit" class="btn btn-primary mr-2">Update</button>
							<a class="btn btn-danger" href="{{ route('admin.medicines') }}">Cancel</a>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
@endsection
