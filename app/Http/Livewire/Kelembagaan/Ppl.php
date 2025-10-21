<?php

namespace App\Http\Livewire\Kelembagaan;

use App\CPU\Helpers;
use Livewire\Component;
use App\Models\Config as ModelsConfig;
use App\Models\Kegiatan;

class Ppl extends Component
{
    public $gallery;
    
    public function render()
    {
        $data['ppl'] = Helpers::get_settings('ppl');

        $this->gallery = Kegiatan::where('category', 'paguyuban pengurusan lansia')->OrderBy('created_at', 'desc')->get();
        return view('livewire.kelembagaan.ppl', $data);
    }
}
