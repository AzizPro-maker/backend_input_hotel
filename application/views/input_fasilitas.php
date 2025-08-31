<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "kendal_hotel";

$koneksi = mysqli_connect($host, $user, $pass, $db);
if (!$koneksi) {
    die("Tidak terkoneksi". mysqli_connect_error());
}
$kode_barang = "";
$nama_barang = "";
$jumlah = "";
$kondisi_barang = "";
$kode_kamar = "";
$sukses = "";
$error = "";

if (isset($_GET['op'])) {
    $op = $_GET['op'];
} else {
    $op = "";
}
if($op == 'delete'){
    $id        = $_GET['id'];
    $sql1      = "DELETE FROM input_fasilitas WHERE id = '$id'";
    $q1        = mysqli_query($koneksi, $sql1);
    if ($q1) {
        $sukses = "Berhasil hapus data";
    }else{
        $error = "Gagal melakukan delete data";
    }
}

if ($op == 'edit') {
    $id = $_GET['id'];
    $sql1 = "SELECT * FROM input_fasilitas WHERE id = '$id'";
    $q1 = mysqli_query($koneksi, $sql1);
    $r1 = mysqli_fetch_array($q1);
    $kode_barang = $r1['kode_barang'];
    $nama_barang = $r1['nama_barang'];
    $jumlah = $r1['jumlah'];
    $kondisi_barang = $r1['kondisi_barang'];
    $kode_kamar = $r1['kode_kamar'];

    if ($kode_barang == '') {
        $error = "Data tidak ditemukan";
    }
}
if (isset($_POST['simpan'])) {  // Untuk Create
    $kode_barang = $_POST['kode_barang'];
    $nama_barang = $_POST['nama_barang'];
    $jumlah = $_POST['jumlah'];
    $kondisi_barang = $_POST['kondisi_barang'];
    $kode_kamar = $_POST['kode_kamar'];

    if ($kode_barang && $nama_barang && $jumlah && $kondisi_barang && $kode_kamar) {
        if ($op == 'edit') {   // Untuk Update
            $sql1 = "UPDATE input_fasilitas SET kode_barang = '$kode_barang', nama_barang='$nama_barang', jumlah='$jumlah', kondisi_barang='$kondisi_barang', kode_kamar='$kode_kamar' WHERE id = '$id'";
            $q1 = mysqli_query($koneksi, $sql1);
            if ($q1) {
                $sukses = "Data berhasil di update";
            } else {
                $error = "Data gagal diupdate";
            }
        } else { // Untuk Insert
            $sql1 = "INSERT into input_fasilitas (kode_barang, nama_barang, jumlah, kondisi_barang, kode_kamar) VALUES('$kode_barang', '$nama_barang', '$jumlah', '$kondisi_barang', '$kode_kamar')";
            $q1 = mysqli_query($koneksi, $sql1);
            if ($q1) {
                $sukses = "Berhasil memasukkan data baru";
            } else {
                $error = "Gagal memasukkan data". mysqli_error($koneksi);
            }
        }
    } else {
        $error = "Silahkan masukkan semua data";
    }
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Fasilitas</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <style>
        .mx-auto {
            width: 800px
        }

        .card {
            margin-top: 10px;
        }
    </style>
</head>

<body>
    <div class="mx-auto">
        <!-- tempat memasukan data -->
        <div class="card">
            <div class="card-header">
                Input Fasilitas Kamar
            </div>
            <div class="card-body">
                <?php
                if ($error) {
                    ?>
                    <div class="alert alert-danger" role="alert">
                        <?php echo $error ?>
                    </div>
                    <?php
                        header("refresh:3;url=index2.php"); // 3 = refresh halaman tambah data 3 detik
                }
                ?>
                <?php
                if ($sukses) {
                    ?>
                    <div class="alert alert-success" role="alert">
                        <?php echo $sukses ?>
                    </div>
                    <?php
                         header("refresh:3;url=index2.php"); // 3 = refresh halaman tambah data 3 detik
                }
                ?>
                <form action="" method="POST">
                <a href="index.php" class="btn btn-success mb-3">Input Hotel</a>
                <a href="index3.php" class="btn btn-success mb-3">Input Kamar</a>
                    <div class="mb-3 row">
                        <label for="kode_barang" class="col-sm-2 col-form-label">Kode Barang</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="kode_barang" name="kode_barang"
                                value="<?php echo $kode_barang ?>">
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="nama_barang" class="col-sm-2 col-form-label">Nama Barang</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="nama_barang" name="nama_barang"
                                value="<?php echo $nama_barang ?>">
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="jumlah" class="col-sm-2 col-form-label">Jumlah</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="jumlah" name="jumlah"
                                value="<?php echo $jumlah ?>">
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="kondisi_barang" class="col-sm-2 col-form-label">Kondisi Barang</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="kondisi_barang" name="kondisi_barang"
                                value="<?php echo $kondisi_barang ?>">
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="kode_kamar" class="col-sm-2 col-form-label">Kode Kamar</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="kode_kamar" name="kode_kamar"
                                value="<?php echo $kode_kamar ?>">
                        </div>
                    </div>
                    <div class="col-12">
                        <input type="submit" name="simpan" value="Simpan Data" class="btn btn-primary">
                    </div>
                </form>
            </div>
        </div>

        <!-- tempat mengeluarkan data -->
        <div class="card">
            <div class="card-header text-white bg-secondary">
                Data Fasilitas
            </div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Kode Barang</th>
                            <th scope="col">Nama Barang</th>
                            <th scope="col">Jumlah</th>
                            <th scope="col">Kondisi Barang</th>
                            <th scope="col">Kode Kamar</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    <tbody>
                        <?php
                        $sql2 = "SELECT * FROM input_fasilitas ORDER BY id DESC";
                        $q2 = mysqli_query($koneksi, $sql2);
                        $urut = 1;
                        while ($r2 = mysqli_fetch_array($q2)) {
                            $id = $r2['id'];
                            $kode_barang = $r2['kode_barang'];
                            $nama_barang = $r2['nama_barang'];
                            $jumlah = $r2['jumlah'];
                            $kondisi_barang = $r2['kondisi_barang'];
                            $kode_kamar = $r2['kode_kamar'];

                            ?>
                            <tr>
                                <th scope="row"><?php echo $urut++ ?></th>
                                <td scope="row"><?php echo $kode_barang ?></td>
                                <td scope="row"><?php echo $nama_barang ?></td>
                                <td scope="row"><?php echo $jumlah ?></td>
                                <td scope="row"><?php echo $kondisi_barang ?></td>
                                <td scope="row"><?php echo $kode_kamar ?></td>
                                <td scope="row">
                                    <a href="index2.php?op=edit&id=<?php echo $id ?>"><button type="button"
                                            class="btn btn-warning">Edit</button></a>
                                    <a href="index2.php?op=delete&id=<?php echo $id ?>" onclick="return confirm('Yakin mau delete data?')"><button type="button" class="btn btn-danger">Delete</button></a>
                                    
                                </td>
                            </tr>
                            <?php
                        }
                        ?>
                    </tbody>
                    </thead>
                </table>
            </div>
        </div>
    </div>
</body>

</html>