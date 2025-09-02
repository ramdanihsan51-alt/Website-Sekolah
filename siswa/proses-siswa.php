<?php

session_start();

if (!isset($_SESSION["ssLogin"])) {
    header("location: ../auth/login.php");
    exit;
}

require_once "../config.php";

if (isset($_POST['simpan'])) {
    $nis = $_POST['nis'];
    $nama = htmlspecialchars($_POST['nama']);
    $kelas = $_POST['kelas'];
    $alamat = htmlspecialchars($_POST['alamat']);
    $hambatan = $_POST['hambatan'];
    $foto = htmlspecialchars($_FILES['image']['name']);

    if ($foto != null) {
        $url = "add-siswa.php";
        $foto = uploadimg($url);
    } else {
        $foto = 'default.png';
    }

    mysqli_query($koneksi, "INSERT INTO tbl_siswa VALUES('$nis','$nama','$alamat','$kelas','$hambatan','$foto')");

    echo "<script>
                alert('Data siswa berhasil disimpan');
                document.location.href = 'add-siswa.php';
        </script>";
        return;
} else if (isset($_POST['update'])) {
    $nis = $_POST['nis'];
    $nama = htmlspecialchars($_POST['nama']);
    $kelas = $_POST['kelas'];
    $hambatan = $_POST['hambatan'];
    $alamat = htmlspecialchars($_POST['alamat']);
    $foto = htmlspecialchars($_POST['fotoLama']);

    if ($_FILES['image']['error'] === 4) {
        $fotoSiswa = $foto;
    } else {
        $url = "siswa.php";
        $fotoSiswa = uploadimg($url);
        if ($foto != 'default.png') {
            @unlink('../asset/image/' . $foto);
        }          
    }

    mysqli_query($koneksi,"UPDATE tbl_siswa SET
                                        nama     = '$nama',
                                        kelas    = '$kelas',
                                        hambatan = '$hambatan',
                                        alamat   = '$alamat',
                                        foto     = '$fotoSiswa'
                                        WHERE NIS = '$nis'
                                        ");
echo "<script>
        alert('Data siswa berhasil diupdate');
        document.location.href='siswa.php';
    </script>";
    return;
}

?>