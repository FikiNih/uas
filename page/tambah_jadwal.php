<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark">Tambah Jadwal</h1>
            </div>
        </div>
    </div>
</div>

<?php
if(isset($_POST['tambah'])){
    $id_kelas = $_POST['id_kelas'];
    $tgl_input = $_POST['tgl_input'];

    $insert_jadwal = mysqli_query($koneksi, "INSERT INTO jadwal (id_kelas, tgl_input) VALUES ('$id_kelas', '$tgl_input')");

    if($insert_jadwal){
        $id_jadwal = mysqli_insert_id($koneksi);

        $hari = $_POST['hari'];
        $jam_mulai = $_POST['jam_mulai'];
        $jam_selesai = $_POST['jam_selesai'];
        $id_materi = $_POST['id_materi'];
        $id_pelatih = $_POST['id_pelatih'];
        $tempat = $_POST['tempat'];

        $jumlah_baris = count($hari);
        $gagal_detail = false;

        for ($i = 0; $i < $jumlah_baris; $i++) {
            if (empty($hari[$i])) {
                continue;
            }
            $h = $hari[$i];
            $jm = $jam_mulai[$i];
            $js = $jam_selesai[$i];
            $im = $id_materi[$i];
            $ip = $id_pelatih[$i];
            $tp = $tempat[$i];

            $insert_detail = mysqli_query($koneksi, "INSERT INTO detail_jadwal (id_jadwal, hari, jam_mulai, jam_selesai, id_materi, id_pelatih, tempat) VALUES ('$id_jadwal', '$h', '$jm', '$js', '$im', '$ip', '$tp')");

            if (!$insert_detail) {
                $gagal_detail = true;
            }
        }

        if (!$gagal_detail) {
            echo '<div class="alert alert-info-dismissible">
            <button type="button" class="close" data-dismiss="alert"
            aria-hidden="true">×</button>
            <h5><i class="icon fas fa-info"></i> Info </h5>
            <h4>Berhasil Disimpan</h4></div>';
            echo '<meta http-equiv="refresh" content="1;url=index.php?page=jadwal">';
        } else {
            echo '<div class="alert alert-warning alert-dismissible">
            <button type="button" class="close" data-dismiss="alert"
            aria-hidden="true">×</button>
            <h5><i class="icon fas fa-info"></i> Info </h5>
            <h4>Jadwal Tersimpan, Namun Sebagian Detail Gagal Disimpan</h4>
            <p>Error: ' . mysqli_error($koneksi) . '</p></div>';
        }
    } else {
        echo '<div class="alert alert-warning alert-dismissible">
        <button type="button" class="close" data-dismiss="alert"
        aria-hidden="true">×</button>
        <h5><i class="icon fas fa-info"></i> Info </h5>
        <h4>Gagal Disimpan</h4>
        <p>Error: ' . mysqli_error($koneksi) . '</p></div>';
    }
}
?>
<section class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <div class="card-body p-2">
                    <form method="POST" action="" id="form-jadwal">
                        <div class="form-group">
                            <label for="id_kelas">Kelas</label>
                            <select name="id_kelas" id="id_kelas" class="form-control" required>
                                <option value="">Pilih Kelas</option>
                                <?php
                                $kelas = mysqli_query($koneksi, "SELECT * FROM kategori");
                                while ($data_kelas = mysqli_fetch_array($kelas)) {
                                    echo '<option value="' . $data_kelas['id_kelas'] . '">' . $data_kelas['nama_kelas'] . '</option>';
                                }
                                ?>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="tgl_input">Tanggal</label>
                            <input type="date" name="tgl_input" id="tgl_input" class="form-control" required>
                        </div>

                        <hr>
                        <h5>Detail Jadwal</h5>

                        <table class="table table-bordered" id="tabel-detail">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Jam Mulai</th>
                                    <th>Jam Selesai</th>
                                    <th>Materi</th>
                                    <th>Pelatih</th>
                                    <th>Tempat</th>
                                    <th></th>
                                </tr>
                            </thead>
                            <tbody id="body-detail">
                                <tr class="baris-detail">
                                    <td>
                                        <input type="date" name="hari[]" class="form-control">
                                    </td>
                                    <td><input type="time" name="jam_mulai[]" class="form-control"></td>
                                    <td><input type="time" name="jam_selesai[]" class="form-control"></td>
                                    <td>
                                        <select name="id_materi[]" class="form-control">
                                            <option value="">Pilih Materi</option>
                                            <?php
                                            $materi = mysqli_query($koneksi, "SELECT * FROM materi");
                                            while ($data_materi = mysqli_fetch_array($materi)) {
                                                echo '<option value="' . $data_materi['id_materi'] . '">' . $data_materi['nama_materi'] . '</option>';
                                            }
                                            ?>
                                        </select>
                                    </td>
                                    <td>
                                        <select name="id_pelatih[]" class="form-control">
                                            <option value="">Pilih Pelatih</option>
                                            <?php
                                            $pelatih = mysqli_query($koneksi, "SELECT * FROM pelatih");
                                            while ($data_pelatih = mysqli_fetch_array($pelatih)) {
                                                echo '<option value="' . $data_pelatih['id_pelatih'] . '">' . $data_pelatih['nama_pelatih'] . '</option>';
                                            }
                                            ?>
                                        </select>
                                    </td>
                                    <td><input type="text" name="tempat[]" placeholder="Tempat" class="form-control"></td>
                                    <td><button type="button" class="btn btn-danger btn-sm btn-hapus-baris">X</button></td>
                                </tr>
                            </tbody>
                        </table>

                        <button type="button" id="btn-tambah-baris" class="btn btn-secondary btn-sm mb-3">+ Tambah Baris</button>

                        <div class="card-footer">
                            <input type="submit" class="btn btn-primary" name="tambah" value="simpan">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

<script>
document.getElementById('btn-tambah-baris').addEventListener('click', function() {
    var bodyDetail = document.getElementById('body-detail');
    var barisBaru = bodyDetail.querySelector('.baris-detail').cloneNode(true);
    barisBaru.querySelectorAll('select, input').forEach(function(el) {
        el.value = '';
    });
    bodyDetail.appendChild(barisBaru);
});

document.getElementById('body-detail').addEventListener('click', function(e) {
    if (e.target.classList.contains('btn-hapus-baris')) {
        var semuaBaris = document.querySelectorAll('.baris-detail');
        if (semuaBaris.length > 1) {
            e.target.closest('.baris-detail').remove();
        }
    }
});
</script>
