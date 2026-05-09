<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Invoice;
use Illuminate\Http\Request;

use function Ramsey\Uuid\v1;

class InvoiceController extends Controller
{
    //

    public function invoices(){
        $app_title = "Invoices";
        $invoices = Invoice::get();
        return view("admin.invoices.list" , compact('invoices','app_title'));
    }

    public function invoice_add(){
        $customers = Customer::select('id' ,'name')->get();
        $app_title = "Add Invoice";
        return view('admin.invoices.add' , compact('customers','app_title'));
    }

    function invoice_store(Request $request){
        $request->validate([
            'customer_id' => 'required',
            'net_total' => 'required',
            'invoice_date' => 'required|date',
            'total_amount'=> 'required',
            'total_discount'=> 'required',
           
        ]);

       $invice = new Invoice();
       $invice->customer_id = $request->customer_id;
       $invice->net_total = $request->net_total;
       $invice->invoice_date = $request->invoice_date;  
       $invice->total_amount = $request->total_amount;
       $invice->total_discount = $request->total_discount;
         $invice->save();

        return redirect()->route('admin.invoices')->with('success', 'Invoice created successfully.');
    }

    function invoice_edit($id){
        $invoice = Invoice::findOrFail($id);
        $customers = Customer::select('id' ,'name')->get();
        $app_title = 'Edit Invoice';
        return view('admin.invoices.edit' , compact('invoice' , 'customers','app_title'));
    }

    function invoice_update(Request $request){
        $request->validate([
            'customer_id' => 'required',
            'net_total' => 'required',
            'invoice_date' => 'required|date',
            'total_amount'=> 'required',
            'total_discount'=> 'required',
           
        ]);

       $invice = Invoice::findOrFail($request->invoice_id);
       $invice->customer_id = $request->customer_id;
       $invice->net_total = $request->net_total;
       $invice->invoice_date = $request->invoice_date;  
       $invice->total_amount = $request->total_amount;
       $invice->total_discount = $request->total_discount;
         $invice->save();

        return redirect()->route('admin.invoices')->with('success', 'Invoice updated successfully.');
    }

    function invoice_delete(Request $request){
        $invoice = Invoice::findOrFail($request->invoice_id);
        $invoice->delete();
        return redirect()->route('admin.invoices')->with('success', 'Invoice deleted successfully.');
    }
    
}

