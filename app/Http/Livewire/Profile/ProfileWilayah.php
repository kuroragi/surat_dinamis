<?php

namespace App\Http\Livewire\Profile;

use App\CPU\Helpers;
use Livewire\Component;
use App\Models\Config as ModelsConfig;
class ProfileWilayah extends Component
{
    public function render()
    {
        $this->profileWilayah = ModelsConfig::get();
        $data['name'] = Helpers::get_settings('title_profile');
        $data['description'] = Helpers::get_settings('description_profile');
        $data['image'] = Helpers::get_settings('image_profile');
        $data['profileWilayah'] = $this->profileWilayah;
        return view('livewire.profile.profile-wilayah', $data);
    }

}

