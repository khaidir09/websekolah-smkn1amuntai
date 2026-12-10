<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\VisiController;
use App\Http\Controllers\SaranController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\AgendaController;
use App\Http\Controllers\BeritaController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\SaranaController;
use App\Http\Controllers\LambangController;
use App\Http\Controllers\SejarahController;
use App\Http\Controllers\DownloadController;
use App\Http\Controllers\KalenderController;
use App\Http\Controllers\PrestasiController;
use App\Http\Controllers\SambutanController;
use App\Http\Controllers\StrukturController;
use App\Http\Controllers\ElearningController;
use App\Http\Controllers\InformasiController;
use App\Http\Controllers\AkreditasiController;
use App\Http\Controllers\TataTertibController;
use App\Http\Controllers\ProgramKeahlianController;
use App\Http\Controllers\TenagaAdministrasiController;
use App\Http\Controllers\Guru\DashboardSiswaController;
use App\Http\Controllers\Guru\DashboardElearningController;
use App\Http\Controllers\Guru\DashboardController as GuruDashboardController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboardController;
use App\Http\Controllers\Admin\DashboardTasController as AdminDashboardTasController;
use App\Http\Controllers\Admin\DashboardGuruController as AdminDashboardGuruController;
use App\Http\Controllers\Admin\DashboardUserController as AdminDashboardUserController;
use App\Http\Controllers\Admin\DashboardVisiController as AdminDashboardVisiController;
use App\Http\Controllers\Admin\DashboardSaranController as AdminDashboardSaranController;
use App\Http\Controllers\Admin\DashboardSiswaController as AdminDashboardSiswaController;
use App\Http\Controllers\Admin\DashboardVideoController as AdminDashboardVideoController;
use App\Http\Controllers\Admin\DashboardAgendaController as AdminDashboardAgendaController;
use App\Http\Controllers\Admin\DashboardBannerController as AdminDashboardBannerController;
use App\Http\Controllers\Admin\DashboardBeritaController as AdminDashboardBeritaController;
use App\Http\Controllers\Admin\DashboardCourseController as AdminDashboardCourseController;
use App\Http\Controllers\Admin\DashboardSaranaController as AdminDashboardSaranaController;
use App\Http\Controllers\TAS\DashboardAkunSayaController as TASDashboardAkunSayaController;
use App\Http\Controllers\Admin\DashboardHistoryController as AdminDashboardHistoryController;
use App\Http\Controllers\Admin\DashboardLambangController as AdminDashboardLambangController;
use App\Http\Controllers\Guru\DashboardAkunSayaController as GuruDashboardAkunSayaController;
use App\Http\Controllers\Admin\DashboardDownloadController as AdminDashboardDownloadController;
use App\Http\Controllers\Admin\DashboardKalenderController as AdminDashboardKalenderController;
use App\Http\Controllers\Admin\DashboardPrestasiController as AdminDashboardPrestasiController;
use App\Http\Controllers\Admin\DashboardSambutanController as AdminDashboardSambutanController;
use App\Http\Controllers\Siswa\DashboardAkunSayaController as SiswaDashboardAkunSayaController;
use App\Http\Controllers\TAS\DashboardFotoProfilController as TASDashboardFotoProfilController;
use App\Http\Controllers\Admin\DashboardClassRoomController as AdminDashboardClassRoomController;
use App\Http\Controllers\Admin\DashboardInformasiController as AdminDashboardInformasiController;
use App\Http\Controllers\Guru\DashboardFotoProfilController as GuruDashboardFotoProfilController;
use App\Http\Controllers\Admin\DashboardKompetensiController as AdminDashboardKompetensiController;
use App\Http\Controllers\Admin\DashboardTataTertibController as AdminDashboardTataTertibController;
use App\Http\Controllers\Siswa\DashboardFotoProfilController as SiswaDashboardFotoProfilController;
use App\Http\Controllers\Admin\DashboardOrganizationController as AdminDashboardOrganizationController;
use App\Http\Controllers\Admin\DashboardTotalStudentController as AdminDashboardTotalStudentController;
use App\Http\Controllers\Admin\DashboardInformasiUmumController as AdminDashboardInformasiUmumController;
use App\Http\Controllers\Admin\DashboardEkstrakurikulerController as AdminDashboardEkstrakurikulerController;
use App\Http\Controllers\Siswa\DashboardInformasiPribadiController as SiswaDashboardInformasiPribadiController;
/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/sambutan-kepala-sekolah', [SambutanController::class, 'index'])->name('sambutan');
Route::get('/tata-tertib-sekolah', [TataTertibController::class, 'index'])->name('tata-tertib');
Route::get('/sejarah-sekolah', [SejarahController::class, 'index'])->name('sejarah');
Route::get('/akreditasi-sekolah', [AkreditasiController::class, 'index'])->name('akreditasi');
Route::get('/visi-misi-sekolah', [VisiController::class, 'index'])->name('visi-misi');
Route::get('/program-keahlian', [ProgramKeahlianController::class, 'index'])->name('program-keahlian');
Route::get('/program-keahlian/{id}/{slug}', [ProgramKeahlianController::class, 'details'])->name('detail-program-keahlian');
Route::get('/lambang-lagu-sekolah', [LambangController::class, 'index'])->name('lambang');
Route::get('/jam-kalender-sekolah', [KalenderController::class, 'index'])->name('kalender');
Route::get('/sarana-prasarana-sekolah', [SaranaController::class, 'index'])->name('sarana');
Route::get('/prestasi-sekolah', [PrestasiController::class, 'index'])->name('prestasi');
Route::get('/tenaga-pendidik', [GuruController::class, 'index'])->name('tenaga-pendidik');
Route::get('/tenaga-administrasi', [TenagaAdministrasiController::class, 'index'])->name('tenaga-administrasi');
Route::get('/struktur-organisasi-sekolah', [StrukturController::class, 'index'])->name('struktur');
Route::get('/e-learning', [CourseController::class, 'index'])->name('e-learning');
Route::get('/e-learning/{id}', [ElearningController::class, 'index'])->middleware(['auth', 'verified'])->name('detail-e-learning');
Route::get('/download', [DownloadController::class, 'index'])->middleware(['auth', 'verified'])->name('download');
Route::get('/informasi-sekolah', [InformasiController::class, 'index'])->name('informasi');
Route::get('/informasi-sekolah/{id}/{slug}', [InformasiController::class, 'details'])->name('detail-informasi');
Route::get('/berita-sekolah', [BeritaController::class, 'index'])->name('berita');
Route::get('/berita-sekolah/{id}/{slug}', [BeritaController::class, 'details'])->name('detail-berita');
Route::get('/agenda-sekolah', [AgendaController::class, 'index'])->name('agenda');
Route::get('/galeri-video', [VideoController::class, 'index'])->name('galeri-video');
Route::get('/galeri-video/{id}/{slug}', [VideoController::class, 'details'])->name('detail-galeri-video');
Route::get('/saran', [SaranController::class, 'index'])->name('saran');
Route::post('/saran', [SaranController::class, 'store'])->name('saran-store');

