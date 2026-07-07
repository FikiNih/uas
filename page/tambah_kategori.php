<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark">Tambah Kategori</h1>
            </div>
        </div>
    </div>
</div>

<?php
//kode otomatis
$carikode = mysqli_query($koneksi,"SELECT MAX(id_kelas) as max_id FROM kategori")
    or die(mysqli_error($koneksi));
$data = mysqli_fetch_assoc($carikode);
if($data['max_id'] == NULL){
    $hasilkode = 1;
} else {
    $hasilkode = $data['max_id'] + 1;
}
$_SESSION['KODE'] = $hasilkode;
if(isset($_POST['tambah'])){

    $nama_kelas = $_POST['nama_kelas'];

   $insert = mysqli_query($koneksi,"INSERT INTO kategori (nama_kelas) VALUES ('$nama_kelas')") or die(mysqli_error($koneksi));

    if($insert){
        echo '<div class="alert alert-info-dismissible">
        <button type="button" class="close" data-dismiss="alert"
        aria-hidden="true">×</button>
        <h5><i class="icon fas fa-info"></i> Info </h5>
        <h4>Berhasil Disimpan</h4></div>';
        echo '<meta http-equiv="refresh" content="1;url=index.php?page=kategori">';
    } else {
        echo '<div class="alert alert-warning alert-dismissible">
        <button type="button" class="close" data-dismiss="alert"
        aria-hidden="true">×</button>
        <h5><i class="icon fas fa-info"></i> Info </h5>
        <h4>Gagal Disimpan</h4></div>';
    }
}
?>
<section class="content">
    <div class="container-fluid">
        <div class="card">
            <div class="card-body">
                <div class="card-body p-2">
                    <form method="POST" action="">
                            <div class="form-group">
                            <label for="NO">No</label>
                            <input type="text" name="NO" value="<?= $hasilkode; ?>" placeholder="No" class="form-control" readonly>
                        </div>

                        <div class="form-group">
                            <label for="nama_kelas">Nama Kategori</label>
                            <input type="text" name="nama_kelas" id="nama_kelas" placeholder="Nama Kategori" class="form-control">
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
