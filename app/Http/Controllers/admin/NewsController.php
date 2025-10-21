<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    public function index(){
        $data['title'] = 'Berita';
        $data['active'] = 'news';

        $check = News::all();
        if(count($check) == 0){
            News::create([
                'title' => 'Judul Berita',
                'image' => 'assets/images/no_img.png',
                'description' => 'Deskripsi berita',
                'created_by' => 'System Default',
                'seeing' => 0,
                'category' => 'berita kelurahan',
            ]);
        }
        return view('admin.inside.news.index', $data);
    }
}
