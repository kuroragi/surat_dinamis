<?php

namespace App\Http\Livewire;

use App\Models\User as ModelsUser;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithPagination;

class User extends Component
{
    use WithPagination;

    public $listeners = ['save', 'update', 'delete', 'updateUserData', 'refreshNews' => '$refresh'];

    protected $users;

    public $search;
    public $total_show = 10;

    public $name;
    public $user_id;
    public $email;

    protected $newsUpdate = [
        'name' => 'required',
        'email' => 'required',
    ];

    protected $messages = [
        'name.required' => 'Mohon masukan nama pengguna',
        'email.required' => 'Mohon masukan email pengguna',
    ];

    public function render()
    {
        $this->users = ModelsUser::where(function ($q) {
            $q->where('name', 'LIKE', '%'.$this->search.'%')
                    ->orWhere('email', 'LIKE', '%'.$this->search.'%');
        })->paginate($this->total_show);
        $data['users'] = $this->users;
        return view('livewire.user', $data);
    }

    public function resetInput()
    {
        $this->name = null;
        $this->email = null;
        $this->user_id = null;
    }

    public function updateUserData($id){
        $user = ModelsUser::find($id);
        $this->user_id = $user['id'];
        $this->name = $user['name'];
        $this->email = $user['email'];
    }

    public function update(){
        $this->validate($this->newsUpdate, $this->messages);
        $news = ModelsUser::find($this->user_id);

        if($news){
            $news->name= $this->name;
            $news->save();

            $this->resetInput();
            $this->emit('finishNews', 1, 'Pengguna berhasil diubah!');
            $this->emit('refresh');
        }else{
            $this->resetInput();
            $this->emit('finishNews', 0, 'Pengguna tidak ditemukan!');
        }
    }

    public function save(){
        $this->validate($this->newsUpdate, $this->messages);

        $user = new ModelsUser();
        $user->name = $this->name;
        $user->email = $this->email;
        $user->password = Hash::make('12345678');
        $user->save();

        $this->resetInput();
        $this->emit('finishNews', 1, 'Berita berhasil ditambahkan!');
        $this->emit('refresh');
    }

    public function delete()
    {
        $news = ModelsUser::find($this->user_id);

        if (!$news) {
            $this->emit('finishNews', 0, 'Pengguna tidak ditemukan!');
        }
        $name = $news->name;

        $news->delete();
        $this->emit('finishNews', 1, 'Pengguna '.$name.' berhasil dihapus!');
        $this->emit('refresh');
    }
}
