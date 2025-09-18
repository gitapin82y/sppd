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
	$t8=$_POST['t8'];
	$dasar=$_POST['dasar'];
	$keter2=$_POST['keter2'];
	$keter3=$_POST['keter3'];
	$kota=$_POST['kota'];
	$tgl=date('d/m/Y');
	$id_staf=$_POST['id_staf'];
    $t_ang=$_POST['t_ang'];

	if($_GET['module']=='add'){
			$query=mysql_query("INSERT INTO tbl_kegiatan (no_kegiatan, pergi, keperluan, berkendaraan, tglberangkat, tglmulai, tglselesai, tgl_spt, id_staf, keter, dasar, kota, keter2, keter3, tahun_ang) VALUES ('$t1','$t2','$t3','$t4','$t5','$t6','$t7','$tgl','$id_staf','$t8','$dasar','$kota','$keter2','$keter3','$t_ang')");
			header("location:../../media.php?module=kegiatan");
	}
	
	elseif($_GET['module']=='update'){
			$query=mysql_query("UPDATE tbl_kegiatan SET no_kegiatan='$t1', pergi='$t2', keperluan='$t3', berkendaraan='$t4', tglberangkat='$t5', tglmulai='$t6', tglselesai='$t7', keter='$t8', dasar='$dasar', tgl_spt='$tgl', id_staf='$id_staf', kota='$kota', keter2='$keter2', keter3='$keter3', tahun_ang='$t_ang' WHERE id_kegiatan='$id'");
			header("location:../../media.php?module=kegiatan");
	}
	elseif($_GET['module']=='delete'){
		$id_kegiatan=$_GET['id_kegiatan'];
		$query=mysql_query("DELETE FROM tbl_kegiatan WHERE id_kegiatan='$id_kegiatan'");
		header("location:../../media.php?module=kegiatan");
	}
?>