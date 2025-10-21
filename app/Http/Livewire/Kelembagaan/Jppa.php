<?php

namespace App\Http\Livewire\Kelembagaan;

use App\CPU\Helpers;
use Livewire\Component;
use App\Models\Config as ModelsConfig;
use App\Models\Kegiatan;

class Jppa extends Component
{
    public $gallery;
    public function render()
    {
        $data['jppa'] = Helpers::get_settings('jppa');
        $this->gallery = Kegiatan::where('category', 'jaringan perlindungan perempuan dan anak')->OrderBy('created_at', 'desc')->get();
        return view('livewire.kelembagaan.jppa', $data);
    }
}
