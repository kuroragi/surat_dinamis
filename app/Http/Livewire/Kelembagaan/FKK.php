<?php

namespace App\Http\Livewire\Kelembagaan;

use App\CPU\Helpers;
use Livewire\Component;
use App\Models\Config as ModelsConfig;
use App\Models\Kegiatan;

class FKK extends Component
{
    public $gallery;
    public function render()
    {
        $data['fkk'] = Helpers::get_settings('fkk');
        $this->gallery = Kegiatan::where('category', 'fkk')->OrderBy('created_at', 'desc')->get();
        return view('livewire.kelembagaan.f-k-k', $data);
    }
}
