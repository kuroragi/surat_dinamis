<?php

namespace App\Http\Livewire\Pemerintahan;

use App\CPU\Helpers;
use Livewire\Component;
use App\Models\Config as ModelsConfig;

class VisiMisi extends Component
{
    public $visiMisi;

    public function render()
    {
        $this->visiMisi = ModelsConfig::get();
        $visi = ModelsConfig::where('type', 'visi')->first();

        if (!$visi) {
            $visi = new ModelsConfig();
            $visi->type = 'visi';
            $visi->value = 'Visi dari kelurahan';
            $visi->save();
        }
        $data['visi'] = Helpers::get_settings('visi');
        $data['misi'] = Helpers::get_settings('misi');
        $data['image'] = Helpers::get_settings('image_visi');
        $data['visiMisi'] = $this->visiMisi;
        return view('livewire.pemerintahan.visi-misi', $data);
    }
}
