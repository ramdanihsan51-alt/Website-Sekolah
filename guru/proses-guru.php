<?php

session_start();

if (!isset($_SESSION['ssLogin'])) {
    header("location:../auth/login.php");
    exit();
}

require_once "../config.php";

if (isset($_POST['simpan'])) {
    $nuptk = htmlspecialchars($_POST['nuptk']);
    $nama = htmlspecialchars($_POST['nama']);
    $telepon = htmlspecialchars($_POST['telepon']);
    $agama = $_POST['agama'];
    $alamat = htmlspecialchars($_POST['alamat']);
    $foto = htmlspecialchars($_FILES['name']);

    $cekNuptk = mysqli_query($koneksi, "SELECT nuptk FROM tbl_guru WHERE nuptk ='$nuptk'");
    if (mysqli_num_rows($cekNuptk) > 0) {
        header('location:add-guru.php?msg=cancel');
        return;
    }

    if ($foto != null) {
        $url = "add-guru.php";
        $foto = uploadimg($url);
    } else {
        $foto = 'default.png';
    }

    mysqli_query($koneksi, "INSERT INTO tbl_guru VALUES (null, '$nuptk','$nama','$alamat','$telepon','$agama','$foto')");

    header("location:add-guru.php?msg=added");
    return;
}

if (isset ($_POST['update'])) {
    $id      = $_POST['id'];
    $nuptk   = htmlspecialchars($_POST['nuptk']);
    $nama    = htmlspecialchars($_POST['nama']);
    $telepon = htmlspecialchars($_POST['telepon']);
    $agama   = $_POST['agama'];
    $alamat  = htmlspecialchars($_POST['alamat']);
    $foto = htmlspecialchars($_POST['fotoLama']);

    $sqlGuru = mysqli_query($koneksi,"SELECT * FROM tbl_guru WHERE id = $id");
    $data = mysqli_fetch_array($sqlGuru);
    $curNUPTK = $data["nuptk"];

    $newNUPTK = mysqli_query($koneksi,"SELECT nuptk FROM tbl_guru WHERE nuptk = '$nuptk'");

    if ($nuptk != $curNUPTK) {
        if (mysqli_num_rows($newNUPTK) > 0) {
            header("location:guru.php?msg=cancel");
            return;
        }
    }

    if ($_FILES['image']['error'] === 4) {
        $fotoGuru = $foto;
    } else {
        $url = "guru.php";
        $fotoGuru = uploadimg($url);
        if ($foto !== 'default.png') {
            @unlink('../asset/image/' . $foto);
        }
    }

    mysqli_query( $koneksi,"UPDATE tbl_guru SET
                                          nuptk   = '$nuptk',
                                          nama    = '$nama',
                                          telepon = '$telepon',
                                          agama   = '$agama',
                                          alamat  = '$alamat',
                                          foto    = '$fotoGuru'
                                          WHERE id = $id
                                     ");

    header("location:guru.php?msg=updated");
    return;
}

?>