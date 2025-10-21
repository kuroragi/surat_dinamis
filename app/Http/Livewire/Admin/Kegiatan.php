<?php

namespace App\Http\Livewire\Admin;

use App\CPU\ImageManager;
use App\Models\Category;
use App\Models\Kegiatan as ModelsKegiatan;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Kegiatan extends Component
{
    use WithPagination;
    use WithFileUploads;

    public $paginationTheme = 'bootstrap';
    public $listeners = ['save', 'update', 'delete', 'updateNews', 'refreshNews' => '$refresh'];

    protected $kegiatan;

    public $search;
    public $total_show = 10;

    public $title;
    public $kegiatan_id;
    public $image;
    public $description;
    public $category;
    public $created_by;

    public $listCategory;

    public $newImage;

    protected $newsUpdate = [
        'title' => 'required',
        'newImage' => 'required_without:image',
        'description' => 'required',
    ];

    protected $messages = [
        'title.required' => 'Mohon masukan judul berita',
        'description.required' => 'Mohon masukan deskripsi berita',
        'newImage.required_without' => 'Mohon upload foto berita',
    ];
    public function render()
    {
        $this->kegiatan = ModelsKegiatan::where(function ($q) {
            $q->where('name', 'LIKE', '%'.$this->search.'%')
                    ->orWhere('description', 'LIKE', '%'.$this->search.'%');
        })->paginate($this->total_show);

        $data['kegiatan'] = $this->kegiatan;
        $this->listCategory = Category::OrderBy('id', 'asc')->get();
        return view('livewire.admin.kegiatan', $data);
    }

    public function search(){
        $this->setPage(1);
    }

    public function resetInput()
    {
        $this->title = null;
        $this->description = null;
        $this->newImage = null;
        $this->category = null;
        $this->image= null;
    }

    public function updateNews($item){
        $item = json_decode($item);
        $this->kegiatan_id = $item->id;
        $this->title = $item->name;
        $this->description = $item->description;
        $this->image = $item->image;
        $this->category = $item->category;
    }

    public function update(){
        $this->validate($this->newsUpdate, $this->messages);
        $kegiatan = ModelsKegiatan::find($this->kegiatan_id);

        if($kegiatan){
            $kegiatan->name = $this->title;
            $kegiatan->description = $this->description;
            $kegiatan->category = $this->category;
            if($this->newImage){
                $dir = 'kegiatan/';
                $imgName = Carbon::now()->toDateString() . '-' . uniqid() . '.' . 'png';
                $this->newImage->storeAs('public/' . $dir, $imgName);
                ImageManager::deleteImg($kegiatan->image);
                $kegiatan->image = 'storage/' . $dir . $imgName;
            }
            $kegiatan->save();

            $this->resetInput();
            $this->emit('finishNews', 1, 'Kegiatan berhasil diubah!');
            $this->emit('refresh');
        }else{
            $this->resetInput();
            $this->emit('finishNews', 0, 'Kegiatan tidak ditemukan!');
        }
    }

    public function save(){
        $this->validate($this->newsUpdate, $this->messages);
        $kegiatan = new ModelsKegiatan();
        if($this->newImage){
            $dir = 'news/';
            $imgName = Carbon::now()->toDateString() . '-' . uniqid() . '.' . 'png';
            $this->newImage->storeAs('public/' . $dir, $imgName);
            $kegiatan->image = 'storage/' . $dir . $imgName;
        }
        $kegiatan->name = $this->title;
        $kegiatan->description = $this->description;
        $kegiatan->category = $this->category;
        $kegiatan->created_by= auth()->user()->name;
        $kegiatan->save();

        $this->resetInput();
        $this->emit('finishNews', 1, 'Kegiatan berhasil ditambahkan!');
        $this->emit('refresh');
    }
    public function delete()
    {
        $kegiatan = ModelsKegiatan::find($this->kegiatan_id);

        if (!$kegiatan) {
            $this->emit('finishNews', 0, 'Kegiatan tidak ditemukan!');
        }
        $name = $kegiatan->title;

        $kegiatan->delete();
        $this->emit('finishNews', 1, 'Kegiatan '.$name.' berhasil dihapus!');
        $this->emit('refresh');
    }
}
