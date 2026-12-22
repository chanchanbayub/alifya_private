<?= $this->extend('layout/template') ?>

<?= $this->section('content') ?>

<div class="pagetitle">
    <h1><?= $title ?></h1>
    <nav>
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="#">|</a></li>
            <li class="breadcrumb-item active"><?= $title ?></li>
        </ol>
    </nav>
</div><!-- End Page Title -->

<section class="section dashboard">
    <div class="row">

        <!-- Left side columns -->
        <div class="col-lg-12">
            <div class="row">

                <div class="col-md-12">
                    <div class="card recent-sales overflow-auto">
                        <div class="card-body">
                            <h5 class="card-title">Cek Upah Mitra AHL </h5>
                            <form class="row g-3 text-capitalize" id="cek_harga_perbulan">
                                <?= csrf_field(); ?>
                                <div class="col-md-12">
                                    <label for="bulan_table" class="form-label">Pilih Bulan :</label>
                                    <input type="month" name="bulan_table" id="bulan_table" class="form-control">
                                    <div class="invalid-feedback error-bulan-table">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <button class="btn btn-outline-primary btn-block search" id="cek_data" type="submit"> <i class="bi bi-search"></i> Cari</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="col-12">
                    <div class="card recent-sales overflow-auto">
                        <div class="card-body">
                            <h5 class="card-title"><?= $title ?> <span>| Bulan Tersebut </span></h5>
                            <table class="table table-bordered" style="text-transform: capitalize;">
                                <thead>
                                    <tr>
                                        <th scope="col">No</th>
                                        <th scope="col">Mitra Pengajar</th>
                                        <th scope="col">Bulan</th>
                                        <th scope="col">Gaji Pokok</th>
                                        <th scope="col">Bonus Kehadiran</th>
                                        <th scope="col">Insentif/Backup</th>
                                        <th scope="col">Booster Penugasan</th>
                                        <th scope="col">Model Class</th>
                                        <th scope="col">Penalangan</th>
                                        <th scope="col">Lain-Lain</th>
                                    </tr>
                                </thead>
                                <tbody id="harga_table_data">
                                    <tr>
                                        <td colspan="9" style="text-align: center;">Tidak Ada Data</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <!-- End Recent Sales -->

                <!-- Recent Sales -->
                <div class="col-12">
                    <div class="card recent-sales overflow-auto">

                        <div class="filter">
                            <a class="icon" href="#" data-bs-toggle="dropdown"><i class="bi bi-three-dots"></i></a>
                            <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow">
                                <li class="dropdown-header text-start">
                                    <h6>Aksi</h6>
                                </li>
                                <li><a type="button" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#exampleModal" data-bs-whatever="@mdo"><i class="bi bi-plus"></i> Tambah <?= $title ?></a></li>
                                <li><a type="button" class="dropdown-item" data-bs-toggle="modal" data-bs-target="#updateUpahAhlModal"><i class="bi bi-plus"></i> Update Harga Bulan Ini</a></li>
                            </ul>
                        </div>

                        <div class="card-body">
                            <h5 class="card-title"><?= $title ?> <span>| Table </span></h5>
                            <table class="table table-bordered" id="data_table">
                                <thead>
                                    <tr>
                                        <th scope="col">No</th>
                                        <th scope="col">Mitra Pengajar</th>
                                        <th scope="col">Bulan</th>
                                        <th scope="col">Gaji Pokok</th>
                                        <th scope="col">Bonus Kehadiran</th>
                                        <th scope="col">Insentif/Backup</th>
                                        <th scope="col">Booster Penugasan</th>
                                        <th scope="col">Model Class</th>
                                        <th scope="col">Penalangan</th>
                                        <th scope="col">Lain-Lain</th>
                                        <th scope="col">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>

                                </tbody>
                            </table>

                        </div>

                    </div>

                </div>
                <!-- End Recent Sales -->





            </div>
        </div><!-- End Left side columns -->

    </div>
</section>