Route::prefix('admin')->middleware(['auth', 'ensureAdminOrOsis'])->group(function() {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('admin-dashboard');
    Route::resource('informasi', AdminDashboardInformasiController::class);
    Route::resource('berita', AdminDashboardBeritaController::class);
});

Route::prefix('admin')->middleware(['auth', 'ensureUserRole:admin'])->group(function() {
    Route::resource('sejarah', AdminDashboardHistoryController::class);
    Route::resource('prestasi', AdminDashboardPrestasiController::class);
    Route::resource('banner', AdminDashboardBannerController::class);
    Route::resource('agenda', AdminDashboardAgendaController::class);
    Route::resource('mata-pelajaran', AdminDashboardCourseController::class);
    Route::resource('ekstrakurikuler', AdminDashboardEkstrakurikulerController::class);
    Route::resource('download', AdminDashboardDownloadController::class);
    Route::resource('user', AdminDashboardUserController::class);
    Route::resource('guru', AdminDashboardGuruController::class)->except(['create', 'store']);
    Route::resource('siswa', AdminDashboardSiswaController::class)->except(['create', 'store']);
    Route::resource('tas', AdminDashboardTasController::class)->except(['create', 'store']);
    Route::resource('classroom', AdminDashboardClassRoomController::class);
    Route::resource('organisasi', AdminDashboardOrganizationController::class);
    Route::resource('galeri-video', AdminDashboardVideoController::class);
});

