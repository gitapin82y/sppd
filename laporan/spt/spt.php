<?php
	include ("../../config/koneksi.php");
	include ("../../config/fungsi_indotgl.php");
	$tgl_sek=$_POST['tgl_sekarang'];
	?>
<!doctype html>
<html>
	<head>
		<title></title>
		<link rel="shortcut icon" href="../img/laporan.png">
		<link rel="stylesheet" type="text/css" href="../../css/laporan.css">
		<style>
			@font-face {
         		font-family: "Font Digital";
        	 	src: url('times.ttf');
         	}
 
   			.times {
         		font-family: "Times New Roman";
         	}
            .tbl_field td{
                border-bottom: 2px solid #999;
            }
		.logo{
				width:auto;
				height:100px;
			}
		.kop{
			border-collpase:collapse;
		}
		.kop .header{
			width:130px;
		
		}
		.kop .judul{
			text-align:center;
			
		}
		.kop table{
			text-align:left;
			border-collpase:collapse;		}
		.kop table .cel1{
			width:200px;
		}
		.kop table .cel2{
			width:170px;
		}
		.kop table .cel3{
			width:170px;
		}
		.kop table td{
			font-size:16px;
		}
		
		.garis{
			line-height:1.5px;
		}
		.garis .line1{
			border:1px solid #000;
		}
		.garis .line2{
			border:0.5px solid #000;
		}
		.heading{
			line-height:20px;
			text-align:center;
			font-size:18px;
			margin-bottom:40px;
		}
		.b{
			font-style:bold;
		}
		.tbl_lap1{
			border-collapse:collapse;
			border:1px solid #000;
			font-size: 16;
		}
		.tbl_lap1 .cel1{
			width:40px;
		}
		.tbl_lap1 .cel2{
			width:260px;
		}
		.tbl_lap1 .cel3{
			width:120px;
		}
		.tbl_lap1 .cel4{
			width:200px;
		}
		.tbl_lap1 td{
			padding:0px;
		}
		.baris td{
			padding:10px 8px;
		}
		
		
		.tbl_lap2 .cel1{
			width:200px;
		}
		.tbl_lap2 .cel2{
			width:0px;
		}
		.tbl_lap2 .cel3{
			width:150px;
		}
		
		.tbl_lap3 .left{
			width:400px;
		}
		.tbl_lap3 .right{
			width:350px;
			text-align:center;
			font-size:16px;
		}
		.ddk{
			white-space:pre-wrap;
			width:200px;
			margin-left:40px;
		}
		.desk{
			white-space:pre-line;
			width:420px;
		}
		</style>
	</head>
	<body>
		<div class="page">
		<div class="kops">
			<table class="kop">
				<tr>
					<td class="header" align="right">
						<img src="../../images/logo_perhunungan.png" class="logo"> 
					</td>
					<td width="75">&nbsp;</td>
					<td  class="judul">
						<h3>PEMERINTAH KABUPATEN BOJONEGORO</h3>
						<h2>KECAMATAN MARGOMULYO</h2>
						<i> Jalan Raya A. Yani Nomor.46 Telp./Fax. (0351) 748458</i><br>
						<h1><u>MARGOMULYO</u></h1>
					</td>
				</tr>
			</table>
		</div>
		<?php
		
		$id_kegiatan=$_GET['id_kegiatan'];
		$query=mysql_query("SELECT * FROM tbl_kegiatan, tbl_provinsi WHERE tbl_kegiatan.id_kegiatan='$id_kegiatan' AND tbl_provinsi.id_provinsi=tbl_kegiatan.pergi");
		$r=mysql_fetch_array($query);
		?>
		<!--
		<div class="garis">
			<hr class="line1"/>
			<hr class="line2"/>
		</div>-->
		<br><br>
		<div class="heading">
			<u>SURAT PERINTAH TUGAS</u><br>
			Nomor : <?php echo $r['no_kegiatan']; ?>
		</div>
		<?php
													$idkeg=$r['id_kegiatan'];
													
													$filterKegiatan=mysql_query("SELECT * FROM tbl_spt, tbl_pegawai WHERE tbl_spt.id_kegiatan='$idkeg' AND tbl_spt.id_pegawai=tbl_pegawai.id_pegawai");
														
												?>

