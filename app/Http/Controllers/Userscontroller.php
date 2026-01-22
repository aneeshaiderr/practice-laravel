<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class Usercontroller extends Controller
{
    public function showUsers(){
        $users = DB::table('students')->get();
       return view('allusers',['data'=>$users]);
    }
}
