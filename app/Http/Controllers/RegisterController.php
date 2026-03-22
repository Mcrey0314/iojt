<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RegisterController
{
    public function showRegistrationForm(){
        return view("auth.register");
    }
}
