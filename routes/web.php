<?php

use App\CPU\Helpers;
use App\Http\Controllers\admin\ConfigController;
use App\Http\Controllers\admin\DashboardController;
use App\Http\Controllers\admin\DataKependudukanController;
use App\Http\Controllers\admin\KegiatanController;
use App\Http\Controllers\admin\NewsController;
use App\Http\Controllers\admin\PpidController;
use App\Http\Controllers\admin\pagesController;
use App\Http\Controllers\admin\ProfilController;
use App\Http\Controllers\admin\SejarahController;
use App\Http\Controllers\admin\ServicesController;
use App\Http\Controllers\admin\StructureController;
use App\Http\Controllers\admin\SuratController;
use App\Http\Controllers\admin\userController;
use App\Http\Controllers\admin\VisiController;
use App\Http\Controllers\admin\WilayahController;
use App\Http\Controllers\BaseController;
use App\Http\Controllers\ProfileWilayahController;
use App\Http\Controllers\SejarahWilayahController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\LinkppidController;
use App\Http\Controllers\VisiMisiController;
use App\Http\Controllers\PemerintahController;
use App\Http\Controllers\DataKelurahanController;
use App\Http\Controllers\KelembagaanController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\LaporController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\ProfileController;
use App\Models\Config;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Route;


/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
});

Route::get('/toggle_layanan/{layanan}/{admin}', function($layanan, $admin){
    $lay = Config::where('type', 'layanan')->first();
    $adm = Config::where('type', 'admin_layanan')->first();

    $lay->value = $layanan;
    $adm->value = $admin;

    $lay->save();
    $adm->save();

    dd(['layanan' => $layanan, 'admin layanan' => $admin]);
});

Route::get('/toggle_layanan/{layanan}/{admin}', function($layanan, $admin){
    $lay = Config::where('type', 'layanan')->first();
    $adm = Config::where('type', 'admin_layanan')->first();

    $lay->value = $layanan;
    $adm->value = $admin;

    $lay->save();
    $adm->save();

    dd(['layanan' => $layanan, 'admin layanan' => $admin]);
});

Route::get('/toggle_service/{layanan}/{value}', function($layanan, $value){
    $lay = Config::where('type', $layanan)->first();

    $lay->value = $value;

    $lay->save();

    dd(['layanan' => $lay]);
});

Route::get('/home', function(){
    return redirect()->route('dashboard');
});

Route::get('/storage-link', function () {
    Artisan::call('storage:link');
    dd('Storage linked!');
});
Route::get('/config-cache', function () {
    Artisan::call('config:cache');
    dd('config cleared!');
});

Route::get('/migrate', function () {
    Artisan::call('migrate', [
        '--force' => true,
    ]);
    dd('migrated!');
})->name('migrate');
Route::get('/seed', function () {
    Artisan::call('db:seed', [
        '--force' => true,
    ]);
    dd('seeded!');
});

Route::get('/', [BaseController::class, 'index'])->name('home');
Route::prefix('profile')->group(function () {
    Route::get('profile-wilayah', [ProfileWilayahController::class, 'profileWilayah'])->name('base.profile-wilayah');
    Route::get('sejarah', [SejarahWilayahController::class, 'SejarahWilayah'])->name('base.sejarah');
});
Route::get('lapor', [LaporController::class, 'index'])->name('base.lapor');
Route::prefix('pemerintah')->group(function () {
    Route::get('visi-misi', [VisiMisiController::class, 'visiMisi'])->name('base.visi-misi');
    Route::get('struktur-pemerintah', [PemerintahController::class, 'index'])->name('base.struktur-pemerintah');
});
Route::prefix('data-kelurahan')->group(function () {
    Route::get('data-wilayah-adm', [DataKelurahanController::class, 'dataWilayahAdministratif'])->name('base.data-wilayah-adm');
    Route::get('data-kk', [DataKelurahanController::class, 'dataKK'])->name('base.data-kk');
    Route::get('data-penduduk', [DataKelurahanController::class, 'dataPenduduk'])->name('base.data-penduduk');
    Route::get('data-pekerja', [DataKelurahanController::class, 'dataPekerjaan'])->name('base.data-pekerja');
    Route::get('data-agama', [DataKelurahanController::class, 'dataAgama'])->name('base.data-agama');
    Route::get('data-jk', [DataKelurahanController::class, 'dataJenisKelamin'])->name('base.data-jk');
    Route::get('data-warga-negara', [DataKelurahanController::class, 'dataWargaNegara'])->name('base.data-warga-negara');
    Route::get('buku-profil-kelurahan', [DataKelurahanController::class, 'bukuProfilKelurahan'])->name('base.buku-profil-kelurahan');
    Route::get('buku-pedoman-statistik', [DataKelurahanController::class, 'bukuPedomanStatistik'])->name('base.buku-pedoman-statistik');
    Route::get('metadata', [DataKelurahanController::class, 'metadata'])->name('base.metadata');
});
Route::prefix('kelembagaan')->group(function () {
    Route::get('rtrw', [KelembagaanController::class, 'RtRw'])->name('base.rtrw');
    Route::get('lpmk', [KelembagaanController::class, 'lpmk'])->name('base.lpmk');
    Route::get('fkk', [KelembagaanController::class, 'fkk'])->name('base.fkk');
    Route::get('pkk', [KelembagaanController::class, 'pkk'])->name('base.pkk');
    Route::get('taruna', [KelembagaanController::class, 'taruna'])->name('base.taruna');
    Route::get('bkm', [KelembagaanController::class, 'bkm'])->name('base.bkm');
    Route::get('jppa', [KelembagaanController::class, 'jppa'])->name('base.jppa');
    Route::get('ppl', [KelembagaanController::class, 'ppl'])->name('base.ppl');
    Route::get('ksb', [KelembagaanController::class, 'ksb'])->name('base.ksb');
    Route::get('posbindu', [KelembagaanController::class, 'posbindu'])->name('base.posbindu');
    Route::get('sps', [KelembagaanController::class, 'sps'])->name('base.sps');
    Route::get('fpp', [KelembagaanController::class, 'fpp'])->name('base.fpp');
    Route::get('bsk', [KelembagaanController::class, 'bsk'])->name('base.bsk');
    Route::get('posyandu', [KelembagaanController::class, 'posyandu'])->name('base.posyandu');
    Route::get('informasi-publik', [BaseController::class, 'informasi-publik']);
});

