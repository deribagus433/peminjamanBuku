<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function index() {
        return view('auth.auth');
    }

    public function login(Request $request)
    {
        $validate = $request->validate([
        'username_login' => 'required',
        'password_login' => 'required'
    ]);
        

        try{

        $credential = [
            'username' => $validate['username_login'],
            'password' => $validate['password_login']
        ];

        if (!Auth::attempt($credential)) {
            return redirect()->back()->with('error', 'Username atau Password salah');
        }

        $request->session()->regenerate();

        return redirect()->route('dashboard');

        } catch(Exception $e) {
            return redirect()->back()->with('succes', 'gagal melakukan logout');
        }



    }

    public function logout(Request $request) {
        
        try{
            Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
            
            return redirect()->route('login');

        } catch(Exception $e) {
            return redirect()->back()->with('error', 'gagal melakukan logout');
        }
        
    }

    public function register(Request $request) {
        $request->session()->flash('halaman_register',true);
            $validate = $request->validate([
        'nama' => 'required|min:3',
        'username' => 'required|min:3',
        'password' => 'required|min:5|confirmed'
    ]);

        try{

        $validate['password'] = Hash::make($validate['password']);
        $validate ['role_id'] = 2;

        User::create($validate);

        Auth::attempt($request->only('username','password'));

        return redirect()->route('dashboard');

        } catch(Exception $e) {
            return redirect()->back()->with('error', 'gagal melakukan register')->with('halaman_register',true);
        }
        
        }

}
