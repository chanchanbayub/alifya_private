<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;
use App\Models\Admin\KategoriAPRModel;
use App\Models\Admin\KelompokBelajarModel;
use App\Models\Admin\KuisionerKreativitasModel;
use App\Models\Admin\KuisionerModel;
use App\Models\Admin\KuisionerProgresAnakModel;
use App\Models\Admin\PembimbingModel;
use App\Models\Admin\PengajarModel;
use App\Models\Admin\PresensiModel;
use App\Models\Admin\SkalaNilaiAPRModel;
use App\Models\Admin\StandarPredikatAPRModel;
use CodeIgniter\Exceptions\AlertError;
use CodeIgniter\HTTP\ResponseInterface;

class RekapPerformanceController extends BaseController
{
    protected $pengajarModel;
    protected $pembimbingModel;
    protected $katagoriAprModel;
    protected $skalaNilaiAprModel;
    protected $kuisionerModel;
    protected $presensiModel;
    protected $kelompokBelajarModel;
    protected $kuisionerKreativitasModel;
    protected $kuisionerProgressAnakModel;
    protected $standarPredikatAprModel;

    protected $validation;

    public function __construct()
    {
        $this->pengajarModel = new PengajarModel();
        $this->pembimbingModel = new PembimbingModel();
        $this->katagoriAprModel = new KategoriAPRModel();
        $this->skalaNilaiAprModel = new SkalaNilaiAPRModel();
        $this->kuisionerModel = new KuisionerModel();
        $this->kuisionerKreativitasModel = new KuisionerKreativitasModel();
        $this->presensiModel = new PresensiModel();
        $this->kelompokBelajarModel = new KelompokBelajarModel();
        $this->kuisionerProgressAnakModel = new KuisionerProgresAnakModel();
        $this->validation = \Config\Services::validation();
        $this->standarPredikatAprModel = new StandarPredikatAPRModel();

        helper(['format']);
    }

    public function index()
    {
        $data = [
            'title' => 'Penilaian Alifya Performance Rangking',
        ];

        return view('admin/rekap_apr', $data);
    }

    public function cek_penilaian()
    {
        if ($this->request->isAJAX()) {

            if (!$this->validate([
                'bulan' => [
                    'rules' => 'required',
                    'errors' => [
                        'required' => 'Tidak Boleh Kosong !'
                    ]
                ],

            ])) {
                $alert = [
                    'error' => [
                        'bulan' => $this->validation->getError('bulan'),
                        'bulan_sebelumnya' => $this->validation->getError('bulan_sebelumnya'),
                    ]
                ];
            } else {

                helper(['format']);

                $perhitungan_murid = $this->skalaNilaiAprModel->getSkalaNilaiWhereKategori(1);
                $perhitungan_kehadiran = $this->skalaNilaiAprModel->getSkalaNilaiWhereKategori(4);

                // Bulan Sekarang
                $bulan = $this->request->getVar('bulan');
                $data_bulan = explode("-", $bulan);

                $inputan_bulan = intval($data_bulan[1]);
                $inputan_tahun = intval($data_bulan[0]);

                $tanggal_sebelumnya = new \DateTime(
                    sprintf('%04d-%02d-01', $inputan_tahun, $inputan_bulan)
                );

                $tanggal_sebelumnya->modify('-1 month');

                $bulan_sebelumnya = (int) $tanggal_sebelumnya->format('m');
                $tahun_sebelumnya = (int) $tanggal_sebelumnya->format('Y');


                // Bulan Sekarang
                $kuisioner = $this->kuisionerModel->getRekapKuisionerPerbulan($inputan_bulan, $inputan_tahun);
                $data_kuisioner = [];

                foreach ($kuisioner as $kuisioner) {

                    $kuisioner_sebelumnya = $this->kuisionerModel->getRekapKuisionerPerbulanMitra($kuisioner->mitra_pengajar_id, $bulan_sebelumnya, $tahun_sebelumnya);

                    if ($kuisioner_sebelumnya != null) {
                        $kuisioner_kreativitas_sebelumnya = $this->kuisionerKreativitasModel->getKuisionerKreativitasNonPembimbing($kuisioner_sebelumnya->mitra_pengajar_id, $kuisioner_sebelumnya->bulan, $kuisioner_sebelumnya->tahun);

                        $bobot_kategori_sebelumnya = $this->katagoriAprModel->where(["id" => $kuisioner_sebelumnya->kategori_apr_id])->first();
                        $bobot_kategori_kreativitas_sebelumnya = $this->katagoriAprModel->where(["id" => $kuisioner_kreativitas_sebelumnya->kategori_apr_id])->first();

                        $kuisioner_administrasi_sebelumnya = intval($bobot_kategori_sebelumnya["bobot_nilai_apr"]) * intval($kuisioner_sebelumnya->administrasi) / 100;
                        $nilai_kuisioner_kreativitas_sebelumnya = intval($bobot_kategori_kreativitas_sebelumnya["bobot_nilai_apr"]) * intval($kuisioner_kreativitas_sebelumnya->kreativitas) / 100;

                        $bobot_jumlah_anak_sebelumnya =  $this->katagoriAprModel->where(["id" => 1])->first();

                        foreach ($perhitungan_murid as $jumlah_sebelumnya) {
                            if ($kuisioner_sebelumnya->jumlah_murid_aktif >= $jumlah_sebelumnya->nilai_awal && $kuisioner_sebelumnya->jumlah_murid_aktif <= $jumlah_sebelumnya->nilai_akhir) {
                                $kuisioner_jumlah_murid_sebelumnya = intval($bobot_jumlah_anak_sebelumnya["bobot_nilai_apr"]) * intval($jumlah_sebelumnya->bobot) / 100;
                            };
                        }

                        $bobot_kehadiran_sebelumnya =  $this->katagoriAprModel->where(["id" => 4])->first();


                        foreach ($perhitungan_kehadiran as $jumlah_perhitungan_sebelumnya) {
                            // dd($kuisioner_sebelumnya->kehadiran);
                            if ($kuisioner_sebelumnya->kehadiran >= $jumlah_perhitungan_sebelumnya->nilai_awal && $kuisioner_sebelumnya->kehadiran <= $jumlah_perhitungan_sebelumnya->nilai_akhir) {
                                $kehadiran_jumlah_sebelumnya = intval($bobot_kehadiran_sebelumnya["bobot_nilai_apr"]) * intval($jumlah_perhitungan_sebelumnya->bobot) / 100;
                            };
                        }

                        $rata_rata_progres_sebelumnya = $this->kuisionerProgressAnakModel->getRataRataData($kuisioner_sebelumnya->mitra_pengajar_id, $kuisioner_sebelumnya->bulan, $kuisioner_sebelumnya->tahun);

                        $jumlah_data_progress_sebelumnya = count($this->kuisionerProgressAnakModel->getJumlah($kuisioner_sebelumnya->mitra_pengajar_id, $kuisioner_sebelumnya->bulan, $kuisioner_sebelumnya->tahun));


                        $progres_anak_sebelumnya = intval($rata_rata_progres_sebelumnya->total_bobot) / intval($jumlah_data_progress_sebelumnya);
                        $bobot_progres_anak_sebelumnya = $this->katagoriAprModel->where(["id" => 5])->first();

                        $nilai_progress_anak_sebelumnya = ceil(intval($bobot_progres_anak_sebelumnya["bobot_nilai_apr"]) * intval($progres_anak_sebelumnya) / 100);

                        $final_score_sebelumnya = intval($kuisioner_jumlah_murid_sebelumnya) + intval($kuisioner_administrasi_sebelumnya) + intval($nilai_kuisioner_kreativitas_sebelumnya) + intval($kehadiran_jumlah_sebelumnya) + intval($nilai_progress_anak_sebelumnya);
                    } else {
                        $final_score_sebelumnya = 0;
                    }


                    // Kuisioner Bulan Berjalan
                    $kuisioner_kreativitas = $this->kuisionerKreativitasModel->getKuisionerKreativitasNonPembimbing($kuisioner->mitra_pengajar_id, $kuisioner->bulan, $kuisioner->tahun);

                    $bobot_kategori = $this->katagoriAprModel->where(["id" => $kuisioner->kategori_apr_id])->first();
                    $bobot_kategori_kreativitas = $this->katagoriAprModel->where(["id" => $kuisioner_kreativitas->kategori_apr_id])->first();

                    $kuisioner_administrasi = intval($bobot_kategori["bobot_nilai_apr"]) * intval($kuisioner->administrasi) / 100;
                    $nilai_kuisioner_kreativitas = intval($bobot_kategori_kreativitas["bobot_nilai_apr"]) * intval($kuisioner_kreativitas->kreativitas) / 100;

                    $bobot_jumlah_anak =  $this->katagoriAprModel->where(["id" => 1])->first();

                    foreach ($perhitungan_murid as $jumlah) {
                        if ($kuisioner->jumlah_murid_aktif >= $jumlah->nilai_awal && $kuisioner->jumlah_murid_aktif <= $jumlah->nilai_akhir) {
                            $kuisioner_jumlah_murid = intval($bobot_jumlah_anak["bobot_nilai_apr"]) * intval($jumlah->bobot) / 100;
                        };
                    }

                    $bobot_kehadiran =  $this->katagoriAprModel->where(["id" => 4])->first();

                    foreach ($perhitungan_kehadiran as $jumlah_perhitungan) {
                        if ($kuisioner->kehadiran >= $jumlah_perhitungan->nilai_awal && $kuisioner->kehadiran <= $jumlah_perhitungan->nilai_akhir) {
                            $kehadiran_jumlah = intval($bobot_kehadiran["bobot_nilai_apr"]) * intval($jumlah_perhitungan->bobot) / 100;
                        };
                    }

                    $rata_rata_progres = $this->kuisionerProgressAnakModel->getRataRataData($kuisioner->mitra_pengajar_id, $kuisioner->bulan, $kuisioner->tahun);


                    $jumlah_data_progress = count($this->kuisionerProgressAnakModel->getJumlah($kuisioner->mitra_pengajar_id, $kuisioner->bulan, $kuisioner->tahun));


                    $progres_anak = intval($rata_rata_progres->total_bobot) / intval($jumlah_data_progress);
                    $bobot_progres_anak = $this->katagoriAprModel->where(["id" => 5])->first();

                    $nilai_progress_anak = ceil(intval($bobot_progres_anak["bobot_nilai_apr"]) * intval($progres_anak) / 100);

                    $final_score = intval($kuisioner_jumlah_murid) + intval($kuisioner_administrasi) + intval($nilai_kuisioner_kreativitas) + intval($kehadiran_jumlah) + intval($nilai_progress_anak);

                    $predikat = $this->standarPredikatAprModel->getStandarPredikat();
                    // dd($final_score);
                    foreach ($predikat as $predikat) {

                        if ($final_score >= $predikat->nilai_predikat && $final_score <= $predikat->nilai_akhir) {
                            $nilai = $predikat->predikat;
                        };
                    }

                    if ($final_score < $final_score_sebelumnya) {
                        $keterangan = 'Menurun';
                    } else {
                        $keterangan = 'Naik';
                    }

                    $data_kuisioner[] = [
                        'id' => $kuisioner->id,
                        // 'pembimbing_data' => $pembimbing_data->nama_lengkap,
                        'nama_lengkap' => $kuisioner->nama_lengkap,
                        'bulan' => bulan($kuisioner->bulan),
                        'tahun' => $kuisioner->tahun,
                        'administrasi' => $kuisioner_administrasi,
                        'kreativitas' => $nilai_kuisioner_kreativitas,
                        'jumlah_murid_aktif' => $kuisioner_jumlah_murid,
                        'kehadiran' => $kehadiran_jumlah,
                        'progres_anak' => $nilai_progress_anak,
                        'final_score' => $final_score,
                        'final_score_sebelumnya' => $final_score_sebelumnya,
                        'keterangan' => $keterangan,
                        'nilai_data' => $nilai

                    ];
                };

                // Ambil kolom 'umur' dari array utama
                $final_score = array_column($data_kuisioner, 'final_score');

                // // Urutkan array berdasarkan kolom umur
                array_multisort($final_score, SORT_DESC, $data_kuisioner);
                // print_r($data);

                $alert = [
                    'inputan_bulan' => $inputan_bulan,
                    'inputan_tahun' => $inputan_tahun,
                    'data_kuisioner' => $data_kuisioner,
                    // 'kuisioner' => $kuisioner,
                    // 'kreativitas' => $kuisioner_kreativitas,
                    // 'nilai_administrasi' => $kuisioner_administrasi,
                    // 'perhitungan_murid' => $perhitungan_murid
                ];
            }
        }
        return json_encode($alert);
    }

