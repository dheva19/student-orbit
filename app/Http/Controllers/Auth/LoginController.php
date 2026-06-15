<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginPostRequest;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function index(){
        return view('pages.auth.login.index');
    }

    public function post(LoginPostRequest $request){
        $request->validated();

        if(Auth::attempt($request->only('email', 'password'), $request->has('remember'))){
            $request->session()->regenerate();

            $request->session()->flash('success', 'Login was successful!');
            return redirect()->route('dashboard.index');
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.'
        ])->onlyInput('email');
    }
}
