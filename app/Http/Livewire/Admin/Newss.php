<?php

namespace App\Http\Livewire\Admin;

use App\CPU\ImageManager;
use App\Models\News;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithFileUploads;
use Livewire\WithPagination;

class Newss extends Component
{
    use WithPagination;
    use WithFileUploads;

    public $paginationTheme = 'bootstrap';
    public $listeners = ['save', 'update', 'delete', 'updateNews', 'refreshNews' => '$refresh'];

    protected $news;

    public $search;
    public $total_show = 10;

    public $title;
    public $news_id;
    public $image;
    public $description;
    public $created_by;
    public $category;

    public $newImage;

    protected $newsUpdate = [
        'title' => 'required',
        'newImage' => 'required_without:image',
        'description' => 'required',
        'category' => 'required',
    ];

    protected $messages = [
        'title.required' => 'Mohon masukan judul berita',
        'description.required' => 'Mohon masukan deskripsi berita',
        'category.required' => 'Mohon pilih category berita',
        'newImage.required_without' => 'Mohon upload foto berita',
    ];

    public function render()
    {
        $this->news = News::where(function ($q) {
            $q->where('title', 'LIKE', '%'.$this->search.'%')
                    ->orWhere('description', 'LIKE', '%'.$this->search.'%')
                    ->orWhere('category', 'LIKE', '%'.$this->search.'%');
        })->paginate($this->total_show);

        $data['news'] = $this->news;
        return view('livewire.admin.newss', $data);
    }

    public function updateNews($id){
        $item = News::find($id);
        $this->news_id = $item['id'];
        $this->title = $item['title'];
        $this->description = $item['description'];
        $this->category = $item['category'];
        $this->image = $item['image'];
    }

    public function resetInput()
    {
        $this->title = null;
        $this->description = null;
        $this->category = null;
        $this->newImage = null;
        $this->image= null;
    }

    public function update(){
        $this->validate($this->newsUpdate, $this->messages);
        $news = News::find($this->news_id);

        if($news){
            $news->title= $this->title;
            $news->description = $this->description;
            if($this->newImage){
                $dir = 'news/';
                $imgName = Carbon::now()->toDateString() . '-' . uniqid() . '.' . 'png';
                $this->newImage->storeAs('public/' . $dir, $imgName);
                ImageManager::deleteImg($news->image);
                $news->image = 'storage/' . $dir . $imgName;
            }
            $news->save();

            $this->resetInput();
            $this->emit('finishNews', 1, 'Berita berhasil diubah!');
            $this->emit('refresh');
        }else{
            $this->resetInput();
            $this->emit('finishNews', 0, 'Berita tidak ditemukan!');
        }
    }

    public function save(){
        $this->validate($this->newsUpdate, $this->messages);

        $news = new News();
        if($this->newImage){
            $dir = 'news/';
            $imgName = Carbon::now()->toDateString() . '-' . uniqid() . '.' . 'png';
            $this->newImage->storeAs('public/' . $dir, $imgName);
            $news->image = 'storage/' . $dir . $imgName;
        }
        $news->title = $this->title;
        $news->description = $this->description;
        $news->category= $this->category;
        $news->created_by= auth()->user()->name;
        $news->save();

        $this->resetInput();
        $this->emit('finishNews', 1, 'Berita berhasil ditambahkan!');
        $this->emit('refresh');
    }
    public function delete()
    {
        $news = News::find($this->news_id);

        if (!$news) {
            $this->emit('finishNews', 0, 'Berita tidak ditemukan!');
        }
        $name = $news->title;

        $news->delete();
        $this->emit('finishNews', 1, 'Berita '.$name.' berhasil dihapus!');
        $this->emit('refresh');
    }
}
