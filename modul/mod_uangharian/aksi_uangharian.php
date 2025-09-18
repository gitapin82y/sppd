<?php
	include("../../config/koneksi.php");
	$id=$_POST['id'];
	$provinsi=$_POST['provinsi'];
	$satuan=$_POST['satuan'];
	$luarkota=$_POST['luarkota'];
	$dalamkota=$_POST['dalamkota'];
	$diklat=$_POST['diklat'];

	if($_GET['module']=='add'){
			$query=mysql_query("INSERT INTO tbl_uangharian (provinsi, satuan, luarkota, dalamkota, diklat) VALUES ('$provinsi','$satuan','$luarkota','$dalamkota','$diklat')");
			header("location:../../media.php?module=uangharian");
	}
	
	elseif($_GET['module']=='update'){
			$query=mysql_query("UPDATE tbl_uangharian SET provinsi='$provinsi', satuan='$satuan', luarkota='$luarkota', dalamkota='$dalamkota', diklat='$diklat' WHERE id_uangharian='$id'");
			header("location:../../media.php?module=uangharian");
	}
	elseif($_GET['module']=='delete'){
		$iduang=$_GET['iduang'];
		$query=mysql_query("DELETE FROM tbl_uangharian WHERE id_uangharian='$iduang'");
		header("location:../../media.php?module=uangharian");
	}
?>