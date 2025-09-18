<?php
	include("../../config/koneksi.php");
	
	
	if($_GET['module']=='tambah_pengikut'){
			$id_spt=$_POST['id_spt'];
			$id_pegawai=$_POST['id_pegawai'];
			$t1=$_POST['t1'];
			$t2=$_POST['t2'];
			$t3=$_POST['t3'];
			$t4=$_POST['t4'];
			
			$query=mysql_query("INSERT INTO tbl_pengikut (id_spt, nama_pengikut, tgl_lahir, ket) VALUES ('$t1','$t2','$t3','$t4')");
			header("location:../../media.php?module=pd&&act=form_pd&&id_spt=$id_spt&&id_pegawai=$id_pegawai");
	}
	elseif($_GET['module']=='delete_pengikut'){
		$id_pengikut=$_GET['id_pengikut'];
		$query=mysql_query("DELETE FROM tbl_pengikut WHERE id_pengikut=$id_pengikut");
		?>
			<script>history.back(self);</script>
		<?php
		
	}
	elseif($_GET['module']=='ubah_status'){
		$status=$_POST['status'];
		$idspt=$_POST['id_spt'];
		$query=mysql_query("UPDATE tbl_spt SET status='$status' WHERE id_spt='$idspt'");		
		?>
		<script>history.back(self);</script>
		<?php
	}
	elseif($_GET['module']=='update_form'){
		$id_spt=$_POST['id_spt'];
		$t1=$_POST['t1'];
		$t2=$_POST['t2'];
		$t3=$_POST['t3'];
		$t4=$_POST['t4'];
		$t5=$_POST['t5'];
		$t6=$_POST['t6'];
		$t7=$_POST['t7'];
		$t8=$_POST['t8'];
		$ketlain2=$_POST['ketlain2'];
		$ketlain3=$_POST['ketlain3'];
		$query=mysql_query("UPDATE tbl_spt SET pem_komitmen='$t1', ting_biayapd='$t2', tempat_berangkat='$t3', lama_pd='$t4', tgl_berangkat='$t5', tgl_kembali='$t6', akun='$t7', ket_lain='$t8', ket_lain2='$ketlain2', ket_lain3='$ketlain3' WHERE id_spt='$id_spt'");
		?>
			<script>history.back(self);</script>
		<?php
	}
	elseif($_GET['module']=='update_ttd'){
		$id=$_POST['id'];
		$t1=$_POST['t1'];
		$t2=$_POST['t2'];
		$t3=$_POST['t3'];
		$t4=$_POST['t4'];
		$t5=$_POST['t5'];
		$t6=$_POST['t6'];
		
		$query=mysql_query("UPDATE ttd_spd SET dikeluarkandi='$t1', tanggal='$t2', komitmen='$t3', lembarke='$t4', kodeno='$t5' WHERE id_ttd=1");
		$query1=mysql_query("UPDATE tbl_spt SET nomor_sppd='$t6' WHERE id_spt='$id'");
		?>
			<script>history.back(self);</script>
		<?php
	}
	elseif($_GET['module']=='update_pberkas'){
	$id=$_POST['id'];
	$buk1=$_POST['buk1'];
	$buk2=$_POST['buk2'];
	$buk3=$_POST['buk3'];
	$buk4=$_POST['buk4'];
	$buk5=$_POST['buk5'];
	$buk6=$_POST['buk6'];
	$buk7=$_POST['buk7'];
	$buk8=$_POST['buk8'];
	$buk9=$_POST['buk9'];
	$buk10=$_POST['buk10'];
	$buk11=$_POST['buk11'];
	$k1=$_POST['ket1'];
	$k2=$_POST['ket2'];
	$k3=$_POST['ket3'];
	$k4=$_POST['ket4'];
	$k5=$_POST['ket5'];
	$k6=$_POST['ket6'];
	$k7=$_POST['ket7'];
	$k8=$_POST['ket8'];
	$k9=$_POST['ket9'];
	$k10=$_POST['ket10'];
	$k11=$_POST['ket11'];
	$cat_lain=$_POST['cat_lain'];
	$query=mysql_query("UPDATE tbl_spt SET buk_rpd='$buk1', buk_sppd='$buk2', buk_spt='$buk3', buk_tiket='$buk4', buk_tax='$buk5', buk_pass='$buk6', buk_penginapan='$buk7', buk_pengriil='$buk8', buk_pernyataan='$buk9', buk_kwitansi='$buk10', buk_lap='$buk11', ket1='$k1', ket2='$k2', ket3='$k3', ket4='$k4', ket5='$k5', ket6='$k6', ket7='$k7', ket8='$k8', ket9='$k9', ket10='$k10', ket11='$k11' WHERE id_spt='$id'");
	?>
			<script>history.back(self);</script>
		<?php
	}
	elseif($_GET['module']=='update_verifikasi'){
	$tgl=$_POST['tgl'];
	$id=$_POST['id'];
	$tim_verifikasi=$_POST['tim_ver'];
	$u1=$_POST['u1'];
	$u2=$_POST['u2'];
	$u3=$_POST['u3'];
	$u4=$_POST['u4'];
	$u5=$_POST['u5'];
	$u6=$_POST['u6'];
	$u7=$_POST['u7'];

	
	$d1=$_POST['d1'];
	$d2=$_POST['d2'];
	$d3=$_POST['d3'];
	$d4=$_POST['d4'];
	$d5=$_POST['d5'];
	$d6=$_POST['d6'];
	$d7=$_POST['d7'];

	
	$k1=$_POST['k1'];
	$k2=$_POST['k2'];
	$k3=$_POST['k3'];
	$k4=$_POST['k4'];
	$k5=$_POST['k5'];
	$k6=$_POST['k6'];
	$k7=$_POST['k7'];
	
	$la1=$_POST['la1'];
	$la2=$_POST['la2'];
	$la3=$_POST['la3'];
	$la4=$_POST['la4'];
	
	$lb1=$_POST['lb1'];
	$lb2=$_POST['lb2'];
	$lb3=$_POST['lb3'];
	$lb4=$_POST['lb4'];
	
	$lc1=$_POST['lc1'];
	$lc2=$_POST['lc2'];
	$lc3=$_POST['lc3'];
	$lc4=$_POST['lc4'];
	
	$hasil1=$d1+$d2+$d3+$d4+$d5+$d6+$d7+$la3+$lb3+$lc3;
	
	

	$query=mysql_query("UPDATE tbl_spt SET usulan1='$u1', usulan2='$u2', usulan3='$u3', usulan4='$u4', usulan5='$u5', usulan6='$u6', usulan7='$u7', setuju1='$d1', setuju2='$d2', setuju3='$d3', setuju4='$d4', setuju5='$d5', setuju6='$d6', setuju7='$d7', kete1='$k1', kete2='$k2', kete3='$k3', kete4='$k4', kete5='$k5', kete6='$k6', kete7='$k7', tgl_diserahkan='$tgl', tim_verifikasi='$tim_verifikasi', la1='$la1', la2='$la2', la3='$la3', la4='$la4', lb1='$lb1', lb2='$lb2', lb3='$lb3', lb4='$lb4', lc1='$lc1', lc2='$lc2', lc3='$lc3', lc4='$lc4', total_pengeluaran='$hasil1' WHERE id_spt='$id'");
	?>
			<script>history.back(self);</script>
		<?php
	}
	elseif($_GET['module']=='pembatalan'){
		$id_spt=$_POST['id_spt'];
		$id_pempernyataan=$_POST['id_pempernyataan'];
		$penyebab=$_POST['penyebab'];
		$tglbatal=date('d/m/Y');
		$id_log=$_POST['id_log'];
        $no_su=$_POST['no_su'];
		
		$query=mysql_query("INSERT INTO tbl_pembatalan (id_spt, no_su, id_pempernyataan, penyebab, tgl_pembatalan, id_login) VALUES ('$id_spt','$no_su','$id_pempernyataan','$penyebab','$tglbatal','$id_log')");
		?>
			<script>history.back(self);</script>
		<?php
	}
	elseif($_GET['module']=='pembebanan'){
	$t1=$_POST['t1'];
	$t2=$_POST['t2'];
	$t3=$_POST['t3'];
	$t4=$_POST['t4'];
	$t5=$_POST['t5'];
	$t6=$_POST['t6'];
	$t7=$_POST['t7'];
        $id_spt=$_POST['id_spt'];
	$query=mysql_query("INSERT INTO tbl_pembebanan (transport, total, no_dipa, tgl_dipa, satker, id_pempetnyataandipa, id_spt) VALUE ('$t1','$t2','$t3','$t4','$t5','$t6','$id_spt')");
	?>
			<script>history.back(self);</script>
		<?php
	}
	elseif($_GET['module']=='ppk'){
	$id=$_POST['id'];
	$t1=$_POST['men1'];
	$t2=$_POST['men2'];
	$t3=$_POST['men3'];
	$t4=$_POST['men4'];
	$t5=$_POST['men5'];
	$t6=$_POST['men6'];
	$t7=$_POST['men7'];
	$t8=$_POST['men8'];
	$t9=$_POST['men9'];
	$t10=$_POST['men10'];
	$t11=$_POST['men11'];
	$t12=$_POST['men12'];
	$t13=$_POST['men13'];
	$t14=$_POST['men14'];
	$t15=$_POST['men15'];
	$t16=$_POST['men16'];
	$t17=$_POST['men17'];
	$t18=$_POST['men18'];
	$t19=$_POST['men19'];
	$t20=$_POST['men20'];
	$t21=$_POST['men21'];
	$t22=$_POST['men22'];
	$t23=$_POST['men23'];
	$t24=$_POST['men24'];
	$t25=$_POST['men25'];
	$t26=$_POST['men26'];
	$t27=$_POST['men27'];
	$t28=$_POST['men28'];
	$t29=$_POST['men29'];
	$t30=$_POST['men30'];
	$t31=$_POST['men31'];
	$t32=$_POST['men32'];
	$t33=$_POST['men33'];
	$t34=$_POST['men34'];
	$t35=$_POST['men35'];
	$t36=$_POST['men36'];
	$t37=$_POST['men37'];
	$t38=$_POST['men38'];
	$t39=$_POST['men39'];
	$t40=$_POST['men40'];
	$t41=$_POST['men41'];
	$t42=$_POST['men42'];
	$t43=$_POST['men43'];
	$t44=$_POST['men44'];
	$t45=$_POST['men45'];
	$t46=$_POST['men46'];
	$t47=$_POST['men47'];
	$t48=$_POST['men48'];
	$t49=$_POST['men49'];
	$t50=$_POST['men50'];
	$t51=$_POST['men51'];
	$t52=$_POST['men52'];
	
	$query=mysql_query("UPDATE tbl_spt SET men1='$t1', men2='$t2', men3='$t3', men4='$t4', men5='$t5', men6='$t6', men7='$t7', men8='$t8', men9='$t9', men10='$t10', men11='$t11', men12='$t12', men13='$t13', men14='$t14', men15='$t15', men16='$t16', men17='$t17', men18='$t18', men19='$t19', men20='$t20', men21='$t21', men22='$t22', men23='$t23', men24='$t24', men25='$t25', men26='$t26', men27='$t27', men28='$t28', men29='$t29', men30='$t30', men31='$t31', men32='$t32', men33='$t33', men34='$t34', men35='$t35', men36='$t36', men37='$t37', men38='$t38', men39='$t39', men40='$t40', men41='$t41', men42='$t42', men43='$t43', men44='$t44', men45='$t45', men46='$t46', men47='$t47', men48='$t48', men49='$t49', men50='$t50', men51='$t51', men52='$t52' WHERE id_spt='$id'");
		?>
			<script>history.back(self);</script>
		<?php
	}
	elseif($_GET['module']=='kw'){
	
	$t1=$_POST['t1'];
	$t2=$_POST['t2'];
	$t3=$_POST['t3'];

	$query=mysql_query("UPDATE kwitansi SET ta='$t1', no='$t2', mak='$t3' WHERE id_kwitansi='1'");
	
		?>
			<script>history.back(self);</script>
		<?php
	}
	elseif($_GET['module']=='diterima'){
		$t1=$_POST['t1'];
		$id=$_POST['id'];
		$query=mysql_query("UPDATE tbl_spt SET sudah_dibayar='$t1' WHERE id_spt='$id'");
		?>
			<script>history.back(self);</script>
		<?php
	}
?>