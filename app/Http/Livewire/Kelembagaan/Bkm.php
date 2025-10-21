<?php

namespace App\Http\Livewire\Kelembagaan;

use App\CPU\Helpers;
use Livewire\Component;
use App\Models\Config as ModelsConfig;
use App\Models\Kegiatan;

class Bkm extends Component
{
    public $gallery;

    public function render()
    {
        $data['bkm'] = Helpers::get_settings('bkm');
        $this->gallery = Kegiatan::where('category', 'BKM')->OrderBy('created_at', 'desc')->get();
        return view('livewire.kelembagaan.bkm', $data);
    }
}
