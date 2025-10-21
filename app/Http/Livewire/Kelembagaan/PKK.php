<?php

namespace App\Http\Livewire\Kelembagaan;

use App\CPU\Helpers;
use Livewire\Component;
use App\Models\Config as ModelsConfig;
use App\Models\Kegiatan;

class PKK extends Component
{
    public $gallery;
    public function render()
    {
        $data['pkk'] = Helpers::get_settings('pkk');
        $this->gallery = Kegiatan::where('category', 'pkk')->OrderBy('created_at', 'desc')->get();
        return view('livewire.kelembagaan.p-k-k', $data);
    }
}