<!-- Modal -->
<div class="modal fade" id="updateUpahAhlModal" tabindex="-1" aria-labelledby="updateHargaModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="updateHargaModalLabel">Update Upah Mitra AHL</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="update_harga_form">
                    <div class="mb-3">
                        <label for="bulan_sebelumnya" class="col-form-label">Silahkan Pilih Bulan Sebelumnya :</label>
                        <input type="date" name="bulan" id="bulan_sebelumnya" class="form-control">
                        <div class="invalid-feedback error-bulan-sebelumnya">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="bulan_update" class="col-form-label">Silahkan Pilih Bulan Sekarang :</label>
                        <input type="date" name="bulan_update" id="bulan_update" class="form-control">
                        <div class="invalid-feedback error-bulan-update">
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal"><i class="bi bi-x-square"></i> Batal</button>
                        <button type="submit" class="btn btn-outline-success update"> <i class="bi bi-arrow-right"></i> Update Upah Mitra Ahl</button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
<!-- modal save-->
<div class="modal fade" id="exampleModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5" id="exampleModalLabel"><?= $title ?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="add_form">
                    <?= csrf_field(); ?>
                    <div class="mb-3">
                        <label for="mitra_ahl_id" class="col-form-label">Mitra Pengajar :</label>
                        <select name="mitra_ahl_id" id="mitra_ahl_id" class="form-select">
                            <option value="">--Silahkan Pilih--</option>
                            <?php foreach ($mitra_pengajar_ahl as $mitra_pengajar_ahl) : ?>
                                <option value="<?= $mitra_pengajar_ahl->mitra_id ?>"><?= $mitra_pengajar_ahl->nama_lengkap ?></option>
                            <?php endforeach; ?>

                        </select>
                        <div class="invalid-feedback error-mitra">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="bulan" class="form-label">Pilih Bulan :</label>
                        <input type="month" name="bulan" id="bulan" class="form-control">
                        <div class="invalid-feedback error-bulan">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="upah_mitra" class="col-form-label">Gaji Pokok :</label>
                        <input type="number" class="form-control" id="upah_mitra" name="upah_mitra" placeholder="50000">
                        <div class="invalid-feedback error-upah-mitra">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="bonus_kehadiran" class="col-form-label">Bonus Kehadiran :</label>
                        <input type="number" class="form-control" id="bonus_kehadiran" name="bonus_kehadiran" placeholder="50000">
                        <div class="invalid-feedback error-bonus-kehadiran">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="insentif" class="col-form-label">Insentif/Backup :</label>
                        <input type="number" class="form-control" id="insentif" name="insentif" placeholder="50000">
                        <div class="invalid-feedback error-insentif">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="booster_penugasan" class="col-form-label">Booster Penugasan :</label>
                        <input type="number" class="form-control" id="booster_penugasan" name="booster_penugasan" placeholder="50000">
                        <div class="invalid-feedback error-booster-penugasan">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="model_class" class="col-form-label">Model Class :</label>
                        <input type="number" class="form-control" id="model_class" name="model_class" placeholder="50000">
                        <div class="invalid-feedback error-model">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="penalangan" class="col-form-label">Penalangan :</label>
                        <input type="number" class="form-control" id="penalangan" name="penalangan" placeholder="50000">
                        <div class="invalid-feedback error-penalangan">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="lain_lain" class="col-form-label">Lain Lain :</label>
                        <input type="number" class="form-control" id="lain_lain" name="lain_lain" placeholder="50000">
                        <div class="invalid-feedback error-lain-lain">
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal"><i class="bi bi-x-square"></i> Batal</button>
                        <button type="submit" class="btn btn-outline-success save"> <i class="bi bi-arrow-right"></i> Kirim</button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
<!-- End Modal Save -->

