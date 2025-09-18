<?php
	include("../../config/koneksi.php");
	
	$t1=$_POST['t1'];
	$t2=$_POST['t2'];
	$date=date('d-m-Y');



	if($_GET['module']=='add'){
	$cek=mysql_query("SELECT * FROM tbl_pegawai, tbl_kegiatan, tbl_spt WHERE tbl_spt.id_pegawai='$t2' AND tbl_pegawai.id_pegawai=tbl_spt.id_pegawai AND tbl_kegiatan.id_kegiatan=tbl_spt.id_kegiatan");
	$r=mysql_fetch_Array($cek);
	$tglberangkat=$r['tglberangkat'];
	$tglselesai=$r['tglselesai'];
	
	$cek2=mysql_query("SELECT * FROM tbl_kegiatan WHERE id_kegiatan='$t1'");
	$r2=mysql_fetch_Array($cek2);
	$tglberangkat2=$r2['tglberangkat'];
	$tglselesai2=$r2['tglselesai'];
	
	if($tglberangkat2>=$tglselesai AND $tglselesai<=$tglselesai2){
		$query=mysql_query("INSERT INTO tbl_spt (id_kegiatan, id_pegawai, tgl_modify, status) VALUES ('$t1','$t2','$date','Y')");
		$query2=mysql_query("UPDATE tbl_kegiatan SET status='1' WHERE id_kegiatan='$t1'");
		header("location:../../media.php?module=surattugas");
		
	}
	else{
		echo "
		<script>
			alert('Surat Perintah Tugas saudara $r[nama], Masih Aktif');
			history.back(self);
		</script>
		";
	}
	
		
	}
	
	elseif($_GET['module']=='update'){
		$id=$_POST['id'];
			$query=mysql_query("UPDATE tbl_spt SET id_kegiatan='$t1', id_pegawai='$t2', tgl_modify='$date' WHERE id_spt='$id'");
			header("location:../../media.php?module=surattugas");
	}
	elseif($_GET['module']=='update_ttd'){
			$r1=$_POST['r1'];
			$r2=$_POST['r2'];
			$r3=$_POST['r3'];
			$r4=$_POST['r4'];
			$query=mysql_query("UPDATE ttd_spt SET desk='$r1', id_pegawai='$r2', dikeluarkan='$r3' WHERE id_ttd='1'");
			header("location:../../media.php?module=surattugas");
			
	}
	elseif($_GET['module']=='delete'){
		$id_spt=$_GET['id_spt'];
		$query=mysql_query("DELETE FROM tbl_spt WHERE id_spt='$id_spt'");
		header("location:../../media.php?module=surattugas");
	}
	elseif($_GET['module']=='delpeg'){
		echo $id_spt=$_GET['id_spt'];
		$query=mysql_query("DELETE FROM tbl_spt WHERE id_spt='$id_spt'");
		header("location:../../media.php?module=surattugas");
	}
?>