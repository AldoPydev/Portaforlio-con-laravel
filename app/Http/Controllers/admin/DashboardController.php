<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    //     //========= Autenticación
    //     public function __construct()
    // {
    //     $this->middleware('auth');
    // }
    

    //========= Vista Dashboard
    public function index(Request $request)
    {
        

        return view("admin.dashboard",);
    }
}
