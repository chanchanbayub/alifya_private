<?php

namespace App\Controllers\PDF;

use App\Controllers\BaseController;
use App\Models\Admin\HargaMitraModel;
use App\Models\Admin\HargaModel;
use App\Models\Admin\KelompokBelajarModel;
use App\Models\Admin\KelompokModel;
use App\Models\Admin\KlaimLainLainMitraModel;
use App\Models\Admin\KlaimMediaPesertaModel;
use App\Models\Admin\MediaBelajarModel;
use App\Models\Admin\MuridModel;
use App\Models\Admin\PengajarModel;
use App\Models\Admin\PresensiModel;
use App\Models\Ahl\LainLainPesertaAHLModel;
use App\Models\Ahl\MitraPengajarAhlModel;
use App\Models\Ahl\PesertaDidikAhlModel;
use App\Models\Ahl\PresensiAhlModel;
use App\Models\Ahl\UpahMitraModel;
use CodeIgniter\HTTP\ResponseInterface;
use DateTime;

class PdfController extends BaseController
{
    protected $mpdf;
    protected $presensiModel;
    protected $pengajarModel;
    protected $hargaModel;
    protected $hargaMitraModel;
    protected $muridModel;
    protected $mediaBelajarModel;
    protected $klaimLainLainModel;
    protected $klaimMediaPesertaModel;
    protected $presensiAhlModel;
    protected $pesertaDidikAhlModel;
    protected $lainLainAhlModel;
    protected $mitraPengajarAhlModel;
    protected $upahMitraModel;
    protected $kelompokModel;
    protected $kelompokBelajarModel;


    public function __construct()
    {
        $this->mpdf = new \Mpdf\Mpdf(['mode' => 'utf-8', 'format' => 'B4-L']);
        $this->presensiModel = new PresensiModel();
        $this->pengajarModel = new PengajarModel();
        $this->hargaModel = new HargaModel();
        $this->hargaMitraModel = new HargaMitraModel();
        $this->mediaBelajarModel = new MediaBelajarModel();
        $this->muridModel = new MuridModel();
        $this->klaimLainLainModel = new KlaimLainLainMitraModel();
        $this->klaimMediaPesertaModel = new KlaimMediaPesertaModel();
        $this->presensiAhlModel = new PresensiAhlModel();
        $this->pesertaDidikAhlModel = new PesertaDidikAhlModel();
        $this->lainLainAhlModel = new LainLainPesertaAHLModel();
        $this->mitraPengajarAhlModel = new MitraPengajarAhlModel();
        $this->upahMitraModel = new UpahMitraModel();
        $this->kelompokModel = new KelompokModel();
        $this->kelompokBelajarModel = new KelompokBelajarModel();
    }

    public function invoice_peserta_didik($mitra_pengajar_id, $peserta_didik_id, $bulan, $tahun, $kode_unik)
    {
        $this->mpdf->showImageErrors = true;

        helper(['format']);

        $mitra = $this->pengajarModel->where(["id" => $mitra_pengajar_id])->get()->getRowObject();
        $peserta = $this->muridModel->where(["id" => $peserta_didik_id])->get()->getRowObject();

        if ($mitra == null || $peserta == null || $bulan == null) {
            return redirect()->back();
        }

        $mitra_data = $mitra->id;
        $peserta_data = $peserta->id;

        $bulan = $bulan;

        $invoice = $this->presensiModel->getPresensiWithMonth($mitra_data, $bulan, $peserta_data, $tahun);

        $pengajar = $this->pengajarModel->getMitraPengajarWithId($mitra_data);

        $harga_perjam = $this->hargaModel->getHargaPerbulanPeserta($peserta_data, $bulan, $tahun);

        $kode_unik = $kode_unik;
        // dd($harga_perjam);

        $total = count($invoice);

        $peserta_didik_data = $this->muridModel->where(["id" => $peserta_data])->get()->getRowObject();

        $jumlah_pertemuan = count($invoice);

        $data = [
            'invoice' =>  $invoice,
            'mitra_pengajar' => $pengajar,
            'peserta_didik' => $peserta_didik_data->nama_lengkap_anak,
            'kode_unik' => $kode_unik,
            'harga' => $harga_perjam,
            'jumlah_pertemuan' => $jumlah_pertemuan,
            'total' => $total,
        ];

        $html = view('pdf/invoice_pdf', $data);
        $this->mpdf->WriteHTML($html);

        $this->response->setHeader('Content-Type', 'application/pdf');;
        $this->mpdf->output('Invoice-' . $peserta_didik_data->nama_lengkap_anak . '.pdf', 'I');
    }



