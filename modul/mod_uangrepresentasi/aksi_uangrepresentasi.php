<?php
	include("../../config/koneksi.php");
	$id=$_POST['id'];
	$uraian=$_POST['uraian'];
	$satuan=$_POST['satuan'];
	$luarkota=$_POST['luarkota'];
	$dalamkota=$_POST['dalamkota'];


	if($_GET['module']=='add'){
			$query=mysql_query("INSERT INTO tbl_representasi (uraian, satuan, luarkota, dalamkota) VALUES ('$uraian','$satuan','$luarkota','$dalamkota')");
			header("location:../../media.php?module=uangrepresentasi");
	}
	
	elseif($_GET['module']=='update'){
			$query=mysql_query("UPDATE tbl_representasi SET uraian='$uraian', satuan='$satuan', luarkota='$luarkota', dalamkota='$dalamkota' WHERE id_representasi='$id'");
			header("location:../../media.php?module=uangrepresentasi");
	}
	elseif($_GET['module']=='delete'){
		$id_rep=$_GET['id_rep'];
		$query=mysql_query("DELETE FROM tbl_representasi WHERE id_representasi='$id_rep'");
		header("location:../../media.php?module=uangrepresentasi");
	}
?>