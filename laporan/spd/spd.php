<?php
	include ("../../config/koneksi.php");
	include ("../../config/fungsi_rupiah.php");
	include ("../../config/fungsi_indotgl.php");
	$id_spt=$_GET['id_spt'];
	$id_pegawai=$_GET['id_pegawai'];
	?>
<!doctype html>
<html>
	<head>
		<link rel="shortcut icon" href="../img/laporan.png">
		<link rel="stylesheet" type="text/css" href="../../css/laporan.css">
		<style>
		.garis{
			line-height:1.5px;
		}
		.garis .line1{
			border:1px solid #000;
		}
		.garis .line2{
			border:0.5px solid #000;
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
			border-collpase:collapse;
		}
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
			font-size:11px;
		}
		.tbl_lap1{
			margin:20px 0px;
		}
		.tbl_lap1 .cel1{
			width:190px;
		}
		.tbl_lap1 .cel2{
			width:200px;
		}
		.tbl_lap1 .cel3{
			width:290px;
		}
		.judul{
			margin:20px 0px;
			text-align:center;
		}
		.tbl_lap2{
			border-collapse:collapse;
			border:1px solid #000;
		}
		.tbl_lap2 .cel1{
			width:20px;
		}
		.tbl_lap2 .cel2{
			width:300px;
		}
		.tbl_lap2 .cel3{
			width:400px;
		}
		.tbl_lap2 td{
			padding:7px 2px;
		}
		.space{
			padding:10px;
		}
		</style>
	</head>
	<body>
		<div class="page">
		<div class="kops">
			<table class="kop">
				<tr>
					<td class="header">
						<img src="../../images/logo_perhunungan.png" class="logo"> 
					</td>
					<td width="75">&nbsp;</td>
					<td  class="judul">
						<h3>PEMERINTAH KABUPATEN BOJONEGORO</h3>
						<h2>KECAMATAN MARGOMULYO</h2>
						<i>Jalan Raya A. Yani Nomor.46 Telp./Fax. (0351) 748458</i><br>
						<h1><u>MARGOMULYO</u></h1>
                        <!--
						<table>
							<tr>
								<td class="cel1">Jalan : <br>
								Raya Panglima Sudirman No.134 Kraksaan
								</td>
								<td class="cel2">Telepon : (0335) xxx xxx<br>
								(0335) xxx xxx
								</td>
								<td class="cel3">Fax : (0335) xxx xxx<br>
								Email : perjalanandinas@gmail.com
								</td>
							</tr>
						
						</table>
						-->
		
					</td>
				</tr>
			</table>
			</div>

		<?php
	
											$queryForm=mysql_query("SELECT * FROM tbl_spt, tbl_kegiatan, tbl_pegawai, tbl_provinsi WHERE tbl_provinsi.id_provinsi=tbl_kegiatan.pergi AND tbl_spt.id_kegiatan=tbl_kegiatan.id_kegiatan AND tbl_spt.id_pegawai=tbl_pegawai.id_pegawai AND tbl_spt.id_spt=$id_spt");
											$rF=mysql_fetch_array($queryForm);
									
		
			$queryTtd=mysql_query("SELECT * FROM ttd_spd WHERE id_ttd=1");
			$rT=mysql_fetch_array($queryTtd);
			?>
			
			<table class="tbl_lap1">
				
				<tr>
					<td class="cel1" align="center"></td>
					<td class="cel2"></td>
					<td class="cel3">
						<table>
							
							
							<?php
							$qun=mysql_query("SELECT * FROM tbl_spt WHERE id_spt='$id_spt'");
							$rn=mysql_fetch_array($qun);
							?>
							<tr>
								<td>Nomor</td><td>: <?php echo $rn['nomor_sppd']; ?></td>
							</tr>
							<tr>
								<td style="width:120px;">Lembar Ke</td><td>: <?php echo $rT['lembarke']; ?></td>
							</tr>
						</table>
					</td>
				</tr>
			</table>
			<div class="judul"><b><u>SURAT PERINTAH PERJALANAN DINAS </u><br>(SPPD)</b></div>
			<table class="tbl_lap2" border="1px">
				<tr>
					<td class="cel1">1</td><td class="cel2">Pejabat Berwenang yang memberi Perintah</td><td class="cel3" colspan="3">
					<?php 
					$komi=$rF['pem_komitmen'];
					$queryKom=mysql_query("SELECT * FROM tbl_pegawai, tbl_spt WHERE tbl_pegawai.id_pegawai='$komi' AND tbl_pegawai.id_pegawai=tbl_spt.pem_komitmen");
					$rM=mysql_fetch_array($queryKom);
					echo $rM['nama'];
					?>
					</td>
				</tr>
				<tr>
					<td class="cel1">2</td><td class="cel2">Nama/NIP Pegawai yang melaksanakan<br>perjalanan dinas</td><td class="cel3" colspan="3"><?php echo $rF['nama']; ?> / <?php echo $rF['nip']; ?></td>
				</tr>
				<tr>
					<td class="cel1">3</td><td class="cel2">
					a. Pengkat dan Golongan<br>
					b. Jabatan / Instansi<br>

					</td><td class="cel3" colspan="3">
					a. <?php echo $rF['pangkat']; ?> / <?php echo $rF['gol']; ?><br>
					b. <?php echo $rF['jabatan']; ?> / <?php echo $rF['instansi']; ?><br>
				
					</td>
				</tr>
				<tr>
					<td class="cel1">4</td><td class="cel2">Maksud Perjalanan Dinas</td><td class="cel3" colspan="3"><?php echo $rF['keperluan']; ?></td>
				</tr>
				<tr>
					<td class="cel1">5</td><td class="cel2">Alat Angkut yang dipergunakan</td><td class="cel3" colspan="3"><?php echo $rF['berkendaraan']; ?></td>
				</tr>
				<tr>
					<td class="cel1">6</td><td class="cel2">
					a. Tempat berangkat<br>
					b. Tempat Tujuan<br>
					</td><td class="cel3" colspan="3">
					a. <?php echo $rF['tempat_berangkat']; ?><br>
					b. <?php echo $rF['kota']; ?><br>
					</td>
				</tr>
				<tr>
					<td class="cel1">7</td><td class="cel2">
					a. Lamanya Perjalanan<br>
					b. Tanggal berangkat<br>
					c. Tanggal harus kembali
					</td><td class="cel3" colspan="3">
					a. <?php echo $rF['lama_pd']." Hari"; ?><br>
					b. <?php echo tgl_indo($rF['tgl_berangkat']); ?><br>
					c. <?php echo tgl_indo($rF['tgl_kembali']); ?><br>
					</td>
				</tr>
				<tr>
					<td class="cel1">8</td><td class="cel2"><b>Pengikut : </b> Nama</td><td align="center">Tanggal Lahir</td><td align="center">Keterangan</td>
				</tr>
				<tr>
					<td class="cel1"></td><td class="cel2">
						<?php
													$quPeng=mysql_query("SELECT * FROM tbl_pengikut WHERE id_spt=$id_spt");
												$no=1;
													while($rP=mysql_fetch_array($quPeng)){
														echo $no.". ".$rP['nama_pengikut']."<br>";
													$no++;
													}
												?>
					</td>
					<td>
						<?php
												$quPeng=mysql_query("SELECT * FROM tbl_pengikut WHERE id_spt=$id_spt");
												
													while($rL=mysql_fetch_array($quPeng)){
														echo tgl_indo($rL['tgl_lahir'])."<br>";
													
													}
												?>
					</td>
					<td>
						<?php
												$quPeng=mysql_query("SELECT * FROM tbl_pengikut WHERE id_spt=$id_spt");
												
													while($rK=mysql_fetch_array($quPeng)){
														echo $rK['ket']."<br>";
													
													}
												?>
					</td>
					
				</tr>
				<tr>
					<td class="cel1">9</td><td class="cel2">
					Pembebanan Anggaran<br>
					a. Instansi<br>
					
					
					</td><td class="cel3" colspan="3">
					<br>
					a. KANTOR KECAMATAN BOJONEGORO<br>
					
				
					</td>
				</tr>
				<tr>
					<td class="cel1">10</td><td class="cel2">Keterangan lain-lain</td><td class="cel3" colspan="3">
					<?php echo $rF['ket_lain'] ?><br>
					<?php echo $rF['ket_lain2'] ?><br>
					<?php echo $rF['ket_lain3'] ?></td>
				</tr>
			</table>
			<p class="space"></p>
			<table class="tbl_lap2" border="0px">
			
				<tr>
					<td class="cel1"></td><td class="cel2">coret yang tidak perlu</td><td class="cel3">
					Dikeluarkan di : <?php echo $rT['dikeluarkandi']; ?><br>
					Tanggal : <?php echo tgl_indo($rT['tanggal']); ?><br>
					<br>
					Pejabat yang memberi perintah :<br>
					<!--<?php echo $rT['komitmen']; ?>-->
					<br>
					<br>
					<br>
					<br>
					<br>
					<br>
					<br>
					<br>
					
					<?php echo $rM['nama']; ?><br>
					<?php echo $rM['pangkat']; ?><br>
					NIP . <?php echo $rM['nip']; ?>
					</td>
				</tr>
			</table>
			
		</div>
	</body>
</html>