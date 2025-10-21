<?php

namespace App\Http\Livewire\Admin;

use App\CPU\ImageManager;
use App\Models\Structur;
use Carbon\Carbon;
use Livewire\Component;
use Livewire\WithFileUploads;

class Struktur extends Component
{
    use WithFileUploads;

    public $listeners = ['save', 'update', 'delete', 'updateNews', 'refresh' => '$refresh'];

    public $lurah;
    public $sekretaris;
    public $pemerintah;
    public $pembangunan;
    public $agama;
    public $surat;
    public $adm_pemerintahan;
    public $pemberdaya_masyarakat;
    public $peng_agama;
    public $keuangan;

    public $img_lurah;
    public $img_sekretaris;
    public $img_pemerintah;
    public $img_pembangunan;
    public $img_agama;
    public $img_surat;
    public $img_adm_pemerintahan;
    public $img_pemberdaya_masyarakat;
    public $img_peng_agama;
    public $img_keuangan;

    public $new_img_lurah;
    public $new_img_sekretaris;
    public $new_img_pemerintah;
    public $new_img_pembangunan;
    public $new_img_agama;
    public $new_img_surat;
    public $new_img_adm_pemerintahan;
    public $new_img_pemberdaya_masyarakat;
    public $new_img_peng_agama;
    public $new_img_keuangan;

    public $name;

    public function render()
    {
        return view('livewire.admin.struktur');
    }

    public function search(){
        $this->setPage(1);
    }

    public function mount()
    {
        $lurah = Structur::where('jabatan', 'Lurah')->first();
        $sekretaris = Structur::where('jabatan', 'Sekretaris Kelurahan')->first();
        $seksi_pemerintahan = Structur::where('jabatan', 'Kepala Seksi Pembangunan')->first();
        $seksi_ekonomi = Structur::where('jabatan', 'Kepala Seksi Pemberdayaan Masyarakat dan Ekonomi')->first();
        $seksi_agama = Structur::where('jabatan', 'Kepala Seksi Agama, Sosial Dan Budaya')->first();
        $seksi_persuratan = Structur::where('jabatan', 'Pengadministrasi Persuratan')->first();
        $seksi_peng_pemerintahan = Structur::where('jabatan', 'Pengadministrasi Pemerintahan')->first();
        $seksi_masyarakat = Structur::where('jabatan', 'Pengelola Data Pemberdayaan Masyarakat Dan Kelembagaan')->first();
        $pengelola_agama = Structur::where('jabatan', 'Pengelola Urusan Agama')->first();
        $pengelola_keuangan = Structur::where('jabatan', 'Pengadministrasi Keuangan')->first();

        $this->lurah = $lurah['name'];
        $this->sekretaris = $sekretaris['name'];
        $this->pemerintah = $seksi_pemerintahan['name'];
        $this->pembangunan = $seksi_ekonomi['name'];
        $this->agama = $seksi_agama['name'];
        $this->surat = $seksi_persuratan['name'];
        $this->adm_pemerintahan = $seksi_peng_pemerintahan['name'];
        $this->pemberdaya_masyarakat = $seksi_masyarakat['name'];
        $this->peng_agama = $pengelola_agama['name'];
        $this->keuangan = $pengelola_keuangan['name'];

        $this->img_lurah = $lurah['image'];
        $this->img_sekretaris = $sekretaris['image'];
        $this->img_pemerintah = $seksi_pemerintahan['image'];
        $this->img_pembangunan = $seksi_ekonomi['image'];
        $this->img_agama = $seksi_agama['image'];
        $this->img_surat = $seksi_persuratan['image'];
        $this->img_adm_pemerintahan = $seksi_peng_pemerintahan['image'];
        $this->img_pemberdaya_masyarakat = $seksi_masyarakat['image'];
        $this->img_peng_agama = $pengelola_agama['image'];
        $this->img_keuangan = $pengelola_keuangan['image'];
    }