    public function mitra($mitra_pengajar_id, $bulan, $tahun)
    {

        $this->mpdf->showImageErrors = true;

        $mitra_pengajar_id = $mitra_pengajar_id;

        $bulan = intval($bulan);


        $tahun = intval($tahun);


        helper(['format']);

        $invoice = $this->presensiModel->getInvoiceMitraWithMonth($mitra_pengajar_id, $bulan, $tahun);


        if (count($invoice) == 0) {

            $error = [
                'error' => 'Data Tidak Ditemukan!'
            ];

            session()->setFlashdata($error);
            return redirect()->back()->withInput($error);
        } else {

            $pengajar = $this->pengajarModel->getMitraPengajarWithId($mitra_pengajar_id);

            $total = $this->presensiModel->getInvoiceMitraWithMonthSum($mitra_pengajar_id, $bulan, $tahun);

            // $getBooster = $this->hargaMitraModel->where(["mitra_pengajar_id" => $mitra_pengajar_id])->where(["bulan" => $bulan])->where(["tahun" => $tahun])->first();

            $presensi_data = $this->presensiModel->getInvoiceMitraData($mitra_pengajar_id, $bulan, $tahun);
            foreach ($presensi_data as $data_peserta) {
                $jumlah_anak = $data_peserta->jumlah_anak;
            }

            // $booster_media = $getBooster["booster_media"] * $jumlah_anak;


            // $booster_media = $this->presensiModel->getMediaMitraWithMonthSum($mitra_pengajar_id, $bulan, $tahun);

            $lain_lain = $this->klaimLainLainModel->getLainLainPerbulanDataMitraPengajar($mitra_pengajar_id, $bulan, $tahun);

            $booster_media = $lain_lain->booster_media_mitra * $jumlah_anak;


            // $media_belajar_anak = $this->klaimMediaPesertaModel->SumHargaMediaWithMitra($mitra_pengajar_id, $bulan, $tahun);

            if ($total->total == null) {
                $total = intval(0);
            } else {
                $total = intval($total->total);
            }

            // if ($booster_media->total_media == null) {
            //     $total_media = intval(0);
            // } else {
            //     $total_media = intval($booster_media->total_media);
            // }



            if ($lain_lain->total_lain_lain == null) {
                $total_lain_lain = intval(0);
            } else {
                $total_lain_lain = intval($lain_lain->total_lain_lain);
            }

            // if ($media_belajar_anak->total_harga_media == null) {
            //     $total_harga_media = intval(0);
            // } else {
            //     $total_harga_media = intval($media_belajar_anak->total_harga_media);
            // }

            $data = [
                'invoice' =>  $invoice,
                'mitra_pengajar' => $pengajar,
                'total' => $total,
                'booster_media' => intval($booster_media),
                'lain_lain' => $total_lain_lain,
                // 'media_belajar' => $total_media,

            ];

            $html = view('pdf/invoice_mitra_pdf', $data);
            $this->mpdf->WriteHTML($html);

            $this->response->setHeader('Content-Type', 'application/pdf');;
            $this->mpdf->output('Invoice-' . $pengajar->nama_lengkap  . '.pdf', 'I');
        }
    }

