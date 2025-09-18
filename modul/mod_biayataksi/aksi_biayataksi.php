<?php
	include("../../config/koneksi.php");
	$id=$_POST['id'];
	$t1=$_POST['t1'];
	$t2=$_POST['t2'];
	$t3=$_POST['t3'];

	

	if($_GET['module']=='add'){
			$query=mysql_query("INSERT INTO tbl_biayataksi (provinsi, satuan, biaya) VALUES ('$t1','$t2','$t3')");
			header("location:../../media.php?module=biayataksi");
	}
	
	elseif($_GET['module']=='update'){
			$query=mysql_query("UPDATE tbl_biayataksi SET provinsi='$t1', satuan='$t2', biaya='$t3' WHERE id_biayataksi='$id'");
			header("location:../../media.php?module=biayataksi");
	}
	elseif($_GET['module']=='delete'){
		$id_tak=$_GET['id_tak'];
		$query=mysql_query("DELETE FROM tbl_biayataksi WHERE id_biayataksi='$id_tak'");
		header("location:../../media.php?module=biayataksi");
	}
?>