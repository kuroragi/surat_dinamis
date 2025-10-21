<?php

namespace App\Http\Livewire\Kelembagaan;

use App\CPU\Helpers;
use Livewire\Component;
use App\Models\Config as ModelsConfig;
use App\Models\Kegiatan;

class Taruna extends Component
{
    public $gallery;
    public function render()
    {
        $data['taruna'] = Helpers::get_settings('taruna');
        $this->gallery = Kegiatan::where('category', 'karang taruna')->OrderBy('created_at', 'desc')->get();
        return view('livewire.kelembagaan.taruna', $data);
    }
}