<br>
		<table class="tbl_lap1">
			<tr>
				<td width="70">&nbsp;</td>
				<td width="70" valign="top">Dasar</td>
				<td width="20" valign="top">:</td>
				<td width="560" valign="top" align="justify"><?php echo $r['dasar']; ?></td>
			</tr>
		</table>

		<br><div align="center" style="font-size: 16px; text-align: center;"><b>MEMERINTAHKAN</b></div><br><br>
		
		<!--<table class="tbl_lap1">
			<tr>
				<td width="100" valign="top">&nbsp;</td>
				<td width="640" valign="top" align="center">MEMERINTAHKAN :</td>
			</tr>
		</table>-->

		<table class="tbl_lap1">
			<tr>
				<td width="70">&nbsp;</td>
				<td width="70" valign="top">Kepada</td>
				<td width="20" valign="top">&nbsp;</td>
				<td width="100" valign="top">&nbsp;</td>
				<td width="460" valign="top" align="justify">&nbsp;<br><br></td>
			</tr>
		        <?php
					$no=1;
					while($fr=mysql_fetch_array($filterKegiatan)){
				?>
			<tr>
				<td width="70">&nbsp;</td>
				<td width="70" valign="top">&nbsp;</td>
				<td width="20" valign="top"><?php echo $no; ?>.</td>
				<td width="100" valign="top">Nama</td>
				<td width="460" valign="top" align="justify">&nbsp; <?php echo $fr['nama']; ?></td>
			</tr>
			<tr>
				<td width="70">&nbsp;</td>
				<td width="70" valign="top">&nbsp;</td>
				<td width="20" valign="top">&nbsp;</td>
				<td width="100" valign="top">NIP</td>
				<td width="460" valign="top" align="justify">&nbsp; <?php echo $fr['nip']; ?></td>
			</tr>
			<tr>
				<td width="70">&nbsp;</td>
				<td width="70" valign="top">&nbsp;</td>
				<td width="20" valign="top">&nbsp;</td>
				<td width="100" valign="top">Pangkat/Gol</td>
				<td width="460" valign="top" align="justify">&nbsp; <?php echo $fr['pangkat']."(".$fr['gol'].")"; ?></td>
			</tr>
			<tr>
				<td width="70">&nbsp;</td>
				<td width="70" valign="top">&nbsp;</td>
				<td width="20" valign="top">&nbsp;</td>
				<td width="100" valign="top">Jabatan</td>
				<td width="460" valign="top" align="justify">&nbsp; <?php echo $fr['jabatan']; ?><br><br></td>
			</tr>
			
			<?php
			$no++;
			}
			?>
		</table>
		
		<!--
		<table class="tbl_lap1">

			<?php
			$no=1;
			while($fr=mysql_fetch_array($filterKegiatan)){
			?>
			<tr>
				<td width="146" align="right">Kepada</td>
				<td width="100" valign="top" align="right"><?php echo $no; ?>. </td>
				<td width="20" valign="top"></td>
				<td width="150" valign="top">Nama </td>
				<td width="20" valign="top">:</td>
				<td width="auto" valign="top"><b><?php echo $fr['nama']; ?></b></td>
			</tr>
			<tr>
				<td width="146" valign="top">&nbsp;</td>
				<td width="100" valign="top">&nbsp;</td>
				<td width="20" valign="top">&nbsp;</td>
				<td width="150" valign="top">NIP </td>
				<td width="20" valign="top">:</td>
				<td width="auto" valign="top"><b><?php echo $fr['nip']; ?></b></td>
			</tr>
			<tr>
				<td width="146" valign="top">&nbsp;</td>
				<td width="100" valign="top">&nbsp;</td>
				<td width="20" valign="top">&nbsp;</td>
				<td width="150" valign="top">Pangkat/Golongan </td>
				<td width="20" valign="top">:</td>
				<td width="auto" valign="top"><b><?php echo $fr['pangkat']."(".$fr['gol'].")"; ?></b></td>
			</tr>
			<tr>
				<td width="146" valign="top">&nbsp;</td>
				<td width="100" valign="top">&nbsp;</td>
				<td width="20" valign="top">&nbsp;</td>
				<td width="150" valign="top">Jabatan </td>
				<td width="20" valign="top">:</td>
				<td width="auto" valign="top"><b><?php echo $fr['jabatan']; ?></b><br><br></td>
			</tr>
			
			<br>
			<?php
			$no++;
			}
			?>
		</table>-->
		<br><br>

		<table class="tbl_lap1">
			<tr>
				<td width="70">&nbsp;</td>
				<td width="70" valign="top">Untuk</td>
				<td width="20" valign="top">:</td>
				<td width="560" valign="top" align="justify"><?php echo $r['keperluan']; ?></td>
			</tr>
		</table>
		<br><br><br>
		<table class="tbl_lap1">
			<tr>
				<td width="70">&nbsp;</td>
				<td width="650" valign="top">Surat Perintah Tugas ini dibuat untuk dilaksanakan sebagaimana mestinya.</td>
			</tr>
		</table>
		<!--<table class="tbl_lap1">
			<tr>
				<td width="100" valign="top">&nbsp;</td>
				<td width="600" valign="top" align="justify"><?php echo $r['keperluan']; ?></td>
			</tr>
			<tr>
				<td>&nbsp;</td>
				<td>&nbsp;</td>
			</tr>
			<tr>
				<td width="100">&nbsp;</td>
				<td width="600">Di : <?php echo $r['kota']; ?><br>
				Dari Tanggal : <?php echo tgl_indo($r['tglmulai']); ?> s.d <?php echo tgl_indo($r['tglselesai']); ?>
				</td>
			</tr>
		</table><br>
		<table class="tbl_lap1">
			<tr>
				<td width="100" valign="top">&nbsp;</td>
				<td width="640" valign="top">Demikian untuk dilaksanakan sebagaimana mestinya. </td>
			</tr>
		</table>-->


		<?php
			$ttdquery=mysql_query("SELECT * FROM ttd_spt, tbl_pegawai WHERE ttd_spt.id_pegawai=tbl_pegawai.id_pegawai AND ttd_spt.id_ttd='1'");
			$ttdr=mysql_fetch_array($ttdquery);
		?>
		<br><br><br><br><br><br>
		<table class="tbl_lap3">
			<tr>
				<td class="left"><b></b></td>
				<td class="right">
				
					<table>
						<tr>
							<td style="width:150px">Dikeluarkan di</td><td>:</td><td style="text-align:left;"><?php echo $ttdr['dikeluarkan']; ?></td>
						</tr>
						<tr>
							<td style="width:150px">Pada Tanggal</td><td>:</td><td><?php echo tgl_indo($tgl_sek); ?></td>
						</tr>
					</table>
					<hr>
					<br>
					
					<?php echo $ttdr['desk']; ?>
					<br>
                    <br>
                    <br>
					<br>
					<br>
					<br>
					<br>
					<br>
					<b><u><?php echo $ttdr['nama']; ?></u></b><br>
					<?php echo $ttdr['pangkat']; ?><br>NIP. <?php echo $ttdr['nip']; ?>
				</td>
			</tr>
		</table>
		</div>
	</body>
</html>