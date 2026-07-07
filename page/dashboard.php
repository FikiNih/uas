<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark">Dashboard</h1>
            </div>
        </div>
    </div>
</div>

<?php
$jml_pemain = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as jml FROM pemain"))['jml'];
$jml_pelatih = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as jml FROM pelatih"))['jml'];
$jml_materi = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as jml FROM materi"))['jml'];
$jml_kategori = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as jml FROM kategori"))['jml'];
$jml_jadwal = mysqli_fetch_assoc(mysqli_query($koneksi, "SELECT COUNT(*) as jml FROM jadwal"))['jml'];

$hari_indo = ['Sunday' => 'Minggu', 'Monday' => 'Senin', 'Tuesday' => 'Selasa', 'Wednesday' => 'Rabu', 'Thursday' => 'Kamis', 'Friday' => 'Jumat', 'Saturday' => 'Sabtu'];
?>

<div class="content">
<div class="container-fluid">

    <div class="row">
        <?php if ($role == 'admin') : ?>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3><?= $jml_pemain; ?></h3>
                    <p>Pemain</p>
                </div>
                <div class="icon"><i class="fas fa-user"></i></div>
                <a href="index.php?page=pemain" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-success">
                <div class="inner">
                    <h3><?= $jml_pelatih; ?></h3>
                    <p>Pelatih</p>
                </div>
                <div class="icon"><i class="fas fa-user-tie"></i></div>
                <a href="index.php?page=pelatih" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3><?= $jml_materi; ?></h3>
                    <p>Materi</p>
                </div>
                <div class="icon"><i class="fas fa-book"></i></div>
                <a href="index.php?page=materi" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-danger">
                <div class="inner">
                    <h3><?= $jml_kategori; ?></h3>
                    <p>Kategori / Kelas</p>
                </div>
                <div class="icon"><i class="fas fa-layer-group"></i></div>
                <a href="index.php?page=kategori" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>

        <div class="col-lg-3 col-6">
            <div class="small-box bg-secondary">
                <div class="inner">
                    <h3><?= $jml_jadwal; ?></h3>
                    <p>Jadwal Latihan</p>
                </div>
                <div class="icon"><i class="fas fa-calendar-alt"></i></div>
                <a href="index.php?page=jadwal" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>

        <?php elseif ($role == 'pelatih') : ?>

        <div class="col-lg-4 col-6">
            <div class="small-box bg-secondary">
                <div class="inner">
                    <h3><?= $jml_jadwal; ?></h3>
                    <p>Jadwal Latihan</p>
                </div>
                <div class="icon"><i class="fas fa-calendar-alt"></i></div>
                <a href="index.php?page=jadwal" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>

        <div class="col-lg-4 col-6">
            <div class="small-box bg-info">
                <div class="inner">
                    <h3><?= $jml_pemain; ?></h3>
                    <p>Pemain</p>
                </div>
                <div class="icon"><i class="fas fa-user"></i></div>
                <a href="index.php?page=pemain" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>

        <div class="col-lg-4 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3><?= $jml_materi; ?></h3>
                    <p>Materi</p>
                </div>
                <div class="icon"><i class="fas fa-book"></i></div>
                <a href="index.php?page=materi" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>

        <?php elseif ($role == 'pemain') : ?>

        <div class="col-lg-6 col-6">
            <div class="small-box bg-secondary">
                <div class="inner">
                    <h3><?= $jml_jadwal; ?></h3>
                    <p>Jadwal Latihan</p>
                </div>
                <div class="icon"><i class="fas fa-calendar-alt"></i></div>
                <a href="index.php?page=jadwal" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>

        <div class="col-lg-6 col-6">
            <div class="small-box bg-warning">
                <div class="inner">
                    <h3><?= $jml_materi; ?></h3>
                    <p>Materi</p>
                </div>
                <div class="icon"><i class="fas fa-book"></i></div>
                <a href="index.php?page=materi" class="small-box-footer">Lihat Detail <i class="fas fa-arrow-circle-right"></i></a>
            </div>
        </div>

        <?php endif; ?>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><i class="fas fa-calendar-alt mr-1"></i> Jadwal Latihan Terdekat</h3>
                </div>
                <div class="card-body p-0">
                    <table class="table table-striped mb-0">
                        <thead>
                            <tr>
                                <th>Tanggal</th>
                                <th>Hari</th>
                                <th>Kelas</th>
                                <th>Jam</th>
                                <th>Materi</th>
                                <th>Pelatih</th>
                                <th>Tempat</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $query_terdekat = mysqli_query($koneksi, "SELECT detail_jadwal.*, jadwal.id_kelas, kategori.nama_kelas, materi.nama_materi, pelatih.nama_pelatih
                                FROM detail_jadwal
                                LEFT JOIN jadwal ON detail_jadwal.id_jadwal = jadwal.id_jadwal
                                LEFT JOIN kategori ON jadwal.id_kelas = kategori.id_kelas
                                LEFT JOIN materi ON detail_jadwal.id_materi = materi.id_materi
                                LEFT JOIN pelatih ON detail_jadwal.id_pelatih = pelatih.id_pelatih
                                WHERE detail_jadwal.hari >= CURDATE()
                                ORDER BY detail_jadwal.hari ASC, detail_jadwal.jam_mulai ASC
                                LIMIT 5");

                            if (mysqli_num_rows($query_terdekat) == 0) {
                                echo '<tr><td colspan="7" class="text-center">Belum ada jadwal latihan terdekat.</td></tr>';
                            }

                            while ($row = mysqli_fetch_array($query_terdekat)) {
                                $nama_hari = $hari_indo[date('l', strtotime($row['hari']))];
                            ?>
                            <tr>
                                <td><?= date('d-m-Y', strtotime($row['hari'])); ?></td>
                                <td><?php $nama_hari; ?></td>
                                <td><?= $row['nama_kelas']; ?></td>
                                <td><?= $row['jam_mulai']; ?> - <?= $row['jam_selesai']; ?></td>
                                <td><?= $row['nama_materi']; ?></td>
                                <td><?= $row['nama_pelatih']; ?></td>
                                <td><?= $row['tempat']; ?></td>
                            </tr>
                            <?php } ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

</div>
</div>
