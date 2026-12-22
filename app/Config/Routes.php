<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */
$routes->get('/', 'Users\UsersController::index');
// $routes->get('/mitra_pengajar', 'Users\UsersController::mitra_pengajar');
// $routes->get('/peserta_didik', 'Users\UsersController::peserta_didik');
$routes->get('/daftar_mitra_pengajar', 'Users\UsersController::daftar_mitra');
$routes->get('/daftar_peserta_didik', 'Users\UsersController::daftar_peserta_didik');
$routes->post('/daftar_mitra_pengajar/insert', 'Users\UsersController::daftar_mitra_pengajar');
$routes->post('/daftar_peserta_didik/insert', 'Users\UsersController::daftar_peserta');

$routes->get('/daftar_ahl', 'Users\UsersController::daftar_ahl');
$routes->get('/daftar_ahl/getJumlahPertemuan', 'Users\UsersController::getJumlahPertemuan');
$routes->post('/daftar_peserta_ahl/insert', 'Users\UsersController::daftar_peserta_ahl');

$routes->get('/profil', 'Users\ProfilController::index');
$routes->get('/program_belajar', 'Users\ProgramBelajarController::index');
$routes->get('/materi_belajar', 'Users\MateriBelajarController::index');
$routes->get('/getMateriBelajar', 'Users\MateriBelajarController::getMateriBelajar');
$routes->get('/download_invoice_peserta_ahl/pdf/(:any)', 'PDF\PdfController::download_invoice_peserta_ahl/$1');
$routes->get('/download_slip_gaji/pdf/(:any)', 'PDF\PdfController::download_slip_gaji_ahl/$1');
// AP
$routes->get('/download_invoice_peserta/pdf/(:any)', 'PDF\PdfController::download_invoice_peserta/$1');
$routes->get('/download_slip_gaji_ap/pdf/(:any)', 'PDF\PdfController::download_slip_gaji_ap/$1');

