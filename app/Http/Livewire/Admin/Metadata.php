<?php

namespace App\Http\Livewire\Admin;

use App\CPU\ImageManager;
use App\Models\Config;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithFileUploads;

class Metadata extends Component
{
    use WithFileUploads;

    public $wilayah;
    public $newWilayah;

    public function mount()
    {
        $wilayah = Config::where('type', 'metadata')->first();
        $this->wilayah = $wilayah['value'];
    }

    public function changeLogo(){
        if ($this->newWilayah) {
            $dir = 'buku/';
            $slider1 = Config::where('type', 'metadata')->first();
            $imgName = Carbon::now()->toDateString() . '-' . uniqid() . '.' . 'pdf';
            ImageManager::deleteImg($slider1['value']);
            $this->newWilayah->storeAs('public/' . $dir, $imgName);
            $slider1->value = 'storage/' . $dir . $imgName;

            $slider1->save();
            $this->newWilayah = '';
            $this->wilayah = $slider1->value;
            $this->emit('finishConfig', 1, 'Data Metadata berhasil diganti!');
            $this->emit('refresh');
        }
    }

    public function render()
    {
        return view('livewire.admin.metadata');
    }
}
