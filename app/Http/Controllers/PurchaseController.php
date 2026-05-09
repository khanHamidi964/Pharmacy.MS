<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\Purchase;
use App\Models\Supplier;
use Illuminate\Http\Request;

class PurchaseController extends Controller
{
    //
    public function purchases(){
        $app_title = "Purchases";
        $purchases = Purchase::orderBy('created_at' , 'desc')->get();
        return view('admin.purchases.list' , compact('purchases','app_title'));
    }

    public function purchase_add(){
        $suppliers = Supplier::get();
        $invoices = Invoice::get();
        $app_title = "Add Purchase";
        return view('admin.purchases.add', compact('suppliers', 'invoices', 'app_title'));
    }

    function purchase_store(Request $request){
        $request->validate([
            'supplier_id' => 'required',
            'invoice_id' => 'required',
            'voucher_number'=> 'required',
            'purchase_date'=> 'required',
            'total_amount'=> 'required',
            'payment_status'=> 'required',
        ]);
        $purchase = new Purchase();
        $purchase->supplier_id = $request->supplier_id;
        $purchase->invoice_id = $request->invoice_id;
        $purchase->voucher_number = $request->voucher_number;
        $purchase->purchase_date = $request->purchase_date;
        $purchase->total_amount = $request->total_amount;
        $purchase->payment_status = $request->payment_status;
        $purchase->save();
        return redirect()->route('admin.purchases')->with('success', 'Purchase added successfully');
    }

    function purchase_edit($id){
        $purchase = Purchase::findOrFail($id);
        $suppliers = Supplier::get();
        $invoices = Invoice::get();
            $app_title = 'Edit Purchase';
        return view('admin.purchases.edit', compact('purchase','suppliers','invoices','app_title'));
    }
  
    function purchase_update(Request $request){
       
     $request->validate([
            'supplier_id' => 'required',
            'invoice_id' => 'required',
            'voucher_number'=> 'required',
            'purchase_date'=> 'required',
            'total_amount'=> 'required',
            'payment_status'=> 'required',
        ]);
        $purchase = Purchase::findOrFail($request->purchase_id);
        $purchase->supplier_id = $request->supplier_id;
        $purchase->invoice_id = $request->invoice_id;
        $purchase->voucher_number = $request->voucher_number;
        $purchase->purchase_date = $request->purchase_date;
        $purchase->total_amount = $request->total_amount;
        $purchase->payment_status = $request->payment_status;
        $purchase->save();
        return redirect()->route('admin.purchases')->with('success', 'Purchase updated successfully');
    }
    
    function purchase_delete(Request $request){
        $purchase = Purchase::findOrFail($request->purchase_id);
        $purchase->delete();
        return redirect()->route('admin.purchases')->with('success','purchase has been deleted Successfully!');
    }
}
