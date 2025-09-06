<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    function getProfil($id)
    {
        User::find($id)->profil;
        return response()->json(User::find($id)->profil, 200);
    }
}