Route::prefix('berita')->group(function () {
    Route::get('berita', [BeritaController::class, 'Berita'])->name('base.berita');
    Route::get('detail-berita/{id}', [BeritaController::class, 'detailBerita'])->name('base.detail-berita');
});
Route::prefix('ppid')->group(function () {
    Route::get('ppid', [LinkppidController::class, 'ppid'])->name('base.ppid');
    Route::get('detail-ppid/{id}', [LinkppidController::class, 'detailPpid'])->name('base.detail-ppid');
});

Route::prefix('gallery')->group(function () {
    Route::get('gallery', [GalleryController::class, 'GalleryKegiatan'])->name('base.gallery');
});

$layanan = Helpers::get_settings('layanan');

if($layanan && $layanan['value'] == 1){
    Route::prefix('layanan')->group(function () {
        Route::get('layanan', [LayananController::class, 'index'])->name('layanan');
        Route::get('status_pengajuan', [LayananController::class, 'status_pengajuan'])->name('status_pengajuan');
        Route::get('ppid', [LinkppidController::class, 'ppid'])->name('ppid');
    });
}

Route::get('login', function(){
    return redirect()->route('admin.login');
})->name('login');


// Route::get('/dashboard', function () {
//     return view('dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::prefix('admin')->group(function () {

    Route::get('login', [pagesController::class, 'loginPage'])->name('admin.login');

    Route::middleware('auth')->group(function () {
        Route::get('/', [DashboardController::class, 'dashboard'])->name('dashboard');
        Route::prefix('users')->group(function () {
            Route::get('/', [userController::class, 'index'])->name('users.index');
            Route::get('change_password', [userController::class, 'change_password'])->name('users.password');
        });
        Route::prefix('news')->group(function () {
            Route::get('/', [NewsController::class, 'index'])->name('news.index');
        });

        Route::prefix('ppid')->group(function () {
            Route::get('/', [PpidController::class, 'index'])->name('ppid.index');
        });

        Route::prefix('pengumuman')->group(function () {
            Route::get('/', [WilayahController::class, 'pengumuman'])->name('pengumuman.index');
        });

        Route::prefix('services')->group(function () {
            Route::get('/', [ServicesController::class, 'index'])->name('services.index');
            Route::get('/update-service/{id}', [ServicesController::class, 'update'])->name('services.update');
            Route::post('/update-service', [ServicesController::class, 'save'])->name('services.update.save');
        });
        Route::prefix('reports')->group(function () {
            Route::get('/', [ServicesController::class, 'report'])->name('report.index');
            Route::get('/surat', [ServicesController::class, 'surat'])->name('report.surat');
            Route::get('/surat/detail/{id}', [ServicesController::class, 'detailSurat'])->name('report.detail');
            Route::get('/surat/generate/{id}', [ServicesController::class, 'generateSurat'])->name('report.generate');
        });
        Route::prefix('configs')->group(function () {
            Route::get('/', [ConfigController::class, 'index'])->name('configs.index');
        });

        Route::prefix('surat')->group(function () {
            Route::get('/', [SuratController::class, 'index'])->name('surat.index');
            Route::get('/tipe', [SuratController::class, 'tipe'])->name('surat.tipe');
            Route::get('/attribute', [SuratController::class, 'attribute'])->name('surat.attribute');
            Route::get('/form_surat/{id}', [SuratController::class, 'form_surat'])->name('surat.form_surat');
        });
        Route::prefix('static')->group(function () {
            Route::get('/', [ConfigController::class, 'static'])->name('static.index');
        });
        Route::prefix('profil')->group(function () {
            Route::get('/', [ProfilController::class, 'index'])->name('profil.index');
        });
        Route::prefix('sejarah')->group(function () {
            Route::get('/', [SejarahController::class, 'index'])->name('sejarah.index');
        });
        Route::prefix('visi')->group(function () {
            Route::get('/', [VisiController::class, 'index'])->name('visi.index');
        });
        Route::prefix('kegiatan')->group(function () {
            Route::get('/', [KegiatanController::class, 'index'])->name('kegiatan.index');
        });
        Route::prefix('struktur')->group(function () {
            Route::get('/', [StructureController::class, 'index'])->name('struktur.index');
        });
        Route::prefix('wilayah')->group(function () {
            Route::get('/', [WilayahController::class, 'index'])->name('wilayah.index');
        });

        Route::prefix('buku_profil')->group(function () {
            Route::get('/', [WilayahController::class, 'buku_profil'])->name('buku_profil.index');
        });

        Route::prefix('metadata')->group(function () {
            Route::get('/', [WilayahController::class, 'metadata'])->name('metadata.index');
        });

        Route::prefix('buku_pedoman')->group(function () {
            Route::get('/', [WilayahController::class, 'buku_pedoman'])->name('buku_pedoman.index');
        });
        Route::prefix('penduduk')->group(function () {
            Route::get('/', [DataKependudukanController::class, 'index'])->name('penduduk.index');
        });
        Route::prefix('pekerjaan')->group(function () {
            Route::get('/', [DataKependudukanController::class, 'pekerjaan'])->name('pekerjaan.index');
        });
        Route::prefix('agama')->group(function () {
            Route::get('/', [DataKependudukanController::class, 'agama'])->name('agama.index');
        });
        Route::prefix('kelamin')->group(function () {
            Route::get('/', [DataKependudukanController::class, 'kelamin'])->name('kelamin.index');
        });
        Route::prefix('negara')->group(function () {
            Route::get('/', [DataKependudukanController::class, 'negara'])->name('negara.index');
        });
        Route::prefix('rtrw')->group(function () {
            Route::get('/', [DataKependudukanController::class, 'rtrw'])->name('rtrw.index');
        });
        Route::prefix('lpmk')->group(function () {
            Route::get('/', [DataKependudukanController::class, 'lpmk'])->name('lpmk.index');
        });
        Route::prefix('fkk')->group(function () {
            Route::get('/', [DataKependudukanController::class, 'fkk'])->name('fkk.index');
        });
        Route::prefix('pkk')->group(function () {
            Route::get('/', [DataKependudukanController::class, 'pkk'])->name('pkk.index');
        });
        Route::prefix('jppa')->group(function () {
            Route::get('/', [DataKependudukanController::class, 'jppa'])->name('jppa.index');
        });
        Route::prefix('taruna')->group(function () {
            Route::get('/', [DataKependudukanController::class, 'taruna'])->name('taruna.index');
        });
        Route::prefix('bkm')->group(function () {
            Route::get('/', [DataKependudukanController::class, 'bkm'])->name('bkm.index');
        });
        Route::prefix('ppl')->group(function () {
            Route::get('/', [DataKependudukanController::class, 'ppl'])->name('ppl.index');
        });
        Route::prefix('ksb')->group(function () {
            Route::get('/', [DataKependudukanController::class, 'ksb'])->name('ksb.index');
        });
        Route::prefix('posbindu')->group(function () {
            Route::get('/', [DataKependudukanController::class, 'posbindu'])->name('posbindu.index');
        });
        Route::prefix('sps')->group(function () {
            Route::get('/', [DataKependudukanController::class, 'sps'])->name('sps.index');
        });
        Route::prefix('fpp')->group(function () {
            Route::get('/', [DataKependudukanController::class, 'fpp'])->name('fpp.index');
        });
        Route::prefix('bsk')->group(function () {
            Route::get('/', [DataKependudukanController::class, 'bsk'])->name('bsk.index');
        });
        Route::prefix('posyandu')->group(function () {
            Route::get('/', [DataKependudukanController::class, 'posyandu'])->name('posyandu.index');
        });
    });
});

require __DIR__ . '/auth.php';
