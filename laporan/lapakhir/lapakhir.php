<?php

    include ("../../config/koneksi.php");
	include ("../../config/fungsi_indotgl.php");
	include ("../../config/fungsi_rupiah.php");
error_reporting(E_NOTICE^(E_ALL));
    $mulai=$_GET['mulai'];
	$log=$_GET['onlog'];
	$bagian=$_GET['bagian'];
	
	$tgl1=$_GET['tgl1'];
	$tgl2=$_GET['tgl2'];

	$contgl=substr($tgl1,3,2);
			$conbln=substr($tgl1,0,2);
			$conthn=substr($tgl1,6,9);
			$tglcon1=$contgl."/".$conbln."/".$conthn;
			
			$contgl2=substr($tgl2,3,2);
			$conbln2=substr($tgl2,0,2);
			$conthn2=substr($tgl2,6,9);
			$tglcon2=$contgl2."/".$conbln2."/".$conthn2;
		

?>
<style type="text/css">
    *{
        padding: 0px;
        margin: 0px;
    }
    .kop{
        text-align: center;
        font-size: 20px;
        margin-bottom: 10px;
    }
    .sortir{
        font-size: 13px;
        line-height: 25px;
        margin-bottom: 20px;
        border: 1px solid #ccc;
        padding: 5px;
        border-radius: 5px;
        width: auto;
    }
    table{
        border-collapse: collapse;
        border: 1px solid #333;
    }
    table tr td{
        padding: 5px;
    }
    table .judul td{
        text-align: center;
        font-size: 10px;
    }
    table .body td{
        font-size: 9px;
    }
    .tbl_ttd td{
			font-size:11px;
		}
		.tbl_ttd .cel1{
			width:500px;
		}
		.tbl_ttd .cel2{
			width:300px;
		}
		.tbl_ttd .cel3{
			width:100px;
		}
</style>
<div class="kop">
    REKAP PERJALANAN DINAS<br>
    SEKRETARIAT DAERAH<br>
    <?php
        if(empty($mulai)){
            null;
        }
        else{
            echo "TAHUN ANGGARAN ".$mulai;
        }
    ?>
</div>
 <?php
    if($mulai=="" AND $tglcon1=="//" AND $tglcon2=="//" AND $bagian==""){
    }
    else{
    ?>
<div class='sortir'>
   
Rekap Laporan Berdasarkan :<br>
    <?php
    if($mulai!==""){
    ?>
 - Tahun Anggran : <?php echo $mulai; ?><br>
    <?php
    }
       else{
           
       }
       if($tglcon1!="//" AND $tglcon2!="//"){
       ?>
 - Tanggal : <?php echo tgl_indo($tglcon1); ?> s/d <?php echo tgl_indo($tglcon2); ?><br>
    <?php
       }
       else{}
       if($bagian!=""){
       ?>
 - Bagian : <?php echo $bagian; ?>
    <?php
       }
       else{}
       ?>
</div>
<?php
    }
?>
<table border="1px">
    <tr class="judul">
        <td>No</td><td>NANMA / NIP</td><td>JABATAN</td><td>KEPERLUAN</td><td>TUJUAN</td><td  style="width:70px;">LAMA PERJALANAN</td><td>TGL BERANGKAT</td><td>TGL KEMBALI</td><td>BERKENDARAAN</td><td>NOMOR &amp; TGL SPT</td><td>BIAYA SPT</td>
    </tr>
    <?php
    include("../../statment.php"); 
    $num=mysql_num_rows($query);
    $no=1;
        
        if($num>=1){
            while($r=mysql_fetch_array($query)){
    ?>
    <tr class="body">
        <td><?php echo $no; ?></td><td style="width:130px;"><?php echo $r['nama'] ?><br><?php echo $r['nip'] ?></td><td style="width:100px;"><?php echo $r['jabatan'] ?></td><td><?php echo $r['keperluan'] ?></td><td><?php echo $r['kota'] ?></td><td><?php echo $r['lama_pd'] ?> Hari</td><td><?php echo tgl_indo($r['tglberangkat']); ?></td><td><?php echo tgl_indo($r['tglselesai']); ?></td><td><?php echo $r['berkendaraan'] ?></td><td><?php echo $r['no_kegiatan'] ?> <br> <?php echo $r['tgl_spt'] ?></td><td><?php echo format_rupiah($r['total_pengeluaran']) ?></td>
    </tr>
    <?php
            $no++;
        }
            ?>
    <tr class="body">
        <td colspan="10">
         
        </td>
        <td>      
           <?php
            include("../../statment2.php");    
           
         while($p=mysql_fetch_array($query)){
         echo format_rupiah($total=$p['total']);
            
         }
        ?>
        </td>
    </tr>
    <?php
        }
    else{
         ?>
    <tr class="body">
        <td colspan="11" style="width:100%;">Tidak ditemukan data</td>
    </tr>
    <?php
        }
        
    ?>
</table>


<table class="tbl_ttd" border="0px" style="margin-top:50px;">
				<tr>
				<?php
				$kua=$_GET['kua'];
				$querykom=mysql_query("SELECT * FROM tbl_pegawai WHERE id_pegawai='$kua'");
				$rl=mysql_fetch_array($querykom);
				?>
					<td class="cel1">
					Mengetahui<br>
					Kuasa Pengguna Anggaran<br>
					<br>
					<br>
					<br>
					<br>
					<br>
					<br>
					<br>
					<?php echo $rl['nama'] ?><br>
					NIP. <?php echo $rl['nip'] ?>
					
					</td>
					
                    <?php
				$kom=$_GET['kom'];
				$querykom=mysql_query("SELECT * FROM tbl_pegawai WHERE id_pegawai='$kom'");
				$rk=mysql_fetch_array($querykom);
				?>
					<td class="cel2">
					Medan, <?php echo tgl_indo(date('d-m-Y')); ?><br>
					Pejabat Pembuat Komitmen<br>
					<br>
					<br>
					<br>
					<br>
					<br>
					<br>
					<br>
					<?php echo $rk['nama'] ?><br>
					NIP. <?php echo $rk['nip'] ?>
					
					</td>
					
				</tr>
			</table>