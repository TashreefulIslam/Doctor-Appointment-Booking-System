<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function viewSignup(){
        return view('pages.signup');
    }

    public function signup(Request $request){
        // dd($request->all());

        $validated = $request->validate([
            'phone' => 'required|unique:users|max:11',
            'password' => 'required|min:6',
        ]);


        $data['name'] = $request->name;
        $data['email'] = $request->email;
        $data['phone'] = $request->phone;
        $data['address'] = $request->address;
        $data['password'] = $request->password;

        User::create($data);

        return redirect()->route("login");
    }

    public function login(Request $req){
        if(Auth::attempt(["email"=>$req->email,"password"=>$req->password])){
            if(Auth::user()->role == "admin"){

                return redirect()->route('admin-panel');
            }else{
                return redirect()->route('home');
            }
        }else{
            dd("Authentication failed");
        }
    }

    public function logout(){
        Auth::logout();

        return redirect()->route('login');
    }
}
