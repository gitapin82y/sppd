<?php
	include("../../config/koneksi.php");
	$id=$_POST['id'];
	$t1=$_POST['t1'];
	$t2=$_POST['t2'];
	$t3=$_POST['t3'];
	$t4=$_POST['t4'];
	$t5=$_POST['t5'];
	$t6=$_POST['t6'];
	$t7=$_POST['t7'];

	if($_GET['module']=='add'){
			$query=mysql_query("INSERT INTO tbl_biayapenginapan (provinsi, satuan, pnpeI, pnpeII, pnpeIIIgolIV, peIVgolIII, golongan) VALUES ('$t1','$t2','$t3','$t4','$t5','$t6','$t7')");
			header("location:../../media.php?module=biayapenginapan");
	}
	
	elseif($_GET['module']=='update'){
			$query=mysql_query("UPDATE tbl_biayapenginapan SET provinsi='$t1', satuan='$t2', pnpeI='$t3', pnpeII='$t4', pnpeIIIgolIV='$t5', peIVgolIII='$t6', golongan='$t7' WHERE id_biapeng='$id'");
			header("location:../../media.php?module=biayapenginapan");
	}
	elseif($_GET['module']=='delete'){
		$idpeng=$_GET['idpeng'];
		$query=mysql_query("DELETE FROM tbl_biayapenginapan WHERE id_biapeng='$idpeng'");
		header("location:../../media.php?module=biayapenginapan");
	}
?>