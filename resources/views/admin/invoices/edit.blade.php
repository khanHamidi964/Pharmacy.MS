@extends('admin.layouts.app')

@section('content')
	<div class="content-wrapper">
		<div class="page-header">
			<h3 class="page-title"> Edit Invoice </h3>
			<nav aria-label="breadcrumb">
				<ol class="breadcrumb">
					<li class="breadcrumb-item"><a href="{{ route('admin.invoices') }}">Invoices</a></li>
					<li class="breadcrumb-item active" aria-current="page">edit invoice</li>
				</ol>
			</nav>
		</div>
		<div class="row">
			<div class="col-md-12 grid-margin stretch-card">
				<div class="card">
					<div class="card-body">
						<form class="forms-sample" method="POST" action="{{ route('admin.invoice.update') }}">
							@csrf
              <input type="hidden" value="{{ $invoice->id }}" name="invoice_id">
              <div class="form-group">
								<label for="customer_id">Customer Name <span class="text-danger"> *</span></label>
								<select name="customer_id" id="customerSelect" class="form-control">
                  <option value="">Select the custoemr</option>
                  @foreach ($customers as $customer )
                    <option value="{{$customer->id}}" @if ($customer->id == $invoice->customer_id) selected @endif   >{{ $customer->name }}</option>
                  @endforeach
                </select>
								@error('customer_id')
									<p class="text-danger">{{ $message }}</p>
								@enderror()
							</div>
							<div class="form-group">
								<label for="net_total">Net Total <span class="text-danger"> *</span></label>
								<input type="text" class="form-control" id="net_total" placeholder="Net Total"
									name='net_total' value=" {{ $invoice->net_total }} ">
								@error('net_total')
									<p class="text-danger">{{ $message }}</p>
								@enderror()
							</div>
							<div class="form-group">
								<label for="invoice_date">Invoice Date <span class="text-danger"> *</span></label>
								<input type="date" class="form-control" id="invoice_date" placeholder="invlice date"
									name='invoice_date' value="{{ $invoice->invoice_date }}">
								@error('invoice_date')
									<p class="text-danger">{{ $message }}</p>
								@enderror()
							</div>
							<div class="form-group">
								<label for="total_amount">Total Amount <span class="text-danger"> *</span></label>
								<input type="text" class="form-control" id="total_amount" placeholder="Total Amount"
									name='total_amount' value="{{ $invoice->total_amount }}">
								@error('total_amount')
									<p class="text-danger">{{ $message }}</p>
								@enderror()
							</div>
              <div class="form-group">
								<label for="total_discount">Total discount <span class="text-danger"> *</span></label>
								<input type="text" class="form-control" id="total_discount" placeholder="Total Discount"
									name='total_discount' value="{{ $invoice->total_discount }}">
								@error('total_discount')
									<p class="text-danger">{{ $message }}</p>
								@enderror()
							</div>

							<button type="submit" class="btn btn-primary mr-2">Update</button>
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
    $('#customerSelect').select2({
        placeholder: "Search customer...",
        allowClear: true
    });
});
</script>


@endpush