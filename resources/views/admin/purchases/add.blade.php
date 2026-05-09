@extends('admin.layouts.app')

@section('content')
	<div class="content-wrapper">
		<div class="page-header">
			<h3 class="page-title"> Add New Purchase </h3>
			<nav aria-label="breadcrumb">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><a href="{{ route('admin.purchases') }}">Purchases</a></li>
					<li class="breadcrumb-item active" aria-current="page">add Purchase</li>
				</ol>
			</nav>
		</div>
		<div class="row">
			<div class="col-md-12 grid-margin stretch-card">
				<div class="card">
					<div class="card-body">
						<form class="forms-sample" method="POST" action="{{ route('admin.purchase.store') }}">
							@csrf
              <div class="form-group">
								<label for="supplierSelect">Supplier Name <span class="text-danger"> *</span></label>
								<select name="supplier_id" id="supplierSelect" class="form-control">
                  <option value="">Select the supplier</option>
                  @foreach ($suppliers as $supplier )
                    <option value="{{$supplier->id}}">{{ $supplier->supplier_name }}</option>
                  @endforeach
                </select>
								@error('supplier_id')
									<p class="text-danger">{{ $message }}</p>
								@enderror()
							</div>
              <div class="form-group">
								<label for="invoiceSelect">Invoice Name <span class="text-danger"> *</span></label>
								<select name="invoice_id" id="invoiceSelect" class="form-control">
                  <option value="">Select the id</option>
                  @foreach ($invoices as $invoice )
                    <option value="{{$invoice->id}}"   >{{ $invoice->id }}</option>
                  @endforeach
                </select>
								@error('invoice_id')
									<p class="text-danger">{{ $message }}</p>
								@enderror()
							</div>

							<div class="form-group">
								<label for="voucher_number">Voucher number <span class="text-danger"> *</span></label>
								<input type="text" class="form-control" id="voucher_number" placeholder="Voucher number"
									name='voucher_number' value="{{ old('voucher_number') }}">
								@error('voucher_number')
									<p class="text-danger">{{ $message }}</p>
								@enderror()
							</div>
							<div class="form-group">
								<label for="purchase_date">Purchase Date <span class="text-danger"> *</span></label>
								<input type="date" class="form-control" id="purchase_date" placeholder="invlice date"
									name='purchase_date' value="{{ old('purchase_date') }}">
								@error('purchase_date')
									<p class="text-danger">{{ $message }}</p>
								@enderror()
							</div>
							<div class="form-group">
								<label for="total_amount">Total Amount <span class="text-danger"> *</span></label>
								<input type="text" class="form-control" id="total_amount" placeholder="Total Amount"
									name='total_amount' value="{{ old('total_amount') }}">
								@error('total_amount')
									<p class="text-danger">{{ $message }}</p>
								@enderror()
							</div>
              <div class="form-group">
								<label for="payment_status">Payment status <span class="text-danger"> *</span></label>
                    <select name="payment_status" id="" class="form-control">
                      <option value="1">Pandding</option>
                      <option value="2">Accept</option>
                      <option value="3">Concel</option>
                    </select>
								@error('payment_status')
									<p class="text-danger">{{ $message }}</p>
								@enderror()
							</div>

							<button type="submit" class="btn btn-primary mr-2">Add</button>
							<a class="btn btn-danger" href="{{ route('admin.invoices') }}">Cancel</a>
						</form>
					</div>
				</div>
			</div>
		</div>
	</div>
@endsection


@push('scripts')

<script>
$(document).ready(function() {
    $('#supplierSelect').select2({
        placeholder: "Search supplier...",
        allowClear: true
    });
     $('#invoiceSelect').select2({
        placeholder: "Search invoice...",
        allowClear: true
    });
});
</script>


@endpush