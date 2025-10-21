<?php

namespace App\Http\Livewire\Admin;

use App\CPU\ImageManager;
use App\Models\Service;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class Services extends Component
{
    use WithPagination;

    public $paginationTheme = 'bootstrap';
    public $listeners = ['save', 'update', 'delete', 'updateServices', 'refreshServices' => '$refresh'];

    protected $services;

    public $search;
    public $total_show = 10;

    public $name;
    public $services_id;
    public $icon;
    public $description;
    public $detail;

    protected $rulesUpdate = [
        'name' => 'required',
        'description' => 'required',
        'detail' => 'required',
    ];

    protected $messages = [
        'description.required' => 'Mohon masukan deskripsi layanan',
        'name.required' => 'Mohon masukan nama layanan',
        'detail.required' => 'Mohon masukan detail layanan',
    ];
    public function render()
    {
        $this->services = Service::where(function ($q) {
            $q->where('name', 'LIKE', '%'.$this->search.'%')
                    ->orWhere('description', 'LIKE', '%'.$this->search.'%');
        })->paginate($this->total_show);

        $data['services'] = $this->services;

        return view('livewire.admin.services', $data);
    }

    public function resetInput()
    {
        $this->name = null;
        $this->description = null;
        $this->icon = null;
        $this->detail = null;
    }

    public function updateServices($item){
        // dd($item);
        $item = json_decode($item);
        $this->services_id = $item->id;
        $this->name = $item->name;
        $this->icon = $item->icon;
        $this->description = $item->description;
        $this->detail = $item->detail;
    }

    public function search(){
        $this->setPage(1);
    }

    public function save(){
        $this->validate($this->rulesUpdate, $this->messages);

        $service = new Service();
        $service->name = $this->name;
        $service->icon = $this->icon;
        $service->description = $this->description;
        $service->detail = $this->detail;
        $service->save();

        return redirect(request()->header('Referer'));
        $this->resetInput();
        $this->emit('finishServices', 1, 'Layanan berhasil ditambahkan!');
        $this->emit('refresh');
    }

    public function update(){
        $this->validate($this->rulesUpdate, $this->messages);
        $service = Service::find($this->services_id);

        if($service){
            $service->name = $this->name;
            $service->description = $this->description;
            $service->detail = $this->detail;
            $service->icon = $this->icon;
            $service->save();

            $this->resetInput();
            $this->emit('finishServices', 1, 'Layanan berhasil diubah!');
            $this->emit('refresh');
        }else{
            $this->resetInput();
            $this->emit('finishServices', 0, 'Layanan tidak ditemukan!');
        }
    }
    public function delete()
    {
        $services = Service::find($this->services_id);

        if (!$services) {
            $this->emit('finishServices', 0, 'Layanan tidak ditemukan!');
        }
        $name = $services->name;

        $services->delete();
        $this->emit('finishServices', 1, 'Layanan '.$name.' berhasil dihapus!');
        $this->emit('refresh');
    }
}
