<?php

namespace App\Http\Livewire\Kelembagaan;

use App\CPU\Helpers;
use App\Http\Livewire\Admin\Kegiatan;
use Livewire\Component;
use App\Models\Config as ModelsConfig;
use App\Models\Kegiatan as ModelsKegiatan;

class Bsk extends Component
{
    public $gallery;
    public function render()
    {
        $data['bsk'] = Helpers::get_settings('bsk');
        $this->gallery = ModelsKegiatan::where('category', 'bank sampah kelurahan')->OrderBy('created_at', 'desc')->get();
        return view('livewire.kelembagaan.bsk', $data);
    }
}
