<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark">Edit Jadwal</h1>
            </div>
        </div>
    </div>
</div>

<?php
$kd = $_GET['kd'];
$edit = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM jadwal WHERE id_jadwal='$kd'"));

if(isset($_POST['simpan_header'])){
    $id_jadwal = $_POST['id_jadwal'];
    $id_kelas = $_POST['id_kelas'];
    $tgl_input = $_POST['tgl_input'];

    $update = mysqli_query($koneksi, "UPDATE jadwal SET id_kelas='$id_kelas', tgl_input='$tgl_input' WHERE id_jadwal='$id_jadwal'");

    if ($update) {
        echo '<div class="alert alert-info-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <h5><i class="icon fas fa-info"></i> Info </h5>
                <h4>Berhasil Disimpan</h4>
              </div>';
        echo '<meta http-equiv="refresh" content="1;url=index.php?page=edit_jadwal&kd=' . $id_jadwal . '">';
    } else {
        echo '<div class="alert alert-danger alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <h5><i class="icon fas fa-info"></i> Info </h5>
                <h4>Gagal Disimpan</h4>
              </div>';
    }
}

if(isset($_POST['tambah_detail'])){
    $id_jadwal = $_POST['id_jadwal'];
    $hari = $_POST['hari'];
    $jam_mulai = $_POST['jam_mulai'];
    $jam_selesai = $_POST['jam_selesai'];
    $id_materi = $_POST['id_materi'];
    $id_pelatih = $_POST['id_pelatih'];
    $tempat = $_POST['tempat'];

    $insert = mysqli_query($koneksi, "INSERT INTO detail_jadwal (id_jadwal, hari, jam_mulai, jam_selesai, id_materi, id_pelatih, tempat) VALUES ('$id_jadwal', '$hari', '$jam_mulai', '$jam_selesai', '$id_materi', '$id_pelatih', '$tempat')");

    if ($insert) {
        echo '<div class="alert alert-info-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <h5><i class="icon fas fa-info"></i> Info </h5>
                <h4>Detail Berhasil Ditambahkan</h4>
              </div>';
        echo '<meta http-equiv="refresh" content="1;url=index.php?page=edit_jadwal&kd=' . $id_jadwal . '">';
    } else {
        echo '<div class="alert alert-danger alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <h5><i class="icon fas fa-info"></i> Info </h5>
                <h4>Gagal Menambahkan Detail</h4>
                <p>Error: ' . mysqli_error($koneksi) . '</p>
              </div>';
    }
}
?>

<section class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <h5>Informasi Jadwal</h5>
                <form method="POST" action="">
                    <input type="hidden" name="id_jadwal" value="<?= $edit['id_jadwal']; ?>">

                    <div class="form-group">
                        <label for="id_kelas">Kelas</label>
                        <select name="id_kelas" id="id_kelas" class="form-control">
                            <option value="">Pilih Kelas</option>
                            <?php
                            $kelas = mysqli_query($koneksi, "SELECT * FROM kategori");
                            while ($data_kelas = mysqli_fetch_array($kelas)) {
                                $selected = ($data_kelas['id_kelas'] == $edit['id_kelas']) ? 'selected' : '';
                                echo '<option value="' . $data_kelas['id_kelas'] . '" ' . $selected . '>' . $data_kelas['nama_kelas'] . '</option>';
                            }
                            ?>
                        </select>
                    </div>

                    <div class="form-group">
                        <label for="tgl_input">Tanggal</label>
                        <input type="date" name="tgl_input" id="tgl_input" value="<?= $edit['tgl_input']; ?>" class="form-control">
                    </div>

                    <button type="submit" name="simpan_header" class="btn btn-primary">Simpan</button>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h5>Detail Jadwal</h5>
                <table class="table table-sm table-striped">
                    <thead>
                        <tr>
                            <th>Hari</th>
                            <th>Tanggal</th>
                            <th>Jam Mulai</th>
                            <th>Jam Selesai</th>
                            <th>Materi</th>
                            <th>Pelatih</th>
                            <th>Tempat</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $hari_indo = ['Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'];
                        $id_jadwal_now = $edit['id_jadwal'];
                        $query_detail = mysqli_query($koneksi, "SELECT detail_jadwal.*, materi.nama_materi, pelatih.nama_pelatih FROM detail_jadwal LEFT JOIN materi ON detail_jadwal.id_materi = materi.id_materi LEFT JOIN pelatih ON detail_jadwal.id_pelatih = pelatih.id_pelatih WHERE id_jadwal = '$id_jadwal_now'");

                        if (mysqli_num_rows($query_detail) == 0) {
                            echo '<tr><td colspan="8">Belum ada detail jadwal.</td></tr>';
                        }

                        while ($detail = mysqli_fetch_array($query_detail)) {
                            $nama_hari = $hari_indo[date('l', strtotime($detail['hari']))];
                        ?>
                        <tr>
                            <td><?= $nama_hari; ?></td>
                            <td><?= $detail['hari']; ?></td>
                            <td><?= $detail['jam_mulai']; ?></td>
                            <td><?= $detail['jam_selesai']; ?></td>
                            <td><?= $detail['nama_materi']; ?></td>
                            <td><?= $detail['nama_pelatih']; ?></td>
                            <td><?= $detail['tempat']; ?></td>
                            <td>
                                <a href="index.php?page=jadwal&action=hapus_detail&kd=<?= $detail['id_detail'] ?>" title="">
                                    <span class="badge badge-danger">Hapus</span>
                                </a>
                            </td>
                        </tr>
                        <?php } ?>
                    </tbody>
                </table>

                <hr>
                <h6>Tambah Detail Baru</h6>
                <form method="POST" action="">
                    <input type="hidden" name="id_jadwal" value="<?= $edit['id_jadwal']; ?>">
                    <div class="form-row">
                        <div class="col">
                            <input type="date" name="hari" class="form-control">
                        </div>
                        <div class="col">
                            <input type="time" name="jam_mulai" class="form-control">
                        </div>
                        <div class="col">
                            <input type="time" name="jam_selesai" class="form-control">
                        </div>
                        <div class="col">
                            <select name="id_materi" class="form-control">
                                <option value="">Pilih Materi</option>
                                <?php
                                $materi = mysqli_query($koneksi, "SELECT * FROM materi");
                                while ($data_materi = mysqli_fetch_array($materi)) {
                                    echo '<option value="' . $data_materi['id_materi'] . '">' . $data_materi['nama_materi'] . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col">
                            <select name="id_pelatih" class="form-control">
                                <option value="">Pilih Pelatih</option>
                                <?php
                                $pelatih = mysqli_query($koneksi, "SELECT * FROM pelatih");
                                while ($data_pelatih = mysqli_fetch_array($pelatih)) {
                                    echo '<option value="' . $data_pelatih['id_pelatih'] . '">' . $data_pelatih['nama_pelatih'] . '</option>';
                                }
                                ?>
                            </select>
                        </div>
                        <div class="col">
                            <input type="text" name="tempat" placeholder="Tempat" class="form-control">
                        </div>
                        <div class="col">
                            <button type="submit" name="tambah_detail" class="btn btn-secondary btn-sm">Tambah</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
