<?php

namespace App\Http\Livewire\Kelembagaan;
use App\CPU\Helpers;
use Livewire\Component;
use App\Models\Config as ModelsConfig;
use App\Models\Kegiatan;

class Ksb extends Component
{
    public $gallery;
    public function render()
    {
        $data['ksb'] = Helpers::get_settings('ksb');
        $this->gallery = Kegiatan::where('category', 'kelompok siaga bencana')->OrderBy('created_at', 'desc')->get();
        return view('livewire.kelembagaan.ksb', $data);
    }
}
