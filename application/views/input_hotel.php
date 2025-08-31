<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "kendal_hotel";

$koneksi = mysqli_connect($host, $user, $pass, $db);
if (!$koneksi) {
    die("Tidak terkoneksi". mysqli_connect_error());
}
$kode_hotel = "";
$nama_hotel = "";
$alamat_hotel = "";
$sukses = "";
$error = "";

if (isset($_GET['op'])) {
    $op = $_GET['op'];
} else {
    $op = "";
}
if($op == 'delete'){
    $id        = $_GET['id'];
    $sql1      = "DELETE FROM input_hotel WHERE id = '$id'";
    $q1        = mysqli_query($koneksi, $sql1);
    if ($q1) {
        $sukses = "Berhasil hapus data";
    }else{
        $error = "Gagal melakukan delete data";
    }
}

if ($op == 'edit') {
    $id = $_GET['id'];
    $sql1 = "SELECT * FROM input_hotel WHERE id = '$id'";
    $q1 = mysqli_query($koneksi, $sql1);
    $r1 = mysqli_fetch_array($q1);
    $kode_hotel = $r1['kode_hotel'];
    $nama_hotel = $r1['nama_hotel'];
    $alamat_hotel = $r1['alamat_hotel'];

    if ($kode_hotel == '') {
        $error = "Data tidak ditemukan";
    }
}
if (isset($_POST['simpan'])) {  // Untuk Create
    $kode_hotel = $_POST['kode_hotel'];
    $nama_hotel = $_POST['nama_hotel'];
    $alamat_hotel = $_POST['alamat_hotel'];


    if ($kode_hotel && $nama_hotel && $alamat_hotel) {
        if ($op == 'edit') {   // Untuk Update
            $sql1 = "UPDATE input_hotel SET kode_hotel = '$kode_hotel',nama_hotel='$nama_hotel',alamat_hotel='$alamat_hotel' WHERE id = '$id'";
            $q1 = mysqli_query($koneksi, $sql1);
            if ($q1) {
                $sukses = "Data berhasil di update";
            } else {
                $error = "Data gagal diupdate";
            }
        } else { // Untuk Insert
            $sql1 = "INSERT into input_hotel (kode_hotel,nama_hotel,alamat_hotel) VALUES('$kode_hotel','$nama_hotel','$alamat_hotel')";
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
    <title>Data Hotel</title>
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
                Input Hotel
            </div>
            <div class="card-body">
                <?php
                if ($error) {
                    ?>
                    <div class="alert alert-danger" role="alert">
                        <?php echo $error ?>
                    </div>
                    <?php
                        header("refresh:3;url=index.php"); // 3 = refresh halaman tambah data 3 detik
                }
                ?>
                <?php
                if ($sukses) {
                    ?>
                    <div class="alert alert-success" role="alert">
                        <?php echo $sukses ?>
                    </div>
                    <?php
                         header("refresh:3;url=index.php"); // 3 = refresh halaman tambah data 3 detik
                }
                ?>
                <form action="" method="POST">
                <a href="index2.php" class="btn btn-success mb-3">Input Fasilitas</a>
                <a href="index3.php" class="btn btn-success mb-3">Input Kamar</a>
                    <div class="mb-3 row">
                        <label for="Kode_hotel" class="col-sm-2 col-form-label">Kode Hotel</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="kode_hotel" name="kode_hotel"
                                value="<?php echo $kode_hotel ?>">
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="nama_hotel" class="col-sm-2 col-form-label">Nama Hotel</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="nama_hotel" name="nama_hotel"
                                value="<?php echo $nama_hotel ?>">
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="alamat_hotel" class="col-sm-2 col-form-label">Alamat Hotel</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="alamat_hotel" name="alamat_hotel"
                                value="<?php echo $alamat_hotel ?>">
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
                Data hotel
            </div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Kode Hotel</th>
                            <th scope="col">Nama Hotel</th>
                            <th scope="col">Alamat Hotel</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    <tbody>
                        <?php
                        $sql2 = "SELECT * FROM input_hotel ORDER BY id DESC";
                        $q2 = mysqli_query($koneksi, $sql2);
                        $urut = 1;
                        while ($r2 = mysqli_fetch_array($q2)) {
                            $id = $r2['id'];
                            $kode_hotel = $r2['kode_hotel'];
                            $nama_hotel = $r2['nama_hotel'];
                            $alamat_hotel = $r2['alamat_hotel'];

                            ?>
                            <tr>
                                <th scope="row"><?php echo $urut++ ?></th>
                                <td scope="row"><?php echo $kode_hotel ?></td>
                                <td scope="row"><?php echo $nama_hotel ?></td>
                                <td scope="row"><?php echo $alamat_hotel ?></td>
                                <td scope="row">
                                    <a href="index.php?op=edit&id=<?php echo $id ?>"><button type="button"
                                            class="btn btn-warning">Edit</button></a>
                                    <a href="index.php?op=delete&id=<?php echo $id ?>" onclick="return confirm('Yakin mau delete data?')"><button type="button" class="btn btn-danger">Delete</button></a>
                                    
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