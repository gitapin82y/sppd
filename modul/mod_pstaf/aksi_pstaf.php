<?php
	include("../../config/koneksi.php");
	$id=$_POST['id'];
	$t1=$_POST['t1'];
	$t2=$_POST['t2'];
	$t3=$_POST['t3'];
	$t4=$_POST['t4'];
	$t5=$_POST['t5'];
	$t6=$_POST['t6'];

	if($_GET['module']=='add'){
			$query=mysql_query("INSERT INTO tbl_pegawai(nama, nip, jabatan, pangkat, gol, instansi) VALUES ('$t1','$t2','$t3','$t4','$t5','$t6')");
			header("location:../../media.php?module=pstaf");
	}
	
	elseif($_GET['module']=='update'){
		
			$query=mysql_query("UPDATE tbl_pegawai SET nama='$t1', nip='$t2', jabatan='$t3', pangkat='$t4', gol='$t5', instansi='$t6' WHERE id_pegawai='$id'");
			header("location:../../media.php?module=pstaf");
		
	}
	elseif($_GET['module']=='delete'){
		$id_pegawai=$_GET['id'];
		$query=mysql_query("DELETE FROM tbl_pegawai WHERE id_pegawai='$id_pegawai'");
		header("location:../../media.php?module=pstaf");
	}
?>