    public function save(){
        $lurah = Structur::where('jabatan', 'Lurah')->first();
        $sekretaris = Structur::where('jabatan', 'Sekretaris Kelurahan')->first();
        $seksi_pemerintahan = Structur::where('jabatan', 'Kepala Seksi Pembangunan')->first();
        $seksi_ekonomi = Structur::where('jabatan', 'Kepala Seksi Pemberdayaan Masyarakat dan Ekonomi')->first();
        $seksi_agama = Structur::where('jabatan', 'Kepala Seksi Agama, Sosial Dan Budaya')->first();
        $seksi_persuratan = Structur::where('jabatan', 'Pengadministrasi Persuratan')->first();
        $seksi_peng_pemerintahan = Structur::where('jabatan', 'Pengadministrasi Pemerintahan')->first();
        $seksi_masyarakat = Structur::where('jabatan', 'Pengelola Data Pemberdayaan Masyarakat Dan Kelembagaan')->first();
        $pengelola_agama = Structur::where('jabatan', 'Pengelola Urusan Agama')->first();
        $pengelola_keuangan = Structur::where('jabatan', 'Pengadministrasi Keuangan')->first();

        $dir = 'struktur/';

        $lurah->name = $this->lurah;
        if ($this->new_img_lurah) {
            $imgName = Carbon::now()->toDateString() . '-' . uniqid() . '.' . 'png';
            ImageManager::deleteImg($lurah['image']);
            $this->new_img_lurah->storeAs('public/' . $dir, $imgName);
            $lurah->image = 'storage/' . $dir . $imgName;
        }

        $sekretaris->name = $this->sekretaris;
        if ($this->new_img_sekretaris) {
            $imgName = Carbon::now()->toDateString() . '-' . uniqid() . '.' . 'png';
            ImageManager::deleteImg($sekretaris['image']);
            $this->new_img_sekretaris->storeAs('public/' . $dir, $imgName);
            $sekretaris->image = 'storage/' . $dir . $imgName;
        }

        $seksi_pemerintahan->name = $this->pemerintah;
        if ($this->new_img_pemerintah) {
            $imgName = Carbon::now()->toDateString() . '-' . uniqid() . '.' . 'png';
            ImageManager::deleteImg($seksi_pemerintahan['image']);
            $this->new_img_pemerintah->storeAs('public/' . $dir, $imgName);
            $seksi_pemerintahan->image = 'storage/' . $dir . $imgName;
        }

        $seksi_ekonomi->name = $this->pembangunan;
        if ($this->new_img_pembangunan) {
            $imgName = Carbon::now()->toDateString() . '-' . uniqid() . '.' . 'png';
            ImageManager::deleteImg($seksi_ekonomi['image']);
            $this->new_img_pembangunan->storeAs('public/' . $dir, $imgName);
            $seksi_ekonomi->image = 'storage/' . $dir . $imgName;
        }
        $seksi_agama->name = $this->agama;
        if ($this->new_img_agama) {
            $imgName = Carbon::now()->toDateString() . '-' . uniqid() . '.' . 'png';
            ImageManager::deleteImg($seksi_agama['image']);
            $this->new_img_agama->storeAs('public/' . $dir, $imgName);
            $seksi_agama->image = 'storage/' . $dir . $imgName;
        }
        $seksi_persuratan->name = $this->surat;
        if ($this->new_img_surat) {
            $imgName = Carbon::now()->toDateString() . '-' . uniqid() . '.' . 'png';
            ImageManager::deleteImg($seksi_persuratan['image']);
            $this->new_img_surat->storeAs('public/' . $dir, $imgName);
            $seksi_persuratan->image = 'storage/' . $dir . $imgName;
        }

        $seksi_peng_pemerintahan->name = $this->adm_pemerintahan;
        if ($this->new_img_adm_pemerintahan) {
            $imgName = Carbon::now()->toDateString() . '-' . uniqid() . '.' . 'png';
            ImageManager::deleteImg($seksi_peng_pemerintahan['image']);
            $this->new_img_adm_pemerintahan->storeAs('public/' . $dir, $imgName);
            $seksi_peng_pemerintahan->image = 'storage/' . $dir . $imgName;
        }
        $seksi_masyarakat->name = $this->pemberdaya_masyarakat;
        if ($this->new_img_pemberdaya_masyarakat) {
            $imgName = Carbon::now()->toDateString() . '-' . uniqid() . '.' . 'png';
            ImageManager::deleteImg($seksi_masyarakat['image']);
            $this->new_img_pemberdaya_masyarakat->storeAs('public/' . $dir, $imgName);
            $seksi_masyarakat->image = 'storage/' . $dir . $imgName;
        }
        $pengelola_agama->name = $this->peng_agama;
        if ($this->new_img_peng_agama) {
            $imgName = Carbon::now()->toDateString() . '-' . uniqid() . '.' . 'png';
            ImageManager::deleteImg($pengelola_agama['image']);
            $this->new_img_peng_agama->storeAs('public/' . $dir, $imgName);
            $pengelola_agama->image = 'storage/' . $dir . $imgName;
        }
        $pengelola_keuangan->name = $this->keuangan;
        if ($this->new_img_keuangan) {
            $imgName = Carbon::now()->toDateString() . '-' . uniqid() . '.' . 'png';
            ImageManager::deleteImg($pengelola_keuangan['image']);
            $this->new_img_keuangan->storeAs('public/' . $dir, $imgName);
            $pengelola_keuangan->image = 'storage/' . $dir . $imgName;
        }

        $lurah->save();
        $sekretaris->save();
        $seksi_pemerintahan->save();
        $seksi_ekonomi->save();
        $seksi_agama->save();
        $seksi_persuratan->save();
        $seksi_peng_pemerintahan->save();
        $seksi_masyarakat->save();
        $pengelola_agama->save();
        $pengelola_keuangan->save();

        $this->emit('finishStructure', 1, 'Struktur berhasil diubah!');
        $this->emit('refresh');
    }
}
