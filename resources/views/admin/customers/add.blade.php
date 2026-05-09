@extends('admin.layouts.app')

@section('content')
<div class="content-wrapper">
            <div class="page-header">
              <h3 class="page-title"> Add New Customer </h3>
              <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                  <li class="breadcrumb-item"><a href="{{route('admin.customers')}}">Customers</a></li>
                  <li class="breadcrumb-item active" aria-current="page">add customer</li>
                </ol>
              </nav>
            </div>
            <div class="row">
              <div class="col-md-12 grid-margin stretch-card">
                <div class="card">
                  <div class="card-body">
                      <form class="forms-sample" method="POST" action="{{route('admin.customer.store')}}">
                        @csrf
                      <div class="form-group">
                        <label for="exampleInputUsername1">name <span class="text-danger"> *</span></label>
                        <input type="text" class="form-control" id="exampleInputUsername1" placeholder="name" name="name" value="{{old('name')}}">
                        @error('name')
                        <p class="text-danger">{{ $message }}</p>
                        @enderror()
                      </div>

                      <div class="form-group">
                        <label for="exampleInputEmail1">Contact Number <span class="text-danger"> *</span></label>
                        <input type="number" class="form-control" id="exampleInputEmail1" placeholder="Contact number" name="contact_number" value="{{old('contact_number')}}">
                        @error('contact_number')
                          <p class="text-danger">{{ $message }}</p>
                          @enderror()
                      </div>
                      <div class="form-group">
                        <label for="exampleInputAddress">Address</label>
                        <input type="text" class="form-control" id="exampleInputAddress" placeholder="Address" name='address' value="{{old('address')}}">
                      </div>

                      <div class="form-group">
                        <label for="exampleInputConfirmDname">Doctor Name <span class="text-danger"> *</span></label>
                        <input type="text" class="form-control" id="exampleInputConfirmDname" placeholder="Doctor Name" name="doctor_name" value="{{old('doctor_name')}}" >
                        @error('doctor_name')
                       <p class="text-danger">{{ $message }}</p>
                       @enderror()
                      </div>
                       <div class="form-group">
                        <label for="exampleInputConfirmDAddress">Doctor Address </label>
                        <input type="text" class="form-control" id="exampleInputConfirmDAddress" placeholder="Doctor Address" name="doctor_address" value="{{old('doctor_address')}}">
                      </div>



                      <button type="submit" class="btn btn-primary mr-2">Add</button>
                      <a class="btn btn-danger" href="{{route('admin.customers')}}">Cancel</a>
                    </form>
                  </div>
                </div>
              </div>


            </div>
          </div>
@endsection
