<?php

namespace App\Http\Controllers\api;

use App\Http\Controllers\Controller;
use App\Models\User;  // ← Falta este use

class UserController extends Controller
{
    public function index()
    {
        return response()->json(User::all(), 200);  // ← User con mayúscula, sin $
    }
}