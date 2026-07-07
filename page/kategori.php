<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark">Data Kategori</h1>
            </div>
        </div>
    </div>
</div>

<?php
if(isset($_GET['action'])) {
    if($_GET['action'] == "hapus") {
        $kd = $_GET['kd'];
        $query = mysqli_query($koneksi, "DELETE FROM kategori where id_kelas = '$kd' ");
        if($query) {
            echo '
            <div class="alert alert-warning alert-dismissible">
            Berhasil Di Hapus</div>';
            echo '<meta http-equiv="refresh" content="1;url=index.php?page=kategori">';
        }
    }
}
?>

<div class="content">
<div class="container-fluid">
    <div class="card">
        <div class="card-body">
            <a href="index.php?page=tambah_kategori" class="btn btn-primary btn-sm">
                Tambah Kategori</a>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>NO</th>
                        <th>Nama Kategori</th>
                        <th>Aksi</th>
                    </tr>
                <thead>

                <?php
                $no = 0;
                $query = mysqli_query($koneksi, "SELECT * FROM kategori");
                while ($result = mysqli_fetch_array($query)) {
                    $no++;
                ?>

                <tbody>
                    <tr>
                        <td><?= $no; ?></td>
                        <td><?= $result['nama_kelas']; ?></td>
                        <td>
                            <a href="index.php?page=kategori&action=hapus&kd=<?= $result['id_kelas'] ?>" title="">
                                <span class="badge badge-danger">Hapus</span>
                            </a>
                            <a href="index.php?page=edit_kategori&kd=<?= $result['id_kelas'] ?>" title="">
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
