<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark">Data Materi</h1>
            </div>
        </div>
    </div>
</div>

<?php
if(isset($_GET['action'])) {
    if($_GET['action'] == "hapus") {
        $kd = $_GET['kd'];
        $query = mysqli_query($koneksi, "DELETE FROM materi where id_materi = '$kd' ");
        if($query) {
            echo '
            <div class="alert alert-warning alert-dismissible">
            Berhasil Di Hapus</div>';
            echo '<meta http-equiv="refresh" content="1;url=index.php?page=materi">';
        }
    }
}
?>

<div class="content">
<div class="container-fluid">
    <div class="card">
        <div class="card-body">
            <a href="index.php?page=tambah_materi" class="btn btn-primary btn-sm">
                Tambah Materi</a>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>NO</th>
                        <th>Nama Materi</th>
                        <th>Aksi</th>
                    </tr>
                <thead>

                <?php
                $no = 0;
                $query = mysqli_query($koneksi, "SELECT * FROM materi");
                while ($result = mysqli_fetch_array($query)) {
                    $no++;
                ?>

                <tbody>
                    <tr>
                        <td><?= $no; ?></td>
                        <td><?= $result['nama_materi']; ?></td>
                        <td>
                            <a href="index.php?page=materi&action=hapus&kd=<?= $result['id_materi'] ?>" title="">
                                <span class="badge badge-danger">Hapus</span>
                            </a>
                            <a href="index.php?page=edit_materi&kd=<?= $result['id_materi'] ?>" title="">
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