    public function rincian()
    {
        $id = $this->request->getVar('id');
        $bulan = $this->request->getVar('bulan');
        $tahun = $this->request->getVar('tahun');

        helper(['format']);

        $perhitungan_murid = $this->skalaNilaiAprModel->getSkalaNilaiWhereKategori(1);
        $perhitungan_kehadiran = $this->skalaNilaiAprModel->getSkalaNilaiWhereKategori(4);

        $kuisioner = $this->kuisionerModel->getKuisionerWhereId($id);


        foreach ($perhitungan_murid as $jumlah) {
            if ($kuisioner->jumlah_murid_aktif >= $jumlah->nilai_awal && $kuisioner->jumlah_murid_aktif <= $jumlah->nilai_akhir) {
                $skala_nilai = $jumlah->nilai;
                $bobot_jumlah_anak  = $jumlah->bobot;
            };
        }

        // Kreativitas
        $kuisioner_kreativitas = $this->kuisionerKreativitasModel->getKuisionerKreativitasData($kuisioner->pembimbing_id, $kuisioner->mitra_pengajar_id, $kuisioner->bulan, $kuisioner->tahun);

        foreach ($perhitungan_kehadiran as $jumlah_perhitungan) {
            if ($kuisioner->kehadiran >= $jumlah_perhitungan->nilai_awal && $kuisioner->kehadiran <= $jumlah_perhitungan->nilai_akhir) {
                $skala_nilai_kehadiran = $jumlah_perhitungan->nilai;
                $bobot_kehadiran  = $jumlah_perhitungan->bobot;
            };
        }

        // Progress Siswa
        $rata_rata_progres = $this->kuisionerProgressAnakModel->getRataRataData($kuisioner->mitra_pengajar_id, $kuisioner->bulan, $kuisioner->tahun);

        $jumlah_data_progress = count($this->kuisionerProgressAnakModel->getJumlah($kuisioner->mitra_pengajar_id, $kuisioner->bulan, $kuisioner->tahun));

        $progres_anak = intval($rata_rata_progres->total_bobot) / intval($jumlah_data_progress);

        $bobot_progres_anak = $this->katagoriAprModel->where(["id" => 5])->first();

        $nilai_progress_anak = intval($bobot_progres_anak["bobot_nilai_apr"]) * intval($progres_anak) / 100;

        $rincian_progres_anak = $this->kuisionerProgressAnakModel->getJumlah($kuisioner->mitra_pengajar_id, $kuisioner->bulan, $kuisioner->tahun);

        $tahun_update = date('Y');

        // // Kuisoner Januari

        // // dd($tahun_update);
        $kuisioner_januari = $this->kuisionerModel->getRekapKuisionerPerbulanMitra($kuisioner->mitra_pengajar_id, "01", $tahun_update);

        if ($kuisioner_januari != null) {
            $kuisioner_kreativitas_sebelumnya = $this->kuisionerKreativitasModel->getKuisionerKreativitasNonPembimbing($kuisioner_januari->mitra_pengajar_id, "01", $tahun_update);

            $bobot_kategori_sebelumnya = $this->katagoriAprModel->where(["id" => $kuisioner_januari->kategori_apr_id])->first();
            $bobot_kategori_kreativitas_sebelumnya = $this->katagoriAprModel->where(["id" => $kuisioner_kreativitas_sebelumnya->kategori_apr_id])->first();

            $kuisioner_administrasi_sebelumnya = intval($bobot_kategori_sebelumnya["bobot_nilai_apr"]) * intval($kuisioner_januari->administrasi) / 100;
            $nilai_kuisioner_kreativitas_sebelumnya = intval($bobot_kategori_kreativitas_sebelumnya["bobot_nilai_apr"]) * intval($kuisioner_kreativitas_sebelumnya->kreativitas) / 100;

            $bobot_jumlah_anak_sebelumnya =  $this->katagoriAprModel->where(["id" => 1])->first();

            foreach ($perhitungan_murid as $jumlah_sebelumnya) {
                if ($kuisioner_januari->jumlah_murid_aktif >= $jumlah_sebelumnya->nilai_awal && $kuisioner_januari->jumlah_murid_aktif <= $jumlah_sebelumnya->nilai_akhir) {
                    $kuisioner_jumlah_murid_sebelumnya = intval($bobot_jumlah_anak_sebelumnya["bobot_nilai_apr"]) * intval($jumlah_sebelumnya->bobot) / 100;
                };
            }

            $bobot_kehadiran_sebelumnya =  $this->katagoriAprModel->where(["id" => 4])->first();


            foreach ($perhitungan_kehadiran as $jumlah_perhitungan_sebelumnya) {
                // dd($kuisioner_januari->kehadiran);
                if ($kuisioner_januari->kehadiran >= $jumlah_perhitungan_sebelumnya->nilai_awal && $kuisioner_januari->kehadiran <= $jumlah_perhitungan_sebelumnya->nilai_akhir) {
                    $kehadiran_jumlah_sebelumnya = intval($bobot_kehadiran_sebelumnya["bobot_nilai_apr"]) * intval($jumlah_perhitungan_sebelumnya->bobot) / 100;
                };
            }

            $rata_rata_progres_sebelumnya = $this->kuisionerProgressAnakModel->getRataRataData($kuisioner_januari->mitra_pengajar_id, "01", $tahun_update);

            $jumlah_data_progress_sebelumnya = count($this->kuisionerProgressAnakModel->getJumlah($kuisioner_januari->mitra_pengajar_id, "01", $tahun_update));


            $progres_anak_sebelumnya = intval($rata_rata_progres_sebelumnya->total_bobot) / intval($jumlah_data_progress_sebelumnya);
            $bobot_progres_anak_sebelumnya = $this->katagoriAprModel->where(["id" => 5])->first();

            $nilai_progress_anak_sebelumnya = ceil(intval($bobot_progres_anak_sebelumnya["bobot_nilai_apr"]) * intval($progres_anak_sebelumnya) / 100);

            $final_score_januari = intval($kuisioner_jumlah_murid_sebelumnya) + intval($kuisioner_administrasi_sebelumnya) + intval($nilai_kuisioner_kreativitas_sebelumnya) + intval($kehadiran_jumlah_sebelumnya) + intval($nilai_progress_anak_sebelumnya);
        } else {
            $final_score_januari = 0;
        }


        // Kuisoner Februari
        $kuisioner_februari = $this->kuisionerModel->getRekapKuisionerPerbulanMitra($kuisioner->mitra_pengajar_id, "02", $tahun_update);

        if ($kuisioner_februari != null) {
            $kuisioner_kreativitas_sebelumnya = $this->kuisionerKreativitasModel->getKuisionerKreativitasNonPembimbing($kuisioner_februari->mitra_pengajar_id, "02", $tahun_update);

            $bobot_kategori_sebelumnya = $this->katagoriAprModel->where(["id" => $kuisioner_februari->kategori_apr_id])->first();
            $bobot_kategori_kreativitas_sebelumnya = $this->katagoriAprModel->where(["id" => $kuisioner_kreativitas_sebelumnya->kategori_apr_id])->first();

            $kuisioner_administrasi_sebelumnya = intval($bobot_kategori_sebelumnya["bobot_nilai_apr"]) * intval($kuisioner_februari->administrasi) / 100;
            $nilai_kuisioner_kreativitas_sebelumnya = intval($bobot_kategori_kreativitas_sebelumnya["bobot_nilai_apr"]) * intval($kuisioner_kreativitas_sebelumnya->kreativitas) / 100;

            $bobot_jumlah_anak_sebelumnya =  $this->katagoriAprModel->where(["id" => 1])->first();

            foreach ($perhitungan_murid as $jumlah_sebelumnya) {
                if ($kuisioner_februari->jumlah_murid_aktif >= $jumlah_sebelumnya->nilai_awal && $kuisioner_februari->jumlah_murid_aktif <= $jumlah_sebelumnya->nilai_akhir) {
                    $kuisioner_jumlah_murid_sebelumnya = intval($bobot_jumlah_anak_sebelumnya["bobot_nilai_apr"]) * intval($jumlah_sebelumnya->bobot) / 100;
                };
            }

            $bobot_kehadiran_sebelumnya =  $this->katagoriAprModel->where(["id" => 4])->first();


            foreach ($perhitungan_kehadiran as $jumlah_perhitungan_sebelumnya) {
                // dd($$kuisioner_februari->kehadiran);
                if ($kuisioner_februari->kehadiran >= $jumlah_perhitungan_sebelumnya->nilai_awal && $kuisioner_februari->kehadiran <= $jumlah_perhitungan_sebelumnya->nilai_akhir) {
                    $kehadiran_jumlah_sebelumnya = intval($bobot_kehadiran_sebelumnya["bobot_nilai_apr"]) * intval($jumlah_perhitungan_sebelumnya->bobot) / 100;
                };
            }

            $rata_rata_progres_sebelumnya = $this->kuisionerProgressAnakModel->getRataRataData($kuisioner_februari->mitra_pengajar_id, "02", $tahun_update);

            $jumlah_data_progress_sebelumnya = count($this->kuisionerProgressAnakModel->getJumlah($kuisioner_februari->mitra_pengajar_id, "02", $tahun_update));


            $progres_anak_sebelumnya = intval($rata_rata_progres_sebelumnya->total_bobot) / intval($jumlah_data_progress_sebelumnya);
            $bobot_progres_anak_sebelumnya = $this->katagoriAprModel->where(["id" => 5])->first();

            $nilai_progress_anak_sebelumnya = ceil(intval($bobot_progres_anak_sebelumnya["bobot_nilai_apr"]) * intval($progres_anak_sebelumnya) / 100);

            $final_score_februari = intval($kuisioner_jumlah_murid_sebelumnya) + intval($kuisioner_administrasi_sebelumnya) + intval($nilai_kuisioner_kreativitas_sebelumnya) + intval($kehadiran_jumlah_sebelumnya) + intval($nilai_progress_anak_sebelumnya);
        } else {
            $final_score_februari = 0;
        }

        // Kuisoner Maret
        $kuisioner_maret = $this->kuisionerModel->getRekapKuisionerPerbulanMitra($kuisioner->mitra_pengajar_id, "03", $tahun_update);

        if ($kuisioner_maret != null) {
            $kuisioner_kreativitas_sebelumnya = $this->kuisionerKreativitasModel->getKuisionerKreativitasNonPembimbing($kuisioner_maret->mitra_pengajar_id, "03", $tahun_update);

            $bobot_kategori_sebelumnya = $this->katagoriAprModel->where(["id" => $kuisioner_maret->kategori_apr_id])->first();
            $bobot_kategori_kreativitas_sebelumnya = $this->katagoriAprModel->where(["id" => $kuisioner_kreativitas_sebelumnya->kategori_apr_id])->first();

            $kuisioner_administrasi_sebelumnya = intval($bobot_kategori_sebelumnya["bobot_nilai_apr"]) * intval($kuisioner_maret->administrasi) / 100;
            $nilai_kuisioner_kreativitas_sebelumnya = intval($bobot_kategori_kreativitas_sebelumnya["bobot_nilai_apr"]) * intval($kuisioner_kreativitas_sebelumnya->kreativitas) / 100;

            $bobot_jumlah_anak_sebelumnya =  $this->katagoriAprModel->where(["id" => 1])->first();

            foreach ($perhitungan_murid as $jumlah_sebelumnya) {
                if ($kuisioner_maret->jumlah_murid_aktif >= $jumlah_sebelumnya->nilai_awal && $kuisioner_maret->jumlah_murid_aktif <= $jumlah_sebelumnya->nilai_akhir) {
                    $kuisioner_jumlah_murid_sebelumnya = intval($bobot_jumlah_anak_sebelumnya["bobot_nilai_apr"]) * intval($jumlah_sebelumnya->bobot) / 100;
                };
            }

            $bobot_kehadiran_sebelumnya =  $this->katagoriAprModel->where(["id" => 4])->first();


            foreach ($perhitungan_kehadiran as $jumlah_perhitungan_sebelumnya) {
                // dd($$kuisioner_maret->kehadiran);
                if ($kuisioner_maret->kehadiran >= $jumlah_perhitungan_sebelumnya->nilai_awal && $kuisioner_maret->kehadiran <= $jumlah_perhitungan_sebelumnya->nilai_akhir) {
                    $kehadiran_jumlah_sebelumnya = intval($bobot_kehadiran_sebelumnya["bobot_nilai_apr"]) * intval($jumlah_perhitungan_sebelumnya->bobot) / 100;
                };
            }

            $rata_rata_progres_sebelumnya = $this->kuisionerProgressAnakModel->getRataRataData($kuisioner_maret->mitra_pengajar_id, "03", $tahun_update);

            $jumlah_data_progress_sebelumnya = count($this->kuisionerProgressAnakModel->getJumlah($kuisioner_maret->mitra_pengajar_id, "03", $tahun_update));


            $progres_anak_sebelumnya = intval($rata_rata_progres_sebelumnya->total_bobot) / intval($jumlah_data_progress_sebelumnya);
            $bobot_progres_anak_sebelumnya = $this->katagoriAprModel->where(["id" => 5])->first();

            $nilai_progress_anak_sebelumnya = ceil(intval($bobot_progres_anak_sebelumnya["bobot_nilai_apr"]) * intval($progres_anak_sebelumnya) / 100);

            $final_score_maret = intval($kuisioner_jumlah_murid_sebelumnya) + intval($kuisioner_administrasi_sebelumnya) + intval($nilai_kuisioner_kreativitas_sebelumnya) + intval($kehadiran_jumlah_sebelumnya) + intval($nilai_progress_anak_sebelumnya);
        } else {
            $final_score_maret = 0;
        }

        // Kuisoner April
        $kuisioner_april = $this->kuisionerModel->getRekapKuisionerPerbulanMitra($kuisioner->mitra_pengajar_id, "04", $tahun_update);

        if ($kuisioner_april != null) {
            $kuisioner_kreativitas_sebelumnya = $this->kuisionerKreativitasModel->getKuisionerKreativitasNonPembimbing($kuisioner_april->mitra_pengajar_id, "04", $tahun_update);

            $bobot_kategori_sebelumnya = $this->katagoriAprModel->where(["id" => $kuisioner_april->kategori_apr_id])->first();
            $bobot_kategori_kreativitas_sebelumnya = $this->katagoriAprModel->where(["id" => $kuisioner_kreativitas_sebelumnya->kategori_apr_id])->first();

            $kuisioner_administrasi_sebelumnya = intval($bobot_kategori_sebelumnya["bobot_nilai_apr"]) * intval($kuisioner_april->administrasi) / 100;
            $nilai_kuisioner_kreativitas_sebelumnya = intval($bobot_kategori_kreativitas_sebelumnya["bobot_nilai_apr"]) * intval($kuisioner_kreativitas_sebelumnya->kreativitas) / 100;

            $bobot_jumlah_anak_sebelumnya =  $this->katagoriAprModel->where(["id" => 1])->first();

            foreach ($perhitungan_murid as $jumlah_sebelumnya) {
                if ($kuisioner_april->jumlah_murid_aktif >= $jumlah_sebelumnya->nilai_awal && $kuisioner_april->jumlah_murid_aktif <= $jumlah_sebelumnya->nilai_akhir) {
                    $kuisioner_jumlah_murid_sebelumnya = intval($bobot_jumlah_anak_sebelumnya["bobot_nilai_apr"]) * intval($jumlah_sebelumnya->bobot) / 100;
                };
            }

            $bobot_kehadiran_sebelumnya =  $this->katagoriAprModel->where(["id" => 4])->first();


            foreach ($perhitungan_kehadiran as $jumlah_perhitungan_sebelumnya) {
                // dd($$kuisioner_april->kehadiran);
                if ($kuisioner_april->kehadiran >= $jumlah_perhitungan_sebelumnya->nilai_awal && $kuisioner_april->kehadiran <= $jumlah_perhitungan_sebelumnya->nilai_akhir) {
                    $kehadiran_jumlah_sebelumnya = intval($bobot_kehadiran_sebelumnya["bobot_nilai_apr"]) * intval($jumlah_perhitungan_sebelumnya->bobot) / 100;
                };
            }

            $rata_rata_progres_sebelumnya = $this->kuisionerProgressAnakModel->getRataRataData($kuisioner_april->mitra_pengajar_id, "04", $tahun_update);

            $jumlah_data_progress_sebelumnya = count($this->kuisionerProgressAnakModel->getJumlah($kuisioner_april->mitra_pengajar_id, "04", $tahun_update));


            $progres_anak_sebelumnya = intval($rata_rata_progres_sebelumnya->total_bobot) / intval($jumlah_data_progress_sebelumnya);
            $bobot_progres_anak_sebelumnya = $this->katagoriAprModel->where(["id" => 5])->first();

            $nilai_progress_anak_sebelumnya = ceil(intval($bobot_progres_anak_sebelumnya["bobot_nilai_apr"]) * intval($progres_anak_sebelumnya) / 100);

            $final_score_april = intval($kuisioner_jumlah_murid_sebelumnya) + intval($kuisioner_administrasi_sebelumnya) + intval($nilai_kuisioner_kreativitas_sebelumnya) + intval($kehadiran_jumlah_sebelumnya) + intval($nilai_progress_anak_sebelumnya);
        } else {
            $final_score_april = 0;
        }

        // Kuisoner Mei
        $kuisioner_mei = $this->kuisionerModel->getRekapKuisionerPerbulanMitra($kuisioner->mitra_pengajar_id, "05", $tahun_update);

        if ($kuisioner_mei != null) {
            $kuisioner_kreativitas_sebelumnya = $this->kuisionerKreativitasModel->getKuisionerKreativitasNonPembimbing($kuisioner_mei->mitra_pengajar_id, "05", $tahun_update);

            $bobot_kategori_sebelumnya = $this->katagoriAprModel->where(["id" => $kuisioner_mei->kategori_apr_id])->first();
            $bobot_kategori_kreativitas_sebelumnya = $this->katagoriAprModel->where(["id" => $kuisioner_kreativitas_sebelumnya->kategori_apr_id])->first();

            $kuisioner_administrasi_sebelumnya = intval($bobot_kategori_sebelumnya["bobot_nilai_apr"]) * intval($kuisioner_mei->administrasi) / 100;
            $nilai_kuisioner_kreativitas_sebelumnya = intval($bobot_kategori_kreativitas_sebelumnya["bobot_nilai_apr"]) * intval($kuisioner_kreativitas_sebelumnya->kreativitas) / 100;

            $bobot_jumlah_anak_sebelumnya =  $this->katagoriAprModel->where(["id" => 1])->first();

            foreach ($perhitungan_murid as $jumlah_sebelumnya) {
                if ($kuisioner_mei->jumlah_murid_aktif >= $jumlah_sebelumnya->nilai_awal && $kuisioner_mei->jumlah_murid_aktif <= $jumlah_sebelumnya->nilai_akhir) {
                    $kuisioner_jumlah_murid_sebelumnya = intval($bobot_jumlah_anak_sebelumnya["bobot_nilai_apr"]) * intval($jumlah_sebelumnya->bobot) / 100;
                };
            }

            $bobot_kehadiran_sebelumnya =  $this->katagoriAprModel->where(["id" => 4])->first();


            foreach ($perhitungan_kehadiran as $jumlah_perhitungan_sebelumnya) {
                // dd($$kuisioner_mei->kehadiran);
                if ($kuisioner_mei->kehadiran >= $jumlah_perhitungan_sebelumnya->nilai_awal && $kuisioner_mei->kehadiran <= $jumlah_perhitungan_sebelumnya->nilai_akhir) {
                    $kehadiran_jumlah_sebelumnya = intval($bobot_kehadiran_sebelumnya["bobot_nilai_apr"]) * intval($jumlah_perhitungan_sebelumnya->bobot) / 100;
                };
            }

            $rata_rata_progres_sebelumnya = $this->kuisionerProgressAnakModel->getRataRataData($kuisioner_mei->mitra_pengajar_id, "05", $tahun_update);

            $jumlah_data_progress_sebelumnya = count($this->kuisionerProgressAnakModel->getJumlah($kuisioner_mei->mitra_pengajar_id, "05", $tahun_update));


            $progres_anak_sebelumnya = intval($rata_rata_progres_sebelumnya->total_bobot) / intval($jumlah_data_progress_sebelumnya);
            $bobot_progres_anak_sebelumnya = $this->katagoriAprModel->where(["id" => 5])->first();

            $nilai_progress_anak_sebelumnya = ceil(intval($bobot_progres_anak_sebelumnya["bobot_nilai_apr"]) * intval($progres_anak_sebelumnya) / 100);

            $final_score_mei = intval($kuisioner_jumlah_murid_sebelumnya) + intval($kuisioner_administrasi_sebelumnya) + intval($nilai_kuisioner_kreativitas_sebelumnya) + intval($kehadiran_jumlah_sebelumnya) + intval($nilai_progress_anak_sebelumnya);
        } else {
            $final_score_mei = 0;
        }

        // Kuisoner Juni
        $kuisioner_juni = $this->kuisionerModel->getRekapKuisionerPerbulanMitra($kuisioner->mitra_pengajar_id, "06", $tahun_update);

        if ($kuisioner_juni != null) {
            $kuisioner_kreativitas_sebelumnya = $this->kuisionerKreativitasModel->getKuisionerKreativitasNonPembimbing($kuisioner_juni->mitra_pengajar_id, "06", $tahun_update);

            $bobot_kategori_sebelumnya = $this->katagoriAprModel->where(["id" => $kuisioner_juni->kategori_apr_id])->first();
            $bobot_kategori_kreativitas_sebelumnya = $this->katagoriAprModel->where(["id" => $kuisioner_kreativitas_sebelumnya->kategori_apr_id])->first();

            $kuisioner_administrasi_sebelumnya = intval($bobot_kategori_sebelumnya["bobot_nilai_apr"]) * intval($kuisioner_juni->administrasi) / 100;
            $nilai_kuisioner_kreativitas_sebelumnya = intval($bobot_kategori_kreativitas_sebelumnya["bobot_nilai_apr"]) * intval($kuisioner_kreativitas_sebelumnya->kreativitas) / 100;

            $bobot_jumlah_anak_sebelumnya =  $this->katagoriAprModel->where(["id" => 1])->first();

            foreach ($perhitungan_murid as $jumlah_sebelumnya) {
                if ($kuisioner_juni->jumlah_murid_aktif >= $jumlah_sebelumnya->nilai_awal && $kuisioner_juni->jumlah_murid_aktif <= $jumlah_sebelumnya->nilai_akhir) {
                    $kuisioner_jumlah_murid_sebelumnya = intval($bobot_jumlah_anak_sebelumnya["bobot_nilai_apr"]) * intval($jumlah_sebelumnya->bobot) / 100;
                };
            }

            $bobot_kehadiran_sebelumnya =  $this->katagoriAprModel->where(["id" => 4])->first();


            foreach ($perhitungan_kehadiran as $jumlah_perhitungan_sebelumnya) {
                // dd($$kuisioner_juni->kehadiran);
                if ($kuisioner_juni->kehadiran >= $jumlah_perhitungan_sebelumnya->nilai_awal && $kuisioner_juni->kehadiran <= $jumlah_perhitungan_sebelumnya->nilai_akhir) {
                    $kehadiran_jumlah_sebelumnya = intval($bobot_kehadiran_sebelumnya["bobot_nilai_apr"]) * intval($jumlah_perhitungan_sebelumnya->bobot) / 100;
                };
            }

            $rata_rata_progres_sebelumnya = $this->kuisionerProgressAnakModel->getRataRataData($kuisioner_juni->mitra_pengajar_id, "06", $tahun_update);

            $jumlah_data_progress_sebelumnya = count($this->kuisionerProgressAnakModel->getJumlah($kuisioner_juni->mitra_pengajar_id, "06", $tahun_update));


            $progres_anak_sebelumnya = intval($rata_rata_progres_sebelumnya->total_bobot) / intval($jumlah_data_progress_sebelumnya);
            $bobot_progres_anak_sebelumnya = $this->katagoriAprModel->where(["id" => 5])->first();

            $nilai_progress_anak_sebelumnya = ceil(intval($bobot_progres_anak_sebelumnya["bobot_nilai_apr"]) * intval($progres_anak_sebelumnya) / 100);

            $final_score_juni = intval($kuisioner_jumlah_murid_sebelumnya) + intval($kuisioner_administrasi_sebelumnya) + intval($nilai_kuisioner_kreativitas_sebelumnya) + intval($kehadiran_jumlah_sebelumnya) + intval($nilai_progress_anak_sebelumnya);
        } else {
            $final_score_juni = 0;
        }

        // Kuisoner juli
        $kuisioner_juli = $this->kuisionerModel->getRekapKuisionerPerbulanMitra($kuisioner->mitra_pengajar_id, "07", $tahun_update);

        if ($kuisioner_juli != null) {
            $kuisioner_kreativitas_sebelumnya = $this->kuisionerKreativitasModel->getKuisionerKreativitasNonPembimbing($kuisioner_juli->mitra_pengajar_id, "07", $tahun_update);

            $bobot_kategori_sebelumnya = $this->katagoriAprModel->where(["id" => $kuisioner_juli->kategori_apr_id])->first();
            $bobot_kategori_kreativitas_sebelumnya = $this->katagoriAprModel->where(["id" => $kuisioner_kreativitas_sebelumnya->kategori_apr_id])->first();

            $kuisioner_administrasi_sebelumnya = intval($bobot_kategori_sebelumnya["bobot_nilai_apr"]) * intval($kuisioner_juli->administrasi) / 100;
            $nilai_kuisioner_kreativitas_sebelumnya = intval($bobot_kategori_kreativitas_sebelumnya["bobot_nilai_apr"]) * intval($kuisioner_kreativitas_sebelumnya->kreativitas) / 100;

            $bobot_jumlah_anak_sebelumnya =  $this->katagoriAprModel->where(["id" => 1])->first();

            foreach ($perhitungan_murid as $jumlah_sebelumnya) {
                if ($kuisioner_juli->jumlah_murid_aktif >= $jumlah_sebelumnya->nilai_awal && $kuisioner_juli->jumlah_murid_aktif <= $jumlah_sebelumnya->nilai_akhir) {
                    $kuisioner_jumlah_murid_sebelumnya = intval($bobot_jumlah_anak_sebelumnya["bobot_nilai_apr"]) * intval($jumlah_sebelumnya->bobot) / 100;
                };
            }

            $bobot_kehadiran_sebelumnya =  $this->katagoriAprModel->where(["id" => 4])->first();


            foreach ($perhitungan_kehadiran as $jumlah_perhitungan_sebelumnya) {
                // dd($$kuisioner_juli->kehadiran);
                if ($kuisioner_juli->kehadiran >= $jumlah_perhitungan_sebelumnya->nilai_awal && $kuisioner_juli->kehadiran <= $jumlah_perhitungan_sebelumnya->nilai_akhir) {
                    $kehadiran_jumlah_sebelumnya = intval($bobot_kehadiran_sebelumnya["bobot_nilai_apr"]) * intval($jumlah_perhitungan_sebelumnya->bobot) / 100;
                };
            }

            $rata_rata_progres_sebelumnya = $this->kuisionerProgressAnakModel->getRataRataData($kuisioner_juli->mitra_pengajar_id, "07", $tahun_update);

            $jumlah_data_progress_sebelumnya = count($this->kuisionerProgressAnakModel->getJumlah($kuisioner_juli->mitra_pengajar_id, "07", $tahun_update));


            $progres_anak_sebelumnya = intval($rata_rata_progres_sebelumnya->total_bobot) / intval($jumlah_data_progress_sebelumnya);
            $bobot_progres_anak_sebelumnya = $this->katagoriAprModel->where(["id" => 5])->first();

            $nilai_progress_anak_sebelumnya = ceil(intval($bobot_progres_anak_sebelumnya["bobot_nilai_apr"]) * intval($progres_anak_sebelumnya) / 100);

            $final_score_juli = intval($kuisioner_jumlah_murid_sebelumnya) + intval($kuisioner_administrasi_sebelumnya) + intval($nilai_kuisioner_kreativitas_sebelumnya) + intval($kehadiran_jumlah_sebelumnya) + intval($nilai_progress_anak_sebelumnya);
        } else {
            $final_score_juli = 0;
        }

        // Kuisoner agustus
        $kuisioner_agustus = $this->kuisionerModel->getRekapKuisionerPerbulanMitra($kuisioner->mitra_pengajar_id, "08", $tahun_update);

        if ($kuisioner_agustus != null) {
            $kuisioner_kreativitas_sebelumnya = $this->kuisionerKreativitasModel->getKuisionerKreativitasNonPembimbing($kuisioner_agustus->mitra_pengajar_id, "08", $tahun_update);

            $bobot_kategori_sebelumnya = $this->katagoriAprModel->where(["id" => $kuisioner_agustus->kategori_apr_id])->first();
            $bobot_kategori_kreativitas_sebelumnya = $this->katagoriAprModel->where(["id" => $kuisioner_kreativitas_sebelumnya->kategori_apr_id])->first();

            $kuisioner_administrasi_sebelumnya = intval($bobot_kategori_sebelumnya["bobot_nilai_apr"]) * intval($kuisioner_agustus->administrasi) / 100;
            $nilai_kuisioner_kreativitas_sebelumnya = intval($bobot_kategori_kreativitas_sebelumnya["bobot_nilai_apr"]) * intval($kuisioner_kreativitas_sebelumnya->kreativitas) / 100;

            $bobot_jumlah_anak_sebelumnya =  $this->katagoriAprModel->where(["id" => 1])->first();

            foreach ($perhitungan_murid as $jumlah_sebelumnya) {
                if ($kuisioner_agustus->jumlah_murid_aktif >= $jumlah_sebelumnya->nilai_awal && $kuisioner_agustus->jumlah_murid_aktif <= $jumlah_sebelumnya->nilai_akhir) {
                    $kuisioner_jumlah_murid_sebelumnya = intval($bobot_jumlah_anak_sebelumnya["bobot_nilai_apr"]) * intval($jumlah_sebelumnya->bobot) / 100;
                };
            }

            $bobot_kehadiran_sebelumnya =  $this->katagoriAprModel->where(["id" => 4])->first();


            foreach ($perhitungan_kehadiran as $jumlah_perhitungan_sebelumnya) {
                // dd($$kuisioner_agustus->kehadiran);
                if ($kuisioner_agustus->kehadiran >= $jumlah_perhitungan_sebelumnya->nilai_awal && $kuisioner_agustus->kehadiran <= $jumlah_perhitungan_sebelumnya->nilai_akhir) {
                    $kehadiran_jumlah_sebelumnya = intval($bobot_kehadiran_sebelumnya["bobot_nilai_apr"]) * intval($jumlah_perhitungan_sebelumnya->bobot) / 100;
                };
            }

            $rata_rata_progres_sebelumnya = $this->kuisionerProgressAnakModel->getRataRataData($kuisioner_agustus->mitra_pengajar_id, "08", $tahun_update);

            $jumlah_data_progress_sebelumnya = count($this->kuisionerProgressAnakModel->getJumlah($kuisioner_agustus->mitra_pengajar_id, "08", $tahun_update));


            $progres_anak_sebelumnya = intval($rata_rata_progres_sebelumnya->total_bobot) / intval($jumlah_data_progress_sebelumnya);
            $bobot_progres_anak_sebelumnya = $this->katagoriAprModel->where(["id" => 5])->first();

            $nilai_progress_anak_sebelumnya = ceil(intval($bobot_progres_anak_sebelumnya["bobot_nilai_apr"]) * intval($progres_anak_sebelumnya) / 100);

            $final_score_agustus = intval($kuisioner_jumlah_murid_sebelumnya) + intval($kuisioner_administrasi_sebelumnya) + intval($nilai_kuisioner_kreativitas_sebelumnya) + intval($kehadiran_jumlah_sebelumnya) + intval($nilai_progress_anak_sebelumnya);
        } else {
            $final_score_agustus = 0;
        }

        // Kuisoner september
        $kuisioner_september = $this->kuisionerModel->getRekapKuisionerPerbulanMitra($kuisioner->mitra_pengajar_id, "09", $tahun_update);

        if ($kuisioner_september != null) {
            $kuisioner_kreativitas_sebelumnya = $this->kuisionerKreativitasModel->getKuisionerKreativitasNonPembimbing($kuisioner_september->mitra_pengajar_id, "09", $tahun_update);

            $bobot_kategori_sebelumnya = $this->katagoriAprModel->where(["id" => $kuisioner_september->kategori_apr_id])->first();
            $bobot_kategori_kreativitas_sebelumnya = $this->katagoriAprModel->where(["id" => $kuisioner_kreativitas_sebelumnya->kategori_apr_id])->first();

            $kuisioner_administrasi_sebelumnya = intval($bobot_kategori_sebelumnya["bobot_nilai_apr"]) * intval($kuisioner_september->administrasi) / 100;
            $nilai_kuisioner_kreativitas_sebelumnya = intval($bobot_kategori_kreativitas_sebelumnya["bobot_nilai_apr"]) * intval($kuisioner_kreativitas_sebelumnya->kreativitas) / 100;

            $bobot_jumlah_anak_sebelumnya =  $this->katagoriAprModel->where(["id" => 1])->first();

            foreach ($perhitungan_murid as $jumlah_sebelumnya) {
                if ($kuisioner_september->jumlah_murid_aktif >= $jumlah_sebelumnya->nilai_awal && $kuisioner_september->jumlah_murid_aktif <= $jumlah_sebelumnya->nilai_akhir) {
                    $kuisioner_jumlah_murid_sebelumnya = intval($bobot_jumlah_anak_sebelumnya["bobot_nilai_apr"]) * intval($jumlah_sebelumnya->bobot) / 100;
                };
            }

            $bobot_kehadiran_sebelumnya =  $this->katagoriAprModel->where(["id" => 4])->first();


            foreach ($perhitungan_kehadiran as $jumlah_perhitungan_sebelumnya) {
                // dd($$kuisioner_september->kehadiran);
                if ($kuisioner_september->kehadiran >= $jumlah_perhitungan_sebelumnya->nilai_awal && $kuisioner_september->kehadiran <= $jumlah_perhitungan_sebelumnya->nilai_akhir) {
                    $kehadiran_jumlah_sebelumnya = intval($bobot_kehadiran_sebelumnya["bobot_nilai_apr"]) * intval($jumlah_perhitungan_sebelumnya->bobot) / 100;
                };
            }

            $rata_rata_progres_sebelumnya = $this->kuisionerProgressAnakModel->getRataRataData($kuisioner_september->mitra_pengajar_id, "09", $tahun_update);

            $jumlah_data_progress_sebelumnya = count($this->kuisionerProgressAnakModel->getJumlah($kuisioner_september->mitra_pengajar_id, "09", $tahun_update));


            $progres_anak_sebelumnya = intval($rata_rata_progres_sebelumnya->total_bobot) / intval($jumlah_data_progress_sebelumnya);
            $bobot_progres_anak_sebelumnya = $this->katagoriAprModel->where(["id" => 5])->first();

            $nilai_progress_anak_sebelumnya = ceil(intval($bobot_progres_anak_sebelumnya["bobot_nilai_apr"]) * intval($progres_anak_sebelumnya) / 100);

            $final_score_september = intval($kuisioner_jumlah_murid_sebelumnya) + intval($kuisioner_administrasi_sebelumnya) + intval($nilai_kuisioner_kreativitas_sebelumnya) + intval($kehadiran_jumlah_sebelumnya) + intval($nilai_progress_anak_sebelumnya);
        } else {
            $final_score_september = 0;
        }

        // Kuisoner oktober
        $kuisioner_oktober = $this->kuisionerModel->getRekapKuisionerPerbulanMitra($kuisioner->mitra_pengajar_id, "10", $tahun_update);

        if ($kuisioner_oktober != null) {
            $kuisioner_kreativitas_sebelumnya = $this->kuisionerKreativitasModel->getKuisionerKreativitasNonPembimbing($kuisioner_oktober->mitra_pengajar_id, "10", $tahun_update);

            $bobot_kategori_sebelumnya = $this->katagoriAprModel->where(["id" => $kuisioner_oktober->kategori_apr_id])->first();
            $bobot_kategori_kreativitas_sebelumnya = $this->katagoriAprModel->where(["id" => $kuisioner_kreativitas_sebelumnya->kategori_apr_id])->first();

            $kuisioner_administrasi_sebelumnya = intval($bobot_kategori_sebelumnya["bobot_nilai_apr"]) * intval($kuisioner_oktober->administrasi) / 100;
            $nilai_kuisioner_kreativitas_sebelumnya = intval($bobot_kategori_kreativitas_sebelumnya["bobot_nilai_apr"]) * intval($kuisioner_kreativitas_sebelumnya->kreativitas) / 100;

            $bobot_jumlah_anak_sebelumnya =  $this->katagoriAprModel->where(["id" => 1])->first();

            foreach ($perhitungan_murid as $jumlah_sebelumnya) {
                if ($kuisioner_oktober->jumlah_murid_aktif >= $jumlah_sebelumnya->nilai_awal && $kuisioner_oktober->jumlah_murid_aktif <= $jumlah_sebelumnya->nilai_akhir) {
                    $kuisioner_jumlah_murid_sebelumnya = intval($bobot_jumlah_anak_sebelumnya["bobot_nilai_apr"]) * intval($jumlah_sebelumnya->bobot) / 100;
                };
            }

            $bobot_kehadiran_sebelumnya =  $this->katagoriAprModel->where(["id" => 4])->first();


            foreach ($perhitungan_kehadiran as $jumlah_perhitungan_sebelumnya) {
                // dd($$kuisioner_oktober->kehadiran);
                if ($kuisioner_oktober->kehadiran >= $jumlah_perhitungan_sebelumnya->nilai_awal && $kuisioner_oktober->kehadiran <= $jumlah_perhitungan_sebelumnya->nilai_akhir) {
                    $kehadiran_jumlah_sebelumnya = intval($bobot_kehadiran_sebelumnya["bobot_nilai_apr"]) * intval($jumlah_perhitungan_sebelumnya->bobot) / 100;
                };
            }

            $rata_rata_progres_sebelumnya = $this->kuisionerProgressAnakModel->getRataRataData($kuisioner_oktober->mitra_pengajar_id, "10", $tahun_update);

            $jumlah_data_progress_sebelumnya = count($this->kuisionerProgressAnakModel->getJumlah($kuisioner_oktober->mitra_pengajar_id, "10", $tahun_update));


            $progres_anak_sebelumnya = intval($rata_rata_progres_sebelumnya->total_bobot) / intval($jumlah_data_progress_sebelumnya);
            $bobot_progres_anak_sebelumnya = $this->katagoriAprModel->where(["id" => 5])->first();

            $nilai_progress_anak_sebelumnya = ceil(intval($bobot_progres_anak_sebelumnya["bobot_nilai_apr"]) * intval($progres_anak_sebelumnya) / 100);

            $final_score_oktober = intval($kuisioner_jumlah_murid_sebelumnya) + intval($kuisioner_administrasi_sebelumnya) + intval($nilai_kuisioner_kreativitas_sebelumnya) + intval($kehadiran_jumlah_sebelumnya) + intval($nilai_progress_anak_sebelumnya);
        } else {
            $final_score_oktober = 0;
        }

        // Kuisoner november
        $kuisioner_november = $this->kuisionerModel->getRekapKuisionerPerbulanMitra($kuisioner->mitra_pengajar_id, "11", $tahun_update);

        if ($kuisioner_november != null) {
            $kuisioner_kreativitas_sebelumnya = $this->kuisionerKreativitasModel->getKuisionerKreativitasNonPembimbing($kuisioner_november->mitra_pengajar_id, "11", $tahun_update);

            $bobot_kategori_sebelumnya = $this->katagoriAprModel->where(["id" => $kuisioner_november->kategori_apr_id])->first();
            $bobot_kategori_kreativitas_sebelumnya = $this->katagoriAprModel->where(["id" => $kuisioner_kreativitas_sebelumnya->kategori_apr_id])->first();

            $kuisioner_administrasi_sebelumnya = intval($bobot_kategori_sebelumnya["bobot_nilai_apr"]) * intval($kuisioner_november->administrasi) / 100;
            $nilai_kuisioner_kreativitas_sebelumnya = intval($bobot_kategori_kreativitas_sebelumnya["bobot_nilai_apr"]) * intval($kuisioner_kreativitas_sebelumnya->kreativitas) / 100;

            $bobot_jumlah_anak_sebelumnya =  $this->katagoriAprModel->where(["id" => 1])->first();

            foreach ($perhitungan_murid as $jumlah_sebelumnya) {
                if ($kuisioner_november->jumlah_murid_aktif >= $jumlah_sebelumnya->nilai_awal && $kuisioner_november->jumlah_murid_aktif <= $jumlah_sebelumnya->nilai_akhir) {
                    $kuisioner_jumlah_murid_sebelumnya = intval($bobot_jumlah_anak_sebelumnya["bobot_nilai_apr"]) * intval($jumlah_sebelumnya->bobot) / 100;
                };
            }

            $bobot_kehadiran_sebelumnya =  $this->katagoriAprModel->where(["id" => 4])->first();


            foreach ($perhitungan_kehadiran as $jumlah_perhitungan_sebelumnya) {
                // dd($$kuisioner_november->kehadiran);
                if ($kuisioner_november->kehadiran >= $jumlah_perhitungan_sebelumnya->nilai_awal && $kuisioner_november->kehadiran <= $jumlah_perhitungan_sebelumnya->nilai_akhir) {
                    $kehadiran_jumlah_sebelumnya = intval($bobot_kehadiran_sebelumnya["bobot_nilai_apr"]) * intval($jumlah_perhitungan_sebelumnya->bobot) / 100;
                };
            }

            $rata_rata_progres_sebelumnya = $this->kuisionerProgressAnakModel->getRataRataData($kuisioner_november->mitra_pengajar_id, "11", $tahun_update);

            $jumlah_data_progress_sebelumnya = count($this->kuisionerProgressAnakModel->getJumlah($kuisioner_november->mitra_pengajar_id, "11", $tahun_update));


            $progres_anak_sebelumnya = intval($rata_rata_progres_sebelumnya->total_bobot) / intval($jumlah_data_progress_sebelumnya);
            $bobot_progres_anak_sebelumnya = $this->katagoriAprModel->where(["id" => 5])->first();

            $nilai_progress_anak_sebelumnya = ceil(intval($bobot_progres_anak_sebelumnya["bobot_nilai_apr"]) * intval($progres_anak_sebelumnya) / 100);

            $final_score_november = intval($kuisioner_jumlah_murid_sebelumnya) + intval($kuisioner_administrasi_sebelumnya) + intval($nilai_kuisioner_kreativitas_sebelumnya) + intval($kehadiran_jumlah_sebelumnya) + intval($nilai_progress_anak_sebelumnya);
        } else {
            $final_score_november = 0;
        }

        // Kuisoner desember
        $kuisioner_desember = $this->kuisionerModel->getRekapKuisionerPerbulanMitra($kuisioner->mitra_pengajar_id, "12", $tahun_update);

        if ($kuisioner_desember != null) {
            $kuisioner_kreativitas_sebelumnya = $this->kuisionerKreativitasModel->getKuisionerKreativitasNonPembimbing($kuisioner_desember->mitra_pengajar_id, "12", $tahun_update);

            $bobot_kategori_sebelumnya = $this->katagoriAprModel->where(["id" => $kuisioner_desember->kategori_apr_id])->first();
            $bobot_kategori_kreativitas_sebelumnya = $this->katagoriAprModel->where(["id" => $kuisioner_kreativitas_sebelumnya->kategori_apr_id])->first();

            $kuisioner_administrasi_sebelumnya = intval($bobot_kategori_sebelumnya["bobot_nilai_apr"]) * intval($kuisioner_desember->administrasi) / 100;
            $nilai_kuisioner_kreativitas_sebelumnya = intval($bobot_kategori_kreativitas_sebelumnya["bobot_nilai_apr"]) * intval($kuisioner_kreativitas_sebelumnya->kreativitas) / 100;

            $bobot_jumlah_anak_sebelumnya =  $this->katagoriAprModel->where(["id" => 1])->first();

            foreach ($perhitungan_murid as $jumlah_sebelumnya) {
                if ($kuisioner_desember->jumlah_murid_aktif >= $jumlah_sebelumnya->nilai_awal && $kuisioner_desember->jumlah_murid_aktif <= $jumlah_sebelumnya->nilai_akhir) {
                    $kuisioner_jumlah_murid_sebelumnya = intval($bobot_jumlah_anak_sebelumnya["bobot_nilai_apr"]) * intval($jumlah_sebelumnya->bobot) / 100;
                };
            }

            $bobot_kehadiran_sebelumnya =  $this->katagoriAprModel->where(["id" => 4])->first();


            foreach ($perhitungan_kehadiran as $jumlah_perhitungan_sebelumnya) {
                // dd($$kuisioner_desember->kehadiran);
                if ($kuisioner_desember->kehadiran >= $jumlah_perhitungan_sebelumnya->nilai_awal && $kuisioner_desember->kehadiran <= $jumlah_perhitungan_sebelumnya->nilai_akhir) {
                    $kehadiran_jumlah_sebelumnya = intval($bobot_kehadiran_sebelumnya["bobot_nilai_apr"]) * intval($jumlah_perhitungan_sebelumnya->bobot) / 100;
                };
            }

            $rata_rata_progres_sebelumnya = $this->kuisionerProgressAnakModel->getRataRataData($kuisioner_desember->mitra_pengajar_id, "12", $tahun_update);

            $jumlah_data_progress_sebelumnya = count($this->kuisionerProgressAnakModel->getJumlah($kuisioner_desember->mitra_pengajar_id, "12", $tahun_update));


            $progres_anak_sebelumnya = intval($rata_rata_progres_sebelumnya->total_bobot) / intval($jumlah_data_progress_sebelumnya);
            $bobot_progres_anak_sebelumnya = $this->katagoriAprModel->where(["id" => 5])->first();

            $nilai_progress_anak_sebelumnya = ceil(intval($bobot_progres_anak_sebelumnya["bobot_nilai_apr"]) * intval($progres_anak_sebelumnya) / 100);

            $final_score_desember = intval($kuisioner_jumlah_murid_sebelumnya) + intval($kuisioner_administrasi_sebelumnya) + intval($nilai_kuisioner_kreativitas_sebelumnya) + intval($kehadiran_jumlah_sebelumnya) + intval($nilai_progress_anak_sebelumnya);
        } else {
            $final_score_desember = 0;
        }


        $alert = [

            // Jumlah Murid
            'jumlah_murid_aktif' => $kuisioner->jumlah_murid_aktif,
            'skala_nilai_jumlah_murid' => $skala_nilai,
            'bobot_jumlah_anak' => $bobot_jumlah_anak,


            // Administrasi
            'administrasi' => $kuisioner->keterangan,
            'skala_nilai_administrasi' => $kuisioner->nilai,
            'skala_nilai_administrasi_bobot' => $kuisioner->administrasi,

            // Kreativitas
            'kreativitas' => $kuisioner_kreativitas->keterangan,
            'skala_nilai_kreativitas' => $kuisioner_kreativitas->nilai,
            'skala_nilai_kreativitas_bobot' => $kuisioner_kreativitas->kreativitas,

            // Kehadiran
            'kehadiran' => $kuisioner->kehadiran,
            'skala_nilai_kehadiran' => $skala_nilai_kehadiran,
            'skala_nilai_kehadiran_bobot' => $bobot_kehadiran,

            // Progres Anak
            'progres_anak' => ceil($progres_anak),
            'skala_nilai_progress' => "-",
            'skala_nilai_progress_bobot' => '-',

            'progres' => $jumlah_data_progress,
            'rata_rata' => $rata_rata_progres,


            'kuisioner' => $kuisioner,
            'kuisioner_kreativitas' => $kuisioner_kreativitas,
            'nilai_progres_anak' => ceil($nilai_progress_anak),
            'progres_data' => $progres_anak,
            'rincian_progres_anak' => $rincian_progres_anak,

            'final_score_januari' => $final_score_januari,
            'final_score_februari' => $final_score_februari,
            'final_score_maret' => $final_score_maret,
            'final_score_april' => $final_score_april,
            'final_score_mei' => $final_score_mei,
            'final_score_juni' => $final_score_juni,
            'final_score_juli' => $final_score_juli,
            'final_score_agustus' => $final_score_agustus,
            'final_score_september' => $final_score_september,
            'final_score_oktober' => $final_score_oktober,
            'final_score_november' => $final_score_november,
            'final_score_desember' => $final_score_desember,

        ];


        return json_encode($alert);
    }
}
