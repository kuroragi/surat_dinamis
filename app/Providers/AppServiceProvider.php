<?php

namespace App\Providers;

use App\CPU\Helpers;
use App\Models\Config;
use App\Models\Service;
use App\Models\Structur;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use Throwable;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     *
     * @return void
     */
    public function register()
    {
        //
    }

    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot(): void
    {
        if (env('APP_ENV') !== 'local') {
            URL::forceScheme('https');
        }
        $query = "SELECT SCHEMA_NAME FROM INFORMATION_SCHEMA.SCHEMATA WHERE SCHEMA_NAME =  ?";
        try {
            $db = DB::select($query, [getenv('DB_DATABASE')]);
            $table = Schema::hasTable('configs');
            if (!empty($db) && $table) {
                $name = Helpers::get_settings('name');
                $logo = Helpers::get_settings('logo');
                $poster1 = Helpers::get_settings('poster1');
                $poster2 = Helpers::get_settings('poster2');
                $judul_profil = Helpers::get_settings('judul_profil');
                $deskripsi_profil = Helpers::get_settings('deskripsi_profil');
                $pendidikan_profil = Helpers::get_settings('pendidikan_profil');
                $kesehatan_profil = Helpers::get_settings('kesehatan_profil');

                $name = Config::where('type', 'name')->first();
                $logo = Config::where('type', 'logo')->first();
                $footer = Config::where('type', 'logo_footer')->first();
                $textFooter = Config::where('type', 'text_footer')->first();
                $slider1 = Config::where('type', 'slider1')->first();
                $slider2 = Config::where('type', 'slider2')->first();
                $address = Config::where('type', 'address')->first();
                $email = Config::where('type', 'email')->first();
                $phone = Config::where('type', 'phone')->first();

                if (!$judul_profil) {
                    $judul_profil = new Config();
                    $judul_profil->type = 'title_profile';
                    $judul_profil->value = 'Judul profil kelurahan yang bersangkutan';
                    $judul_profil->save();
                }

                $wilayah = Config::where('type', 'wilayah_administrasi')->first();
                if (!$wilayah) {
                    $wilayah = new Config();
                    $wilayah->type = 'wilayah_administrasi';
                    $wilayah->value = 'assets_admin/assets/placeholder.pdf';
                    $wilayah->save();
                }

                $penduduk = Config::where('type', 'kependudukan')->first();
                if (!$penduduk) {
                    $penduduk = new Config();
                    $penduduk->type = 'kependudukan';
                    $penduduk->value = 'assets_admin/assets/placeholder.pdf';
                    $penduduk->save();
                }

                $agama = Config::where('type', 'agama')->first();
                if (!$agama) {
                    $agama = new Config();
                    $agama->type = 'agama';
                    $agama->value = 'assets_admin/assets/placeholder.pdf';
                    $agama->save();
                }

                $kelamin = Config::where('type', 'kelamin')->first();
                if (!$kelamin) {
                    $kelamin = new Config();
                    $kelamin->type = 'kelamin';
                    $kelamin->value = 'assets_admin/assets/placeholder.pdf';
                    $kelamin->save();
                }

                $negara = Config::where('type', 'negara')->first();
                if (!$negara) {
                    $negara = new Config();
                    $negara->type = 'negara';
                    $negara->value = 'assets_admin/assets/placeholder.pdf';
                    $negara->save();
                }

                $rtrw = Config::where('type', 'rtrw')->first();
                if (!$rtrw) {
                    $rtrw = new Config();
                    $rtrw->type = 'rtrw';
                    $rtrw->value = 'assets_admin/assets/placeholder.pdf';
                    $rtrw->save();
                }

                $lpmk = Config::where('type', 'lpmk')->first();
                if (!$lpmk) {
                    $lpmk = new Config();
                    $lpmk->type = 'lpmk';
                    $lpmk->value = 'assets_admin/assets/placeholder.pdf';
                    $lpmk->save();
                }
                $fkk = Config::where('type', 'fkk')->first();
                if (!$fkk) {
                    $fkk = new Config();
                    $fkk->type = 'fkk';
                    $fkk->value = 'assets_admin/assets/placeholder.pdf';
                    $fkk->save();
                }
                $pkk = Config::where('type', 'pkk')->first();
                if (!$pkk) {
                    $pkk = new Config();
                    $pkk->type = 'pkk';
                    $pkk->value = 'assets_admin/assets/placeholder.pdf';
                    $pkk->save();
                }
                $jppa = Config::where('type', 'jppa')->first();
                if (!$jppa) {
                    $jppa = new Config();
                    $jppa->type = 'jppa';
                    $jppa->value = 'assets_admin/assets/placeholder.pdf';
                    $jppa->save();
                }
                $taruna = Config::where('type', 'taruna')->first();
                if (!$taruna) {
                    $taruna = new Config();
                    $taruna->type = 'taruna';
                    $taruna->value = 'assets_admin/assets/placeholder.pdf';
                    $taruna->save();
                }

                $bkm = Config::where('type', 'bkm')->first();
                if (!$bkm) {
                    $bkm = new Config();
                    $bkm->type = 'bkm';
                    $bkm->value = 'assets_admin/assets/placeholder.pdf';
                    $bkm->save();
                }
                $ppl = Config::where('type', 'ppl')->first();
                if (!$ppl) {
                    $ppl = new Config();
                    $ppl->type = 'ppl';
                    $ppl->value = 'assets_admin/assets/placeholder.pdf';
                    $ppl->save();
                }
                $ksb = Config::where('type', 'ksb')->first();
                if (!$ksb) {
                    $ksb = new Config();
                    $ksb->type = 'ksb';
                    $ksb->value = 'assets_admin/assets/placeholder.pdf';
                    $ksb->save();
                }
                $posbindu = Config::where('type', 'posbindu')->first();
                if (!$posbindu) {
                    $posbindu = new Config();
                    $posbindu->type = 'posbindu';
                    $posbindu->value = 'assets_admin/assets/placeholder.pdf';
                    $posbindu->save();
                }
                $sps = Config::where('type', 'sps')->first();
                if (!$sps) {
                    $sps = new Config();
                    $sps->type = 'sps';
                    $sps->value = 'assets_admin/assets/placeholder.pdf';
                    $sps->save();
                }
                $fpp = Config::where('type', 'fpp')->first();
                if (!$fpp) {
                    $fpp = new Config();
                    $fpp->type = 'fpp';
                    $fpp->value = 'assets_admin/assets/placeholder.pdf';
                    $fpp->save();
                }
                $bsk = Config::where('type', 'bsk')->first();
                if (!$bsk) {
                    $bsk = new Config();
                    $bsk->type = 'bsk';
                    $bsk->value = 'assets_admin/assets/placeholder.pdf';
                    $bsk->save();
                }
                $posyandu = Config::where('type', 'posyandu')->first();
                if (!$posyandu) {
                    $posyandu = new Config();
                    $posyandu->type = 'posyandu';
                    $posyandu->value = 'assets_admin/assets/placeholder.pdf';
                    $posyandu->save();
                }

                $pekerjaan = Config::where('type', 'pekerjaan')->first();
                if (!$pekerjaan) {
                    $pekerjaan = new Config();
                    $pekerjaan->type = 'pekerjaan';
                    $pekerjaan->value = 'assets_admin/assets/placeholder.pdf';
                    $pekerjaan->save();
                }

                // Structure data
                $lurah = Structur::where('jabatan', 'Lurah')->first();
                $sekretaris = Structur::where('jabatan', 'Sekretaris Kelurahan')->first();
                $seksi_pemerintahan = Structur::where('jabatan', 'Kepala Seksi Pemerintahan, Ketentraman, Ketertiban Umum Dan Hubungan Masyarakat')->first();
                $seksi_ekonomi = Structur::where('jabatan', 'Kepala Seksi Pembangunan, Pemberdayaan Masyarakat Dan Ekonomi')->first();
                $seksi_agama = Structur::where('jabatan', 'Kepala Seksi Agama, Sosial Dan Budaya')->first();
                $seksi_persuratan = Structur::where('jabatan', 'Pengadministrasi Persuratan')->first();
                $seksi_peng_pemerintahan = Structur::where('jabatan', 'Pengadministrasi Pemerintahan')->first();
                $seksi_masyarakat = Structur::where('jabatan', 'Pengelola Data Pemberdayaan Masyarakat Dan Kelembagaan')->first();
                $pengelola_agama = Structur::where('jabatan', 'Pengelola Urusan Agama')->first();
                $pengelola_keuangan = Structur::where('jabatan', 'Pengadministrasi Keuangan')->first();

                if (!$lurah) {
                    $lurah = new Structur();
                    $lurah->jabatan = "Lurah";
                    $lurah->image = "assets/image/nophoto.png";
                    $lurah->save();
                }
                if (!$sekretaris) {
                    $sekretaris = new Structur();
                    $sekretaris->jabatan = "Sekretaris Kelurahan";
                    $sekretaris->image = "assets/image/nophoto.png";
                    $sekretaris->save();
                }

                if (!$seksi_pemerintahan) {
                    $seksi_pemerintahan = new Structur();
                    $seksi_pemerintahan->jabatan = "Kepala Seksi Pemerintahan, Ketentraman, Ketertiban Umum Dan Hubungan Masyarakat";
                    $seksi_pemerintahan->image = "assets/image/nophoto.png";
                    $seksi_pemerintahan->save();
                }
                if (!$seksi_ekonomi) {
                    $seksi_ekonomi = new Structur();
                    $seksi_ekonomi->jabatan = "Kepala Seksi Pembangunan, Pemberdayaan Masyarakat Dan Ekonomi";
                    $seksi_ekonomi->image = "assets/image/nophoto.png";
                    $seksi_ekonomi->save();
                }
                if (!$seksi_agama) {
                    $seksi_agama = new Structur();
                    $seksi_agama->jabatan = "Kepala Seksi Agama, Sosial Dan Budaya";
                    $seksi_agama->image = "assets/image/nophoto.png";
                    $seksi_agama->save();
                }
                if (!$seksi_persuratan) {
                    $seksi_persuratan = new Structur();
                    $seksi_persuratan->jabatan = "Pengadministrasi Persuratan";
                    $seksi_persuratan->image = "assets/image/nophoto.png";
                    $seksi_persuratan->save();
                }
                if (!$seksi_peng_pemerintahan) {
                    $seksi_peng_pemerintahan = new Structur();
                    $seksi_peng_pemerintahan->jabatan = "Pengadministrasi Pemerintahan";
                    $seksi_peng_pemerintahan->image = "assets/image/nophoto.png";
                    $seksi_peng_pemerintahan->save();
                }
                if (!$seksi_masyarakat) {
                    $seksi_masyarakat = new Structur();
                    $seksi_masyarakat->jabatan = "Pengelola Data Pemberdayaan Masyarakat Dan Kelembagaan";
                    $seksi_masyarakat->image = "assets/image/nophoto.png";
                    $seksi_masyarakat->save();
                }
                if (!$pengelola_agama) {
                    $pengelola_agama = new Structur();
                    $pengelola_agama->jabatan = "Pengelola Urusan Agama";
                    $pengelola_agama->image = "assets/image/nophoto.png";
                    $pengelola_agama->save();
                }
                if (!$pengelola_keuangan) {
                    $pengelola_keuangan = new Structur();
                    $pengelola_keuangan->jabatan = "Pengadministrasi Keuangan";
                    $pengelola_keuangan->image = "assets/image/nophoto.png";
                    $pengelola_keuangan->save();
                }

                $service = Service::orderBy('created_at', 'asc')->limit(5)->get();

                if (!$footer) {
                    $footer = new Config();
                    $footer->type = 'logo_footer';
                    $footer->value = 'assets/image/logo_kota_bukittinggi_light.png';
                    $footer->save();
                    $footer = Config::where('type', 'logo_footer')->first();
                }
                if (!$textFooter) {
                    $textFooter = new Config();
                    $textFooter->type = 'text_footer';
                    $textFooter->value = 'Kelurahan ini berpenduduk 8485 jiwa (2017) terdiri dari 4137 laki-laki dan 4348 perempuan, serta 2009 rumah tangga.';
                    $textFooter->save();
                    $textFooter = Config::where('type', 'text_footer')->first();
                }
                if (!$address) {
                    $address = new Config();
                    $address->type = 'address';
                    $address->value = 'Alamat kelurahan';
                    $address->save();
                    $address = Config::where('type', 'address')->first();
                }

                if (!$email) {
                    $email = new Config();
                    $email->type = 'email';
                    $email->value = 'kelurahan@kelurahan.com';
                    $email->save();
                    $email = Config::where('type', 'email')->first();
                }

                if (!$phone) {
                    $phone = new Config();
                    $phone->type = 'phone';
                    $phone->value = '0751225225';
                    $phone->save();
                    $phone = Config::where('type', 'phone')->first();
                }

                $slider1 = Helpers::get_settings('slider1');
                $slider2 = Helpers::get_settings('slider2');
                $slider = [];
                if ($slider1) {
                    array_push($slider, $slider1['value']);
                }
                if ($slider2) {
                    array_push($slider, $slider2['value']);
                }
                try {
                    $web_config = [
                        'web_slider' => $slider,
                        'web_service' => $service,
                        'web_logo' => $logo ? $logo['value'] : '',
                        'web_footer' => $footer ? $footer['value'] : '',
                        'web_text_footer' => $textFooter ? $textFooter['value'] : '',
                        'web_name' => $name ? $name['value'] : '',
                        'web_phone' => $phone ? $phone['value'] : '',
                        'web_email' => $email ? $email['value'] : '',
                        'web_address' => $address ? $address['value'] : '',
                        'poster1' => $poster1 ? $poster1['value'] : '',
                        'poster2' => $poster2 ? $poster2['value'] : '',
                        'judul_profil' => $judul_profil ? $judul_profil['value'] : '',
                        'deskripsi_profil' => $deskripsi_profil ? $deskripsi_profil['value'] : '',
                        'pendidikan_profil' => $pendidikan_profil ? $pendidikan_profil['value'] : '',
                        'kesehatan_profil' => $kesehatan_profil ? $kesehatan_profil['value'] : '',
                    ];
                    View::share(['web_config' => $web_config]);
                } catch (\Exception $ex) {
                }
            }else{
                \Illuminate\Support\Facades\Artisan::call('db:create');
                \Illuminate\Support\Facades\Artisan::call('migrate');
                \Illuminate\Support\Facades\Artisan::call('db:seed');
            }
        } catch (Throwable $th) {
            dd($th);
            \Illuminate\Support\Facades\Artisan::call('db:create');
            \Illuminate\Support\Facades\Artisan::call('migrate');
            \Illuminate\Support\Facades\Artisan::call('db:seed');
        }
    }
}
