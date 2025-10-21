<?php

namespace App\Http\Livewire\Base;

use App\Models\Kegiatan as GalleryKegiatan;
use Livewire\Component;

class Gallery extends Component
{
    public $gallery;
    public $id_gallery;
    public function render()
    {
        $this->gallery = GalleryKegiatan::get();
        $data['gallery'] = $this->gallery;
        return view('livewire.base.gallery',$data);
    }
    public function mount($id_gallery = null){
        $this->id_gallery = $id_gallery; 

    }
}
