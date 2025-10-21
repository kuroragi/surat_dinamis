<?php

namespace App\Http\Livewire\Admin;

use App\CPU\ImageManager;
use App\Models\Config;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithFileUploads;

class Visi extends Component
{
    use WithFileUploads;

    public $visi;
    public $misi;
    public $image;
    public $newImage;

    public function render()
    {
        return view('livewire.admin.visi');
    }
    public function mount(){
        $visi = Config::where('type', 'visi')->first();
        $misi= Config::where('type', 'misi')->first();
        $image = Config::where('type', 'image_visi')->first();

        if(!$visi){
            $visi = new Config();
            $visi->type = 'visi';
            $visi->value = 'Visi dari kelurahan';
            $visi->save();

            $this->visi = $visi->value;
        }else{
            $this->visi = $visi['value'];
        }
        
        if(!$misi){
            $misi = new Config();
            $misi->type = 'misi';
            $misi->value = 'disini misi kelurahan anda';
            $misi->save();

            $this->misi = $misi->value;
        }else{
            $this->misi = $misi['value'];
        }
        if(!$image){
            $image = new Config();
            $image->type = 'image_visi';
            $image->value = 'assets/image/no_image.jpg';
            $image->save();

            $this->image = $image->value;
        }else{
            $this->image = $image['value'];
        }
    }

    public function save(){
        $visi = Config::where('type', 'visi')->first();
        $misi = Config::where('type', 'misi')->first();
        $img = Config::where('type', 'image_visi')->first();

        $visi->value = $this->visi;
        $misi->value = $this->misi;

        if($this->newImage){
            $dir = 'poster/';
            $imgName = Carbon::now()->toDateString() . '-' . uniqid() . '.' . 'png';
            ImageManager::deleteImg($img['value']);
            $this->newImage->storeAs('public/' . $dir, $imgName);
            $img->value = 'storage/' . $dir . $imgName;

            $img->save();
            $this->newImage = '';
            $this->image = $img->value;
        }
        $visi->save();
        $misi->save();
        
        $this->emit('finishProfil', 1, 'Visi & Misi wilayah berhasil diubah!');
        $this->emit('refresh');
    }
}
