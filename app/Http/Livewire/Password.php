<?php

namespace App\Http\Livewire;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;

class Password extends Component
{
    public $listeners = ['save', 'update', 'delete', 'updateUserData', 'refreshNews' => '$refresh'];

    protected $users;

    public $password;
    public $c_password;
    public $user_id;
    
    protected $newsUpdate = [
        'password' => 'required',
        'c_password' => 'required|same:password',
    ];

    protected $messages = [
        'password.required' => 'Mohon masukan password baru',
        'c_password.required' => 'Mohon masukan konfirmasi password baru',
        'c_password.same' => 'Password tidak sama',
    ];

    public function render()
    {
        $this->user_id = Auth::id();

        return view('livewire.password');
    }

    public function resetInput(){
        $this->password = '';
        $this->c_password = '';
    }

    public function save(Request $request){
        $this->validate($this->newsUpdate, $this->messages);

        $user = User::find($this->user_id);
        $user->password = Hash::make($this->password);
        $user->save();

        $this->resetInput();
        
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('admin/');
        $this->emit('finishNews', 1, 'Password berhasil diubah!');
        $this->emit('refresh');
    }
}
