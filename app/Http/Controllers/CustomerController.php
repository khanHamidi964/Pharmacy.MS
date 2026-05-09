<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
// use Pest\ArchPresets\Custom;
use Symfony\Component\Finder\Finder;

class CustomerController extends Controller
{

    function customers(){
        $customers = Customer::orderBy("created_at" , 'DESC')->get();

        $app_title = "Customers";

        return view('admin.customers.list' , compact('customers','app_title'));
    }

    function customer_add(){
        $app_title = "Add Customer";
        return view('admin.customers.add' , compact('app_title'));
    }

    function customer_store(Request $request){

        $request->validate([
            'name'=>'required|string',
            'contact_number'=>'required|string',
            'doctor_name'=>'required|string',
        ]);

        $customer =new Customer();
        $customer->name = $request->name;
        $customer->contact_number = $request->contact_number;
        $customer->address = $request->address;
        $customer->doctor_name = $request->doctor_name;
        $customer->doctor_address = $request->doctor_address;

        $customer->save();

        return redirect()->route('admin.customers')->with('success' ,'Customer has been added Successfully! ');

    }
    function customer_edit($id){
        $customer = Customer::find($id);
        $app_title = "Edit Customer";
        return view('admin.customers.edit' ,compact('customer','app_title'));
    }

    function customer_update(Request $request){
        $request->validate([
            'name' => 'required|string',
            'contact_number' => 'required|string',
            'doctor_name' => 'required|string',
        ]);

        $customer = Customer::find($request->customer_id);
        $customer->name = $request->name;
        $customer->contact_number = $request->contact_number;
        $customer->address = $request->address;
        $customer->doctor_name = $request->doctor_name;
        $customer->doctor_address = $request->doctor_address;

        $customer->save();

        return redirect()->route('admin.customers')->with('success', 'Customer has been Updated Successfully! ');
    }

    function customer_delete(Request $request){

        $customer = Customer::find($request->customer_id);
        $customer->delete();
        return redirect()->route('admin.customers')->with('success', 'Customer has been deleted Successfully! ');
    }
}