$routes->group('admin', static function ($routes) {
    $routes->get('dashboard', 'Admin\DashboardController::index');

    $routes->get('role_management', 'Admin\RoleManagementController::index');
    $routes->post('role_management/insert', 'Admin\RoleManagementController::insert');
    $routes->get('role_management/edit', 'Admin\RoleManagementController::edit');
    $routes->post('role_management/update', 'Admin\RoleManagementController::update');
    $routes->post('role_management/delete', 'Admin\RoleManagementController::delete');

    $routes->get('jenis_media_belajar', 'Admin\JenisMediaBelajarController::index');
    $routes->post('jenis_media_belajar/insert', 'Admin\JenisMediaBelajarController::insert');
    $routes->get('jenis_media_belajar/edit', 'Admin\JenisMediaBelajarController::edit');
    $routes->post('jenis_media_belajar/update', 'Admin\JenisMediaBelajarController::update');
    $routes->post('jenis_media_belajar/delete', 'Admin\JenisMediaBelajarController::delete');

    $routes->get('status_invoice', 'Admin\StatusInvoiceController::index');
    $routes->post('status_invoice/insert', 'Admin\StatusInvoiceController::insert');
    $routes->get('status_invoice/edit', 'Admin\StatusInvoiceController::edit');
    $routes->post('status_invoice/update', 'Admin\StatusInvoiceController::update');
    $routes->post('status_invoice/delete', 'Admin\StatusInvoiceController::delete');

    $routes->get('user_management', 'Admin\UserManagementController::index');
    $routes->post('user_management/insert', 'Admin\UserManagementController::insert');
    $routes->get('user_management/getMitra', 'Admin\UserManagementController::getMitra');
    $routes->get('user_management/edit', 'Admin\UserManagementController::edit');
    $routes->post('user_management/update', 'Admin\UserManagementController::update');
    $routes->post('user_management/delete', 'Admin\UserManagementController::delete');

    $routes->get('klaim_media_belajar', 'Admin\KlaimMediaPesertaController::index');
    $routes->post('klaim_media_belajar/insert', 'Admin\KlaimMediaPesertaController::insert');
    $routes->get('klaim_media_belajar/edit', 'Admin\KlaimMediaPesertaController::edit');
    $routes->post('klaim_media_belajar/update', 'Admin\KlaimMediaPesertaController::update');
    $routes->post('klaim_media_belajar/delete', 'Admin\KlaimMediaPesertaController::delete');
    $routes->post('klaim_media_belajar/getDataHargaMedia', 'Admin\KlaimMediaPesertaController::getDataHargaMedia');
    $routes->post('klaim_media_belajar/update_media_belajar', 'Admin\KlaimMediaPesertaController::update_media');
    $routes->post('klaim_media_belajar/cek_media_belajar', 'Admin\KlaimMediaPesertaController::cek_media_perbulan');

    $routes->get('klaim_lain_lain', 'Admin\KlaimLainLainMitraController::index');
    $routes->post('klaim_lain_lain/insert', 'Admin\KlaimLainLainMitraController::insert');
    $routes->get('klaim_lain_lain/edit', 'Admin\KlaimLainLainMitraController::edit');
    $routes->post('klaim_lain_lain/update', 'Admin\KlaimLainLainMitraController::update');
    $routes->post('klaim_lain_lain/delete', 'Admin\KlaimLainLainMitraController::delete');
    $routes->post('klaim_lain_lain/getLainLain', 'Admin\KlaimLainLainMitraController::getLainLain');
    $routes->post('klaim_lain_lain/lain_lain_perbulan', 'Admin\KlaimLainLainMitraController::getLainLainPerbulan');
    $routes->post('klaim_lain_lain/update_lain_lain', 'Admin\KlaimLainLainMitraController::update_lain_lain');


    $routes->get('harga', 'Admin\HargaController::index');
    $routes->post('harga/update_harga', 'Admin\HargaController::update_harga');
    $routes->post('harga/insert', 'Admin\HargaController::insert');
    $routes->get('harga/edit', 'Admin\HargaController::edit');
    $routes->post('harga/update', 'Admin\HargaController::update');
    $routes->post('harga/delete', 'Admin\HargaController::delete');
    $routes->post('harga/getDataHarga', 'Admin\HargaController::getDataHarga');
    $routes->post('harga/harga_perbulan', 'Admin\HargaController::harga_perbulan');

    $routes->get('kelompok', 'Admin\KelompokController::index');
    $routes->post('kelompok/insert', 'Admin\KelompokController::insert');
    $routes->get('kelompok/view/(:any)', 'Admin\KelompokController::views/$1');
    $routes->get('kelompok/edit', 'Admin\KelompokController::edit');
    $routes->post('kelompok/update', 'Admin\KelompokController::update');
    $routes->post('kelompok/delete', 'Admin\KelompokController::delete');

    $routes->get('paket_belajar', 'Admin\PaketBelajarController::index');
    $routes->post('paket_belajar/insert', 'Admin\PaketBelajarController::insert');
    $routes->get('paket_belajar/edit', 'Admin\PaketBelajarController::edit');
    $routes->post('paket_belajar/update', 'Admin\PaketBelajarController::update');
    $routes->post('paket_belajar/delete', 'Admin\PaketBelajarController::delete');

    $routes->get('program_belajar', 'Admin\ProgramBelajarController::index');
    $routes->post('program_belajar/insert', 'Admin\ProgramBelajarController::insert');
    $routes->get('program_belajar/edit', 'Admin\ProgramBelajarController::edit');
    $routes->post('program_belajar/update', 'Admin\ProgramBelajarController::update');
    $routes->post('program_belajar/delete', 'Admin\ProgramBelajarController::delete');

    $routes->get('alat_pengajaran', 'Admin\AlatPengajaranController::index');
    $routes->post('alat_pengajaran/insert', 'Admin\AlatPengajaranController::insert');
    $routes->get('alat_pengajaran/edit', 'Admin\AlatPengajaranController::edit');
    $routes->post('alat_pengajaran/update', 'Admin\AlatPengajaranController::update');
    $routes->post('alat_pengajaran/delete', 'Admin\AlatPengajaranController::delete');

    $routes->get('alat_tim', 'Admin\AlatTimController::index');
    $routes->post('alat_tim/insert', 'Admin\AlatTimController::insert');
    $routes->get('alat_tim/edit', 'Admin\AlatTimController::edit');
    $routes->post('alat_tim/update', 'Admin\AlatTimController::update');
    $routes->post('alat_tim/delete', 'Admin\AlatTimController::delete');

    $routes->get('materi_belajar', 'Admin\MateriBelajarController::index');
    $routes->post('materi_belajar/insert', 'Admin\MateriBelajarController::insert');
    $routes->get('materi_belajar/edit', 'Admin\MateriBelajarController::edit');
    $routes->post('materi_belajar/update', 'Admin\MateriBelajarController::update');
    $routes->post('materi_belajar/delete', 'Admin\MateriBelajarController::delete');

    $routes->get('status_pengajar', 'Admin\StatusPengajarController::index');
    $routes->post('status_pengajar/insert', 'Admin\StatusPengajarController::insert');
    $routes->get('status_pengajar/edit', 'Admin\StatusPengajarController::edit');
    $routes->post('status_pengajar/update', 'Admin\StatusPengajarController::update');
    $routes->post('status_pengajar/delete', 'Admin\StatusPengajarController::delete');

    $routes->get('hari_belajar', 'Admin\HariBelajarController::index');
    $routes->post('hari_belajar/insert', 'Admin\HariBelajarController::insert');
    $routes->get('hari_belajar/edit', 'Admin\HariBelajarController::edit');
    $routes->post('hari_belajar/update', 'Admin\HariBelajarController::update');
    $routes->post('hari_belajar/delete', 'Admin\HariBelajarController::delete');

    $routes->get('jadwal_tetap', 'Admin\JadwalTetapController::index');
    $routes->post('jadwal_tetap/insert', 'Admin\JadwalTetapController::insert');
    $routes->get('jadwal_tetap/edit', 'Admin\JadwalTetapController::edit');
    $routes->post('jadwal_tetap/update', 'Admin\JadwalTetapController::update');
    $routes->post('jadwal_tetap/delete', 'Admin\JadwalTetapController::delete');
    $routes->get('jadwal_tetap/getPesertaDidik', 'Admin\JadwalTetapController::getPesertaDidik');

    $routes->get('data_pengajar', 'Admin\PengajarController::index');
    $routes->get('data_pengajar/ulang_tahun', 'Admin\PengajarController::ulang_tahun');
    $routes->post('data_pengajar/data_ulang_tahun_mitra', 'Admin\PengajarController::data_ulang_tahun_mitra');
    $routes->post('data_pengajar/insert', 'Admin\PengajarController::insert');
    $routes->get('data_pengajar/edit', 'Admin\PengajarController::edit');
    $routes->post('data_pengajar/update', 'Admin\PengajarController::update');
    $routes->post('data_pengajar/delete', 'Admin\PengajarController::delete');
    $routes->get('data_pengajar/view/(:any)', 'Admin\PengajarController::view/$1');

    $routes->get('kontrak_mitra', 'Admin\KontrakMitraController::index');
    $routes->post('kontrak_mitra/insert', 'Admin\KontrakMitraController::insert');
    $routes->get('kontrak_mitra/edit', 'Admin\KontrakMitraController::edit');
    $routes->post('kontrak_mitra/update', 'Admin\KontrakMitraController::update');
    $routes->post('kontrak_mitra/delete', 'Admin\KontrakMitraController::delete');
    $routes->post('kontrak_mitra/kontrak_perbulan', 'Admin\KontrakMitraController::kontrak_perbulan');

    $routes->get('harga_mitra', 'Admin\HargaMitraController::index');
    $routes->post('harga_mitra/insert', 'Admin\HargaMitraController::insert');
    $routes->get('harga_mitra/edit', 'Admin\HargaMitraController::edit');
    $routes->post('harga_mitra/update', 'Admin\HargaMitraController::update');
    $routes->post('harga_mitra/delete', 'Admin\HargaMitraController::delete');
    $routes->get('harga_mitra/getPesertaDidik', 'Admin\HargaMitraController::getPesertaDidik');
    $routes->post('harga_mitra/update_harga', 'Admin\HargaMitraController::update_harga');
    $routes->post('harga_mitra/harga_perbulan', 'Admin\HargaMitraController::harga_perbulan');

    $routes->get('status_murid', 'Admin\StatusMuridController::index');
    $routes->post('status_murid/insert', 'Admin\StatusMuridController::insert');
    $routes->get('status_murid/edit', 'Admin\StatusMuridController::edit');
    $routes->post('status_murid/update', 'Admin\StatusMuridController::update');
    $routes->post('status_murid/delete', 'Admin\StatusMuridController::delete');

    $routes->get('data_murid', 'Admin\MuridController::index');
    $routes->get('data_murid/getMateriBelajar', 'Admin\MuridController::getMateriBelajar');
    $routes->post('data_murid/insert', 'Admin\MuridController::insert');
    $routes->get('data_murid/edit', 'Admin\MuridController::edit');
    $routes->post('data_murid/update', 'Admin\MuridController::update');
    $routes->post('data_murid/delete', 'Admin\MuridController::delete');
    $routes->get('data_murid/ulang_tahun_murid', 'Admin\MuridController::ulang_tahun');
    $routes->post('data_murid/data_ulang_tahun_murid', 'Admin\MuridController::data_ulang_tahun_murid');
    $routes->get('data_murid/view/(:any)', 'Admin\MuridController::view/$1');

    $routes->get('kontrak_peserta', 'Admin\KontrakPesertaController::index');
    $routes->post('kontrak_peserta/insert', 'Admin\KontrakPesertaController::insert');
    $routes->get('kontrak_peserta/edit', 'Admin\KontrakPesertaController::edit');
    $routes->post('kontrak_peserta/update', 'Admin\KontrakPesertaController::update');
    $routes->post('kontrak_peserta/delete', 'Admin\KontrakPesertaController::delete');
    $routes->post('kontrak_peserta/kontrak_perbulan', 'Admin\KontrakPesertaController::kontrak_perbulan');

    $routes->get('kelompok_belajar', 'Admin\KelompokBelajarController::index');
    $routes->post('kelompok_belajar/insert', 'Admin\KelompokBelajarController::insert');
    $routes->get('kelompok_belajar/edit', 'Admin\KelompokBelajarController::edit');
    $routes->post('kelompok_belajar/update', 'Admin\KelompokBelajarController::update');
    $routes->post('kelompok_belajar/delete', 'Admin\KelompokBelajarController::delete');

    $routes->get('pembimbing', 'Admin\PembimbingController::index');
    $routes->post('pembimbing/insert', 'Admin\PembimbingController::insert');
    $routes->get('pembimbing/edit', 'Admin\PembimbingController::edit');
    $routes->post('pembimbing/update', 'Admin\PembimbingController::update');
    $routes->post('pembimbing/delete', 'Admin\PembimbingController::delete');

    $routes->get('presensi', 'Admin\PresensiController::index');
    $routes->post('presensi/insert', 'Admin\PresensiController::insert');
    $routes->get('presensi/edit', 'Admin\PresensiController::edit');
    $routes->post('presensi/update', 'Admin\PresensiController::update');
    $routes->post('presensi/delete', 'Admin\PresensiController::delete');
    $routes->get('presensi/getPesertaDidik', 'Admin\PresensiController::getPesertaDidik');

    $routes->get('presensi_harian', 'Admin\PresensiController::presensi_harian');
    $routes->get('presensi_bulanan', 'Admin\PresensiController::presensi_bulanan');
    $routes->get('presensi_ideal_bulanan', 'Admin\PresensiController::presensi_ideal_bulanan');
    $routes->get('presensi/getPresensiPerbulan', 'Admin\PresensiController::getPresensiPerbulan');
    $routes->get('presensi/getPresensiIdealPerbulan', 'Admin\PresensiController::getPresensiIdealPerbulan');

    // Kategori APR Controller
    $routes->get('kategori_apr', 'Admin\KategoriAPRController::index');
    $routes->post('kategori_apr/insert', 'Admin\KategoriAPRController::insert');
    $routes->get('kategori_apr/edit', 'Admin\KategoriAPRController::edit');
    $routes->post('kategori_apr/update', 'Admin\KategoriAPRController::update');
    $routes->post('kategori_apr/delete', 'Admin\KategoriAPRController::delete');

    $routes->get('skala_nilai_apr', 'Admin\SkalaNilaiAPRController::index');
    $routes->post('skala_nilai_apr/insert', 'Admin\SkalaNilaiAPRController::insert');
    $routes->get('skala_nilai_apr/edit', 'Admin\SkalaNilaiAPRController::edit');
    $routes->post('skala_nilai_apr/update', 'Admin\SkalaNilaiAPRController::update');
    $routes->post('skala_nilai_apr/delete', 'Admin\SkalaNilaiAPRController::delete');

    // Standar Predikat APR Controller
    $routes->get('standar_predikat', 'Admin\StandarPredikatAPRController::index');
    $routes->post('standar_predikat/insert', 'Admin\StandarPredikatAPRController::insert');
    $routes->get('standar_predikat/edit', 'Admin\StandarPredikatAPRController::edit');
    $routes->post('standar_predikat/update', 'Admin\StandarPredikatAPRController::update');
    $routes->post('standar_predikat/delete', 'Admin\StandarPredikatAPRController::delete');

    $routes->get('absensi', 'Admin\AbsensiController::index');
    $routes->post('absensi/insert', 'Admin\AbsensiController::insert');
    $routes->get('absensi/edit', 'Admin\AbsensiController::edit');
    $routes->post('absensi/update', 'Admin\AbsensiController::update');
    $routes->post('absensi/delete', 'Admin\AbsensiController::delete');
    $routes->get('absensi/getPesertaDidik', 'Admin\AbsensiController::getPesertaDidik');

    $routes->get('invoice', 'Admin\InvoiceController::index');
    $routes->get('invoice/cetak_invoice/(:any)', 'Admin\InvoiceController::cetak_invoice/$1');
    $routes->post('invoice/cek_invoice', 'Admin\InvoiceController::cek_invoice');
    $routes->get('invoice/getPesertaDidik', 'Admin\InvoiceController::getPesertaDidik');
    $routes->get('invoice/getHargaPeserta', 'Admin\InvoiceController::getHargaPeserta');

    $routes->get('invoice_mitra', 'Admin\InvoiceMitraController::index');
    // $routes->post('invoice_mitra/cek_invoice', 'Admin\InvoiceMitraController::cek_invoice');
    $routes->post('invoice_mitra/cek_invoice', 'Admin\InvoiceMitraController::getInvoiceMitra');
    $routes->get('invoice_mitra/getPesertaDidik', 'Admin\InvoiceMitraController::getPesertaDidik');

    // invoice orang tua
    // $routes->get('cetak_invoice/pdf', 'PDF\PdfController::index');
    $routes->get('cetak_invoice/pdf/(:any)', 'PDF\PdfController::invoice_peserta_didik/$1');
    // invoice mitra
    $routes->get('invoice_mitra/pdf/(:any)', 'PDF\PdfController::mitra/$1');

    // Testtimonial
    $routes->get('testimonial', 'Admin\TestimonialController::index');
    $routes->post('testimonial/insert', 'Admin\TestimonialController::insert');
    $routes->get('testimonial/edit', 'Admin\TestimonialController::edit');
    $routes->post('testimonial/update', 'Admin\TestimonialController::update');
    $routes->post('testimonial/delete', 'Admin\TestimonialController::delete');

    // AHL
    // layanan AHL
    $routes->get('layanan', 'Ahl\LayananAHLController::index');
    $routes->post('layanan/insert', 'Ahl\LayananAHLController::insert');
    $routes->get('layanan/edit', 'Ahl\LayananAHLController::edit');
    $routes->post('layanan/update', 'Ahl\LayananAHLController::update');
    $routes->post('layanan/delete', 'Ahl\LayananAHLController::delete');

    // Jenis Pekerjaan
    $routes->get('jenis_pekerjaan', 'Ahl\JenisPekerjaanController::index');
    $routes->post('jenis_pekerjaan/insert', 'Ahl\JenisPekerjaanController::insert');
    $routes->get('jenis_pekerjaan/edit', 'Ahl\JenisPekerjaanController::edit');
    $routes->post('jenis_pekerjaan/update', 'Ahl\JenisPekerjaanController::update');
    $routes->post('jenis_pekerjaan/delete', 'Ahl\JenisPekerjaanController::delete');

    // Jam Masuk AHL
    $routes->get('jam_masuk_ahl', 'Ahl\JamMasukAhlController::index');
    $routes->post('jam_masuk_ahl/insert', 'Ahl\JamMasukAhlController::insert');
    $routes->get('jam_masuk_ahl/edit', 'Ahl\JamMasukAhlController::edit');
    $routes->post('jam_masuk_ahl/update', 'Ahl\JamMasukAhlController::update');
    $routes->post('jam_masuk_ahl/delete', 'Ahl\JamMasukAhlController::delete');

    // Status Presensi
    $routes->get('status_presensi', 'Ahl\StatusPresensiController::index');
    $routes->post('status_presensi/insert', 'Ahl\StatusPresensiController::insert');
    $routes->get('status_presensi/edit', 'Ahl\StatusPresensiController::edit');
    $routes->post('status_presensi/update', 'Ahl\StatusPresensiController::update');
    $routes->post('status_presensi/delete', 'Ahl\StatusPresensiController::delete');

    // Lokasi
    $routes->get('lokasi', 'Ahl\LokasiController::index');
    $routes->post('lokasi/insert', 'Ahl\LokasiController::insert');
    $routes->get('lokasi/edit', 'Ahl\LokasiController::edit');
    $routes->post('lokasi/update', 'Ahl\LokasiController::update');
    $routes->post('lokasi/delete', 'Ahl\LokasiController::delete');

    // Mitra Ahl 
    $routes->get('mitra_ahl', 'Ahl\MitraPengajarAhlController::index');
    $routes->post('mitra_ahl/insert', 'Ahl\MitraPengajarAhlController::insert');
    $routes->get('mitra_ahl/edit', 'Ahl\MitraPengajarAhlController::edit');
    $routes->post('mitra_ahl/update', 'Ahl\MitraPengajarAhlController::update');
    $routes->post('mitra_ahl/delete', 'Ahl\MitraPengajarAhlController::delete');

    // Mitra Ahl 
    $routes->get('kontrak_mitra_ahl', 'Ahl\KontrakMitraAhlController::index');
    $routes->post('kontrak_mitra_ahl/insert', 'Ahl\KontrakMitraAhlController::insert');
    $routes->get('kontrak_mitra_ahl/edit', 'Ahl\KontrakMitraAhlController::edit');
    $routes->post('kontrak_mitra_ahl/update', 'Ahl\KontrakMitraAhlController::update');
    $routes->post('kontrak_mitra_ahl/delete', 'Ahl\KontrakMitraAhlController::delete');
    $routes->post('kontrak_mitra_ahl/kontrak_perbulan', 'Ahl\KontrakMitraAhlController::kontrak_perbulan');

    // Presensi AHL
    $routes->get('presensi_ahl', 'Ahl\PresensiAhlController::index');
    $routes->post('presensi_ahl/insert', 'Ahl\PresensiAhlController::insert');
    $routes->get('presensi_ahl/edit', 'Ahl\PresensiAhlController::edit');
    $routes->post('presensi_ahl/update', 'Ahl\PresensiAhlController::update');
    $routes->post('presensi_ahl/delete', 'Ahl\PresensiAhlController::delete');

    $routes->get('presensi_ahl_harian', 'Ahl\PresensiAhlController::presensi_harian');
    $routes->get('presensi_ahl_bulanan', 'Ahl\PresensiAhlController::presensi_bulanan');
    $routes->get('presensi_ahl/getPresensiPerbulan', 'Ahl\PresensiAhlController::getPresensiPerbulan');

    $routes->get('absensi_ahl', 'Ahl\AbsensiAHLController::index');
    $routes->post('absensi_ahl/insert', 'Ahl\AbsensiAHLController::insert');
    $routes->get('absensi_ahl/edit', 'Ahl\AbsensiAHLController::edit');
    $routes->post('absensi_ahl/update', 'Ahl\AbsensiAHLController::update');
    $routes->post('absensi_ahl/delete', 'Ahl\AbsensiAHLController::delete');
    $routes->get('absensi_ahl/getAbsensiMitraAhl', 'Ahl\AbsensiAHLController::getAbsensiMitraAhl');

    // Program AHL
    $routes->get('program_ahl', 'Ahl\ProgramAHLController::index');
    $routes->post('program_ahl/insert', 'Ahl\ProgramAHLController::insert');
    $routes->get('program_ahl/edit', 'Ahl\ProgramAHLController::edit');
    $routes->post('program_ahl/update', 'Ahl\ProgramAHLController::update');
    $routes->post('program_ahl/delete', 'Ahl\ProgramAHLController::delete');

    // Pendidikan AHL
    $routes->get('pendidikan', 'Ahl\TingkatPendidikanController::index');
    $routes->post('pendidikan/insert', 'Ahl\TingkatPendidikanController::insert');
    $routes->get('pendidikan/edit', 'Ahl\TingkatPendidikanController::edit');
    $routes->post('pendidikan/update', 'Ahl\TingkatPendidikanController::update');
    $routes->post('pendidikan/delete', 'Ahl\TingkatPendidikanController::delete');

    // Peserta Didik
    $routes->get('peserta_ahl', 'Ahl\PesertaDidikAhlController::index');
    $routes->get('peserta_ahl/getProfil/(:any)', 'Ahl\PesertaDidikAhlController::getProfil/$1');
    $routes->post('peserta_ahl/getPesertaAhl', 'Ahl\PesertaDidikAhlController::getPesertaAhl');
    $routes->post('peserta_ahl/insert', 'Ahl\PesertaDidikAhlController::insert');
    $routes->get('peserta_ahl/edit', 'Ahl\PesertaDidikAhlController::edit');
    $routes->post('peserta_ahl/update', 'Ahl\PesertaDidikAhlController::update');
    $routes->get('peserta_ahl/ulang_tahun_murid', 'Ahl\PesertaDidikAhlController::ulang_tahun');
    $routes->post('peserta_ahl/data_ulang_tahun_murid', 'Ahl\PesertaDidikAhlController::data_ulang_tahun_murid');
    $routes->post('peserta_ahl/delete', 'Ahl\PesertaDidikAhlController::delete');

    $routes->get('peserta_ahl/export/(:any)', 'PDF\PdfController::export_biodata_ahl/$1');

    // price_list
    $routes->get('price_list_ahl', 'Ahl\PriceListController::index');
    $routes->post('price_list_ahl/getPriceList', 'Ahl\PriceListController::getPriceList');
    $routes->post('price_list_ahl/insert', 'Ahl\PriceListController::insert');
    $routes->get('price_list_ahl/edit', 'Ahl\PriceListController::edit');
    $routes->post('price_list_ahl/update', 'Ahl\PriceListController::update');
    $routes->post('price_list_ahl/delete', 'Ahl\PriceListController::delete');

    // price_list
    $routes->get('lain_lain_peserta_ahl', 'Ahl\LainLainPesertaAHLController::index');
    $routes->post('lain_lain_peserta_ahl/getLainLain', 'Ahl\LainLainPesertaAHLController::getLainLain');
    $routes->post('lain_lain_peserta_ahl/insert', 'Ahl\LainLainPesertaAHLController::insert');
    $routes->get('lain_lain_peserta_ahl/edit', 'Ahl\LainLainPesertaAHLController::edit');
    $routes->post('lain_lain_peserta_ahl/update', 'Ahl\LainLainPesertaAHLController::update');
    $routes->post('lain_lain_peserta_ahl/delete', 'Ahl\LainLainPesertaAHLController::delete');

    $routes->post('lain_lain_peserta_ahl/update_lain_lain', 'Ahl\LainLainPesertaAHLController::update_lain_lain');

    // price_list
    $routes->get('invoice_peserta_ahl', 'Ahl\InvoicePesertaController::index');
    $routes->get('invoice_peserta_ahl/cek_invoice', 'Ahl\InvoicePesertaController::cek_invoice');
    $routes->post('invoice_peserta_ahl/getPriceList', 'Ahl\InvoicePesertaController::getPriceList');
    $routes->post('invoice_peserta_ahl/insert', 'Ahl\InvoicePesertaController::insert');
    $routes->get('invoice_peserta_ahl/edit', 'Ahl\InvoicePesertaController::edit');
    $routes->post('invoice_peserta_ahl/update', 'Ahl\InvoicePesertaController::update');
    $routes->post('invoice_peserta_ahl/delete', 'Ahl\InvoicePesertaController::delete');

    $routes->get('invoice_peserta_ahl/pdf/(:any)', 'PDF\PdfController::pesdik_ahl/$1');



    // invoice mitra AHL
    $routes->get('invoice_mitra_ahl', 'Ahl\InvoiceMitraAhlController::index');
    $routes->post('invoice_mitra_ahl/cek_invoice', 'Ahl\InvoiceMitraAhlController::cek_invoice');
    $routes->post('invoice_mitra_ahl/insert', 'Ahl\InvoiceMitraAhlController::insert');
    $routes->get('invoice_mitra_ahl/edit', 'Ahl\InvoiceMitraAhlController::edit');
    $routes->post('invoice_mitra_ahl/update', 'Ahl\InvoiceMitraAhlController::update');
    $routes->post('invoice_mitra_ahl/delete', 'Ahl\InvoiceMitraAhlController::delete');

    $routes->get('invoice_mitra_ahl/pdf/(:any)', 'PDF\PdfController::mitra_ahl/$1');

    // INVOICE Peserta Ahl
    $routes->get('invoice_peserta_ahl', 'Ahl\InvoicePesertaController::index');
    $routes->post('invoice_peserta_ahl/cek_invoice', 'Ahl\InvoicePesertaController::cek_invoice');

    // Upah Mitra
    $routes->get('upah_mitra_ahl', 'Ahl\UpahMitraController::index');
    $routes->post('upah_mitra_ahl/getUpahAhl', 'Ahl\UpahMitraController::getUpahAhl');
    $routes->post('upah_mitra_ahl/insert', 'Ahl\UpahMitraController::insert');
    $routes->get('upah_mitra_ahl/edit', 'Ahl\UpahMitraController::edit');
    $routes->post('upah_mitra_ahl/update_harga', 'Ahl\UpahMitraController::update_harga');
    $routes->post('upah_mitra_ahl/update', 'Ahl\UpahMitraController::update');
    $routes->post('upah_mitra_ahl/delete', 'Ahl\UpahMitraController::delete');
    $routes->post('upah_mitra_ahl/cek_upah_perbulan', 'Ahl\UpahMitraController::upah_perbulan');

    // KUISIONER RANGKING
    $routes->get('kuisioner_rangking', 'Admin\KuisionerController::index');
    $routes->post('kuisioner_rangking/insert', 'Admin\KuisionerController::insert');
    $routes->get('kuisioner_rangking/edit', 'Admin\KuisionerController::edit');
    $routes->post('kuisioner_rangking/update', 'Admin\KuisionerController::update');
    $routes->post('kuisioner_rangking/delete', 'Admin\KuisionerController::delete');

    // KUISIONER PROGRES ANAK
    $routes->get('kuisioner_progres_anak', 'Admin\KuisionerProgresAnakController::index');
    $routes->post('kuisioner_progres_anak/insert', 'Admin\KuisionerProgresAnakController::insert');
    $routes->get('kuisioner_progres_anak/edit', 'Admin\KuisionerProgresAnakController::edit');
    $routes->post('kuisioner_progres_anak/update', 'Admin\KuisionerProgresAnakController::update');
    $routes->post('kuisioner_progres_anak/delete', 'Admin\KuisionerProgresAnakController::delete');

    $routes->get('kuisioner_progres_anak/getPesertaDidik', 'Admin\KuisionerProgresAnakController::getPesertaDidik');

    // KUISIONER PROGRES ANAK
    $routes->get('rekap_performance', 'Admin\RekapPerformanceController::index');
    $routes->post('rekap_performance/insert', 'Admin\RekapPerformanceController::insert');
    $routes->get('rekap_performance/edit', 'Admin\RekapPerformanceController::edit');
    $routes->post('rekap_performance/update', 'Admin\RekapPerformanceController::update');
    $routes->post('rekap_performance/delete', 'Admin\RekapPerformanceController::delete');

    $routes->post('rekap_performance/cek_penilaian', 'Admin\RekapPerformanceController::cek_penilaian');
    $routes->get('rekap_performance/rincian', 'Admin\RekapPerformanceController::rincian');

    // export excel peserta

    // $routes->post('export_excel/', 'Excel\ExcelController::index');
});

