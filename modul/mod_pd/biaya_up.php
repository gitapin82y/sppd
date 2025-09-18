<?php
$id_spt=$_POST['id_spt'];
				$myqTak=mysql_query("SELECT * FROM tbl_spt, tbl_kegiatan, tbl_biayataksi WHERE tbl_spt.id_spt='$id_spt' AND tbl_spt.id_kegiatan=tbl_kegiatan.id_kegiatan AND tbl_kegiatan.pergi=tbl_biayataksi.provinsi");
				$rTak=mysql_fetch_array($myqTak);
				$myqPengikut=mysql_query("SELECT * FROM tbl_pengikut WHERE id_spt='$id_spt'");
				$hitPengikut=mysql_num_rows($myqPengikut);
				$biayataksi=$rTak['biaya'];
				$nn=1+$hitPengikut;
				$tottak=$biayataksi*$nn;
				
echo $_POST['q']."<br>";
?>