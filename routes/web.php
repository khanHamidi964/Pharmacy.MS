<?php

use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\CustomerController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InvoiceController;
use App\Http\Controllers\MedicineController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SupplierController;
use App\Http\Middleware\AdminMiddleware;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if(Auth::check()){
        if(Auth::user()->is_role==1){
            return redirect()->route('admin.dashboard');
        }
        else{
    return view('auth.login');
        }
    }else{
    return view('auth.login');
    }
})->name('user.login');

Route::get('/forgot' , [PasswordController::class, 'forgot'])->name('forgot.password');
Route::post('/forgot', [PasswordController::class, 'forgot_reset'])->name('forgot.password.reset');

Route::prefix('admin')->middleware(['auth', AdminMiddleware::class])->group(function(){

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    
    Route::get('/customers', [CustomerController::class, 'customers'])->name('admin.customers');
    Route::get('/customer/add', [CustomerController::class, 'customer_add'])->name('admin.customer.add');
    Route::post('/customer/store', [CustomerController::class, 'customer_store'])->name('admin.customer.store');
    Route::get('/customer/edit/{id}', [CustomerController::class, 'customer_edit'])->name('admin.customer.edit');
    Route::post('/customer/update', [CustomerController::class, 'customer_update'])->name('admin.customer.update');
    Route::delete('/customer/delete', [CustomerController::class, 'customer_delete'])->name('admin.customer.delete');


    // start medicine
    Route::get('/medicines', [MedicineController::class, 'medicines'])->name('admin.medicines');
    Route::get('/medicine/add', [MedicineController::class, 'medicine_add'])->name('admin.medicine.add');
    Route::post('/medicine/store', [MedicineController::class, 'medicine_store'])->name('admin.medicine.store');
    Route::get('/medicine/edit/{id}', [MedicineController::class, 'medicine_edit'])->name('admin.medicine.edit');
    Route::post('/medicine/update', [MedicineController::class, 'medicine_update'])->name('admin.medicine.update');
    Route::delete('/medicine/delete', [MedicineController::class, 'medicine_delete'])->name('admin.medicine.delete');

    // start medicine stock

    Route::get('/stocks', [MedicineController::class, 'medicines_stock'])->name('admin.medicines.stock.list');
    Route::get('/medicine_stock/add', [MedicineController::class, 'medicine_stock_add'])->name('admin.medicine.stock.add');
    Route::post('/medicine_stock/store', [MedicineController::class, 'medicine_stock_store'])->name('admin.medicine.stock.store');
    Route::get('/medicine_stock/edit/{id}', [MedicineController::class, 'medicine_stock_edit'])->name('admin.medicine.stock.edit');
    Route::post('/medicine_stock/update', [MedicineController::class, 'medicine_stock_update'])->name('admin.medicine.stock.update');
    Route::delete('/medicine_stock/delete', [MedicineController::class, 'medicine_stock_delete'])->name('admin.medicine.stock.delete');

    // supplier start 
    Route::get('/suppliers', [SupplierController::class, 'suppliers'])->name('admin.suppliers');
    Route::get('/supplier/add', [SupplierController::class, 'supplier_add'])->name('admin.supplier.add');
    Route::post('/supplier/store', [SupplierController::class, 'supplier_store'])->name('admin.supplier.store');
    Route::get('/supplier/edit/{id}', [SupplierController::class, 'supplier_edit'])->name('admin.supplier.edit');
    Route::post('/supplier/update', [SupplierController::class, 'supplier_update'])->name('admin.supplier.update');
    Route::delete('/supplier/delete', [SupplierController::class, 'supplier_delete'])->name('admin.supplier.delete');

    // invoices start 
    Route::get('/invoices', [InvoiceController::class, 'invoices'])->name('admin.invoices');
    Route::get('/invoice/add', [InvoiceController::class, 'invoice_add'])->name('admin.invoice.add');
    Route::post('/invoice/store', [InvoiceController::class, 'invoice_store'])->name('admin.invoice.store');
    Route::get('/invoice/edit/{id}', [InvoiceController::class, 'invoice_edit'])->name('admin.invoice.edit');
    Route::post('/invoice/update', [InvoiceController::class, 'invoice_update'])->name('admin.invoice.update');
    Route::delete('/invoice/delete', [InvoiceController::class, 'invoice_delete'])->name('admin.invoice.delete');

        // purchases start 
    Route::get('/purchases', [PurchaseController::class, 'purchases'])->name('admin.purchases');
    Route::get('/purchase/add', [PurchaseController::class, 'purchase_add'])->name('admin.purchase.add');
    Route::post('/purchase/store', [PurchaseController::class, 'purchase_store'])->name('admin.purchase.store');
    Route::get('/purchase/edit/{id}', [PurchaseController::class, 'purchase_edit'])->name('admin.purchase.edit');
    Route::post('/purchase/update', [PurchaseController::class, 'purchase_update'])->name('admin.purchase.update');
    Route::delete('/purchase/delete', [PurchaseController::class, 'purchase_delete'])->name('admin.purchase.delete');

    // my acount
    Route::get('/account', [DashboardController::class, 'myAccount'])->name('admin.myaccount');
    Route::post('/account_change', [DashboardController::class, 'myAccount_change'])->name('admin.change.account');
    Route::post('/change_password', [DashboardController::class, 'Change_password'])->name('admin.user.change.password');
   
    // my logo name name

    Route::get('/website', [DashboardController::class, 'website_logo'])->name('admin.logo.name');
    Route::post('/change_logo', [DashboardController::class, 'change_logo'])->name('admin.change.logo');
   
});






Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';