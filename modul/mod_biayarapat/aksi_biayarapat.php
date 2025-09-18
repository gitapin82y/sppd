<?php
	include("../../config/koneksi.php");
	$id=$_POST['id'];
	$t1=$_POST['t1'];
	$t2=$_POST['t2'];
	$t3=$_POST['t3'];
	$t4=$_POST['t4'];
	$t5=$_POST['t5'];

	if($_GET['module']=='add'){
			$query=mysql_query("INSERT INTO tbl_biayarapat (provinsi, satuan, fullboardluar, fullboarddalam, fulldaydalam) VALUES ('$t1','$t2','$t3','$t4','$t5')");
			header("location:../../media.php?module=biayarapat");
	}
	
	elseif($_GET['module']=='update'){
			$query=mysql_query("UPDATE tbl_biayarapat SET provinsi='$t1', satuan='$t2', fullboardluar='$t3', fullboarddalam='$t4', fulldaydalam='$t5' WHERE id_biarap='$id'");
			header("location:../../media.php?module=biayarapat");
	}
	elseif($_GET['module']=='delete'){
		$iduang=$_GET['iduang'];
		$query=mysql_query("DELETE FROM tbl_biayarapat WHERE id_biarap='$iduang'");
		header("location:../../media.php?module=biayarapat");
	}
?>