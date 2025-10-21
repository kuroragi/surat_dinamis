<?php

namespace App\Http\Livewire\Admin;

use App\CPU\ImageManager;
use App\Models\Config;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithFileUploads;

class Configuration extends Component
{
    use WithFileUploads;
    public $listeners = ['changeSlider', 'changeLogo', 'changeName', 'changePoster', 'refresh' => '$refresh'];

    public $config;
    public $name;
    public $slider1;
    public $slider2;
    public $logo;
    public $logoFooter;
    public $poster1;
    public $poster2;
    public $address;
    public $email;
    public $phone;
    public $textFooter;

    public $newLogo;
    public $newLogoFooter;
    public $newSlider1;
    public $newSlider2;

    public $newPoster1;
    public $newPoster2;

    public function render()
    {
        $data['name'] = $this->name;

        return view('livewire.admin.configuration', $data);
    }

    public function mount(){
        $this->config = Config::get();
        $name = Config::where('type', 'name')->first();
        $logo = Config::where('type', 'logo')->first();
        $footer = Config::where('type', 'logo_footer')->first();
        $slider1 = Config::where('type', 'slider1')->first();
        $slider2 = Config::where('type', 'slider2')->first();
        $address = Config::where('type', 'address')->first();
        $email = Config::where('type', 'email')->first();
        $phone = Config::where('type', 'phone')->first();
        $textFooter = Config::where('type', 'text_footer')->first();

        if(!$footer){
            $footer = new Config();
            $footer->type='logo_footer';
            $footer->value = 'assets/image/logo_kota_bukittinggi_light.png';
            $footer->save();
            $this->logoFooter = $footer->value;
        }else{
            $this->logoFooter = $footer['value'];
        }
        if(!$address){
            $address = new Config();
            $address->type='address';
            $address->value = 'Alamat kelurahan';
            $address->save();
            $this->address = $address->value;
        }else{
            $this->address = $address['value'];
        }
        if(!$email){
            $email = new Config();
            $email->type='email';
            $email->value = 'kelurahan@kelurahan.com';
            $email->save();
            $this->email = $email->value;
        }else{
            $this->email = $email['value'];
        }

        if(!$phone){
            $phone = new Config();
            $phone->type='phone';
            $phone->value = '0751225225';
            $phone->save();
            $this->phone = $phone->value;
        }else{
            $this->phone = $phone['value'];
        }

        $this->name= $name['value'];
        $this->textFooter = $textFooter['value'];
        $this->logo = $logo['value'];
        $this->slider1 = $slider1['value'];
        $this->slider2 = $slider2['value'];
    }

    public function changeName(){
        $name = Config::where('type', 'name')->first();
        $name->value = $this->name;
        $name->save();
        $this->emit('finishConfig', 1, 'Nama Website berhasil diubah!');
        $this->emit('refresh');
    }
    public function changeText(){
        $name = Config::where('type', 'text_footer')->first();
        $name->value = $this->textFooter;
        $name->save();
        $this->emit('finishConfig', 1, 'Text footer berhasil diubah!');
        $this->emit('refresh');
    }
    public function changePhone(){
        $name = Config::where('type', 'phone')->first();
        $name->value = $this->phone;
        $name->save();
        $this->emit('finishConfig', 1, 'Telepon Kelurahan berhasil diubah!');
        $this->emit('refresh');
    }
    public function changeEmail(){
        $name = Config::where('type', 'email')->first();
        $name->value = $this->email;
        $name->save();
        $this->emit('finishConfig', 1, 'Email Kelurahan berhasil diubah!');
        $this->emit('refresh');
    }
    
    public function changeAddress(){
        $address = Config::where('type', 'address')->first();
        $address->value = $this->address;
        $address->save();
        $this->emit('finishConfig', 1, 'Alamat kelurahan berhasil diubah!');
        $this->emit('refresh');
    }

    public function changeLogo()
    {
        $dir = 'logo/';
        if($this->newLogo){
            $logo = Config::where('type', 'logo')->first();
            $imgName = Carbon::now()->toDateString() . '-' . uniqid() . '.' . 'png';
            ImageManager::deleteImg($logo['value']);
            $this->newLogo->storeAs('public/' . $dir, $imgName);
            $logo->value = 'storage/' . $dir . $imgName;
    
            $logo->save();
            $this->newLogo = null;
            $this->emit('finishConfig', 1, 'Logo Website berhasil diubah!');
            $this->logo = $logo->value;
            $this->emit('refresh');
        }
        if($this->newLogoFooter){
            $footer = Config::where('type', 'logo_footer')->first();
            $imgName = Carbon::now()->toDateString() . '-' . uniqid() . '.' . 'png';
            ImageManager::deleteImg($footer['value']);
            $this->newLogoFooter->storeAs('public/' . $dir, $imgName);
            $footer->value = 'storage/' . $dir . $imgName;
    
            $footer->save();
            $this->newLogoFooter = null;
            $this->emit('finishConfig', 1, 'Logo Footer Website berhasil diubah!');
            $this->logoFooter = $footer->value;
            $this->emit('refresh');
        }
    }
    public function changeSlider()
    {
        $dir = 'slider/';
        if ($this->newSlider1) {
            $slider1 = Config::where('type', 'slider1')->first();
            $imgName = Carbon::now()->toDateString() . '-' . uniqid() . '.' . 'png';
            ImageManager::deleteImg($slider1['value']);
            $this->newSlider1->storeAs('public/' . $dir, $imgName);
            $slider1->value = 'storage/' . $dir . $imgName;

            $slider1->save();
            $this->newSlider1 = '';
            $this->slider1 = $slider1->value;
            $this->emit('finishConfig', 1, 'Slider 1 berhasil diubah!');
            $this->emit('refresh');
        }
        if ($this->newSlider2) {
            $slider2 = Config::where('type', 'slider2')->first();
            $imgName = Carbon::now()->toDateString() . '-' . uniqid() . '.' . 'png';
            ImageManager::deleteImg($slider2['value']);
            $this->newSlider2->storeAs('public/' . $dir, $imgName);
            $slider2->value = 'storage/' . $dir . $imgName;

            $slider2->save();
            $this->newSlider2 = '';
            $this->slider2 = $slider2->value;

            $this->emit('finishConfig', 1, 'Slider 2 berhasil diubah!');
            $this->emit('refresh');
        }
    }
}
