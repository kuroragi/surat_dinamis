<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ProfilController extends Controller
{
    public function index(){
        $data['title'] = 'Profil Wilayah';
        $data['active'] = 'profil';

        return view('admin.inside.profil.index', $data);
    }
}
