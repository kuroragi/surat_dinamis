<?php

namespace App\Http\Livewire\Kelembagaan;

use App\CPU\Helpers;
use Livewire\Component;
use App\Models\Config as ModelsConfig;
use App\Models\Kegiatan;

class Sps extends Component
{
    public $gallery;
    public function render()
    {
        $data['sps'] = Helpers::get_settings('sps');
        $this->gallery = Kegiatan::where('category', 'satgas penanganan stunting')->OrderBy('created_at', 'desc')->get();
        return view('livewire.kelembagaan.sps', $data);
    }
}
