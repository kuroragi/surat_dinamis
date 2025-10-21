<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;


class BeritaController extends Controller
{
    //
    public function Berita(Request $request)
    {
    
        $data['title'] = 'Berita';
        $data['listBerita'] = news::orderBy('id', 'DESC')->get();
        return view('base.berita', $data);
    }

    public function detailBerita(Request $request, $id)
    {
    
        $listdetailBerita = News::find($id);
        $data['title'] = 'Detail Berita';
        $data['listdetailBerita'] = $listdetailBerita;
        $data['listBerita'] = News::take(4)->get();
        // $data['listdetailBerita'] = News::orderBy('id', 'DESC')->get();
        return view('base.detail-berita', $data);
    }
   
}
