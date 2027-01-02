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
		  $("#surat").click(function() {
		   var strsurat = $("#surat").val();
		   if (strsurat != "")
		   {
		 

			$("#hasil").html("<img src='images/loader.gif'/>")
			$.ajax({
			 type:"post",
			 url:"modul/mod_surattugas/select_kegiatan.php",
			 data:"q="+ strsurat,
			 success: function(data){
			 $("#hasil").css("display", "block");
			  $("#hasil").html(data);
			  
			 }
			});
		   }
		   else{
		   $("#hasil").css("display", "none");
	
		   }
		  });
			});
	</script>
	<style>
	#selec{
		width:500px;
	}
	</style>
<?php	
$aksi="modul/mod_surattugas/aksi_surattugas.php";
$judul="Entry Surat Tugas";
switch(isset($_GET['act'])){
	default:
	$p      = new Paging;
    $batas  = 10;
    $posisi = $p->cariPosisi($batas);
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
                                <div class="x_content">
									<div class="col-md-6 col-sm-6 col-xs-12">
										<button type="button" class="btn btn-default btn-sm" id="add"><i class="fa fa-plus-circle"></i> Tambah Surat Tugas Pegawai</button>
										<button type="button" class="btn btn-warning  btn-sm" data-toggle="modal" data-target=".bs-example-modal-lg"><i class="fa fa-pencil"></i>  Yang Menandatangani</button>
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
										<div class="form-group">
                                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Nama Pegawai
                                                    </label>
                                                    <div class="col-md-6 col-sm-6 col-xs-5">
                                                        <select class="select2_single form-control" tabindex="-1" name="t2" id="selec">
														 <option disabled selected name="t2">Pilih</option>
															<?php
																$query=mysql_query("SELECT * FROM tbl_pegawai");
																while($r=mysql_fetch_array($query)){
															?>
															
															<option value="<?php echo $r['id_pegawai'] ?>"><?php echo $r['nama']." / ".$r['pangkat']." (".$r['pangkat'].")"; ?></option>
															<?php
															}
															?>
														</select>
                                                    </div>
													
                                                </div>
										<div class="form-group">
                                                    <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">No Surat
                                                    </label>
                                                    <div class="col-md-6 col-sm-6 col-xs-12">
                                                         <select class="form-control" id="surat">
														 <option disabled selected>Pilih</option>
															<?php
																$query=mysql_query("SELECT * FROM tbl_kegiatan");
																while($r=mysql_fetch_array($query)){
															?>
															
															<option value="<?php echo $r['no_kegiatan'] ?>"><?php echo $r['no_kegiatan']; ?></option>
															<?php
															}
															?>
														</select>
                                                    </div>
													
                                                </div>
                                            <div id="hasil"></div>  
 

												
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
									
									<div id="tabel_awal">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th></th>
                                                <th>DESKRIPSI / KEPERLUAN</th>
                                                
												<th>PEGAWAI / PEJABAT YANG BEPERGIAN</th>
												
												
                                            </tr>
											
                                        </thead>
                                        <tbody>
										<?php
											$query=mysql_query("SELECT * FROM tbl_kegiatan, tbl_provinsi WHERE tbl_provinsi.id_provinsi=tbl_kegiatan.pergi ORDER BY tbl_kegiatan.id_kegiatan DESC LIMIT $posisi,$batas");
											$num=mysql_num_rows($query);
											$no=1;
											while($r=mysql_fetch_array($query)){
											
										?>
										
										<div class="modal fade bs-example-modal-lg-<?php echo $r['id_kegiatan']; ?>" tabindex="-1" role="dialog" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
										
										<form method="post" action="laporan/spt/f_spt.php?id_kegiatan=<?php echo $r['id_kegiatan']; ?>">
                                            <div class="modal-header">
                                                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">�</span>
                                                </button>
                                                <h4 class="modal-title" id="myModalLabel">Setting Tanggal </h4>
                                            </div>
                                            <div class="modal-body">
												<label for="fullname">Masukkan Tanggal : </label>
													<input type="text" class="form-control" name="tgl_sekarang" data-inputmask="'mask': '99/99/9999'">
                                            </div>
											<div class="modal-footer">
                                                <button type="submit" class="btn btn-primary">Cetak</button>
                                            </div>
										</form>
                                        </div>
                                    </div>
                                </div>
                                            <tr>
                                               
                                                <td>
												
												
												<a data-toggle="modal" data-target=".bs-example-modal-lg-<?php echo $r['id_kegiatan']; ?>" style="cursor:pointer;">
												
												
												<button title="" data-placement="top" data-toggle="tooltip" type="button" data-original-title="Print SPT" class="btn btn-primary  btn-def tooltips"><i class="fa fa-print"></i> </button></a><br>
												
												
												</td>
                                                <td>
												<div class="dashboard-widget-content">

                                    <ul class="list-unstyled timeline widget">
                                        <li>
                                            <div class="block">
                                                <div class="block_content">
                                                    <h2 class="title">
                                            <a>No SPT : <?php echo $r['no_kegiatan']; ?></a>
                                        </h2>
                                                    <div class="byline">
                                                        <span><i class="fa fa-calendar"></i> Tgl Berangkat : <a><?php echo tgl_indo($r['tglberangkat']); ?></a></span><br>
														<span><i class="fa fa-calendar"></i> Tgl Kembali : <a><?php echo tgl_indo($r['tglselesai']); ?></a></span><br>
														<span><i class="fa fa-map-marker"></i> Lokasi : <a><?php echo $r['kota']." , ".$r['nama_provinsi']; ?></a></span><br>
														
                                                    </div>

                                                    <p class="excerpt"><h2>Keperluan : </h2>
													<?php echo $r['keperluan']; ?></a>
                                                    </p>
                                                </div>
                                            </div>
                                        </li>
                                        
                                    </ul>
                                </div>
												</td>
												
												<td width="400px">
												<div class="col-md-12 col-sm-12 col-xs-12">
												<ul class="list-unstyled top_profiles scroll-view">                       
												<?php
													$idkeg=$r['id_kegiatan'];
													$filterKegiatan=mysql_query("SELECT * FROM tbl_spt, tbl_pegawai WHERE tbl_spt.id_kegiatan='$idkeg' AND tbl_spt.id_pegawai=tbl_pegawai.id_pegawai");
													$num=mysql_num_rows($filterKegiatan);
													if($num=='0'){
														echo "Pegawai kosong, klik <b>Tambah Surat Tugas Pegawai</b>";
													}
													else{
													while($fr=mysql_fetch_array($filterKegiatan)){	
												?>
													<li class="media event">
                                                    <a class="pull-left border-aero profile_thumb">
                                                        <i class="fa fa-user aero"></i>
                                                    </a>
                                                    <div class="media-body">
													<button type="button" class="close btn" data-dismiss="alert" aria-label="Close" onclick="window.location.href='<?php echo $aksi."?module=delpeg&&id_spt=" ?><?php echo $fr['id_spt']; ?>'"><i class="fa fa-close"></i></button>
                                                        <span class="title"><?php echo $fr['nama']; ?></span>
                                                        <p><?php echo $fr['nip']; ?> </p>
														<p><strong><?php echo $fr['jabatan']; ?></strong><br> <small><?php echo $fr['pangkat']." (".$fr['pangkat'].")"; ?></small>
                                                        </p>
                                                    </div>
                                                </li>
												<?php
												}
												}
												?>
												</ul>
												</div>
												</td>
											</tr>
										<?php
										$no++;
										}
										?>
                                        </tbody>
                                    </table>
									</div>
									<?php
							$jmldata=mysql_num_rows(mysql_query("SELECT * FROM tbl_spt"));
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
				$queryttd=mysql_query("SELECT * FROM ttd_spt WHERE id_ttd='1'");
				$rtd=mysql_fetch_array($queryttd);
			?>
			 <div class="modal fade bs-example-modal-lg" tabindex="-1" role="dialog" aria-hidden="true">
                                     <div class="modal-dialog modal-lg">
                                        <div class="modal-content">

                                            <div class="modal-header">
                                                <button type="button" class="close" data-dismiss="modal" aria-label="Close"><span aria-hidden="true">�</span>
                                                </button>
                                                <h4 class="modal-title" id="myModalLabel2">Yang Menandatangani</h4>
                                            </div>
											<form method="post" id="demo-form2" data-parsley-validate class="form-horizontal form-label-left" action="<?php echo $aksi."?module=update_ttd"; ?>">
                                            <div class="modal-body">
												
												<input type="hidden" name="id" value="<?php echo $rtd['id_ttd']; ?>">
<div class="form-group">
												<label class="control-label col-md-1 col-sm-3 col-xs-12" for="last-name">Jabatan</label>
												<div class="col-md-12 col-sm-12 col-xs-12">
													<textarea class="form-control" name="r1" rows="3"><?php echo $rtd['desk']; ?></textarea>
												</div>
												</div>											
<div class="form-group">
                                            <label class="control-label col-md-12 col-sm-12 col-xs-12" for="last-name">Pejabat Yang Menandatangani</label>
                                            <div class="col-md-12 col-sm-12 col-xs-12">
                                                 <select class="form-control" tabindex="-1" name="r2">
														 <option disabled selected>Pilih</option>
															<?php
																$query=mysql_query("SELECT * FROM tbl_pegawai ORDER BY nama ASC");
																while($r=mysql_fetch_array($query)){
															
															if($r['id_pegawai']==$rtd['id_pegawai']){
															?>
															<option value="<?php echo $r['id_pegawai'] ?>" selected><?php echo $r['nama']." / ".$r['pangkat']."(".$r['gol'].")"; ?></option>
															<?php
															}
															else{
															?>
															<option value="<?php echo $r['id_pegawai'] ?>"><?php echo $r['nama']." / ".$r['pangkat']."(".$r['gol'].")"; ?></option>
															<?php
															}
															}
															?>
														</select>
                                            </div>
                                        </div>
										
											<div class="form-group">
												<label class="control-label col-md-12 col-sm-12 col-xs-12" for="last-name">Dikeluarkan di</label>
												<div class="col-md-12 col-sm-12 col-xs-12">
													 <input type="text" id="last-name" name="r3" required="required" class="form-control col-md-7 col-xs-12" value="<?php echo $rtd['dikeluarkan'] ?>">
												</div>
												</div> 
												
												 
										
										 
										
                                            </div>
                                            <div class="modal-footer">
                                                <input type="submit" class="btn btn-primary" value="Simpan Perubahan">
                                            </div>
											</form>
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
                                         <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="last-name">Nomor Surat
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input type="text" name="t1" class="form-control" data-inputmask="'mask' : '**.***/*****./**/**/****'" value="<?php echo $r['no_kegiatan'] ?>">
                                                <span class="fa fa-sort-numeric-asc form-control-feedback right" aria-hidden="true"></span>
                                            </div>
                                        </div>
										
										 <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Pergi Ke 
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input name="t2" type="text" id="first-name" required="required" class="form-control col-md-7 col-xs-12" value="<?php echo $r['pergi'] ?>">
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
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="last-name">Keterangan
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <textarea class="form-control" name="t8" rows="3"><?php echo $r['ket'] ?></textarea>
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
