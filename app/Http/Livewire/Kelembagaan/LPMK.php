<?php

namespace App\Http\Livewire\Kelembagaan;

use App\CPU\Helpers;
use Livewire\Component;
use App\Models\Config as ModelsConfig;
use App\Models\Kegiatan;

class LPMK extends Component
{
    public $gallery;
    public function render()
    {
        $data['lpmk'] = Helpers::get_settings('lpmk');
        $this->gallery = Kegiatan::where('category', 'lpmk')->OrderBy('created_at', 'desc')->get();
        return view('livewire.kelembagaan.l-p-m-k', $data);
    }
}
