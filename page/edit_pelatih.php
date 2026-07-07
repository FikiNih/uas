<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark">Edit Pelatih</h1>
            </div>
        </div>
    </div>
</div>

<?php
$kd = $_GET['kd'];
$edit = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM pelatih WHERE id_pelatih='$kd'"));

if(isset($_POST['tambah'])){
    $id_pelatih = $_POST['id_pelatih'];
    $nama_pelatih = $_POST['nama_pelatih'];
    $lisensi = $_POST['lisensi'];
    $no_hp = $_POST['no_hp'];

    $update = mysqli_query($koneksi, "UPDATE pelatih SET nama_pelatih='$nama_pelatih', lisensi='$lisensi', no_hp='$no_hp' WHERE id_pelatih='$id_pelatih'");

    if ($update) {
        echo '<div class="alert alert-info-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <h5><i class="icon fas fa-info"></i> Info </h5>
                <h4>Berhasil Disimpan</h4>
              </div>';
        echo '<meta http-equiv="refresh" content="1;url=index.php?page=pelatih">';
    } else {
        echo '<div class="alert alert-danger alert-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <h5><i class="icon fas fa-info"></i> Info </h5>
                <h4>Gagal Disimpan</h4>
              </div>';
    }
}
?>

<section class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <div class="card-body p-2">
                    <form method="POST" action="">
                        <input type="hidden" name="id_pelatih" value="<?= $edit['id_pelatih']; ?>">

                        <div class="form-group">
                            <label for="nama_pelatih">Nama Pelatih</label>
                            <input type="text" name="nama_pelatih" id="nama_pelatih" value="<?= $edit['nama_pelatih']; ?>" placeholder="Nama Pelatih" class="form-control">
                        </div>

                        <div class="form-group">
                            <label for="lisensi">Lisensi</label>
                            <input type="text" name="lisensi" id="lisensi" value="<?= $edit['lisensi']; ?>" placeholder="Lisensi" class="form-control">
                        </div>

                        <div class="form-group">
                            <label for="no_hp">No HP</label>
                            <input type="text" name="no_hp" id="no_hp" value="<?= $edit['no_hp']; ?>" placeholder="No HP" class="form-control">
                        </div>

                        <div class="card-footer">
                            <input type="submit" class="btn btn-primary" name="tambah" value="simpan">
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
