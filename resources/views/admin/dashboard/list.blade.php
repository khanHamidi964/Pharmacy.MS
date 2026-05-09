@extends('admin.layouts.app')

@section('content')

<div class="content-wrapper">
   
    <div class="row">
        <div class="col-xl-4 col-sm-6 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-9">
                            <div class="d-flex align-items-center align-self-start">
                                <h3 class="mb-0">Customers</h3>
                                
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="icon icon-box-success ">
                                <span class=""> <i class="mdi mdi-account-multiple"></i> </span>
                            </div>
                        </div>
                    </div>
                    <h6 class="text-start ">{{ $customers }}</h6>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-sm-6 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-9">
                            <div class="d-flex align-items-center align-self-start">
                                <h3 class="mb-0">Medicines</h3>
                                
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="icon icon-box-warning ">
                                <span class=""> <i class="mdi mdi-medium"></i> </span>
                            </div>
                        </div>
                    </div>
                    <h6 class="text-start ">{{ $medicines }}</h6>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-sm-6 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-9">
                            <div class="d-flex align-items-center align-self-start">
                                <h3 class="mb-0">Medicines Stock</h3>
                                
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="icon icon-box-danger ">
                                <span class=""> <i class="mdi mdi-shopping"></i> </span>
                            </div>
                        </div>
                    </div>
                    <h6 class="text-start ">{{ $medicines_stock }}</h6>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-sm-6 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-9">
                            <div class="d-flex align-items-center align-self-start">
                                <h3 class="mb-0">Suppliers </h3>
                                
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="icon icon-box-primary ">
                                <span class=""> <i class="mdi mdi-account-multiple"></i> </span>
                            </div>
                        </div>
                    </div>
                    <h6 class="text-start ">{{ $suppliers }}</h6>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-sm-6 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-9">
                            <div class="d-flex align-items-center align-self-start">
                                <h3 class="mb-0">Invoices</h3>
                                
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="icon icon-box-info ">
                                <span class=""> <i class="mdi mdi-book-plus"></i> </span>
                            </div>
                        </div>
                    </div>
                    <h6 class="text-start ">{{ $invoices }}</h6>
                </div>
            </div>
        </div>
        <div class="col-xl-4 col-sm-6 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-9">
                            <div class="d-flex align-items-center align-self-start">
                                <h3 class="mb-0">Purchases</h3>
                                
                            </div>
                        </div>
                        <div class="col-3">
                            <div class="icon icon-box-success ">
                                <span class=""> <i class="mdi mdi-currency-eur"></i> </span>
                            </div>
                        </div>
                    </div>
                    <h6 class="text-start ">{{ $purchases }}</h6>
                </div>
            </div>
        </div>
       



       
    </div>
   
</div>

<!-- content-wrapper ends -->
<!-- partial:partials/_footer.html -->

@endsection
