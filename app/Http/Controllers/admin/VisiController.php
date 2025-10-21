<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class VisiController extends Controller
{
    public function index(){
        $data['title'] = 'Visi & Misi Wilayah Kelurahan';
        $data['active'] = 'visi';

        return view('admin.inside.visi.index', $data);
    }
}
