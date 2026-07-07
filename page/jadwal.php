<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark">Data Jadwal</h1>
            </div>
        </div>
    </div>
</div>

<?php
if(isset($_GET['action'])) {
    if($_GET['action'] == "hapus") {
        $kd = $_GET['kd'];
        mysqli_query($koneksi, "DELETE FROM detail_jadwal where id_jadwal = '$kd' ");
        $query = mysqli_query($koneksi, "DELETE FROM jadwal where id_jadwal = '$kd' ");
        if($query) {
            echo '
            <div class="alert alert-warning alert-dismissible">
            Berhasil Di Hapus</div>';
            echo '<meta http-equiv="refresh" content="1;url=index.php?page=jadwal">';
        }
    }
    if($_GET['action'] == "hapus_detail") {
        $kd = $_GET['kd'];
        $query = mysqli_query($koneksi, "DELETE FROM detail_jadwal where id_detail = '$kd' ");
        if($query) {
            echo '
            <div class="alert alert-warning alert-dismissible">
            Berhasil Di Hapus</div>';
            echo '<meta http-equiv="refresh" content="1;url=index.php?page=jadwal">';
        }
    }
}
?>

<div class="content">
<div class="container-fluid">
    <div class="card">
        <div class="card-body">
            <a href="index.php?page=tambah_jadwal" class="btn btn-primary btn-sm mb-3">
                Tambah Jadwal</a>

            <?php
            $query_jadwal = mysqli_query($koneksi, "SELECT jadwal.*, kategori.nama_kelas FROM jadwal LEFT JOIN kategori ON jadwal.id_kelas = kategori.id_kelas ORDER BY jadwal.tgl_input DESC");

            if (mysqli_num_rows($query_jadwal) == 0) {
                echo '<p>Belum ada data jadwal.</p>';
            }

            while ($jadwal = mysqli_fetch_array($query_jadwal)) {
            ?>

            <div class="card mb-3">
                <div class="card-header bg-light d-flex justify-content-between align-items-center">
                    <div>
                        <strong>Kelas:</strong> <?= $jadwal['nama_kelas']; ?>
                        &nbsp;|&nbsp;
                        <strong>Tanggal:</strong> <?= $jadwal['tgl_input']; ?>
                    </div>
                    <div>
                        <a href="index.php?page=edit_jadwal&kd=<?= $jadwal['id_jadwal'] ?>" title="">
                            <span class="badge badge-warning">Edit</span>
                        </a>
                        <a href="index.php?page=jadwal&action=hapus&kd=<?= $jadwal['id_jadwal'] ?>" title="">
                            <span class="badge badge-danger">Hapus Jadwal</span>
                        </a>
                    </div>
                </div>
                <div class="card-body p-2">
                    <table class="table table-sm table-striped mb-0">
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
                            $id_jadwal = $jadwal['id_jadwal'];
                            $query_detail = mysqli_query($koneksi, "SELECT detail_jadwal.*, materi.nama_materi, pelatih.nama_pelatih FROM detail_jadwal LEFT JOIN materi ON detail_jadwal.id_materi = materi.id_materi LEFT JOIN pelatih ON detail_jadwal.id_pelatih = pelatih.id_pelatih WHERE id_jadwal = '$id_jadwal'");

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
                </div>
            </div>

            <?php } ?>

        </div>
    </div>
</div>