<!-- Modal Edit -->
<div class="modal fade" id="editModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title"> Form <small>Edit <?= $title ?></small> </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="edit_form" autocomplete="off">
                    <?= csrf_field(); ?>
                    <div class="form_group">
                        <div class="mb-3">
                            <input type="hidden" class="form-control" id="id_edit" name="id">
                            <label for="mitra_ahl_id_edit" class="col-form-label">Mitra Pengajar :</label>
                            <select name="mitra_ahl_id" id="mitra_ahl_id_edit" class="form-select">
                                <option value="">--Silahkan Pilih--</option>


                            </select>
                            <div class="invalid-feedback error-mitra-edit">
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="bulan_edit" class="form-label">Pilih Bulan :</label>
                        <input type="date" name="bulan" id="bulan_edit" class="form-control">
                        <div class="invalid-feedback error-bulan-edit">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="upah_mitra_edit" class="col-form-label">Gaji Pokok :</label>
                        <input type="number" class="form-control" id="upah_mitra_edit" name="upah_mitra" placeholder="50000">
                        <div class="invalid-feedback error-upah-mitra-edit">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="bonus_kehadiran_edit" class="col-form-label">Bonus Kehadiran :</label>
                        <input type="number" class="form-control" id="bonus_kehadiran_edit" name="bonus_kehadiran_edit" placeholder="50000">
                        <div class="invalid-feedback error-bonus-kehadiran_edit">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="insentif_edit" class="col-form-label">Insentif/Backup :</label>
                        <input type="number" class="form-control" id="insentif_edit" name="insentif" placeholder="50000">
                        <div class="invalid-feedback error-insentif-edit">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="booster_penugasan_edit" class="col-form-label">Booster Penugasan :</label>
                        <input type="number" class="form-control" id="booster_penugasan_edit" name="booster_penugasan_edit" placeholder="50000">
                        <div class="invalid-feedback error-booster-penugasan_edit">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="model_class_edit" class="col-form-label">Model Class :</label>
                        <input type="number" class="form-control" id="model_class_edit" name="model_class" placeholder="50000">
                        <div class="invalid-feedback error-model-edit">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="penalangan_edit" class="col-form-label">Penalangan :</label>
                        <input type="number" class="form-control" id="penalangan_edit" name="penalangan_edit" placeholder="50000">
                        <div class="invalid-feedback error-penalangan-edit">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="lain_lain_edit" class="col-form-label">Lain Lain :</label>
                        <input type="number" class="form-control" id="lain_lain_edit" name="lain_lain" placeholder="50000">
                        <div class="invalid-feedback error-lain-lain-edit">
                        </div>
                    </div>

                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-danger" data-bs-dismiss="modal"> <i class="bi bi-x-lg"></i> Batal</button>
                        <button type="submit" class="btn btn-outline-success update"> <i class="bi bi-arrow-right"></i> Ubah</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- End Edit Modal-->

<!-- Modal hapus  -->
<div class="modal fade" id="deleteModal" tabindex="0">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Form <small> Hapus <?= $title ?> </small></h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="delete_form">
                    <?= csrf_field(); ?>
                    <input type="hidden" class="form-control" id="id_delete" name="id">
                    <div class="modal-body">
                        <p>Apakah Anda Yakin ?</p>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-outline-primary" data-bs-dismiss="modal"> <i class="bi bi-x-lg"></i> Batal</button>
                        <button type="submit" class="btn btn-outline-danger button_delete"> <i class="bi bi-trash"></i> Hapus</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<!-- End hapus Modal-->

<!-- Notification Modal -->
<div class="modal fade" id="notifModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h1 class="modal-title fs-5 badge text-bg-danger" id="exampleModalLabel">Perhatian !! </h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="text-body-secondary" style="text-align: justify;">Sebelum melakukan update harga, diharapkan melakukan pengecekan terlebih dahulu pada halaman ini, dengan menggunakan fitur filter !!</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-success" data-bs-dismiss="modal">Ok, mengerti</button>
            </div>
        </div>
    </div>
</div>


<script src="https://code.jquery.com/jquery-3.7.1.min.js" integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