    public function mitra_ahl($mitra_pengajar_id, $bulan, $tahun)
    {

        $this->mpdf->showImageErrors = true;

        $mitra_pengajar_id = $mitra_pengajar_id;

        $inputan_bulan = intval($bulan);

        $inputan_tahun = intval($tahun);


        helper(['format']);

        $mitra_pengajar = $this->pengajarModel->getMitraPengajarWithId($mitra_pengajar_id);

        $presensi = $this->presensiAhlModel->getPresensiWithMonthInvoice($mitra_pengajar_id, $bulan, $tahun);

        // dd($invoice);

        if (count($presensi) == 0) {

            $error = [
                'error' => 'Data Tidak Ditemukan!'
            ];

            session()->setFlashdata($error);
            return redirect()->back()->withInput($error);
        } else {

            $mitra_pengajar_ahl = $this->mitraPengajarAhlModel->getMitraPengajarAhlById($mitra_pengajar_id);

            $upah_ahl = $this->upahMitraModel->getUpahMitraAhlWhereMitraAhl($mitra_pengajar_ahl->mitra_id, $inputan_bulan, $inputan_tahun);

            $harga_mitra = $this->presensiModel->getInvoiceMitraWithMonthSum($mitra_pengajar_ahl->mitra_id, $inputan_bulan, $inputan_tahun);
            $lain_lain = $this->klaimLainLainModel->getLainLainPerbulanDataMitraPengajar($mitra_pengajar_ahl->mitra_id, $inputan_bulan, $inputan_tahun);
            $kelompok_id = $this->kelompokModel->where(["mitra_pengajar_id" => $mitra_pengajar_ahl->mitra_id])->first();

            $presensi_data = $this->presensiModel->getInvoiceMitraData($mitra_pengajar_ahl->mitra_id, $inputan_bulan, $inputan_tahun);
            foreach ($presensi_data as $data) {
                $jumlah_anak = intval($data->jumlah_anak);
            }
            // $jumlah_anak = $this->kelompokBelajarModel->getUserWithKelompok($kelompok_id["id"]);

            foreach ($upah_ahl as $upah_ahl) {
                $data_upah_ahl = [
                    'mitra_id' => $upah_ahl->mitra_ahl_id,
                    'nama_lengkap' => $upah_ahl->nama_lengkap,
                    'upah_mitra' => $upah_ahl->upah_mitra,
                    'bonus_kehadiran' => $upah_ahl->bonus_kehadiran,
                    'insentif' => $upah_ahl->insentif,
                    'booster_penugasan' => $upah_ahl->booster_penugasan,
                    'model_class' => $upah_ahl->model_class,
                    'penalangan' => $upah_ahl->penalangan,
                    'lain_lain' => $upah_ahl->lain_lain,
                    'pendapatan_ap' => intval($harga_mitra->total) + intval($lain_lain->total_lain_lain) + intval($lain_lain->total_booster) * intval($jumlah_anak),
                    'total_akhir' => intval($upah_ahl->upah_mitra) + intval($upah_ahl->penalangan) + intval($upah_ahl->bonus_kehadiran) + intval($upah_ahl->insentif) + intval($upah_ahl->model_class) + intval($upah_ahl->booster_penugasan) + intval($upah_ahl->lain_lain) + intval($harga_mitra->total) + intval($lain_lain->total_lain_lain) + intval($lain_lain->total_booster) * intval($jumlah_anak)
                ];
            }




            $data = [
                'upah_ahl' =>  $data_upah_ahl,
            ];

            $html = view('pdf/invoice_mitra_ahl_pdf', $data);
            $this->mpdf->WriteHTML($html);

            $this->response->setHeader('Content-Type', 'application/pdf');;
            $this->mpdf->output('Invoice-' . $mitra_pengajar_ahl->nama_lengkap  . '.pdf', 'I');
        }
    }

