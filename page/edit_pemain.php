<div class="content-header">
    <div class="container-fluid">
        <div class="row mb-2">
            <div class="col-sm-6">
                <h1 class="m-0 text-dark">Edit Pemain</h1>
            </div>
        </div>
    </div>
</div>

<?php
$kd = $_GET['kd'];
$edit = mysqli_fetch_array(mysqli_query($koneksi, "SELECT * FROM pemain WHERE id_pemain='$kd'"));

if(isset($_POST['tambah'])){
    $id_pemain = $_POST['id_pemain'];
    $nim = $_POST['nim'];
    $nama_pemain = $_POST['nama_pemain'];
    $tanggal_lahir = $_POST['tanggal_lahir'];
    $id_kelas = $_POST['id_kelas'];
    $password = $_POST['password'];

    if(!empty($password)){
        $update = mysqli_query($koneksi, "UPDATE pemain SET nim='$nim', nama_pemain='$nama_pemain', tanggal_lahir='$tanggal_lahir', id_kelas='$id_kelas', password='$password' WHERE id_pemain='$id_pemain'");
    } else {
        $update = mysqli_query($koneksi, "UPDATE pemain SET nim='$nim', nama_pemain='$nama_pemain', tanggal_lahir='$tanggal_lahir', id_kelas='$id_kelas' WHERE id_pemain='$id_pemain'");
    }

    if ($update) {
        echo '<div class="alert alert-info-dismissible">
                <button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
                <h5><i class="icon fas fa-info"></i> Info </h5>
                <h4>Berhasil Disimpan</h4>
              </div>';
        echo '<meta http-equiv="refresh" content="1;url=index.php?page=pemain">';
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
                        <input type="hidden" name="id_pemain" value="<?= $edit['id_pemain']; ?>">

                        <div class="form-group">
                            <label for="nim">NIM</label>
                            <input type="text" name="nim" id="nim" value="<?= $edit['nim']; ?>" placeholder="NIM" class="form-control">
                        </div>

                        <div class="form-group">
                            <label for="nama_pemain">Nama Pemain</label>
                            <input type="text" name="nama_pemain" id="nama_pemain" value="<?= $edit['nama_pemain']; ?>" placeholder="Nama Pemain" class="form-control">
                        </div>

                        <div class="form-group">
                            <label for="tanggal_lahir">Tanggal Lahir</label>
                            <input type="date" name="tanggal_lahir" id="tanggal_lahir" value="<?= $edit['tanggal_lahir']; ?>" class="form-control">
                        </div>

                        <div class="form-group">
                            <label for="id_kelas">Kelas</label>
                            <select name="id_kelas" id="id_kelas" class="form-control">
                                <option value="">Pilih Kelas</option>
                                <?php
                                $kelas = mysqli_query($koneksi, "SELECT * FROM kategori");
                                while ($data_kelas = mysqli_fetch_array($kelas)) {
                                    $selected = ($data_kelas['id_kelas'] == $edit['id_kelas']) ? 'selected' : '';
                                    echo '<option value="' . $data_kelas['id_kelas'] . '" ' . $selected . '>' . $data_kelas['nama_kelas'] . '</option>';
                                }
                                ?>

                            </select>
                        </div>

                        <div class="form-group">
                            <label for="password">Password <small>(isi hanya jika ingin mengubah)</small></label>
                            <input type="password" name="password" id="password" placeholder="Password baru" class="form-control">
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
