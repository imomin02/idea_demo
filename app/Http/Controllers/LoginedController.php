<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginedController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);
        if (!Auth::attempt($credentials)) {
            return back()
                ->withErrors(['password' => 'Your provided credentials could not be verified.'])
                ->withInput();
        } else {
            $request->session()->regenerate();
            return redirect()->intended('/')->with('success', 'You are now logged in.');
        }
    }

    public function destroy()
    {
        Auth::logout();
        return redirect('/login');
    }
}
