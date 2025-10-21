<?php

namespace App\Http\Livewire\Kelembagaan;

use App\CPU\Helpers;
use Livewire\Component;
use App\Models\Config as ModelsConfig;
use App\Models\Kegiatan;

class Posbindu extends Component
{
    public $gallery;
    public function render()
    {
        $data['posbindu'] = Helpers::get_settings('posbindu');
        $this->gallery = Kegiatan::where('category', 'pos pembina terpadu')->OrderBy('created_at', 'desc')->get();
        return view('livewire.kelembagaan.posbindu', $data);
    }
}
