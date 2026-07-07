<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark">Data Pelatih</h1>
            </div>
        </div>
    </div>
</div>

<?php
if(isset($_GET['action'])) {
    if($_GET['action'] == "hapus") {
        $kd = $_GET['kd'];
        $query = mysqli_query($koneksi, "DELETE FROM pelatih where id_pelatih = '$kd' ");
        if($query) {
            echo '
            <div class="alert alert-warning alert-dismissible">
            Berhasil Di Hapus</div>';
            echo '<meta http-equiv="refresh" content="1;url=index.php?page=pelatih">';
        }
    }
}
?>

<div class="content">
<div class="container-fluid">
    <div class="card">
        <div class="card-body">
            <a href="index.php?page=tambah_pelatih" class="btn btn-primary btn-sm">
                Tambah Pelatih</a>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>NO</th>
                        <th>Nama Pelatih</th>
                        <th>Lisensi</th>
                        <th>No HP</th>
                        <th>Aksi</th>
                    </tr>
                <thead>

                <?php
                $no = 0;
                $query = mysqli_query($koneksi, "SELECT * FROM pelatih");
                while ($result = mysqli_fetch_array($query)) {
                    $no++;
                ?>

                <tbody>
                    <tr>
                        <td><?= $no; ?></td>
                        <td><?= $result['nama_pelatih']; ?></td>
                        <td><?= $result['lisensi']; ?></td>
                        <td><?= $result['no_hp']; ?></td>
                        <td>
                            <a href="index.php?page=pelatih&action=hapus&kd=<?= $result['id_pelatih'] ?>" title="">
                                <span class="badge badge-danger">Hapus</span>
                            </a>
                            <a href="index.php?page=edit_pelatih&kd=<?= $result['id_pelatih'] ?>" title="">
                                <span class="badge badge-warning">Edit</span>
                            </a>
                        </td>
                    </tr>
                </tbody>

                <?php } ?>

            </table>
        </div>
    </div>
</div>
