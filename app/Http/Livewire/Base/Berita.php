<?php

namespace App\Http\Livewire\Base;

use App\Models\News as ModelsNews;
use Livewire\Component;

class Berita extends Component
{
    public $listBerita;
    public $id_berita;

    public function render()
    {
        $this->listBerita = ModelsNews::get();
        $data['listBerita'] = $this->listBerita;
        return view('livewire.base.berita', $data);
    }

    public function mount($id_berita = null){
        $this->id_berita = $id_berita; 
        // $data['title'] = 'Detail Berita';
        // $listdetailBerita = news::find($id);
        // $data['listdetailBerita'] = news::take(4)->get();
        // $data['listdetailBerita'] = news::orderBy('id', 'DESC')->get();
        // return view('base.detail-berita', $data);

    }
    
}