    public function pesdik_ahl($peserta_didik_id, $bulan, $tahun, $kode_unik)
    {

        $this->mpdf->showImageErrors = true;

        $peserta = $peserta_didik_id;
        $bulan = $bulan;

        $lain_lain_peserta = $this->lainLainAhlModel->where(["peserta_didik_ahl_id" => $peserta])->where(["bulan" => $bulan])->where(["tahun" => $tahun])->first();

        $lain_lain = intval($lain_lain_peserta["lain_lain"]);

        $peserta_didik = $this->pesertaDidikAhlModel->getProfil($peserta);

        helper(['format']);

        if ($peserta_didik == null) {

            $error = [
                'error' => 'Data Tidak Ditemukan!'
            ];

            session()->setFlashdata($error);
            return redirect()->back()->withInput($error);
        } else {

            $data = [
                'peserta_didik' =>  $peserta_didik,
                'kode_unik' => $kode_unik,
                'lain_lain' => $lain_lain
            ];

            $html = view('pdf/invoice_pesdik_ahl_pdf', $data);
            $this->mpdf->WriteHTML($html);

            $this->response->setHeader('Content-Type', 'application/pdf');;
            $this->mpdf->output('Invoice-' . $peserta_didik->nama_lengkap_anak  . '.pdf', 'I');
        }
    }

    public function download_invoice_peserta_ahl($peserta_didik_id, $bulan, $tahun, $kode_unik)
    {

        $this->mpdf->showImageErrors = true;

        $peserta = $peserta_didik_id;
        $bulan = $bulan;

        $lain_lain_peserta = $this->lainLainAhlModel->where(["peserta_didik_ahl_id" => $peserta])->where(["bulan" => $bulan])->where(["tahun" => $tahun])->first();

        $lain_lain = intval($lain_lain_peserta["lain_lain"]);

        $kode_unik = $kode_unik;

        $peserta_didik = $this->pesertaDidikAhlModel->getProfil($peserta);

        helper(['format']);

        if ($peserta_didik == null) {

            $error = [
                'error' => 'Data Tidak Ditemukan!'
            ];

            session()->setFlashdata($error);
            return redirect()->back()->withInput($error);
        } else {

            $data = [
                'peserta_didik' =>  $peserta_didik,
                'lain_lain' => $lain_lain,
                'kode_unik' => $kode_unik,
            ];

            $html = view('pdf/invoice_pesdik_ahl_pdf', $data);
            $this->mpdf->WriteHTML($html);

            $this->response->setHeader('Content-Type', 'application/pdf');;
            $this->mpdf->output('Invoice-' . $peserta_didik->nama_lengkap_anak  . '.pdf', 'I');
        }
    }

