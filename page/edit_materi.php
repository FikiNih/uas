<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark">Edit Materi</h1>
            </div>
        </div>
    </div>
</div>

<?php
$kd = $_GET['kd'];
$edit = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM materi WHERE id_materi='$kd'"));

if(isset($_POST['tambah'])){
    $id_materi = $_POST['id_materi'];
    $nama_materi = $_POST['nama_materi'];

    $update = mysqli_query($koneksi, "UPDATE materi SET nama_materi='$nama_materi' WHERE id_materi='$id_materi'");

    if ($update) {
        echo '<div class="alert alert-info-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <h5><i class="icon fas fa-info"></i> Info </h5>
                <h4>Berhasil Disimpan</h4>
              </div>';
        echo '<meta http-equiv="refresh" content="1;url=index.php?page=materi">';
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
                        <input type="hidden" name="id_materi" value="<?= $edit['id_materi']; ?>">

                        <div class="form-group">
                            <label for="nama_materi">Nama Materi</label>
                            <input type="text" name="nama_materi" id="nama_materi" value="<?= $edit['nama_materi']; ?>" placeholder="Nama Materi" class="form-control">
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
