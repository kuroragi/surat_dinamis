<?php

namespace App\Http\Livewire\Profile;

use App\CPU\Helpers;
use Livewire\Component;
use App\Models\Config as ModelsConfig;

class Sejarah extends Component
{
    public $sejarah;
    public function render()
    {
        $this->sejarah = ModelsConfig::get();
        $sejarah = ModelsConfig::where('type', 'title_sejarah')->first();

        if (!$sejarah) {
            $sejarah = new ModelsConfig();
            $sejarah->type = 'title_sejarah';
            $sejarah->value = 'Judul sejarah kelurahan yang bersangkutan';
            $sejarah->save();
        }
        
        $data['name'] = Helpers::get_settings('title_sejarah');
        $data['description'] = Helpers::get_settings('description_sejarah');
        $data['image'] = Helpers::get_settings('image_sejarah');
        $data['sejarah'] = $this->sejarah;
        return view('livewire.profile.sejarah', $data);
    }
}