    public function download_slip_gaji_ahl($mitra_pengajar_id, $bulan, $tahun)
    {

        $this->mpdf->showImageErrors = true;

        $mitra_pengajar_id = $mitra_pengajar_id;

        $inputan_bulan = intval($bulan);

        $inputan_tahun = intval($tahun);


        helper(['format']);

        $mitra_pengajar = $this->pengajarModel->getMitraPengajarWithId($mitra_pengajar_id);

        $presensi = $this->presensiAhlModel->getPresensiWithMonthInvoice($mitra_pengajar_id, $bulan, $tahun);

        // dd($invoice);

        if (count($presensi) == 0) {

            $error = [
                'error' => 'Data Tidak Ditemukan!'
            ];

            session()->setFlashdata($error);
            return redirect()->back()->withInput($error);
        } else {

            $mitra_pengajar_ahl = $this->mitraPengajarAhlModel->getMitraPengajarAhlById($mitra_pengajar_id);

            $upah_ahl = $this->upahMitraModel->getUpahMitraAhlWhereMitraAhl($mitra_pengajar_ahl->mitra_id, $inputan_bulan, $inputan_tahun);

            $harga_mitra = $this->presensiModel->getInvoiceMitraWithMonthSum($mitra_pengajar_ahl->mitra_id, $inputan_bulan, $inputan_tahun);
            $lain_lain = $this->klaimLainLainModel->getLainLainPerbulanDataMitraPengajar($mitra_pengajar_ahl->mitra_id, $inputan_bulan, $inputan_tahun);
            $kelompok_id = $this->kelompokModel->where(["mitra_pengajar_id" => $mitra_pengajar_ahl->mitra_id])->first();

            $presensi_data = $this->presensiModel->getInvoiceMitraData($mitra_pengajar_ahl->mitra_id, $inputan_bulan, $inputan_tahun);
            foreach ($presensi_data as $data) {
                $jumlah_anak = intval($data->jumlah_anak);
            }
            // $jumlah_anak = $this->kelompokBelajarModel->getUserWithKelompok($kelompok_id["id"]);

            foreach ($upah_ahl as $upah_ahl) {
                $data_upah_ahl = [
                    'mitra_id' => $upah_ahl->mitra_ahl_id,
                    'nama_lengkap' => $upah_ahl->nama_lengkap,
                    'upah_mitra' => $upah_ahl->upah_mitra,
                    'bonus_kehadiran' => $upah_ahl->bonus_kehadiran,
                    'insentif' => $upah_ahl->insentif,
                    'booster_penugasan' => $upah_ahl->booster_penugasan,
                    'model_class' => $upah_ahl->model_class,
                    'penalangan' => $upah_ahl->penalangan,
                    'lain_lain' => $upah_ahl->lain_lain,
                    'pendapatan_ap' => intval($harga_mitra->total) + intval($lain_lain->total_lain_lain) + intval($lain_lain->total_booster) * intval($jumlah_anak),
                    'total_akhir' => intval($upah_ahl->upah_mitra) + intval($upah_ahl->penalangan) + intval($upah_ahl->bonus_kehadiran) + intval($upah_ahl->insentif) + intval($upah_ahl->model_class) + intval($upah_ahl->booster_penugasan) + intval($upah_ahl->lain_lain) + intval($harga_mitra->total) + intval($lain_lain->total_lain_lain) + intval($lain_lain->total_booster) * intval($jumlah_anak)
                ];
            }

            $data = [
                'upah_ahl' =>  $data_upah_ahl,
            ];

            $html = view('pdf/invoice_mitra_ahl_pdf', $data);
            $this->mpdf->WriteHTML($html);

            $this->response->setHeader('Content-Type', 'application/pdf');;
            $this->mpdf->output('Invoice-' . $mitra_pengajar_ahl->nama_lengkap  . '.pdf', 'I');
        }
    }

    public function download_invoice_peserta($mitra_pengajar_id, $peserta_didik_id, $bulan, $tahun, $kode_unik)
    {
        $this->mpdf->showImageErrors = true;

        helper(['format']);

        $mitra = $this->pengajarModel->where(["id" => $mitra_pengajar_id])->get()->getRowObject();
        $peserta = $this->muridModel->where(["id" => $peserta_didik_id])->get()->getRowObject();

        if ($mitra == null || $peserta == null || $bulan == null) {
            return redirect()->back();
        }

        $mitra_data = $mitra->id;
        $peserta_data = $peserta->id;

        $bulan = $bulan;


        $invoice = $this->presensiModel->getPresensiWithMonth($mitra_data, $bulan, $peserta_data, $tahun);

        $pengajar = $this->pengajarModel->getMitraPengajarWithId($mitra_data);

        $harga_perjam = $this->hargaModel->getHargaPerbulanPeserta($peserta_data, $bulan, $tahun);

        // dd($harga_perjam);

        $total = count($invoice);

        $kode_unik = $kode_unik;

        $peserta_didik_data = $this->muridModel->where(["id" => $peserta_data])->get()->getRowObject();

        $jumlah_pertemuan = count($invoice);

        $data = [
            'invoice' =>  $invoice,
            'mitra_pengajar' => $pengajar,
            'peserta_didik' => $peserta_didik_data->nama_lengkap_anak,
            'harga' => $harga_perjam,
            'jumlah_pertemuan' => $jumlah_pertemuan,
            'kode_unik' => $kode_unik,
            'total' => $total,
        ];

        $html = view('pdf/invoice_pdf', $data);
        $this->mpdf->WriteHTML($html);

        $this->response->setHeader('Content-Type', 'application/pdf');;
        $this->mpdf->output('Invoice-' . $peserta_didik_data->nama_lengkap_anak . '.pdf', 'I');
    }

