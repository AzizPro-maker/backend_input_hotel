<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "kendal_hotel";

$koneksi = mysqli_connect($host, $user, $pass, $db);
if (!$koneksi) {
    die("Tidak terkoneksi". mysqli_connect_error());
}
$kode_kamar = "";
$jenis_kamar = "";
$harga_kamar = "";
$kode_hotel = "";
$sukses = "";
$error = "";

if (isset($_GET['op'])) {
    $op = $_GET['op'];
} else {
    $op = "";
}
if($op == 'delete'){
    $id        = $_GET['id'];
    $sql1      = "DELETE FROM input_kamar WHERE id = '$id'";
    $q1        = mysqli_query($koneksi, $sql1);
    if ($q1) {
        $sukses = "Berhasil hapus data";
    }else{
        $error = "Gagal melakukan delete data";
    }
}

if ($op == 'edit') {
    $id = $_GET['id'];
    $sql1 = "SELECT * FROM input_kamar WHERE id = '$id'";
    $q1 = mysqli_query($koneksi, $sql1);
    $r1 = mysqli_fetch_array($q1);
    $kode_kamar = $r1['kode_kamar'];
    $jenis_kamar = $r1['jenis_kamar'];
    $harga_kamar = $r1['harga_kamar'];
    $kode_hotel = $r1['kode_hotel'];

    if ($kode_kamar == '') {
        $error = "Data tidak ditemukan";
    }
}
if (isset($_POST['simpan'])) {  // Untuk Create
    $kode_kamar = $_POST['kode_kamar'];
    $jenis_kamar = $_POST['jenis_kamar'];
    $harga_kamar = $_POST['harga_kamar'];
    $kode_hotel = $_POST['kode_hotel'];

    if ($kode_kamar && $jenis_kamar && $harga_kamar && $kode_hotel) {
        if ($op == 'edit') {   // Untuk Update
            $sql1 = "UPDATE input_kamar SET kode_kamar = '$kode_kamar', jenis_kamar='$jenis_kamar', harga_kamar='$harga_kamar', kode_hotel='$kode_hotel' WHERE id = '$id'";
            $q1 = mysqli_query($koneksi, $sql1);
            if ($q1) {
                $sukses = "Data berhasil di update";
            } else {
                $error = "Data gagal diupdate";
            }
        } else { // Untuk Insert
            $sql1 = "INSERT into input_kamar (kode_kamar, jenis_kamar, harga_kamar, kode_hotel) VALUES('$kode_kamar', '$jenis_kamar', '$harga_kamar', '$kode_hotel')";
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
    <title>Data Kamar</title>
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
                Input Kamar Hotel
            </div>
            <div class="card-body">
                <?php
                if ($error) {
                    ?>
                    <div class="alert alert-danger" role="alert">
                        <?php echo $error ?>
                    </div>
                    <?php
                        header("refresh:3;url=index3.php"); // 3 = refresh halaman tambah data 3 detik
                }
                ?>
                <?php
                if ($sukses) {
                    ?>
                    <div class="alert alert-success" role="alert">
                        <?php echo $sukses ?>
                    </div>
                    <?php
                         header("refresh:3;url=index3.php"); // 3 = refresh halaman tambah data 3 detik
                }
                ?>
                <form action="" method="POST">
                <a href="index.php" class="btn btn-success mb-3">Input Hotel</a>
                <a href="index2.php" class="btn btn-success mb-3">Input Fasilitas</a>
                    <div class="mb-3 row">
                        <label for="kode_kamar" class="col-sm-2 col-form-label">Kode Kamar</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="kode_kamar" name="kode_kamar"
                                value="<?php echo $kode_kamar ?>">
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="jenis_kamar" class="col-sm-2 col-form-label">Jenis Kamar</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="jenis_kamar" name="jenis_kamar"
                                value="<?php echo $jenis_kamar ?>">
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="harga_kamar" class="col-sm-2 col-form-label">Harga Kamar</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="harga_kamar" name="harga_kamar"
                                value="<?php echo $harga_kamar ?>">
                        </div>
                    </div>
                    <div class="mb-3 row">
                        <label for="kode_hotel" class="col-sm-2 col-form-label">Kode Hotel</label>
                        <div class="col-sm-10">
                            <input type="text" class="form-control" id="kode_hotel" name="kode_hotel"
                                value="<?php echo $kode_hotel ?>">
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
                Data Kamar
            </div>
            <div class="card-body">
                <table class="table">
                    <thead>
                        <tr>
                            <th scope="col">#</th>
                            <th scope="col">Kode Kamar</th>
                            <th scope="col">Jenis Kamar</th>
                            <th scope="col">Harga Kamar</th>
                            <th scope="col">Kode Hotel</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    <tbody>
                        <?php
                        $sql2 = "SELECT * FROM input_kamar ORDER BY id DESC";
                        $q2 = mysqli_query($koneksi, $sql2);
                        $urut = 1;
                        while ($r2 = mysqli_fetch_array($q2)) {
                            $id = $r2['id'];
                            $kode_kamar = $r2['kode_kamar'];
                            $jenis_kamar = $r2['jenis_kamar'];
                            $harga_kamar = $r2['harga_kamar'];
                            $kode_hotel = $r2['kode_hotel'];

                            ?>
                            <tr>
                                <th scope="row"><?php echo $urut++ ?></th>
                                <td scope="row"><?php echo $kode_kamar ?></td>
                                <td scope="row"><?php echo $jenis_kamar ?></td>
                                <td scope="row"><?php echo $harga_kamar ?></td>
                                <td scope="row"><?php echo $kode_hotel ?></td>
                                <td scope="row">
                                    <a href="index3.php?op=edit&id=<?php echo $id ?>"><button type="button"
                                            class="btn btn-warning">Edit</button></a>
                                    <a href="index3.php?op=delete&id=<?php echo $id ?>" onclick="return confirm('Yakin mau delete data?')"><button type="button" class="btn btn-danger">Delete</button></a>
                                    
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