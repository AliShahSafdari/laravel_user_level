<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class UserController extends Controller
{
    //

    public function dashboard()
    {
        return view('user.dashboard'); // مطمئن شو که این ویو وجود داره
    }
}
