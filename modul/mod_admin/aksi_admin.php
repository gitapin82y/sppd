<?php
	include("../../config/koneksi.php");
	$id=$_POST['id'];
	$nama=$_POST['nama'];
	$user=$_POST['username'];
	$password=md5($_POST['pass']);
	$pass=$_POST['pass'];
	$rpass=$_POST['rpass'];
	$level=$_POST['level'];

	if($_GET['module']=='add'){
		if($pass!=$pass){
			echo "
			<script>
				alert('Password tidak cocok!');
				history.back(self);
			</script>
			";
		}
		else{
			$query=mysql_query("INSERT INTO tbl_admin (id_peg, username, password, level) VALUES ('$nama','$user','$password','$level')");
			header("location:../../media.php?module=admin_aplikasi");
		}
	}
	
	elseif($_GET['module']=='update'){
		if($pass!=$rpass){
			echo "
			<script>
				alert('Password tidak cocok!');
				history.back(self);
			</script>
			";
		}
		else{
			$query=mysql_query("UPDATE tbl_admin SET username='$user', password='$password' WHERE id_admin='$id'");
			header("location:../../media.php?module=admin_aplikasi");
		}
	}
	elseif($_GET['module']=='delete'){
		$id_admin=$_GET['id'];
		$query=mysql_query("DELETE FROM tbl_admin WHERE id_admin='$id_admin'");
		header("location:../../media.php?module=admin_aplikasi");
	}
?>