<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class ProfileController extends Controller
{
    function showProfile($id){
        $profileUser = User::findOrFail($id);
        return view('profile', compact('profileUser'));
    }
}
