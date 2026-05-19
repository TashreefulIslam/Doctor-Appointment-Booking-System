<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Doctor;

class HomeController extends Controller
{
    public function index(){
        $doctors = Doctor::where('isActive', 1)->get();
        
        return view('pages.home', ['doctors' => $doctors]);
        
    }
}
