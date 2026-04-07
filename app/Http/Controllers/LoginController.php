<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;

use Illuminate\Support\Facades\Auth;     

class LoginController extends Controller
{
    public function register(Request $request)
    {
        $data = $request->all();

        $user = User::create([
            'nombre' => $data['nombre'],
            'email' => $data['email'],
            'telefono' => $data['telefono'],
            'password' => bcrypt($data['password']),
        ]);

        return redirect()
                ->route('login')
                ->with('success', 'Registration successful. Please log in.');
    }


    public function check(Request $request){

        $data = $request->only('email', 'password');

        if( Auth::attempt($data) )
            return redirect()->route('home');
        else
            return redirect()->route('login')->with('message', 'Credenciales incorrectas');
    }


    
}
