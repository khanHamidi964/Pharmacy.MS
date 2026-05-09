<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Mail\ForgotPasswordMail;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Validation\Rules\Password;
use Pest\Support\Str;

class PasswordController extends Controller
{
    /**
     * Update the user's password.

    */

    public function forgot(){
        return view('auth.forgot');
    }

    public function forgot_reset(Request $request){
        // dd($request->all());

        $email = User::where('email'  , '=' , $request->email)->count();
        if($email >0){

            $user = User::where('email', '=', $request->email)->first();
            $user->remember_token = Str::random(50);
            $user->save();

            Mail::to($user->email)->send( new ForgotPasswordMail($user));
            
            return redirect()->back()->with('error', 'the remember token is reset');
        }
        else{
            return redirect()->back()->with('error' , 'this email is not exists in the system');
        }
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return back()->with('status', 'password-updated');
    }
}
