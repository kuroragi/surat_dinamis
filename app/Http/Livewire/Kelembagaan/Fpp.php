<?php

namespace App\Http\Livewire\Kelembagaan;

use App\CPU\Helpers;
use Livewire\Component;
use App\Models\Config as ModelsConfig;
use App\Models\Kegiatan;

class Fpp extends Component
{
    public $gallery;
    public function render()
    {
        $data['fpp'] = Helpers::get_settings('fpp');
        $this->gallery = Kegiatan::where('category', 'forum pos PAUD')->OrderBy('created_at', 'desc')->get();
        return view('livewire.kelembagaan.fpp', $data);
    }
}
