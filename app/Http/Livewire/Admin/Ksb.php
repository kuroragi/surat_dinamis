<?php

namespace App\Http\Livewire\Admin;

use Livewire\Component;
use App\CPU\ImageManager;
use App\Models\Config;
use Carbon\Carbon;
use Livewire\WithFileUploads;

class Ksb extends Component
{
    use WithFileUploads;
    public $wilayah;
    public $newWilayah;

    public function render()
    {
        return view('livewire.admin.ksb');
    }

    public function mount()
    {
        $wilayah = Config::where('type', 'ksb')->first();
        $this->wilayah = $wilayah['value'];
    }

    public function changeLogo(){
        if ($this->newWilayah) {
            $dir = 'ksb/';
            $slider1 = Config::where('type', 'ksb')->first();
            $imgName = Carbon::now()->toDateString() . '-' . uniqid() . '.' . 'pdf';
            ImageManager::deleteImg($slider1['value']);
            $this->newWilayah->storeAs('public/' . $dir, $imgName);
            $slider1->value = 'storage/' . $dir . $imgName;

            $slider1->save();
            $this->newWilayah = '';
            $this->wilayah = $slider1->value;
            $this->emit('finishConfig', 1, 'Data siaga bencana berhasil diganti!');
            $this->emit('refresh');
        }
    }
}
