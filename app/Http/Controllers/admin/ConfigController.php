<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ConfigController extends Controller
{
    public function index(){
        $data['title'] = 'Pengaturan Website';
        $data['active'] = 'config';

        return view('admin.inside.config.index', $data);
    }
    
    public function static(){
        $data['title'] = 'Data Statis Website';
        $data['active'] = 'perkenalan';

        return view('admin.inside.config.static', $data);
    }
}