Route::prefix('admin')->namespace('Admin')->middleware(['auth', 'ensureUserRole:admin'])->group(function () {
    Route::get('/informasi-umum', [AdminDashboardInformasiUmumController::class, 'index'])->name('dashboard-informasi-umum');

    Route::get('/sambutan-kepsek/{id}', [AdminDashboardSambutanController::class, 'detail'])->name('dashboard-sambutan-detail');
    Route::post('/sambutan-kepsek/{id}', [AdminDashboardSambutanController::class, 'update'])->name('dashboard-sambutan-update');

    Route::get('/tata-tertib/{id}', [AdminDashboardTataTertibController::class, 'detail'])->name('dashboard-tata-tertib-detail');
    Route::post('/tata-tertib/{id}', [AdminDashboardTataTertibController::class, 'update'])->name('dashboard-tata-tertib-update');

    Route::get('/visi-misi/{id}', [AdminDashboardVisiController::class, 'detail'])->name('dashboard-visi-detail');
    Route::post('/visi-misi/{id}', [AdminDashboardVisiController::class, 'update'])->name('dashboard-visi-update');

    Route::get('/statistik-siswa/{id}', [AdminDashboardTotalStudentController::class, 'detail'])->name('dashboard-statistik-detail');
    Route::post('/statistik-siswa/{id}', [AdminDashboardTotalStudentController::class, 'update'])->name('dashboard-statistik-update');

    Route::get('/lambang-lagu', [AdminDashboardLambangController::class, 'index'])->name('dashboard-lambang');
    Route::get('/kalender-akademik', [AdminDashboardKalenderController::class, 'index'])->name('dashboard-kalender');

    Route::get('/sarana', [AdminDashboardSaranaController::class, 'index'])->name('dashboard-sarana');
    Route::get('/sarana/create', [AdminDashboardSaranaController::class, 'create'])->name('dashboard-sarana-create');
    Route::post('/sarana', [AdminDashboardSaranaController::class, 'store'])->name('dashboard-sarana-store');

    Route::get('/sarana/{id}', [AdminDashboardSaranaController::class, 'details'])->name('dashboard-sarana-details');
    Route::post('/sarana/{id}', [AdminDashboardSaranaController::class, 'update'])->name('dashboard-sarana-update');

    Route::post('/sarana/gallery/upload', [AdminDashboardSaranaController::class, 'uploadGallery'])->name('dashboard-sarana-gallery-upload');
    Route::delete('/sarana/gallery/{id}', [AdminDashboardSaranaController::class, 'deleteGallery'])->name('dashboard-sarana-gallery-delete');
    Route::delete('/sarana-delete/{id}', [AdminDashboardSaranaController::class, 'destroy'])->name('dashboard-sarana-delete-all');

    Route::get('/kompetensi', [AdminDashboardKompetensiController::class, 'index'])->name('dashboard-kompetensi');
    Route::get('/kompetensi/create', [AdminDashboardKompetensiController::class, 'create'])->name('dashboard-kompetensi-create');
    Route::post('/kompetensi', [AdminDashboardKompetensiController::class, 'store'])->name('dashboard-kompetensi-store');

    Route::get('/kompetensi/{id}', [AdminDashboardKompetensiController::class, 'details'])->name('dashboard-kompetensi-details');
    Route::post('/kompetensi/{id}', [AdminDashboardKompetensiController::class, 'update'])->name('dashboard-kompetensi-update');

    Route::get('/saran', [AdminDashboardSaranController::class, 'index'])->name('dashboard-saran-index');
    Route::delete('/saran/{id}', [AdminDashboardSaranController::class, 'destroy'])->name('dashboard-saran-destroy');

    Route::post('/kompetensi/gallery/upload', [AdminDashboardKompetensiController::class, 'uploadGambar'])->name('dashboard-kompetensi-gallery-upload');
    Route::delete('/kompetensi/gallery/{id}', [AdminDashboardKompetensiController::class, 'deleteGambar'])->name('dashboard-kompetensi-gallery-delete');
    Route::delete('/kompetensi-delete/{id}', [AdminDashboardKompetensiController::class, 'destroy'])->name('dashboard-kompetensi-delete-all');
});

