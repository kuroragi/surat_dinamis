<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Surat;
use Illuminate\Http\Request;

class SuratController extends Controller
{
    public function index()
    {
        $data['title'] = 'Layanan Persuratan';
        $data['active'] = 'surat';
        return view('admin.inside.surat.index', $data);
    }
    public function tipe()
    {
        $data['title'] = 'Tipe Input';
        $data['active'] = 'tipe';
        return view('admin.inside.tipeInput.index', $data);
    }
    public function attribute()
    {
        $data['title'] = 'Attribute Input';
        $data['active'] = 'attribute';
        return view('admin.inside.attribut.index', $data);
    }
    
    public function form_surat($id)
    {
        $data['title'] = Surat::find($id)['name'];
        $data['active'] = 'attribute';
        $data['id_surat'] = $id;

        return view('admin.inside.attribut.detail_surat', $data);
    }
}
