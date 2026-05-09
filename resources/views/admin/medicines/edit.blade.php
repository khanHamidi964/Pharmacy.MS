@extends('admin.layouts.app')

@section('content')
<div class="content-wrapper">
    <div class="page-header">
        <h3 class="page-title"> Edit Medicine </h3>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{route('admin.medicines')}}">Medicines</a></li>
                <li class="breadcrumb-item active" aria-current="page">edit medicine</li>
            </ol>
        </nav>
    </div>
    <div class="row">
        <div class="col-md-12 grid-margin stretch-card">
            <div class="card">
                <div class="card-body">
                    <form class="forms-sample" method="POST" action="{{route('admin.medicine.update')}}">
                        @csrf
                        <input type="hidden" name="medicine_id" value="{{$medicine->id}}">
                        <div class="form-group">
                            <label for="exampleInputUsername1">name <span class="text-danger"> *</span></label>
                            <input type="text" class="form-control" id="exampleInputUsername1" placeholder="name"
                                name="name" value="{{ $medicine->name }}">
                            @error('name')
                            <p class="text-danger">{{ $message }}</p>
                            @enderror()
                        </div>
                        <div class="form-group">
                            <label for="Packing">Packing <span class="text-danger"> *</span></label>
                            <input type="text" class="form-control" id="Packing" placeholder="Packing" name='packing'
                                value="{{ $medicine->packing}}">
                            @error('packing')
                            <p class="text-danger">{{ $message }}</p>
                            @enderror()
                        </div>
                        <div class="form-group">
                            <label for="GenericName">Generic Name <span class="text-danger"> *</span></label>
                            <input type="text" class="form-control" id="GenericName" placeholder="Generic Name"
                                name="generic_name" value="{{ $medicine->generic_name }}">
                            @error('generic_name')
                            <p class="text-danger">{{ $message }}</p>
                            @enderror()
                        </div>

                        <div class="form-group">
                            <label for="SupplierName">Supplier Name <span class="text-danger"> *</span> <span
                                    class="text-danger">
                                    *</span></label>
                            <input type="text" class="form-control" id="SupplierName" placeholder="Doctor Name"
                                name="supplier_name" value="{{ $medicine->supplier_name }}">
                            @error('supplier_name')
                            <p class="text-danger">{{ $message }}</p>
                            @enderror()
                        </div>

                        <button type="submit" class="btn btn-primary mr-2">Update</button>
                        <a class="btn btn-danger" href="{{route('admin.medicines')}}">Cancel</a>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
