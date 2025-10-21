<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class StructureController extends Controller
{
    public function index()
    {
        $data['title'] = 'Struktur Pemerintahan';
        $data['active'] = 'struktur';
        return view('admin.inside.structure.index', $data);
    }
}
