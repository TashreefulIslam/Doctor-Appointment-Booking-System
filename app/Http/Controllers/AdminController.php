<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function viewAdmin(){
        return view('pages.admin-panel.index');
    }
    
    public function viewUserList(){
        $userList = User::get();
        // dd($userList);
        return view('pages.admin-panel.user.list', ['data'=> $userList]);
    }

}