Route::prefix('guru')->middleware(['auth', 'ensureGuruStatus:Guru'])->group(function () {
    Route::resource('elearning', DashboardElearningController::class);
    Route::resource('siswa-kelas', DashboardSiswaController::class)->only(['index', 'edit']);
});

Route::prefix('guru')->namespace('Guru')->middleware(['auth', 'ensureGuruStatus:Guru'])->group(function () {
    Route::get('/akun-saya', [GuruDashboardAkunSayaController::class, 'akunsaya'])->name('dashboard-akun-saya');
    Route::post('/akun-saya/{redirect}', [GuruDashboardAkunSayaController::class, 'update'])->where('redirect', '[0-9]+')->name('dashboard-akun-saya-update');
    Route::get('/foto-profil', [GuruDashboardFotoProfilController::class, 'fotoprofil'])->name('dashboard-foto-profil');
    Route::post('/foto-profil/{redirect}', [GuruDashboardFotoProfilController::class, 'update'])->where('redirect', 'dashboard-foto-profil')->name('dashboard-foto-profil-update');
});

Route::prefix('TAS')->namespace('TAS')->middleware(['auth', 'ensureStaffStatus:TAS'])->group(function () {
    Route::get('/akun-saya', [TASDashboardAkunSayaController::class, 'akunsaya'])->name('tas-akun-saya');
    Route::post('/akun-saya/{redirect}', [TASDashboardAkunSayaController::class, 'update'])->where('redirect', '[0-9]+')->name('tas-akun-saya-update');
    Route::get('/foto-profil', [TASDashboardFotoProfilController::class, 'fotoprofil'])->name('tas-foto-profil');
    Route::post('/foto-profil/{redirect}', [TASDashboardFotoProfilController::class, 'update'])->where('redirect', 'tas-foto-profil')->name('tas-foto-profil-update');
});

Route::prefix('siswa')->namespace('Siswa')->middleware(['auth', 'ensureSiswaStatus:Siswa', 'verified'])->group(function () {
    Route::get('/dashboard', [SiswaDashboardController::class, 'index'])->name('siswa-dashboard');
    Route::get('/akun-saya', [SiswaDashboardAkunSayaController::class, 'akunsaya'])->name('siswa-akun-saya');
    Route::post('/akun-saya/{redirect}', [SiswaDashboardAkunSayaController::class, 'update'])->where('redirect', '[0-9]+')->name('siswa-akun-saya-update');
    Route::get('/informasi-pribadi', [SiswaDashboardInformasiPribadiController::class, 'informasipribadi'])->name('siswa-informasi-pribadi');
    Route::post('/informasi-pribadi/{redirect}', [SiswaDashboardInformasiPribadiController::class, 'update'])->where('redirect', '[0-9]+')->name('siswa-informasi-pribadi-update');
    Route::get('/foto-profil', [SiswaDashboardFotoProfilController::class, 'fotoprofil'])->name('siswa-foto-profil');
    Route::post('/foto-profil/{redirect}', [SiswaDashboardFotoProfilController::class, 'update'])->where('redirect', 'siswa-foto-profil')->name('siswa-foto-profil-update');
});

require __DIR__ . '/auth.php';
