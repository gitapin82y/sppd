<script>
	$(document).ready(function(){
		$("#form_add").css("display","none");
		$("#add").click(function(){
			$("#form_add").fadeToggle(1000);

		});
	});
</script>
<script type="text/javascript">
		 $(document).ready(function() {
		  $("#txtcari").keyup(function() {
		   var strcari = $("#txtcari").val();
		   if (strcari != "")
		   {
		   $("#tabel_awal").css("display", "none");

			$("#hasil").html("<img src='images/loader.gif'/>")
			$.ajax({
			 type:"post",
			 url:"modul/mod_biayataksi/cari.php",
			 data:"q="+ strcari,
			 success: function(data){
			 $("#hasil").css("display", "block");
			  $("#hasil").html(data);
			  
			 }
			});
		   }
		   else{
		   $("#hasil").css("display", "none");
		   $("#tabel_awal").css("display", "block");
		   }
		  });
			});
	</script>

<script type="text/javascript" src="modul/mod_kegiatan/tinymce/tiny_mce.js"></script>
<script type="text/javascript">
tinyMCE.init({
         // General options
         mode : "textareas",
         theme : "advanced",
});
</script>

<?php	
$aksi="modul/mod_kegiatan/aksi_kegiatan.php";
$judul="Daftar Kegiatan Tugas";
switch(isset($_GET['act'])){
	default:
	$p      = new Paging;
    $batas  = 10;
    $posisi = $p->cariPosisi($batas);
?>
<!--<script src="modul/mod_kegiatan/textarea/ckeditor/ckeditor.js"></script>-->
<div class="right_col" role="main">
                <div class="">
                    <div class="page-title">
                        <div class="title_left">
                            <h3><?php echo $judul; ?></h3>
                        </div>
					</div>
                    <div class="clearfix"></div>


                    <div class="row">
                                <div class="x_content">
									<div class="col-md-6 col-sm-6 col-xs-12">
										<button type="button" class="btn btn-default btn-sm" id="add"><i class="fa fa-plus-circle"></i> Tambah Kegiatan</button>
									</div>
									
									<div class="row" id="form_add">
                        <div class="col-md-12 col-sm-12 col-xs-12">
                            <div class="x_panel">
                                <div class="x_title">
                                    <h2>Tambah Kegiatan</h2>
                                   
                                    <div class="clearfix"></div>
                                </div>
                                <div class="x_content">
                                    <br />
                                    <form action="<?php echo $aksi."?module=add" ?>" method="post" data-parsley-validate class="form-horizontal form-label-left">
										<input type="hidden" id="last-name" name="id_staf" value="<?php echo $idLog ?>" class="form-control col-md-7 col-xs-12">
										<div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="last-name">Nomor Surat
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input type="text" name="t1" class="form-control" value="" placeholder="Contoh : KP.001/SPPD/XX/2017">
                                                <span class="fa fa-sort-numeric-asc form-control-feedback right" aria-hidden="true"></span>
                                            </div>
                                        </div>

                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Dasar 
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <textarea class="form-control" name="dasar" rows="3"></textarea>
                                            </div>
                                        </div>
										
										 <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Pergi Ke 
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                               <select class="select2_single form-control" tabindex="-2" name="t2" id="selec">
													
													<?php
													$query_provinsi=mysql_query("SELECT * FROM tbl_provinsi");
													while($rpro=mysql_fetch_array($query_provinsi)){
													?>
													<option value="<?php echo $rpro['id_provinsi']; ?>"><?php echo $rpro['nama_provinsi']; ?></option>
													<?php
													}
													?>
												
												</select>
                                            </div>
                                        </div>
										
										<div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="last-name">Kota
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input type="text" id="last-name" name="kota" required="required" class="form-control col-md-7 col-xs-12">
                                            </div>
                                        </div>
										
                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Keperluan 
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <textarea class="form-control" name="t3" rows="3"></textarea>
                                            </div>
                                        </div>
                                        
										<div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="last-name">Berkendaraan
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input type="text" id="last-name" name="t4" required="required" class="form-control col-md-7 col-xs-12">
                                            </div>
                                        </div>
										<div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="last-name">Berangkat Tanggal
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input type="text" class="form-control" name="t5" data-inputmask="'mask': '99/99/9999'">
                                                <span class="fa fa-calendar form-control-feedback right" aria-hidden="true"></span>
                                            </div>
                                        </div>
										<div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="last-name">Mulai
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input type="text" class="form-control" name="t6" data-inputmask="'mask': '99/99/9999'">
                                                <span class="fa fa-calendar form-control-feedback right" aria-hidden="true"></span>
                                            </div>
                                        </div>
										<div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="last-name">Selesai
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input type="text" class="form-control" name="t7" data-inputmask="'mask': '99/99/9999'">
                                                <span class="fa fa-calendar form-control-feedback right" aria-hidden="true"></span>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="last-name">Tahun Anggaran
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input type="text" class="form-control" name="t_ang" data-inputmask="'mask': '9999'">
                                                <span class="fa fa-calendar form-control-feedback right" aria-hidden="true"></span>
                                            </div>
                                        </div>
										<div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="last-name">Keterangan
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
<input type="text" class="form-control" name="t8" value="1. Selesai tugas harap melaporkan hasil kepada pimpinan.">
<input type="text" class="form-control" name="keter2" value="2. Biaya Perjalanan Dinas dibebankan pada PEMERINTAH DAERAH KABUPATEN PROBOLINGGO">
<input type="text" class="form-control" name="keter3" value="">
                                            </div>
                                        </div>                                        
                                        <div class="ln_solid"></div>
                                        <div class="form-group">
                                            <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                                <button type="submit" class="btn btn-success">Submit</button>
                                            </div>
                                        </div>
									</form>
                                </div>
                            </div>
                        </div>
                    </div>
									<div id="hasil"></div>
									<div id="tabel_awal">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th rowspan="2">No</th>
                                                <th width="20%" rowspan="2">KEPERLUAN</th>
                                                <th rowspan="2">NOMOR SURAT</th>
												<th rowspan="2">LOKASI</th>
												<th colspan="3" class="tcenter">TANGGAL</th>
												
												<th rowspan="2"></th>
                                            </tr>
											<tr>
												
												<th class="tcenter">BERANGKAT</th>
												<th class="tcenter">MULAI</th>
												<th class="tcenter">SELESAI</th>
												
											
											</tr>
											
                                        </thead>
                                        <tbody>
										<?php
											$query=mysql_query("SELECT * FROM tbl_kegiatan, tbl_provinsi WHERE tbl_kegiatan.pergi=tbl_provinsi.id_provinsi  ORDER BY tbl_kegiatan.id_kegiatan DESC LIMIT $posisi,$batas");
											$num=mysql_num_rows($query);
											$no=1;
											while($r=mysql_fetch_array($query)){
										?>
                                            <tr>
                                               
                                                <td><?php echo $no; ?></td>
                                                <td><?php echo $r['keperluan']; ?></td>
												<td><?php echo $r['no_kegiatan']; ?></td>
												<td><?php echo $r['nama_provinsi']; ?></td>
												<td><?php echo tgl_indo($r['tglberangkat']); ?></td>
												<td><?php echo tgl_indo($r['tglmulai']); ?></td>
												<td><?php echo tgl_indo( $r['tglselesai']); ?></td>
                                                                                         
												
												<th>
													<button type="button" class="btn btn-success" data-toggle="tooltip" data-placement="top" title="Update" onclick="window.location='media.php?module=kegiatan&&act=update&&id_kegiatan=<?php echo $r['id_kegiatan']; ?>'"><i class="fa fa-retweet"></i> Update</button>
													<button type="button" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Delete" onclick="window.location='<?php echo $aksi."?module=delete&&id_kegiatan=".$r['id_kegiatan']; ?>'"><i class="fa fa-trash"></i> Delete</button>
												</th>
                                            </tr>
										<?php
										$no++;
										}
										?>
                                        </tbody>
                                    </table>
									</div>
									<?php
							$jmldata=mysql_num_rows(mysql_query("SELECT * FROM tbl_kegiatan"));
							$jmlhalaman  = $p->jumlahHalaman($jmldata, $batas);
							$linkHalaman = $p->navHalaman($_GET['halaman'], $jmlhalaman); 
							echo "$linkHalaman";
							
							?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
<?php
break;

case "update":
$id_kegiatan=$_GET['id_kegiatan'];
$query=mysql_query("SELECT * FROM tbl_kegiatan WHERE id_kegiatan='$id_kegiatan'");
$r=mysql_fetch_array($query);
?>
<div class="right_col" role="main">
                <div class="">
                    <div class="page-title">
                        <div class="title_left">
                            <h3><?php echo $judul; ?></h3>
                        </div>

                     
                    </div>
                    <div class="clearfix"></div>


                   <div class="row">
                        <div class="col-md-12 col-sm-12 col-xs-12">
                            <div class="x_panel">
                                <div class="x_title">
                                    <h2>Update <small><?php echo $r['no_kegiatan']; ?></small></h2>
                                    
                                    <div class="clearfix"></div>
                                </div>
                                <div class="x_content">
                                    <br />
                                    <form method="post" id="demo-form2" data-parsley-validate class="form-horizontal form-label-left" action="<?php echo $aksi."?module=update"; ?>">
									<input type="hidden" name="id" value="<?php echo $r['id_kegiatan']; ?>">
									<input type="hidden" id="last-name" name="id_staf" value="<?php echo $idLog ?>" class="form-control col-md-7 col-xs-12">
									<div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="last-name">Nomor Surat
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input type="text" name="t1" class="form-control" value="<?php echo $r['no_kegiatan'] ?>">
                                                <span class="fa fa-sort-numeric-asc form-control-feedback right" aria-hidden="true"></span>
                                            </div>
                                        </div>
										
                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Dasar 
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <textarea class="form-control" name="dasar" rows="3"><?php echo $r['dasar'] ?></textarea>
                                            </div>
                                        </div>

										 <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Pergi Ke 
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                            <select class="select2_single form-control" tabindex="-2" name="t2" id="selec">
													
													<?php
													$query_provinsi=mysql_query("SELECT * FROM tbl_provinsi");
													while($rpro=mysql_fetch_array($query_provinsi)){
													?>
													<option value="<?php echo $rpro['id_provinsi']; ?>"><?php echo $rpro['nama_provinsi']; ?></option>
													<?php
													}
													?>
												
												</select>
											</div>
                                        </div>
										
										<div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="last-name">Kota
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input type="text" id="last-name" name="kota" required="required" class="form-control col-md-7 col-xs-12" value="<?php echo $r['kota'] ?>">
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Keperluan 
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <textarea class="form-control" name="t3" rows="3"><?php echo $r['keperluan'] ?></textarea>
                                            </div>
                                        </div>
                                        
										<div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="last-name">Berkendaraan
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input type="text" id="last-name" name="t4" required="required" class="form-control col-md-7 col-xs-12" value="<?php echo $r['berkendaraan'] ?>">
                                            </div>
                                        </div>
										<div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="last-name">Berangkat Tanggal
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input type="text" class="form-control" name="t5" data-inputmask="'mask': '99/99/9999'" value="<?php echo $r['tglberangkat'] ?>">
                                                <span class="fa fa-calendar form-control-feedback right" aria-hidden="true"></span>
                                            </div>
                                        </div>
										<div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="last-name">Mulai
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input type="text" class="form-control" name="t6" data-inputmask="'mask': '99/99/9999'" value="<?php echo $r['tglmulai'] ?>">
                                                <span class="fa fa-calendar form-control-feedback right" aria-hidden="true"></span>
                                            </div>
                                        </div>
										<div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="last-name">Selesai
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input type="text" class="form-control" name="t7" data-inputmask="'mask': '99/99/9999'" value="<?php echo $r['tglselesai'] ?>">
                                                <span class="fa fa-calendar form-control-feedback right" aria-hidden="true"></span>
                                            </div>
                                        </div>
                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="last-name">Tahun Anggaran
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input type="text" class="form-control" name="t_ang" data-inputmask="'mask': '9999'" value="<?php echo $r['tahun_ang'] ?>">
                                                <span class="fa fa-calendar form-control-feedback right" aria-hidden="true"></span>
                                            </div>
                                        </div>
										<div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="last-name">Keterangan
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
											<input type="text" class="form-control" name="t8" value="<?php echo $r['keter'] ?>">
<input type="text" class="form-control" name="keter2" value="<?php echo $r['keter2'] ?>">
<input type="text" class="form-control" name="keter3" value="<?php echo $r['keter3'] ?>">
                                               
                                            </div>
                                        </div> 
										
                                        
                                        
                                        <div class="ln_solid"></div>
                                        <div class="form-group">
                                            <div class="col-md-6 col-sm-6 col-xs-12 col-md-offset-3">
                                                <button type="submit" class="btn btn-success">Submit</button>
                                            </div>
                                        </div>

                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                        </div>
                    </div>
                </div>
            </div>
<?php
break;
}
?>