<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    //
    function getUser($name){
        // return "$name";
        return view('home');
    }
}