    public function download_slip_gaji_ap($mitra_pengajar_id, $bulan, $tahun)
    {

        $this->mpdf->showImageErrors = true;

        $mitra_pengajar_id = $mitra_pengajar_id;

        $bulan = intval($bulan);


        $tahun = intval($tahun);


        helper(['format']);

        $invoice = $this->presensiModel->getInvoiceMitraWithMonth($mitra_pengajar_id, $bulan, $tahun);


        if (count($invoice) == 0) {

            $error = [
                'error' => 'Data Tidak Ditemukan!'
            ];

            session()->setFlashdata($error);
            return redirect()->back()->withInput($error);
        } else {

            $pengajar = $this->pengajarModel->getMitraPengajarWithId($mitra_pengajar_id);

            $total = $this->presensiModel->getInvoiceMitraWithMonthSum($mitra_pengajar_id, $bulan, $tahun);

            $presensi_data = $this->presensiModel->getInvoiceMitraData($mitra_pengajar_id, $bulan, $tahun);
            foreach ($presensi_data as $data_peserta) {
                $jumlah_anak = $data_peserta->jumlah_anak;
            }

            $lain_lain = $this->klaimLainLainModel->getLainLainPerbulanDataMitraPengajar($mitra_pengajar_id, $bulan, $tahun);

            $booster_media = $lain_lain->booster_media_mitra * $jumlah_anak;

            if ($total->total == null) {
                $total = intval(0);
            } else {
                $total = intval($total->total);
            }

            if ($lain_lain->total_lain_lain == null) {
                $total_lain_lain = intval(0);
            } else {
                $total_lain_lain = intval($lain_lain->total_lain_lain);
            }


            $data = [
                'invoice' =>  $invoice,
                'mitra_pengajar' => $pengajar,
                'total' => $total,
                'booster_media' => intval($booster_media),
                'lain_lain' => $total_lain_lain,
                // 'media_belajar' => $total_media,

            ];

            $html = view('pdf/invoice_mitra_pdf', $data);
            $this->mpdf->WriteHTML($html);

            $this->response->setHeader('Content-Type', 'application/pdf');;
            $this->mpdf->output('Invoice-' . $pengajar->nama_lengkap  . '.pdf', 'I');
        }
    }

    public function export_biodata_ahl($peserta_didik_id)
    {

        $this->mpdf = new \Mpdf\Mpdf(
            [
                'format' => 'A4',
                'orientation' => 'P',
                'margin_left' => 17,
                'margin_right' => 17,
                'margin_top' => 18,
                'margin_bottom' => 20
            ]
        );

        $this->mpdf->showImageErrors = true;

        helper(['format']);

        $biodata_peserta = $this->pesertaDidikAhlModel->getProfil($peserta_didik_id);

        $tanggal_bergabung = bulan_indo($biodata_peserta->tanggal_bergabung);

        $hari_ini = date_create();
        $tanggal_lahir = date_create($biodata_peserta->tanggal_lahir_anak);

        $usia = date_diff($hari_ini, $tanggal_lahir);

        $foto = $biodata_peserta->foto_anak;

        $path_foto = 'foto_profil_anak_ahl/' . $foto;

        if (file_exists($path_foto)) {
            $foto_peserta = $path_foto;
        } else {
            $foto_peserta = 'assets/img/foto_kosong.jpg';
        }



        $data = [
            'biodata_peserta' => $biodata_peserta,
            'tgl_bergabung' => $tanggal_bergabung,
            'usia' => $usia,
            'foto_peserta' => $foto_peserta
        ];


        $html = view('pdf/biodata_anak_pdf', $data);
        $this->mpdf->WriteHTML($html);

        $this->response->setHeader('Content-Type', 'application/pdf');;
        $this->mpdf->output('Biodata.pdf', 'I');
    }
}
