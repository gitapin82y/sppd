<?php
session_start();
include("config/koneksi.php");

$user = $_POST['user'];
$pass = md5($_POST['pass']);

// pakai mysqli_query
$query = mysqli_query($koneksi, 
    "SELECT * FROM tbl_admin 
     JOIN tbl_pegawai ON tbl_admin.id_peg = tbl_pegawai.id_pegawai 
     WHERE tbl_admin.username='$user' 
     AND tbl_admin.password='$pass'"
);

$r = mysqli_fetch_array($query);
$num = mysqli_num_rows($query);

if ($num >= 1) {
    $_SESSION['idLog'] = $r['id_peg'];
    $_SESSION['idLevel'] = $r['level'];
    $id = $r['id_peg'];
    $tgl = date('d/m/Y');

    mysqli_query($koneksi, "INSERT INTO log_temp (id_pegawai, tgl_temp) VALUES ('$id','$tgl')");
    header("location:media.php?module=home");
} else {
    echo "
        <script>
            alert('Username dan Password anda salah!');
            window.location='index.php';
        </script>
    ";
}
?>
