<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use App\Models\MedicinesStock;
use Illuminate\Http\Request;
// use SebastianBergmann\CodeCoverage\Test\TestSize\Medium;

class MedicineController extends Controller
{
	//
	function medicines()
	{
		$medicines = Medicine::orderBy('created_at', 'desc')->get();
		$app_title = "Medicines";
		return view('admin.medicines.list', compact('medicines','app_title'));
	}
	function medicine_add()
	{
		$app_title = "Add Medicine";
		return view('admin.medicines.add', compact('app_title'));
	}

	function medicine_store(Request $request)
	{
		$request->validate([
			'name' => 'required|string',
			'packing' => 'required|string',
			'generic_name' => 'required|string',
			'supplier_name' => 'required|string',
		]);

		$medicine = new Medicine();
		$medicine->name = $request->name;
		$medicine->packing = $request->packing;
		$medicine->generic_name = $request->generic_name;
		$medicine->supplier_name = $request->supplier_name;

		$medicine->save();
		return redirect()->route('admin.medicines')->with('success', 'Medicine has been added Successfully! ');
	}

	function medicine_edit($id)
	{
		$medicine = Medicine::find($id);
		$app_title = 'Edit Medicine';
		return view('admin.medicines.edit', compact('medicine'));
	}

	function medicine_update(Request $request)
	{
		$request->validate([
			'name' => 'required|string',
			'packing' => 'required|string',
			'generic_name' => 'required|string',
			'supplier_name' => 'required|string',
		]);

		$medicine = Medicine::find($request->medicine_id);
		$medicine->name = $request->name;
		$medicine->packing = $request->packing;
		$medicine->generic_name = $request->generic_name;
		$medicine->supplier_name = $request->supplier_name;

		$medicine->save();
		return redirect()->route('admin.medicines')->with('success', 'Medicine has been Updated Successfully! ');
	}

	function medicine_delete(Request $request)
	{

		$medicine = Medicine::find($request->medicine_id);
		$medicine->delete();
		return redirect()->route('admin.medicines')->with('success', 'Medicine has been Deleted Successfully! ');
	}

	function medicines_stock()
	{

		$medicines_stock = MedicinesStock::get();
		$app_title = "Medicine Stock";
		return view('admin.medicine_stock.list', compact('medicines_stock', 'app_title'));
	}

	function medicine_stock_add()
	{
		$medicines = Medicine::get();
		$app_title = "Add Medicine Stock";
		return view('admin.medicine_stock.add', compact('medicines', 'app_title'));
	}

	function medicine_stock_store(Request $request)
	{
		$request->validate([
			'medicine_id' => 'required',
			'batch_id' => 'required',
			'expiry_date' => 'required',
			'quantity' => 'required',
			'mrp' => 'required',
			'rate' => 'required',
		]);

		$medicine_stock = new MedicinesStock();
		$medicine_stock->medicine_id = $request->medicine_id;
		$medicine_stock->batch_id = $request->batch_id;
		$medicine_stock->expiry_date = $request->expiry_date;
		$medicine_stock->quantity = $request->quantity;
		$medicine_stock->mrp = $request->mrp;
		$medicine_stock->rate = $request->rate;

		$medicine_stock->save();
		return redirect()->route('admin.medicines.stock.list')->with('success', 'Medicine Stock has been added Successfully! ');
	}


	function medicine_stock_edit($id)
	{
		$medicines = Medicine::get();
		$medicine_stock = MedicinesStock::find($id);
		$app_title = "Edit Medicine Stock";

		return view('admin.medicine_stock.edit', compact('medicines', 'medicine_stock', 'app_title'));
	}

	function medicine_stock_update(Request $request)
	{
		$request->validate([
			'medicine_id' => 'required',
			'batch_id' => 'required',
			'expiry_date' => 'required',
			'quantity' => 'required',
			'mrp' => 'required',
			'rate' => 'required',
		]);

		$medicine_stock = MedicinesStock::find($request->medicine_stock_id);
		$medicine_stock->medicine_id = $request->medicine_id;
		$medicine_stock->batch_id = $request->batch_id;
		$medicine_stock->expiry_date = $request->expiry_date;
		$medicine_stock->quantity = $request->quantity;
		$medicine_stock->mrp = $request->mrp;
		$medicine_stock->rate = $request->rate;

		$medicine_stock->save();
		return redirect()->route('admin.medicines.stock.list')->with('success', 'Medicine Stock has been updated Successfully! ');
	}

	function medicine_stock_delete(Request $request){

	$stock = MedicinesStock::find($request->stock_id);
	$stock->delete();
		return redirect()->route('admin.medicines.stock.list')->with('success', 'Medicine Stock has been deleted Successfully! ');

	}
}
