<?php

namespace App\Http\Livewire\Kelembagaan;

use App\CPU\Helpers;
use Livewire\Component;
use App\Models\Config as ModelsConfig;
use App\Models\Kegiatan;

class Posyandu extends Component
{
    public $gallery;
    public function render()
    {
        $data['posyandu'] = Helpers::get_settings('posyandu');
        $this->gallery = Kegiatan::where('category', 'posyandu')->OrderBy('created_at', 'desc')->get();
        return view('livewire.kelembagaan.posyandu', $data);
    }
}
