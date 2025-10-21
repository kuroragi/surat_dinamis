<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class userController extends Controller
{
    public function index()
    {
        $data['title'] = 'Pengguna';
        $data['active'] = 'user';
        return view('admin.inside.users.index', $data);
    }

    public function change_password(){
        $data['title'] = 'Pengguna';
        $data['active'] = 'user';
        return view('admin.inside.users.password', $data);
    }
}
