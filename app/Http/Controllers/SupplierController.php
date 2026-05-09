<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    //
    public function suppliers ()
    {
        $suppliers = Supplier::orderBy('created_at' ,'desc')->get();
        $app_title = "Suppliers";
        return view('admin.suppliers.list' ,compact('suppliers','app_title'));
    }

    function supplier_add()
    {
        $app_title = "Add Supplier";
        return view('admin.suppliers.add', compact('app_title'));
    }

    function supplier_store(Request $request){
        
        $request->validate([
            'supplier_name'=>'required',
            'supplier_email'=>'required',
            'supplier_contact'=>'required',
            
        ]);

        $supplier = new Supplier();
        $supplier->supplier_name = $request->supplier_name;
        $supplier->supplier_email = $request->supplier_email;
        $supplier->supplier_contact = $request->supplier_contact;
        $supplier->supplier_address = $request->supplier_address;
        $supplier->save();
        
        return redirect()->route('admin.suppliers')->with('success' ,'supplier has been added successfully!');
    }

    public function supplier_edit($id){
        $supplier = Supplier::find($id);
        $app_title = 'Edit Supplier';
        return view('admin.suppliers.edit' ,compact('supplier','app_title'));
    }
    
    function supplier_update(Request $request)
    {
         $request->validate([
            'supplier_name'=>'required',
            'supplier_email'=>'required',
            'supplier_contact'=>'required',
            
        ]);

        $supplier =Supplier::find($request->supplier_id);
        $supplier->supplier_name = $request->supplier_name;
        $supplier->supplier_email = $request->supplier_email;
        $supplier->supplier_contact = $request->supplier_contact;
        $supplier->supplier_address = $request->supplier_address;
        $supplier->save();
        
        return redirect()->route('admin.suppliers')->with('success' ,'supplier has been updated successfully!');


    }


    function supplier_delete(Request $request){
        $supplier = Supplier::find($request->supplier_id);
        $supplier->delete();
        return redirect()->route('admin.suppliers')->with('success' ,'supplier has been delete successfully!');

    }
}
