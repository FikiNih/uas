<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark">Tambah Pemain</h1>
            </div>
        </div>
    </div>
</div>

<?php
//kode otomatis
$carikode = mysqli_query($koneksi,"SELECT MAX(id_pemain) as max_id FROM pemain")
    or die(mysqli_error($koneksi));
$data = mysqli_fetch_assoc($carikode);
if($data['max_id'] == NULL){
    $hasilkode = 1;
} else {
    $hasilkode = $data['max_id'] + 1;
}
$_SESSION['KODE'] = $hasilkode;
if(isset($_POST['tambah'])){

    $nim = $_POST['nim'];
    $nama_pemain = $_POST['nama_pemain'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $id_kelas = $_POST['id_kelas'];
    $password = $_POST['password'];

   $insert = mysqli_query($koneksi,"INSERT INTO pemain (nim, nama_pemain, tanggal_lahir, id_kelas, password) VALUES ('$nim', '$nama_pemain', '$tanggal_lahir', '$id_kelas', '$password')") or die(mysqli_error($koneksi));

    if($insert){
        echo '<div class="alert alert-info-dismissible">
        <button type="button" class="close" data-dismiss="alert"
        aria-hidden="true">×</button>
        <h5><i class="icon fas fa-info"></i> Info </h5>
        <h4>Berhasil Disimpan</h4></div>';
        echo '<meta http-equiv="refresh" content="1;url=index.php?page=pemain">';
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
                            <label for="nim">NIM</label>
                            <input type="text" name="nim" id="nim" placeholder="NIM" class="form-control">
                        </div>

                        <div class="form-group">
                            <label for="nama_pemain">Nama Pemain</label>
                            <input type="text" name="nama_pemain" id="nama_pemain" placeholder="Nama Pemain" class="form-control">
                        </div>

                        <div class="form-group">
                            <label for="tanggal_lahir">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control">
                        </div>

                        <div class="form-group">
                            <label for="id_kelas">Kelas</label>
                            <select name="id_kelas" id="id_kelas" class="form-control">
                                <option value="">Pilih Kelas</option>
                                <?php
                                $kelas = mysqli_query($koneksi, "SELECT * FROM kategori");
                                while ($data_kelas = mysqli_fetch_array($kelas)) {
                                    echo '<option value="' . $data_kelas['id_kelas'] . '">' . $data_kelas['nama_kelas'] . '</option>';
                                }
                                ?>

                            </select>
                        </div>

                        <div class="form-group">
                            <label for="password">Password</label>
                            <input type="password" name="password" id="password" placeholder="Password" class="form-control">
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
