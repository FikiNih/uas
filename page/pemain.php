<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark">Data Pemain</h1>
            </div>
        </div>
    </div>
</div>

<?php
if(isset($_GET['action'])) {
    if($_GET['action'] == "hapus") {
        $kd = $_GET['kd'];
        $query = mysqli_query($koneksi, "DELETE FROM pemain where id_pemain = '$kd' ");
        if($query) {
            echo '
            <div class="alert alert-warning alert-dismissible">
            Berhasil Di Hapus</div>';
            echo '<meta http-equiv="refresh" content="1;url=index.php?page=pemain">';
        }
    }
}
?>

<div class="content">
<div class="container-fluid">
    <div class="card">
        <div class="card-body">
            <a href="index.php?page=tambah_pemain" class="btn btn-primary btn-sm">
                Tambah Pemain</a>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>NO</th>
                        <th>NIM</th>
                        <th>Nama Pemain</th>
                        <th>Tanggal Lahir</th>
                        <th>Kelas</th>
                        <th>Aksi</th>
                    </tr>
                <thead>

                <?php
                $no = 0;
                $query = mysqli_query($koneksi, "SELECT pemain.*, kategori.nama_kelas FROM pemain LEFT JOIN kategori ON pemain.id_kelas = kategori.id_kelas");
                while ($result = mysqli_fetch_array($query)) {
                    $no++;
                ?>

                <tbody>
                    <tr>
                        <td><?= $no; ?></td>
                        <td><?= $result['nim']; ?></td>
                        <td><?= $result['nama_pemain']; ?></td>
                        <td><?= $result['tanggal_lahir']; ?></td>
                        <td><?= $result['nama_kelas']; ?></td>
                        <td>
                            <a href="index.php?page=pemain&action=hapus&kd=<?= $result['id_pemain'] ?>" title="">
                                <span class="badge badge-danger">Hapus</span>
                            </a>
                            <a href="index.php?page=edit_pemain&kd=<?= $result['id_pemain'] ?>" title="">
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
