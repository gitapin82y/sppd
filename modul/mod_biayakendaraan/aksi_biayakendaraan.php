<?php
	include("../../config/koneksi.php");
	$id=$_POST['id'];
	$t1=$_POST['t1'];
	$t2=$_POST['t2'];
	$t3=$_POST['t3'];
	$t4=$_POST['t4'];
	$t5=$_POST['t5'];
	

	if($_GET['module']=='add'){
			$query=mysql_query("INSERT INTO tbl_biayakendaraan (provinsi, satuan, rodaempat, bussedang, busbesar) VALUES ('$t1','$t2','$t3','$t4','$t5')");
			header("location:../../media.php?module=biayakendaraan");
	}
	
	elseif($_GET['module']=='update'){
			$query=mysql_query("UPDATE tbl_biayakendaraan SET provinsi='$t1', satuan='$t2', rodaempat='$t3', bussedang='$t4', busbesar='$t5' WHERE id_biayakendaraan='$id'");
			header("location:../../media.php?module=biayakendaraan");
	}
	elseif($_GET['module']=='delete'){
		$idpeng=$_GET['id_kend'];
		$query=mysql_query("DELETE FROM tbl_biayakendaraan WHERE id_biayakendaraan='$idpeng'");
		header("location:../../media.php?module=biayakendaraan");
	}
?>