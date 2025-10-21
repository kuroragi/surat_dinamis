<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class SejarahController extends Controller
{
    public function index(){
        $data['title'] = 'Sejarah Wilayah';
        $data['active'] = 'sejarah';

        return view('admin.inside.sejarah.index', $data);
    }
}
