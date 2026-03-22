<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LoginController
{
    public function showLoginForm() {
        return view("auth.login");
    }
}