$routes->get('export_excel/', 'Excel\ExcelController::invoice_mitra');
$routes->get('export_excel_peserta_didik/', 'Excel\ExcelController::invoice_peserta');
$routes->get('export_invoice_mitra_ahl/', 'Excel\ExcelController::export_invoice_mitra_ahl');
$routes->get('export_invoice_peserta_ahl/', 'Excel\ExcelController::export_invoice_peserta_ahl');

$routes->get('export_excel_data_peserta/', 'Excel\ExcelController::data_peserta');
$routes->get('export_excel_data_peserta_ahl/', 'Excel\ExcelController::data_peserta_ahl');

$routes->group('auth', static function ($routes) {

    $routes->get('login', 'Auth\LoginController::index');
    $routes->post('cek_login', 'Auth\LoginController::cek_login');
    $routes->get('logout', 'Auth\LoginController::logout');
});

$routes->group('mitra_pengajar', static function ($routes) {
    $routes->get('dashboard', 'Mitra\DashboardController::index');

    $routes->get('rekap_apr', 'Mitra\RekapAPRController::index');
    $routes->post('rekap_apr/cek_penilaian', 'Mitra\RekapAPRController::cek_penilaian');
    $routes->get('rekap_apr/rincian', 'Mitra\RekapAPRController::rincian');

    $routes->post('klaim_media_belajar/update', 'Mitra\KlaimMediaPesertaController::update');

    $routes->get('materi_belajar', 'Mitra\MateriBelajarController::index');

    $routes->get('jadwal_tetap', 'Mitra\JadwalTetapController::index');
    $routes->post('jadwal_tetap/insert', 'Mitra\JadwalTetapController::insert');
    $routes->get('jadwal_tetap/edit', 'Mitra\JadwalTetapController::edit');
    $routes->post('jadwal_tetap/update', 'Mitra\JadwalTetapController::update');
    $routes->post('jadwal_tetap/delete', 'Mitra\JadwalTetapController::delete');
    $routes->get('jadwal_tetap/getPesertaDidik', 'Mitra\JadwalTetapController::getPesertaDidik');

    $routes->get('data_pengajar', 'Mitra\PengajarController::index');
    $routes->get('data_pengajar/edit', 'Mitra\PengajarController::edit');
    $routes->post('data_pengajar/update', 'Mitra\PengajarController::update');
    $routes->get('data_pengajar/view/(:any)', 'Mitra\PengajarController::view/$1');

    $routes->get('media_belajar', 'Mitra\KlaimMediaPesertaController::index');
    $routes->post('media_belajar/insert', 'Mitra\KlaimMediaPesertaController::insert');
    $routes->post('media_belajar/getDataHargaMedia', 'Mitra\KlaimMediaPesertaController::getDataHargaMedia');

    $routes->get('kelompok', 'Mitra\KelompokController::index');
    $routes->get('kelompok/view/(:any)', 'Mitra\KelompokController::views/$1');

    $routes->get('data_murid', 'Mitra\MuridController::index');
    $routes->get('data_murid/view/(:any)', 'Mitra\MuridController::view/$1');
    $routes->get('data_murid/edit', 'Mitra\MuridController::edit');
    $routes->post('data_murid/update', 'Mitra\MuridController::update');
    $routes->get('data_murid/peserta_didik', 'Mitra\MuridController::peserta_didik');

    $routes->get('presensi', 'Mitra\PresensiController::index');
    $routes->post('presensi/insert', 'Mitra\PresensiController::insert');
    $routes->get('presensi/edit', 'Mitra\PresensiController::edit');
    $routes->post('presensi/update', 'Mitra\PresensiController::update');
    $routes->post('presensi/delete', 'Mitra\PresensiController::delete');
    $routes->get('presensi/getPesertaDidik', 'Mitra\PresensiController::getPesertaDidik');

    $routes->get('presensi_bulanan', 'Mitra\PresensiController::presensi_bulanan');
    $routes->get('presensi/getPresensiPerbulan', 'Mitra\PresensiController::getPresensiPerbulan');

    $routes->get('absensi_ahl', 'Mitra\AbsensiAHLController::index');
    $routes->post('absensi_ahl/insert', 'Mitra\AbsensiAHLController::insert');
    $routes->get('absensi_ahl/edit', 'Mitra\AbsensiAHLController::edit');
    $routes->post('absensi_ahl/update', 'Mitra\AbsensiAHLController::update');
    $routes->post('absensi_ahl/delete', 'Mitra\AbsensiAHLController::delete');
    $routes->get('absensi_ahl/getPesertaDidik', 'Mitra\AbsensiAHLController::getPesertaDidik');

    $routes->get('absensi', 'Mitra\AbsensiController::index');
    $routes->post('absensi/insert', 'Mitra\AbsensiController::insert');
    $routes->get('absensi/edit', 'Mitra\AbsensiController::edit');
    $routes->post('absensi/update', 'Mitra\AbsensiController::update');
    $routes->post('absensi/delete', 'Mitra\AbsensiController::delete');
    $routes->get('absensi/getPesertaDidik', 'Mitra\AbsensiController::getPesertaDidik');

    $routes->get('alat_pengajaran', 'Mitra\AlatPengajaranController::index');

    $routes->get('invoice', 'Mitra\InvoiceKonfirmasiController::index');
    $routes->post('invoice/cek_invoice', 'Mitra\InvoiceKonfirmasiController::cek_invoice');
    $routes->post('invoice/insert', 'Mitra\InvoiceKonfirmasiController::insert');
    $routes->get('invoice/edit', 'Mitra\InvoiceKonfirmasiController::edit');
    $routes->post('invoice/update', 'Mitra\InvoiceKonfirmasiController::update');
    $routes->post('invoice/delete', 'Mitra\InvoiceKonfirmasiController::delete');

    // Peserta didik Ahl
    $routes->get('peserta_ahl', 'Mitra\PesertaDidikAhlController::index');
    $routes->get('peserta_ahl/getProfil/(:any)', 'Mitra\PesertaDidikAhlController::getProfil/$1');
    $routes->post('peserta_ahl/getPesertaAhl', 'Mitra\PesertaDidikAhlController::getPesertaAhl');
    $routes->post('peserta_ahl/update', 'Mitra\PesertaDidikAhlController::update');

    // Presensi AHL
    $routes->get('presensi_ahl_mitra', 'Mitra\PresensiAHLController::index');
    $routes->post('presensi_ahl_mitra/insert', 'Mitra\PresensiAHLController::insert');
    $routes->get('presensi_ahl_mitra/edit', 'Mitra\PresensiAHLController::edit');
    $routes->post('presensi_ahl_mitra/update', 'Mitra\PresensiAHLController::update');
    $routes->post('presensi_ahl_mitra/delete', 'Mitra\PresensiAHLController::delete');

    // KUISIONER RANGKING
    $routes->get('kuisioner_rangking', 'Mitra\KuisionerController::index');
    $routes->post('kuisioner_rangking/insert', 'Mitra\KuisionerController::insert');
    $routes->get('kuisioner_rangking/edit', 'Mitra\KuisionerController::edit');
    $routes->post('kuisioner_rangking/update', 'Mitra\KuisionerController::update');
    $routes->post('kuisioner_rangking/delete', 'Mitra\KuisionerController::delete');

    // KUISIONER PROGRES ANAK
    $routes->get('kuisioner_progres_anak', 'Mitra\KuisionerProgresAnakController::index');
    $routes->post('kuisioner_progres_anak/insert', 'Mitra\KuisionerProgresAnakController::insert');
    $routes->get('kuisioner_progres_anak/edit', 'Mitra\KuisionerProgresAnakController::edit');
    $routes->post('kuisioner_progres_anak/update', 'Mitra\KuisionerProgresAnakController::update');
    $routes->post('kuisioner_progres_anak/delete', 'Mitra\KuisionerProgresAnakController::delete');

    $routes->get('kuisioner_progres_anak/getPesertaDidik', 'Mitra\KuisionerProgresAnakController::getPesertaDidik');
});