<script>
    $(document).ready(function() {

        $('#mitra_ahl_id').select2({
            theme: 'bootstrap-5',
            dropdownParent: $('#exampleModal')
        });

        $('#mitra_ahl_id_edit').select2({
            theme: 'bootstrap-5',
            dropdownParent: $('#editModal')
        });

        $('#data_table').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: '/admin/upah_mitra_ahl/getUpahAhl',
                method: 'POST'
            },
            order: [],
            columns: [{
                    data: 'no',
                    orderable: true
                },
                {
                    data: 'nama_lengkap',
                },
                {
                    data: 'bulan',
                },

                {
                    data: 'upah_mitra',
                    render: $.fn.dataTable.render.number('.', '.', 0, '')
                },
                {
                    data: 'bonus_kehadiran',
                    render: $.fn.dataTable.render.number('.', '.', 0, '')
                },
                {
                    data: 'insentif',
                    render: $.fn.dataTable.render.number('.', '.', 0, '')
                },
                {
                    data: 'booster_penugasan',
                    render: $.fn.dataTable.render.number('.', '.', 0, '')
                },
                {
                    data: 'model_class',
                    render: $.fn.dataTable.render.number('.', '.', 0, '')
                },
                {
                    data: 'penalangan',
                    render: $.fn.dataTable.render.number('.', '.', 0, '')
                },
                {
                    data: 'lain_lain',
                    render: $.fn.dataTable.render.number('.', '.', 0, '')
                },

                {
                    data: 'action',
                    orderable: false
                },

            ],
        });

        $("#notifModal").modal('show');

    });

    $(document).ready(function(e) {

        $("#add_form").submit(function(e) {
            e.preventDefault();

            let mitra_ahl_id = $("#mitra_ahl_id").val();
            let bulan = $("#bulan").val();
            let upah_mitra = $("#upah_mitra").val();
            let bonus_kehadiran = $("#bonus_kehadiran").val();
            let insentif = $("#insentif").val();
            let booster_penugasan = $("#booster_penugasan").val();
            let model_class = $("#model_class").val();
            let penalangan = $("#penalangan").val();
            let lain_lain = $("#lain_lain").val();

            $.ajax({
                url: '/admin/upah_mitra_ahl/insert',
                method: 'post',
                dataType: 'JSON',
                data: {
                    mitra_ahl_id: mitra_ahl_id,
                    bulan: bulan,
                    upah_mitra: upah_mitra,
                    bonus_kehadiran: bonus_kehadiran,
                    insentif: insentif,
                    booster_penugasan: booster_penugasan,
                    model_class: model_class,
                    penalangan: penalangan,
                    lain_lain: lain_lain,

                },
                beforeSend: function() {
                    $('.save').html("<span class='spinner-border spinner-border-sm' role='harga' aria-hidden='true'></span>Loading...");
                    $('.save').prop('disabled', true);
                },
                success: function(response) {
                    $('.save').html('<i class="bi bi-box-arrow-in-right"></i> Kirim');
                    $('.save').prop('disabled', false);
                    if (response.error) {
                        if (response.error.mitra_ahl_id) {
                            $("#mitra_ahl_id").addClass('is-invalid');
                            $(".error-mitra").html(response.error.mitra_ahl_id);
                        } else {
                            $("#mitra_ahl_id").removeClass('is-invalid');
                            $(".error-mitra").html('');
                        }

                        if (response.error.bulan) {
                            $("#bulan").addClass('is-invalid');
                            $(".error-bulan").html(response.error.bulan);
                        } else {
                            $("#bulan").removeClass('is-invalid');
                            $(".error-bulan").html('');
                        }

                        if (response.error.upah_mitra) {
                            $("#upah_mitra").addClass('is-invalid');
                            $(".error-upah-mitra").html(response.error.upah_mitra);
                        } else {
                            $("#upah_mitra").removeClass('is-invalid');
                            $(".error-upah-mitra").html('');
                        }
                        if (response.error.bonus_kehadiran) {
                            $("#bonus_kehadiran").addClass('is-invalid');
                            $(".error-bonus-kehadiran").html(response.error.bonus_kehadiran);
                        } else {
                            $("#bonus_kehadiran").removeClass('is-invalid');
                            $(".error-bonus-kehadiran").html('');
                        }
                        if (response.error.insentif) {
                            $("#insentif").addClass('is-invalid');
                            $(".error-insentif").html(response.error.insentif);
                        } else {
                            $("#insentif").removeClass('is-invalid');
                            $(".error-insentif").html('');
                        }
                        if (response.error.booster_penugasan) {
                            $("#booster_penugasan").addClass('is-invalid');
                            $(".error-booster-penugasan").html(response.error.booster_penugasan);
                        } else {
                            $("#booster_penugasan").removeClass('is-invalid');
                            $(".error-booster-penugasan").html('');
                        }
                        if (response.error.model_class) {
                            $("#model_class").addClass('is-invalid');
                            $(".error-model").html(response.error.model_class);
                        } else {
                            $("#model_class").removeClass('is-invalid');
                            $(".error-model").html('');
                        }
                        if (response.error.penalangan) {
                            $("#penalangan").addClass('is-invalid');
                            $(".error-penalangan").html(response.error.penalangan);
                        } else {
                            $("#penalangan").removeClass('is-invalid');
                            $(".error-penalangan").html('');
                        }
                        if (response.error.lain_lain) {
                            $("#lain_lain").addClass('is-invalid');
                            $(".error-lain-lain").html(response.error.lain_lain);
                        } else {
                            $("#lain_lain").removeClass('is-invalid');
                            $(".error-lain-lain").html('');
                        }

                        if (response.error.duplikat) {
                            Swal.fire({
                                icon: 'error',
                                title: `${response.error.duplikat}`,
                            });
                        }

                    } else {
                        Swal.fire({
                            icon: 'success',
                            title: `${response.success}`,
                        });
                        setTimeout(function() {
                            location.reload();
                        }, 1000)
                    }
                },
                error: function() {
                    Swal.fire({
                        icon: 'error',
                        title: `Data Belum Tersimpan!`,
                    });
                    $('.save').html('<i class="bi bi-box-arrow-in-right"></i> Kirim');
                    $('.save').prop('disabled', false);
                }
            });
        })
    });

    // Aksi Edit 
    $(document).on('click', "#edit", function(e) {
        e.preventDefault();
        let id = $(this).attr('data-id');
        $.ajax({
            url: '/admin/upah_mitra_ahl/edit',
            method: 'get',
            dataType: 'JSON',
            data: {
                id: id,

            },
            success: function(response) {
                // console.log(response);
                $("#id_edit").val(response.upah_mitra.id);
                $("#bulan_edit").val(response.upah_mitra.bulan);
                $("#upah_mitra_edit").val(response.upah_mitra.upah_mitra);
                $("#insentif_edit").val(response.upah_mitra.insentif);
                $("#model_class_edit").val(response.upah_mitra.model_class);
                $("#bonus_kehadiran_edit").val(response.upah_mitra.bonus_kehadiran);
                $("#booster_penugasan_edit").val(response.upah_mitra.booster_penugasan);
                $("#penalangan_edit").val(response.upah_mitra.penalangan);
                $("#lain_lain_edit").val(response.upah_mitra.lain_lain);


                let mitra_ahl_data = `<option value="">--Silahkan Pilih--</option>`;

                response.mitra_ahl.forEach(function(e) {
                    mitra_ahl_data += `<option value="${e.mitra_id}"> ${e.nama_lengkap} </option>`
                });

                $("#mitra_ahl_id_edit").html(mitra_ahl_data);

                $("#mitra_ahl_id_edit").val(response.upah_mitra.mitra_ahl_id).trigger('change');


            }
        });
    });

    $("#edit_form").submit(function(e) {
        e.preventDefault();
        let id = $("#id_edit").val();
        let mitra_ahl_id = $("#mitra_ahl_id_edit").val();
        let bulan = $("#bulan_edit").val();
        let upah_mitra = $("#upah_mitra_edit").val();
        let insentif = $("#insentif_edit").val();
        let model_class = $("#model_class_edit").val();
        let bonus_kehadiran = $("#bonus_kehadiran_edit").val();
        let booster_penugasan = $("#booster_penugasan_edit").val();
        let penalangan = $("#penalangan_edit").val();
        let lain_lain = $("#lain_lain_edit").val();

        $.ajax({
            url: '/admin/upah_mitra_ahl/update',
            method: 'post',
            dataType: 'JSON',
            data: {
                id: id,
                mitra_ahl_id: mitra_ahl_id,
                bulan: bulan,
                upah_mitra: upah_mitra,
                insentif: insentif,
                model_class: model_class,
                bonus_kehadiran: bonus_kehadiran,
                booster_penugasan: booster_penugasan,
                penalangan: penalangan,
                lain_lain: lain_lain,
            },
            beforeSend: function() {
                $('.update').html("<span class='spinner-border spinner-border-sm' role='status' aria-hidden='true'></span>Loading...");
                $('.update').prop('disabled', true);
            },
            success: function(response) {
                $('.update').html('<i class="bi bi-box-arrow-in-right"></i> Kirim');
                $('.update').prop('disabled', false);
                if (response.error) {
                    if (response.error.mitra_ahl_id) {
                        $("#mitra_ahl_id_edit").addClass('is-invalid');
                        $(".error-mitra-edit").html(response.error.mitra_ahl_id);
                    } else {
                        $("#mitra_ahl_id_edit").removeClass('is-invalid');
                        $(".error-mitra-edit").html('');
                    }

                    if (response.error.bulan) {
                        $("#bulan_edit").addClass('is-invalid');
                        $(".error-bulan-edit").html(response.error.bulan);
                    } else {
                        $("#bulan_edit").removeClass('is-invalid');
                        $(".error-bulan-edit").html('');
                    }

                    if (response.error.upah_mitra) {
                        $("#upah_mitra_edit").addClass('is-invalid');
                        $(".error-upah-mitra-edit").html(response.error.upah_mitra);
                    } else {
                        $("#upah_mitra_edit").removeClass('is-invalid');
                        $(".error-upah-mitra-edit").html('');
                    }
                    if (response.error.insentif) {
                        $("#insentif_edit").addClass('is-invalid');
                        $(".error-insentif-edit").html(response.error.insentif);
                    } else {
                        $("#insentif_edit").removeClass('is-invalid');
                        $(".error-insentif-edit").html('');
                    }
                    if (response.error.model_class) {
                        $("#model_class_edit").addClass('is-invalid');
                        $(".error-model-edit").html(response.error.model_class);
                    } else {
                        $("#model_class_edit").removeClass('is-invalid');
                        $(".error-model-edit").html('');
                    }
                    if (response.error.bonus_kehadiran) {
                        $("#bonus_kehadiran_edit").addClass('is-invalid');
                        $(".error-bonus-kehadiran-edit").html(response.error.bonus_kehadiran);
                    } else {
                        $("#bonus_kehadiran_edit").removeClass('is-invalid');
                        $(".error-bonus-kehadiran-edit").html('');
                    }
                    if (response.error.booster_penugasan) {
                        $("#booster_penugasan_edit").addClass('is-invalid');
                        $(".error-booster-penugasan-edit").html(response.error.booster_penugasan);
                    } else {
                        $("#booster_penugasan_edit").removeClass('is-invalid');
                        $(".error-booster-penugasan-edit").html('');
                    }
                    if (response.error.penalangan) {
                        $("#penalangan_edit").addClass('is-invalid');
                        $(".error-penalangan-edit").html(response.error.penalangan);
                    } else {
                        $("#penalangan_edit").removeClass('is-invalid');
                        $(".error-penalangan-edit").html('');
                    }
                    if (response.error.lain_lain) {
                        $("#lain_lain_edit").addClass('is-invalid');
                        $(".error-lain-lain-edit").html(response.error.lain_lain);
                    } else {
                        $("#lain_lain_edit").removeClass('is-invalid');
                        $(".error-lain-lain-edit").html('');
                    }

                } else {
                    Swal.fire({
                        icon: 'success',
                        title: `${response.success}`,
                    });
                    setTimeout(function() {
                        location.reload();
                    }, 1000)
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: `Data Belum Tersimpan!`,
                });
                $('.update').html('<i class="bi bi-box-arrow-in-right"></i> Kirim');
                $('.update').prop('disabled', false);
            }
        });
    });
    // End Aksi

    // Aksi Hapus
    $(document).on('click', "#delete", function(e) {
        e.preventDefault();
        let id = $(this).attr('data-id');
        $.ajax({
            url: '/admin/upah_mitra_ahl/edit',
            method: 'get',
            dataType: 'JSON',
            data: {
                id: id,
            },
            success: function(response) {
                $("#id_delete").val(response.upah_mitra.id);
            }
        });
    });

    $("#delete_form").submit(function(e) {
        e.preventDefault();
        let id = $("#id_delete").val();
        $.ajax({
            url: '/admin/upah_mitra_ahl/delete',
            method: 'post',
            dataType: 'JSON',
            data: {
                id: id,
            },
            beforeSend: function() {
                $('.button_delete').html("<span class='spinner-border spinner-border-sm' role='harga' aria-hidden='true'></span>Loading...");
                $('.button_delete').prop('disabled', true);
            },
            success: function(response) {
                $('.button_delete').html('<i class="bi bi-trash"></i> Hapus');
                $('.button_delete').prop('disabled', false);

                $("#deleteModal").modal('hide');
                Swal.fire({
                    icon: 'success',
                    title: `${response.success}`,
                });
                setTimeout(function() {
                    location.reload();
                }, 1000)
            },
            error: function(response) {

                Swal.fire({
                    icon: 'error',
                    title: `Data Gagal di Hapus!`,
                });
                $('.button_delete').html('<i class="bi bi-trash"></i> Hapus');
                $('.button_delete').prop('disabled', false);

            }
        });
    });
    // End Aksi Hapus

    $("#update_harga_form").submit(function(e) {
        e.preventDefault();
        let bulan = $("#bulan_sebelumnya").val();
        let bulan_update = $("#bulan_update").val();

        $.ajax({
            url: '/admin/upah_mitra_ahl/update_harga',
            method: 'post',
            dataType: 'JSON',
            data: {
                bulan: bulan,
                bulan_update: bulan_update,
            },
            beforeSend: function() {
                $('.update').html("<span class='spinner-border spinner-border-sm' role='harga' aria-hidden='true'></span>Loading...");
                $('.update').prop('disabled', true);
            },
            success: function(response) {
                $('.update').html('<i class="bi bi-box-arrow-in-right"></i> Update Upah Mitra Ahl');
                $('.update').prop('disabled', false);
                if (response.error) {

                    if (response.error.bulan) {
                        $("#bulan_sebelumnya").addClass('is-invalid');
                        $(".error-bulan-sebelumnya").html(response.error.bulan);
                    } else {
                        $("#bulan_sebelumnya").removeClass('is-invalid');
                        $(".error-bulan-sebelumnya").html('');
                    }
                    if (response.error.bulan_update) {
                        $("#bulan_update").addClass('is-invalid');
                        $(".error-bulan-update").html(response.error.bulan_update);
                    } else {
                        $("#bulan_update").removeClass('is-invalid');
                        $(".error-bulan-update").html('');
                    }

                    if (response.error.data) {
                        Swal.fire({
                            icon: 'error',
                            title: `${response.error.data}`,
                        });
                    }

                } else {
                    Swal.fire({
                        icon: 'success',
                        title: `${response.success}`,
                    });
                    setTimeout(function() {
                        location.reload();
                    }, 1000)
                }
            },
            error: function() {
                Swal.fire({
                    icon: 'error',
                    title: `Data Belum Tersimpan!`,
                });
                $('.update').html('<i class="bi bi-box-arrow-in-right"></i> Update Upah Mitra Ahl');
                $('.update').prop('disabled', false);
            }
        });
    })

    $(document).ready(function(e) {
        $("#cek_harga_perbulan").submit(function(e) {
            e.preventDefault();
            let bulan = $("#bulan_table").val();
            $.ajax({
                url: '/admin/upah_mitra_ahl/cek_upah_perbulan',
                data: {
                    bulan: bulan
                },
                dataType: 'json',
                type: 'POST',
                beforeSend: function() {
                    $('#cek_data').html("<span class='spinner-border spinner-border-sm' role='status' aria-hidden='true'></span>Loading...");
                    $('#cek_data').prop('disabled', true);
                },
                success: function(response) {
                    let no = 1;
                    let table_data = ``;
                    $('#cek_data').html('<i class="bi bi-search"></i> Search');
                    $('#cek_data').prop('disabled', false);
                    if (response.harga.length >= 1) {
                        response.harga.forEach(function(e) {
                            table_data += `<tr>
                                <td>${no++}</td>
                                <td>${e.nama_lengkap}</td>
                                <td>${e.bulan}</td>
                                <td>Rp. ${new Intl.NumberFormat().format(e.upah_mitra)} </td>
                                <td>Rp. ${new Intl.NumberFormat().format(e.bonus_kehadiran)} </td>
                                <td>Rp. ${new Intl.NumberFormat().format(e.insentif)} </td>
                                <td>Rp. ${new Intl.NumberFormat().format(e.booster_penugasan)} </td>
                                <td>Rp. ${new Intl.NumberFormat().format(e.model_class)} </td>
                                <td>Rp. ${new Intl.NumberFormat().format(e.penalangan)} </td>
                                <td>Rp. ${new Intl.NumberFormat().format(e.lain_lain)} </td>
                            </tr>`;
                        });
                        $("#harga_table_data").html(table_data);
                    } else {
                        table_data += `<tr>
                                <td colspan="9" style="text-align:center">Data Tidak ditemukan</td>
                            </tr>`;
                        $("#harga_table_data").html(table_data);
                    }

                },
                error: function() {
                    Swal.fire({
                        icon: 'error',
                        title: `Data Belum Tersimpan!`,
                    });
                    $('#cek_data').html('<i class="bi bi-search"></i> Search');
                    $('#cek_data').prop('disabled', false);
                }
            });
        })
    });
</script>

<?= $this->endSection(); ?>