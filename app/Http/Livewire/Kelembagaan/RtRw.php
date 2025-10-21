<?php

namespace App\Http\Livewire\Kelembagaan;

use App\CPU\Helpers;
use Livewire\Component;
use App\Models\Config as ModelsConfig;
use App\Models\Kegiatan;

class RtRw extends Component
{
    public $gallery;

    public function render()
    {
        $data['rtrw'] = Helpers::get_settings('rtrw');
        $this->gallery = Kegiatan::where('category', 'rt/rw')->OrderBy('created_at', 'desc')->get();
        // dd($this->gallery);
        return view('livewire.kelembagaan.rt-rw', $data);
    }
}
