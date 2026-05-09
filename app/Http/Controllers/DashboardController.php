<?php

namespace App\Http\Controllers;

use App\Models\Invoice;
use App\Models\LogoName;
use App\Models\Medicine;
use App\Models\MedicinesStock;
use App\Models\Purchase;
use App\Models\Supplier;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;

use function Pest\Laravel\session;

class DashboardController extends Controller
{

    //

    function index()
    {
        $customers = User::count();
        $medicines = Medicine::count();
        $medicines_stock = MedicinesStock::count();
        $suppliers = Supplier::count();
        $invoices = Invoice::count();
        $purchases = Purchase::count();
        $app_title ="dashboard";
        return view('admin.dashboard.list', compact('customers', 'medicines', 'medicines_stock', 'suppliers', 'invoices', 'purchases','app_title'));
    }

    function myAccount()
    {
        $app_title = "My Account";
        return view('admin.profile.account', compact('app_title'));;
    }

    function myAccount_change(Request $request)
    {

        $request->validate([
            'name' => 'required',
            'email' => 'required',
        ]);

        $image = $request->file('profile');
        if (empty($image)) {
            $user_profile = User::find(Auth::user()->id);
            $name = $user_profile->profile;
        } else {
            $user = User::find(Auth::user()->id);
            File::delete(public_path('storage/profile/' . $user->profile));

            $image = $request->file('profile');
            $extension = $image->extension();
            $name = time() . '.' . $extension;
            $image->storeAs('profile', $name, 'public');
        }


        $user = User::find(Auth::user()->id);

        $user->name = $request->name;
        $user->email = $request->email;
        $user->profile = $name;
        $user->save();
        return redirect()->route('admin.myaccount')->with('success', 'Name and Email Or Profile has been changed successfully!');
    }

    function Change_password(Request $request)
    {
        $request->validate([
            'current_password' => 'required',
            'password' => 'required',
        ]);
        $user = User::find(Auth::user()->id);
        if (password_verify($request->current_password, $user->password)) {
            if ($request->password == $request->password_confirmation) {
                $user->password = bcrypt($request->password);
                $user->save();
                return redirect()->route('admin.myaccount')->with('message', 'Password has been changed successfully! ');
            } else {
                return redirect()->route('admin.myaccount')->with('message', 'confirm password is Incorrect');
            }
        } else {
            return redirect()->route('admin.myaccount')->with('message', 'current password is Incorrect');
        }
    }

    function website_logo()
    {
        $info = LogoName::get()->first();
        $app_title = "Logo and Name";
        return view('admin.website.logo_name', compact('info', 'app_title'));
    }

    function change_logo(Request $request)
    {
        $request->validate([
            'name' => 'required',

        ]);

        $image = $request->file('logo');
        if (empty($image)) {
            $logo = LogoName::get()->first();
            $path = $logo->logo;
        } else {
            $logo = LogoName::get()->first();
            File::delete(public_path('storage/logo/' . $logo->logo));
            $image = $request->file('logo');
            $extension = $image->extension();
            $path = time() . '.' . $extension;
            $image->storeAs('logo', $path, 'public');
        }


        $logo = LogoName::get()->first();
        $logo->name = $request->name;
        $logo->logo = $path;
        $logo->save();

        
        return redirect()->route('admin.logo.name')->with('success', 'Name and Logo has been changed successfully!');
    }
}
