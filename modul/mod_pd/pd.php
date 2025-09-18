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
		  $("#biayataksi").keyup(function() {
		   var strcari = $("#biayataksi").val();
		   if (strcari != "")
		   {
		   

			$("#hasiltaksi").html("<img src='images/loader.gif'/>")
			$.ajax({
			 type:"post",
			 url:"modul/mod_pd/biaya_up.php",
			 data:"q="+ strcari,	 
			 success: function(data){
			 $("#hasiltaksi").css("display", "block");
			  $("#hasiltaksi").html(data);
			  
			 }
			
			});
			
		   }
		   else{
		   $("#hasiltaksi").css("display", "none");
		   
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
$aksi="modul/mod_pd/aksi_pd.php";
$judul="Perjalanan Dinas";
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
									
									
									
									
									<div id="tabel_awal">
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>PILIH PEGAWAI</th>
                                                <th>DESKRIPSI / KEPERLUAN</th>
                                            </tr>
											
                                        </thead>
                                        <tbody>
										<?php
											$query=mysql_query("SELECT * FROM tbl_kegiatan, tbl_provinsi WHERE tbl_provinsi.id_provinsi=tbl_kegiatan.pergi ORDER BY tbl_kegiatan.id_kegiatan DESC LIMIT $posisi,$batas");
											$num=mysql_num_rows($query);
											$no=1;
											while($r=mysql_fetch_array($query)){
										?>
                                            <tr>
                                               
                                                <td width="40%">
												<div class="col-md-12 col-sm-12 col-xs-12">
												
												<ul class="list-unstyled top_profiles scroll-view">                               
												<?php
													$idkeg=$r['id_kegiatan'];
													
													$filterKegiatan=mysql_query("SELECT * FROM tbl_spt, tbl_pegawai WHERE tbl_spt.id_kegiatan='$idkeg' AND tbl_spt.id_pegawai=tbl_pegawai.id_pegawai");
													while($fr=mysql_fetch_array($filterKegiatan)){	
												?>
													<li class="media event">
                                                    <a class="btn btn-info pull-left profile_thumb" href="media.php?module=pd&&act=form_pd&&id_spt=<?php echo $fr['id_spt']; ?>&&id_pegawai=<?php echo $fr['id_pegawai']; ?>">
                                                        <i class="fa fa-hand-o-up"></i>
                                                    </a>
                                                    <div class="media-body">
													
                                                        <a class="title" href="#"><?php echo $fr['nama']; ?></a>
                                                        <p><?php echo $fr['nip']; ?> </p>
														<p><strong><?php echo $fr['jabatan']; ?></strong> <small><?php echo $fr['pangkat']." (".$fr['pangkat'].")"; ?></small>
                                                        </p>
                                                    </div>
                                                </li>
												<?php
												}
												?>
												</ul>
												</div>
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
														<span><i class="fa fa-map-marker"></i> Lokasi : <a><?php echo $r['nama_provinsi']; ?></a></span><br>
														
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

case "form_spd":
$id_spt=$_GET['id_spt'];
$id_pegawai=$_GET['id_pegawai'];
$query=mysql_query("SELECT * FROM tbl_spt WHERE id_spt='$id_spt' AND id_pegawai='$id_pegawai'");
$r=mysql_fetch_array($query);
?>
<div class="right_col" role="main">
                <div class="">
                    
                    <div class="clearfix"></div>


                   <div class="row">
                        <div class="col-md-12 col-sm-12 col-xs-12">
                            <div class="x_panel">
                                <div class="x_title">
								<?php
								$queryPeg=mysql_query("SELECT * FROM tbl_pegawai WHERE id_pegawai='$id_pegawai'");
								$rPeg=mysql_fetch_array($queryPeg);
								?>
								<form method="post" action="<?php echo $aksi."?module=ubah_status" ?>">
								<input type="hidden" value="<?php echo $id_spt; ?>" name="id_spt">
								<table>
									<tr>
										<td width="200px;">PEGAWAI</td><td><?php echo $rPeg['nama']; ?></td>
									</tr>
									<tr>
										<td width="200px;">STATUS</td><td>
										<select class="form-control" name="status">
											<?php
												$stat=$r['status'];
												if($stat=='Y'){
											?>
												<option value="Y" selected>Aktif</option>
												<option value="N">Tidak Aktif</option>
											<?php
											}
											else{
											?>
												<option value="Y">Aktif</option>
												<option value="N" selected>Tidak Aktif</option>

											<?php
											}
											?>
										</select>
										
										</td>
									</tr>
									<tr>
										<td></td><td><input type="submit" class="btn btn-primary" value="Save"></td>
									</tr>
								</table>
                                </form>    
                                    
                                    <div class="clearfix"></div>
                                </div>
                                <div class="x_content">
                                <div class="modal fade bs-example-modal-lg-pengikut" tabindex="-1" role="dialog" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
										<form method="post" action="<?php echo $aksi."?module=tambah_pengikut" ?>">
                                            <div class="modal-header">
                                                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">×</span>
                                                </button>
                                                <h4 class="modal-title" id="myModalLabel">Pengikut</h4>
                                            </div>
                                            <div class="modal-body">
											<input type="hidden" value="<?php echo $id_spt; ?>" id="fullname" class="form-control" name="id_spt" required />
											<input type="hidden" value="<?php echo $id_pegawai; ?>" id="fullname" class="form-control" name="id_pegawai" required />   
                                               <input type="hidden" value="<?php echo $id_spt; ?>" id="fullname" class="form-control" name="t1" required />
											   
                                                <label for="fullname">Nama :</label>
                                        <input type="text" id="fullname" class="form-control" name="t2" required />

                                        <label for="email">Tanggal Lahir :</label>
                                        <input type="text" class="form-control" data-inputmask="'mask': '99/99/9999'" name="t3">
                                           
										<label for="email">Keterangan :</label>
                                        <textarea id="message" required="required" class="form-control" name="t4" data-parsley-trigger="keyup" data-parsley-minlength="20" data-parsley-maxlength="100" data-parsley-minlength-message="Come on! You need to enter at least a 20 caracters long comment.." data-parsley-validation-threshold="10"></textarea>
										
                                            </div>
											
											<table class="table table-striped">
                                        <thead>
                                            <tr>
                                                <th>#</th>
                                                <th>Nama</th>
                                                <th>Tanggal Lahir</th>
                                                <th>Keterangan</th>
                                            </tr>
                                        </thead>
                                        <tbody>
										<?php
											$queryIkut=mysql_query("SELECT * FROM tbl_pengikut WHERE id_spt='$id_spt' ORDER BY id_pengikut DESC");
											$no=1;
											$numIkut=mysql_num_rows($queryIkut);
											while($rIkut=mysql_fetch_array($queryIkut)){
											$id_ikut=$rIkut['id_pengikut'];
										?>
                                            <tr>
                                                <th scope="row"><?php echo $no; ?></th>
                                                <td><?php echo $rIkut['nama_pengikut']; ?></td>
                                                <td><?php echo $rIkut['tgl_lahir']; ?></td>
                                                <td><?php echo $rIkut['ket']; ?></td>
												<td><a href="<?php echo $aksi."?module=delete_pengikut&&id_pengikut=$id_ikut" ?>">Delete</a></td>
                                            </tr>
                                        <?php
											$no++;
											}
										?>
                                        </tbody>
                                    </table>
									
                                            <div class="modal-footer">
                                               
                                                <button type="submit" class="btn btn-primary">Simpan</button>
                                            </div>
										</form>
                                        </div>
                                    </div>
                                </div>	
								
								<div class="modal fade bs-example-modal-lg-ppk" tabindex="-1" role="dialog" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
										<form method="post" action="modul/mod_pd/aksi_pd.php?module=ppk">
                                            <div class="modal-header">
                                                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">×</span>
                                                </button>
                                                <h4 class="modal-title" id="myModalLabel">Form Belakang SPD</h4>
                                            </div>
											<table class="tabels" border="1px" style="margin:10px;width:98%;">
				
			<?php
				$query=mysql_query("SELECT * FROM tbl_spt WHERE id_spt='$id_spt'");
				$r=mysql_fetch_array($query);
			?>
			<input type="hidden" value="<?php echo $r['id_spt']; ?>" name="id">
				<tr>
					<td>
						<table>
							<tr>
								<td class="cel1">I.</td><td class="cel2">Tiba di</td><td class="cel3">: <input type="text" class="formku" class="formku" value="<?php echo $r['men1'];?>" name="men1"></span></td>
							</tr>
							<tr>
								<td></td><td>Pada Tanggal</td><td>: <input type="text" class="formku" value="<?php echo tgl_indo($r['men2']);?>" name="men2"> exp (12/31/2000)</span></td>
							</tr>
							
							<tr>
								<td></td><td colspan="2">Jabatan : <input type="text" class="formku" value="<?php echo $r['men3'];?>" name="men3"></span><br><br><br><br><br><br><br><br>Nama : <input type="text" class="formku" value="<?php echo $r['men4'];?>" name="men4"></span><br>NIP : <input type="text" class="formku" value="<?php echo $r['men5'];?>" name="men5"></span></td>
							</tr>
						</table>
					</td>
					<td>
						<table class="tbl_isi">
							<tr>
								<td class="cel1"></td><td class="cel2">Berangkat dari</td><td class="cel3">: <input type="text" class="formku" value="<?php echo $r['men6'];?>" name="men6"></span></td>
							</tr>
							<tr>
								<td></td><td>Ke</td><td>: <input type="text" class="formku" value="<?php echo $r['men7'];?>" name="men7"></span></td>
							</tr>
							<tr>
								<td></td><td>Pada Tanggal</td><td>: <input type="text" class="formku" value="<?php echo tgl_indo($r['men8']);?>" name="men8"> exp (12/31/2000)</span></td>
							</tr>
							<tr>
								<td></td><td colspan="2">Jabatan : <input type="text" class="formku" value="<?php echo $r['men9'];?>" name="men9"></span><br><br><br><br><br><br><br>Nama : <input type="text" class="formku" value="<?php echo $r['men10'];?>" name="men10"></span><br>NIP : <input type="text" class="formku" value="<?php echo $r['men11'];?>" name="men11"></span></td>
							</tr>
						</table>
					</td>
				</tr>
				<tr>
					<td class="cel1">
						<table class="tbl_isi" border="0">
							<tr>
								<td class="cel1">II.</td><td class="cel2">Tiba di</td><td class="cel3">: <input type="text" class="formku" value="<?php echo $r['men12'];?>" name="men12"></span></td>
							</tr>
							<tr>
								<td></td><td>Pada Tanggal</td><td>: <input type="text" class="formku" value="<?php echo tgl_indo($r['men13']);?>" name="men13"></span></td>
							</tr>
							
							<tr>
								<td></td><td colspan="2">Jabatan : <input type="text" class="formku" value="<?php echo $r['men14'];?>" name="men14"></span><br><br><br><br><br><br><br><br>Nama : <input type="text" class="formku" value="<?php echo $r['men15'];?>" name="men15"></span><br>NIP : <input type="text" class="formku" value="<?php echo $r['men16'];?>" name="men16"></span></td>
							</tr>
						</table>
					</td>
					<td class="cel2">
						<table class="tbl_isi" border="0">
							<tr>
								<td class="cel1"></td><td class="cel2">Berangkat dari</td><td class="cel3">: <input type="text" class="formku" value="<?php echo $r['men17'];?>" name="men17"></span></td>
							</tr>
							<tr>
								<td></td><td>Ke</td><td>: <input type="text" class="formku" value="<?php echo $r['men18'];?>" name="men18"></span></td>
							</tr>
							<tr>
								<td></td><td>Pada Tanggal</td><td>: <input type="text" class="formku" value="<?php echo tgl_indo($r['men19']);?>" name="men19"> exp (12/31/2000)</span></td>
							</tr>
							<tr>
								<td></td><td colspan="2">Jabatan : <input type="text" class="formku" value="<?php echo $r['men20'];?>" name="men20"></span><br><br><br><br><br><br><br>Nama : <input type="text" class="formku" value="<?php echo $r['men21'];?>" name="men21"></span><br>NIP : <input type="text" class="formku" value="<?php echo $r['men22'];?>" name="men22"></span></td>
							</tr>
						</table>
					</td>
				</tr>
				<tr>
					<td class="cel1">
						<table class="tbl_isi" border="0">
							<tr>
								<td class="cel1">III.</td><td class="cel2">Tiba di</td><td class="cel3">: <input type="text" class="formku" value="<?php echo $r['men23'];?>" name="men23"></span></td>
							</tr>
							<tr>
								<td></td><td>Pada Tanggal</td><td>: <input type="text" class="formku" value="<?php echo tgl_indo($r['men24']);?>" name="men24"> exp (12/31/2000)</span></td>
							</tr>
							
							<tr>
								<td></td><td colspan="2">Jabatan : <input type="text" class="formku" value="<?php echo $r['men25'];?>" name="men25"></span><br><br><br><br><br><br><br><br>Nama : <input type="text" class="formku" value="<?php echo $r['men26'];?>" name="men26"></span><br>NIP : <input type="text" class="formku" value="<?php echo $r['men27'];?>" name="men27"></span></td>
							</tr>
						</table>
					</td>
					<td class="cel2">
						<table class="tbl_isi" border="0">
							<tr>
								<td class="cel1"></td><td class="cel2">Berangkat dari</td><td class="cel3">: <input type="text" class="formku" value="<?php echo $r['men28'];?>" name="men28"></span></td>
							</tr>
							<tr>
								<td></td><td>Ke</td><td>: <input type="text" class="formku" value="<?php echo $r['men29'];?>" name="men29"></span></td>
							</tr>
							<tr>
								<td></td><td>Pada Tanggal</td><td>: <input type="text" class="formku" value="<?php echo tgl_indo($r['men30']);?>" name="men30"> exp (12/31/2000)</span></td>
							</tr>
							<tr>
								<td></td><td colspan="2">Jabatan : <input type="text" class="formku" value="<?php echo $r['men31'];?>" name="men31"></span><br><br><br><br><br><br><br>Nama : <input type="text" class="formku" value="<?php echo $r['men32'];?>" name="men32"></span><br>NIP : <input type="text" class="formku" value="<?php echo $r['men33'];?>" name="men33"></span></td>
							</tr>
						</table>
					</td>
				</tr>
				<tr>
					<td class="cel1">
						<table class="tbl_isi" border="0">
							<tr>
								<td class="cel1">IV.</td><td class="cel2">Tiba di</td><td class="cel3">: <input type="text" class="formku" value="<?php echo $r['men34'];?>" name="men34"></span></td>
							</tr>
							<tr>
								<td></td><td>Pada Tanggal</td><td>: <input type="text" class="formku" value="<?php echo tgl_indo($r['men35']);?>" name="men35"> exp (12/31/2000)</span></td>
							</tr>
							
							<tr>
								<td></td><td colspan="2">Jabatan : <input type="text" class="formku" value="<?php echo $r['men36'];?>" name="men36"></span><br><br><br><br><br><br><br><br>Nama : <input type="text" class="formku" value="<?php echo $r['men37'];?>" name="men37"></span><br>NIP : <input type="text" class="formku" value="<?php echo $r['men38'];?>" name="men38"></span></td>
							</tr>
						</table>
					</td>
					<td class="cel2">
						<table class="tbl_isi" border="0">
							<tr>
								<td class="cel1"></td><td class="cel2">Berangkat dari</td><td class="cel3">: <input type="text" class="formku" value="<?php echo $r['men39'];?>" name="men39"></span></td>
							</tr>
							<tr>
								<td></td><td>Ke</td><td>: <input type="text" class="formku" value="<?php echo $r['men40'];?>" name="men40"></span></td>
							</tr>
							<tr>
								<td></td><td>Pada Tanggal</td><td>: <input type="text" class="formku" value="<?php echo tgl_indo($r['men41']);?>" name="men41"> exp (12/31/2000)</span></td>
							</tr>
							<tr>
								<td></td><td colspan="2">Jabatan : <input type="text" class="formku" value="<?php echo $r['men42'];?>" name="men42"></span><br><br><br><br><br><br><br>Nama : <input type="text" class="formku" value="<?php echo $r['men43'];?>" name="men43"></span><br>NIP : <input type="text" class="formku" value="<?php echo $r['men44'];?>" name="men44"></span></td>
							</tr>
						</table>
					</td>
				</tr>
				<tr>
					<td class="cel1">
						<table class="tbl_isi" border="0">
							<tr>
								<td class="cel1">V.</td><td class="cel2">Tiba di</td><td class="cel3">: <input type="text" class="formku" value="<?php echo $r['men45'];?>" name="men45"></span></td>
							</tr>
							<tr>
								<td></td><td>Pada Tanggal</td><td>: <input type="text" class="formku" value="<?php echo $r['men46'];?>" name="men46"> exp (12/31/2000)</span></td>
							</tr>
							
							<tr>
								<td></td><td colspan="2">Jabatan : <input type="text" class="formku" value="<?php echo $r['men47'];?>" name="men47"></span><br><br><br><br><br><br><br><br>Nama : <input type="text" class="formku" value="<?php echo $r['men48'];?>" name="men48"></span><br>NIP : <input type="text" class="formku" value="<?php echo $r['men49'];?>" name="men49"></span></td>
							</tr>
						</table>
					</td>
					<td class="cel2">
						<table class="tbl_isi" border="0">
							<tr>
								<td class="cel1"></td><td class="cel2" colspan="2">
								Telah diperiksa dengan keterangan bahwa perjalanan<br>
								tersebut atas perintahnya semata-mata untuk<br>
								kepentingan jabatan dalam waktu yang sesingkat-<br>
								singkatnya.</td>
							</tr>
							<tr>
								<td></td><td colspan="2">Pejabat Pembuat Komitmen<br><br><br><br><br><br><br>Nama : <input type="text" class="formku" value="<?php echo $r['men50'];?>" name="men50"></span><br>NIP : <input type="text" class="formku" value="<?php echo $r['men51'];?>" name="men51"></span></td>
							</tr>
						</table>
					</td>
				</tr>
				<tr>
					<td class="cel1" colspan="2">
						<table class="tbl_isi" border="0">
							<tr>
								<td class="cel1">VI.</td><td class="cel2" colspan="2">Catatan lain-lain</td><td class="cel3">: </td><td><textarea name="men52" class="form-control"><?php echo $r['men52'];?></textarea></span></td>
							</tr>
							
						</table>
					</td>
				
				</tr>
				
				
			</table>
											<div class="modal-footer">
                                                <button type="submit" class="btn btn-primary">Update</button>
                                            </div>
										</form>
                                        </div>
                                    </div>
                                </div>	

								<div class="modal fade bs-example-modal-lg-tgl1" tabindex="-1" role="dialog" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
										<form method="post" action="laporan/dpr/f_dpr.php?id_spt=<?php echo $id_spt; ?>&&id_pegawai=<?php echo $id_pegawai; ?>&&id_log=<?php echo $idLog; ?>">
                                            <div class="modal-header">
                                                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">×</span>
                                                </button>
                                                <h4 class="modal-title" id="myModalLabel">Setting Tanggal</h4>
                                            </div>
                                            <div class="modal-body">
												<label for="fullname">Masukkan Tanggal :</label>
													<input type="text" class="form-control" name="tgl_sekarang" data-inputmask="'mask': '99/99/9999'">
                                            </div>
											<div class="modal-footer">
                                                <button type="submit" class="btn btn-primary">Cetak</button>
                                            </div>
										</form>
                                        </div>
                                    </div>
                                </div>	

									

									
								
								<div class="modal fade bs-example-modal-lg-tgl4" tabindex="-1" role="dialog" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
										<form method="post" action="laporan/rbpd/f_rbpd.php?id_spt=<?php echo $id_spt; ?>&&id_pegawai=<?php echo $id_pegawai; ?>&&id_log=<?php echo $idLog; ?>">
                                            <div class="modal-header">
                                                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">×</span>
                                                </button>
                                                <h4 class="modal-title" id="myModalLabel">Setting Tanggal</h4>
                                            </div>
											<div class="modal-body">
												<label for="fullname">Pilih Bendahara :</label>
                                        <select class="form-control" tabindex="-2" name="bendahara" id="selec" required>
											<option>Pilih Pegawai</option>
											<?php
												$query=mysql_query("SELECT * FROM tbl_pegawai WHERE jabatan='Bendahara' ORDER BY nama ASC");
												while($r=mysql_fetch_array($query)){
											?>
											<option value="<?php echo $r['id_pegawai']; ?>"><?php echo $r['nama']; ?> / <?php echo $r['jabatan']; ?> (<?php echo $r['gol']; ?>)</option>
											<?php
											}
											?>
										</select>
											</div>
                                            <div class="modal-body">
												<label for="fullname">Masukkan Tanggal :</label>
													<input type="text" class="form-control" name="tgl_sekarang" data-inputmask="'mask': '99/99/9999'" >
                                            </div>
											<div class="modal-footer">
                                                <button type="submit" class="btn btn-primary">Cetak</button>
                                            </div>
										</form>
                                        </div>
                                    </div>
                                </div>	

<div class="modal fade bs-example-modal-lg-tgl5" tabindex="-1" role="dialog" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
										<form method="post" action="laporan/kwitansi/f_kwitansi.php?id_spt=<?php echo $id_spt; ?>&&id_pegawai=<?php echo $id_pegawai; ?>&&id_log=<?php echo $idLog; ?>">
                                            <div class="modal-header">
                                                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">×</span>
                                                </button>
                                                <h4 class="modal-title" id="myModalLabel">Setting Tanggal</h4>
                                            </div>
											<div class="modal-body">
												<label for="fullname">Pilih Bendahara :</label>
                                        <select class="form-control" tabindex="-2" name="bendahara" id="selec">
											<option>Pilih Pegawai</option>
											<?php
												$query=mysql_query("SELECT * FROM tbl_pegawai WHERE jabatan='BENDAHARA' ORDER BY nama ASC");
												while($r=mysql_fetch_array($query)){
											?>
											<option value="<?php echo $r['id_pegawai']; ?>"><?php echo $r['nama']; ?> / <?php echo $r['jabatan']; ?> (<?php echo $r['gol']; ?>)</option>
											<?php
											}
											?>
										</select>
											</div>
                                            <div class="modal-body">
												<label for="fullname">Masukkan Tanggal :</label>
													<input type="text" class="form-control" name="tgl_sekarang" data-inputmask="'mask': '99/99/9999'">
                                            </div>
											<div class="modal-footer">
                                                <button type="submit" class="btn btn-primary">Cetak</button>
                                            </div>
										</form>
                                        </div>
                                    </div>
                                </div>	
								
								<div class="modal fade bs-example-modal-lg-biaya-diterima" tabindex="-1" role="dialog" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
										<?php
											$qu=mysql_query("SELECT * FROM tbl_spt WHERE id_spt='$id_spt'");
											$rq=mysql_fetch_array($qu);
										?>
										<form method="post" action="modul/mod_pd/aksi_pd.php?module=diterima">
                                            <div class="modal-header">
                                                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">×</span>
                                                </button>
                                                <h4 class="modal-title" id="myModalLabel">Biaya Yang Sudah Diterima</h4>
                                            </div>
                                            <div class="modal-body">
												<label for="fullname">Masukkan Nominal Uang :</label>
													<input type="hidden" class="form-control" name="id" value="<?php echo $rq['id_spt']; ?>">
													<input type="text" class="form-control" name="t1" value="<?php echo $rq['sudah_dibayar']; ?>">
                                            </div>
											<div class="modal-footer">
                                                <button type="submit" class="btn btn-primary">Simpan</button>
                                            </div>
										</form>
                                        </div>
                                    </div>
                                </div>	
								
								<div class="modal fade bs-example-modal-lg-form-kw" tabindex="-1" role="dialog" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
										<?php
										$querykw=mysql_query("SELECT * FROM kwitansi WHERE id_kwitansi=1");
										$rkw=mysql_fetch_array($querykw);
										?>
										<form method="post" action="modul/mod_pd/aksi_pd.php?module=kw">
                                            <div class="modal-header">
                                                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">×</span>
                                                </button>
                                                <h4 class="modal-title" id="myModalLabel">Atur Nomor Kwitansi</h4>
                                            </div>
                                            <div class="modal-body">
												<label for="fullname">Tahun Anggaran :</label>
													<input type="number" class="form-control" name="t1" value="<?php echo date('Y'); ?>">
                                            </div>
											<div class="modal-body">
												<label for="fullname">No. Bukti:</label>
													<input type="text" class="form-control" name="t2" value="<?php echo $rkw['no']; ?>">
                                            </div>
											<div class="modal-body">
												<label for="fullname">MAK :</label>
													<input type="text" class="form-control" name="t3" value="<?php echo $rkw['mak']; ?>">
                                            </div>
											<div class="modal-footer">
                                                <button type="submit" class="btn btn-primary">Simpan</button>
                                            </div>
										</form>
                                        </div>
                                    </div>
                                </div>	

<div class="modal fade bs-example-modal-lg-tgl7" tabindex="-1" role="dialog" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
										<form method="post" action="laporan/bpb/f_bpb.php?id_spt=<?php echo $id_spt; ?>&&id_pegawai=<?php echo $id_pegawai; ?>&&id_log=<?php echo $idLog; ?>">
                                            <div class="modal-header">
                                                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">×</span>
                                                </button>
                                                <h4 class="modal-title" id="myModalLabel">Setting Tanggal</h4>
                                            </div>
                                            <div class="modal-body">
												<label for="fullname">Masukkan Tanggal :</label>
													<input type="text" class="form-control" name="tgl_sekarang" data-inputmask="'mask': '99/99/9999'">
                                            </div>
											<div class="modal-footer">
                                                <button type="submit" class="btn btn-primary">Cetak</button>
                                            </div>
										</form>
                                        </div>
                                    </div>
                                </div>								
                                <?php
								if($idLevel=='super_user'){
								?>
                               <!-- menuak -->
							   <h2>Surat SPD</h2>
							   <div class="bs-glyphicons">
                                            <ul class="bs-glyphicons-list">
												<a data-toggle="modal" data-target=".bs-example-modal-lg-pengikut" style="cursor:pointer;">
													<li>
														<span class="badge bg-dark"><?php echo $numIkut; ?></span>
														<span class="glyphicon glyphicon-user" ></span>
														<span class="glyphicon-class">Pengikut Perjalanan Dinas</span>	
													</li>
												</a>

                                                <a data-toggle="modal" data-target=".bs-example-modal-lg-form" style="cursor:pointer;">
													<li>
														<span class="badge bg-orange"><i class="fa fa-exclamation"></i></span>
														<span class="glyphicon glyphicon-list-alt" ></span>
														<span class="glyphicon-class">Form Surat Perjalanan Dinas</span>	
													</li>
												</a>
												
												<a data-toggle="modal" data-target=".bs-example-modal-lg-spd-menandatangani" style="cursor:pointer;">
													<li>
														<span class="badge bg-orange"><i class="fa fa-exclamation"></i></span>
														<span class="glyphicon glyphicon-pencil" ></span>
														<span class="glyphicon-class">Opsi Surat Perjalanan Dinas</span>	
													</li>
												</a>
												
												<a target="_blank" href="laporan/spd/f_spd.php?id_spt=<?php echo $id_spt; ?>&&id_pegawai=<?php echo $id_pegawai; ?>" style="cursor:pointer;">
													<li>
														<span class="badge bg-orange"><i class="fa fa-exclamation"></i></span>
														<span class="glyphicon glyphicon-print"></span>
														<span class="glyphicon-class">Cetak Surat Perjalanan Dinas</span>	
													</li>
												</a>
									</u>
									</div>
									<div class="bs-glyphicons">
                                        <ul class="bs-glyphicons-list">
										<a target="_blank" href="laporan/menku/f_menku.php" style="cursor:pointer;">
													<li>
														<span class="badge bg-orange"><i class="fa fa-exclamation"></i></span>
														<span class="glyphicon glyphicon-print" ></span>
														<span class="glyphicon-class">Cetak Belakang SPD</span>	
													</li>
												</a>	
												<a data-toggle="modal" data-target=".bs-example-modal-lg-ppk" style="cursor:pointer;">
													<li>
														<span class="badge bg-orange"><i class="fa fa-exclamation"></i></span>
														<span class="glyphicon glyphicon-pencil"></span>
														<span class="glyphicon-class">Form Belakang SPD</span>	
													</li>
												</a>
												<a target="_blank" href="laporan/menku/f_menkuOn.php?id_spt=<?php echo $id_spt ?>" style="cursor:pointer;">
													<li>
														<span class="badge bg-orange"><i class="fa fa-exclamation"></i></span>
														<span class="glyphicon glyphicon-print" ></span>
														<span class="glyphicon-class">Cetak Hasil Belakang SPD</span>	
													</li>
												</a>	
										</ul>
									</div>
									 <h2>Penyerahan Berkas</h2>
									<div class="bs-glyphicons">
                                            <ul class="bs-glyphicons-list">
												<a data-toggle="modal" data-target=".bs-example-modal-lg-bukti-berkas" style="cursor:pointer;">
													<li>
														<span class="badge bg-orange"><i class="fa fa-exclamation"></i></span>
														<span class="glyphicon glyphicon-duplicate" ></span>
														<span class="glyphicon-class">Bukti Penyerahan Berkas</span>	
													</li>
												</a>

                                               <a data-toggle="modal" data-target=".bs-example-modal-lg-tgl7" style="cursor:pointer;">
													<li>
														<span class="badge bg-orange"><i class="fa fa-exclamation"></i></span>
														<span class="glyphicon glyphicon-print" ></span>
														<span class="glyphicon-class">Cetak Bukti Penyerahan Berkas</span>	
													</li>
												</a>

												<a data-toggle="modal" data-target=".bs-example-modal-lg-bukti-foto" style="cursor:pointer;">
													<li>
														<span class="badge bg-orange"><i class="fa fa-exclamation"></i></span>
														<span class="glyphicon glyphicon-duplicate" ></span>
														<span class="glyphicon-class">Bukti Foto Kegiatan</span>	
													</li>
												</a>

												<a target="_blank" href="laporan/sp/f_img.php?id_spt=<?php echo $id_spt; ?>&&id_pegawai=<?php echo $id_pegawai; ?>&&id_log=<?php echo $idLog; ?>" style="cursor:pointer;">
													<li>
														<span class="badge bg-orange"><i class="fa fa-exclamation"></i></span>
														<span class="glyphicon glyphicon-print" ></span>
														<span class="glyphicon-class">Cetak Bukti Foto Kegiatan</span>	
													</li>
												</a>

												<a target="_blank" href="laporan/sp/f_sp.php?id_spt=<?php echo $id_spt; ?>&&id_pegawai=<?php echo $id_pegawai; ?>&&id_log=<?php echo $idLog; ?>" style="cursor:pointer;">
													<li>
														<span class="badge bg-orange"><i class="fa fa-exclamation"></i></span>
														<span class="glyphicon glyphicon-print" ></span>
														<span class="glyphicon-class">Cetak Surat Pernyataan</span>	
													</li>
												</a>
												
									</u>
									</div>
									
								
									 <h2>Verifikasi Biaya</h2>
									<div class="bs-glyphicons">
                                            <ul class="bs-glyphicons-list">
												<a data-toggle="modal" data-target=".bs-example-modal-lg-verifikasi-biaya" style="cursor:pointer;">
													<li>
														<span class="badge bg-orange"><i class="fa fa-exclamation"></i></span>
														<span class="glyphicon glyphicon-usd" ></span>
														<span class="glyphicon-class">Verifikasi Biaya Perjalanan Dinas</span>	
													</li>
												</a>
												<a data-toggle="modal" data-target=".bs-example-modal-lg-biaya-diterima" style="cursor:pointer;">
													<li>
														<span class="badge bg-orange"><i class="fa fa-exclamation"></i></span>
														<span class="glyphicon glyphicon-usd" ></span>
														<span class="glyphicon-class">Biaya Yang Sudah Dibayar</span>	
													</li>
												</a>
												<a target="_blank" href="laporan/vbpd/f_vbpd.php?id_spt=<?php echo $id_spt; ?>&&id_pegawai=<?php echo $id_pegawai; ?>&&id_log=<?php echo $idLog; ?>" style="cursor:pointer;">
													<li>
														<span class="badge bg-orange"><i class="fa fa-exclamation"></i></span>
														<span class="glyphicon glyphicon-print" ></span>
														<span class="glyphicon-class">Cetak Verifikasi Biaya</span>	
													</li>
												</a>
												<a data-toggle="modal" data-target=".bs-example-modal-lg-form-kw" style="cursor:pointer;">
													<li>
														<span class="badge bg-orange"><i class="fa fa-exclamation"></i></span>
														<span class="glyphicon glyphicon-pencil" ></span>
														<span class="glyphicon-class">Atur Nomor Kwitansi</span>	
													</li>
												</a>
												<a data-toggle="modal" data-target=".bs-example-modal-lg-tgl5" style="cursor:pointer;">
													<li>
														<span class="badge bg-orange"><i class="fa fa-exclamation"></i></span>
														<span class="glyphicon glyphicon-print" ></span>
														<span class="glyphicon-class">Cetak Kwitansi</span>	
													</li>
												</a>
												<a data-toggle="modal" data-target=".bs-example-modal-lg-tgl4" style="cursor:pointer;">
													<li>
														<span class="badge bg-orange"><i class="fa fa-exclamation"></i></span>
														<span class="glyphicon glyphicon-print" ></span>
														<span class="glyphicon-class">Cetak Rincian Biaya</span>	
													</li>
												</a>
												<a data-toggle="modal" data-target=".bs-example-modal-lg-tgl1" style="cursor:pointer;">
													<li>
														<span class="badge bg-orange"><i class="fa fa-exclamation"></i></span>
														<span class="glyphicon glyphicon-print" ></span>
														<span class="glyphicon-class">Cetak Pengeluaran Riil</span>	
													</li>
												</a>	
                                               
												
									</u>
									</div>
									 
<!--
<h2>Surat Pembatalan</h2>
									<div class="bs-glyphicons">
                                            <ul class="bs-glyphicons-list">
												<a data-toggle="modal" data-target=".bs-example-modal-lg-form-pembatalan" style="cursor:pointer;">
													<li>
														<span class="badge bg-orange"><i class="fa fa-exclamation"></i></span>
														<span class="glyphicon glyphicon-pencil" ></span>
														<span class="glyphicon-class">Pembuat Pernyataan Pembatalan</span>	
													</li>
												</a>
												<a data-toggle="modal" data-target=".bs-example-modal-lg-tgl3" style="cursor:pointer;">
													<li>
														<span class="badge bg-orange"><i class="fa fa-exclamation"></i></span>
														<span class="glyphicon glyphicon-print" ></span>
														<span class="glyphicon-class">Cetak Pembatalan Perjalanan Dinas</span>	
													</li>
												</a>	
												<a data-toggle="modal" data-target=".bs-example-modal-lg-form-pembebanan" style="cursor:pointer;">
													<li>
														<span class="badge bg-orange"><i class="fa fa-exclamation"></i></span>
														<span class="glyphicon glyphicon-pencil" ></span>
														<span class="glyphicon-class">Pembuat Pernyataan Pembebanan Biaya</span>	
													</li>
												</a>
												<a data-toggle="modal" data-target=".bs-example-modal-lg-tgl2" style="cursor:pointer;">
													<li>
														<span class="badge bg-orange"><i class="fa fa-exclamation"></i></span>
														<span class="glyphicon glyphicon-print" ></span>
														<span class="glyphicon-class">Cetak Pernyataan Pembebanan Biaya</span>	
													</li>
												</a>													
									</u>
									</div>
									
									-->
									
									
									<!-- menuak -->
									 <?php
									 }
									 elseif($idLevel=='user'){
									 ?>
									   <!-- menuak -->
							   <div class="bs-glyphicons">
                                            <ul class="bs-glyphicons-list">
												<a data-toggle="modal" data-target=".bs-example-modal-lg-pengikut" style="cursor:pointer;">
													<li>
														<span class="badge bg-dark"><?php echo $numIkut; ?></span>
														<span class="glyphicon glyphicon-user" ></span>
														<span class="glyphicon-class">Pengikut Perjalanan Dinas</span>	
													</li>
												</a>

                                                <a data-toggle="modal" data-target=".bs-example-modal-lg-form" style="cursor:pointer;">
													<li>
														<span class="badge bg-orange"><i class="fa fa-exclamation"></i></span>
														<span class="glyphicon glyphicon-list-alt" ></span>
														<span class="glyphicon-class">Form Surat Perjalanan Dinas</span>	
													</li>
												</a>
												
												<a data-toggle="modal" data-target=".bs-example-modal-lg-spd-menandatangani" style="cursor:pointer;">
													<li>
														<span class="badge bg-orange"><i class="fa fa-exclamation"></i></span>
														<span class="glyphicon glyphicon-pencil" ></span>
														<span class="glyphicon-class">Opsi Surat Perjalanan Dinas</span>	
													</li>
												</a>
												
												<a target="_blank" href="laporan/spd/f_spd.php?id_spt=<?php echo $id_spt; ?>&&id_pegawai=<?php echo $id_pegawai; ?>" style="cursor:pointer;">
													<li>
														<span class="badge bg-orange"><i class="fa fa-exclamation"></i></span>
														<span class="glyphicon glyphicon-print"></span>
														<span class="glyphicon-class">Cetak Surat Perjalanan Dinas</span>	
													</li>
												</a>
												
												
									</u>
									</div>
									
									
									
									
									<div class="bs-glyphicons">
                                            <ul class="bs-glyphicons-list">
												
												<a target="_blank" href="laporan/menku/f_menku.php" style="cursor:pointer;">
													<li>
														<span class="badge bg-orange"><i class="fa fa-exclamation"></i></span>
														<span class="glyphicon glyphicon-print" ></span>
														<span class="glyphicon-class">Cetak PPK</span>	
													</li>
												</a>	
<a target="_blank" href="laporan/menku/f_menkuOn.php?id_spt=<?php echo $id_spt ?>" style="cursor:pointer;">
													<li>
														<span class="badge bg-orange"><i class="fa fa-exclamation"></i></span>
														<span class="glyphicon glyphicon-print" ></span>
														<span class="glyphicon-class">Cetak PPK Baru</span>	
													</li>
												</a>													
									</u>
									</div>     
									<!-- menuak -->
									 <?php
									 }
									 elseif($idLevel=='verifikasi'){
									 ?>
									  <div class="bs-glyphicons">
                                            <ul class="bs-glyphicons-list">
												<a data-toggle="modal" data-target=".bs-example-modal-lg-pengikut" style="cursor:pointer;">
													<li>
														<span class="badge bg-dark"><?php echo $numIkut; ?></span>
														<span class="glyphicon glyphicon-user" ></span>
														<span class="glyphicon-class">Pengikut Perjalanan Dinas</span>	
													</li>
												</a>

                                                <a data-toggle="modal" data-target=".bs-example-modal-lg-form" style="cursor:pointer;">
													<li>
														<span class="badge bg-orange"><i class="fa fa-exclamation"></i></span>
														<span class="glyphicon glyphicon-list-alt" ></span>
														<span class="glyphicon-class">Form Surat Perjalanan Dinas</span>	
													</li>
												</a>
												
												<a data-toggle="modal" data-target=".bs-example-modal-lg-spd-menandatangani" style="cursor:pointer;">
													<li>
														<span class="badge bg-orange"><i class="fa fa-exclamation"></i></span>
														<span class="glyphicon glyphicon-pencil" ></span>
														<span class="glyphicon-class">Opsi Surat Perjalanan Dinas</span>	
													</li>
												</a>
												
												<a target="_blank" href="laporan/spd/f_spd.php?id_spt=<?php echo $id_spt; ?>&&id_pegawai=<?php echo $id_pegawai; ?>" style="cursor:pointer;">
													<li>
														<span class="badge bg-orange"><i class="fa fa-exclamation"></i></span>
														<span class="glyphicon glyphicon-print"></span>
														<span class="glyphicon-class">Cetak Surat Perjalanan Dinas</span>	
													</li>
												</a>
									</u>
									</div>
									
									<div class="bs-glyphicons">
                                            <ul class="bs-glyphicons-list">
												<a data-toggle="modal" data-target=".bs-example-modal-lg-bukti-berkas" style="cursor:pointer;">
													<li>
														<span class="badge bg-orange"><i class="fa fa-exclamation"></i></span>
														<span class="glyphicon glyphicon-duplicate" ></span>
														<span class="glyphicon-class">Bukti Penyerahan Berkas</span>	
													</li>
												</a>

                                               <a data-toggle="modal" data-target=".bs-example-modal-lg-tgl7" style="cursor:pointer;">
													<li>
														<span class="badge bg-orange"><i class="fa fa-exclamation"></i></span>
														<span class="glyphicon glyphicon-print" ></span>
														<span class="glyphicon-class">Cetak Bukti Penyerahan Berkas</span>	
													</li>
												</a>
												
												
									</u>
									</div>
									
									<div class="bs-glyphicons">
                                            <ul class="bs-glyphicons-list">
												<a target="_blank" href="laporan/sp/f_sp.php?id_spt=<?php echo $id_spt; ?>&&id_pegawai=<?php echo $id_pegawai; ?>&&id_log=<?php echo $idLog; ?>" style="cursor:pointer;">
													<li>
														<span class="badge bg-orange"><i class="fa fa-exclamation"></i></span>
														<span class="glyphicon glyphicon-print" ></span>
														<span class="glyphicon-class">Cetak Surat Pernyataan</span>	
													</li>
												</a>

                                               
												
									</u>
									</div>
									
									<div class="bs-glyphicons">
                                            <ul class="bs-glyphicons-list">
												<a data-toggle="modal" data-target=".bs-example-modal-lg-verifikasi-biaya" style="cursor:pointer;">
													<li>
														<span class="badge bg-orange"><i class="fa fa-exclamation"></i></span>
														<span class="glyphicon glyphicon-usd" ></span>
														<span class="glyphicon-class">Verifikasi Biaya Perjalanan Dinas</span>	
													</li>
												</a>
												<a data-toggle="modal" data-target=".bs-example-modal-lg-tgl6" style="cursor:pointer;">
													<li>
														<span class="badge bg-orange"><i class="fa fa-exclamation"></i></span>
														<span class="glyphicon glyphicon-print" ></span>
														<span class="glyphicon-class">Cetak Verifikasi Biaya</span>	
													</li>
												</a>
												<a data-toggle="modal" data-target=".bs-example-modal-lg-tgl5" style="cursor:pointer;">
													<li>
														<span class="badge bg-orange"><i class="fa fa-exclamation"></i></span>
														<span class="glyphicon glyphicon-print" ></span>
														<span class="glyphicon-class">Cetak Kwitansi</span>	
													</li>
												</a>
												<a data-toggle="modal" data-target=".bs-example-modal-lg-tgl5" style="cursor:pointer;">
													<li>
														<span class="badge bg-orange"><i class="fa fa-exclamation"></i></span>
														<span class="glyphicon glyphicon-print" ></span>
														<span class="glyphicon-class">Cetak Kwitansi</span>	
													</li>
												</a>
												<a data-toggle="modal" data-target=".bs-example-modal-lg-tgl4" style="cursor:pointer;">
													<li>
														<span class="badge bg-orange"><i class="fa fa-exclamation"></i></span>
														<span class="glyphicon glyphicon-print" ></span>
														<span class="glyphicon-class">Cetak Rincian Biaya</span>	
													</li>
												</a>
                                               
												
									</u>
									</div>
									
									<div class="bs-glyphicons">
                                            <ul class="bs-glyphicons-list">
												<a data-toggle="modal" data-target=".bs-example-modal-lg-form-pembatalan" style="cursor:pointer;">
													<li>
														<span class="badge bg-orange"><i class="fa fa-exclamation"></i></span>
														<span class="glyphicon glyphicon-pencil" ></span>
														<span class="glyphicon-class">Pembuat Pernyataan Pembatalan</span>	
													</li>
												</a>
												<a data-toggle="modal" data-target=".bs-example-modal-lg-tgl3" style="cursor:pointer;">
													<li>
														<span class="badge bg-orange"><i class="fa fa-exclamation"></i></span>
														<span class="glyphicon glyphicon-print" ></span>
														<span class="glyphicon-class">Cetak Pembatalan Perjalanan Dinas</span>	
													</li>
												</a>	
												<a data-toggle="modal" data-target=".bs-example-modal-lg-form-pembebanan" style="cursor:pointer;">
													<li>
														<span class="badge bg-orange"><i class="fa fa-exclamation"></i></span>
														<span class="glyphicon glyphicon-pencil" ></span>
														<span class="glyphicon-class">Pembuat Pernyataan Pembebanan Biaya</span>	
													</li>
												</a>
												<a data-toggle="modal" data-target=".bs-example-modal-lg-tgl2" style="cursor:pointer;">
													<li>
														<span class="badge bg-orange"><i class="fa fa-exclamation"></i></span>
														<span class="glyphicon glyphicon-print" ></span>
														<span class="glyphicon-class">Cetak Pernyataan Pembebanan Biaya</span>	
													</li>
												</a>													
									</u>
									</div>
									
									<div class="bs-glyphicons">
                                            <ul class="bs-glyphicons-list">
												<a data-toggle="modal" data-target=".bs-example-modal-lg-tgl1" style="cursor:pointer;">
													<li>
														<span class="badge bg-orange"><i class="fa fa-exclamation"></i></span>
														<span class="glyphicon glyphicon-print" ></span>
														<span class="glyphicon-class">Cetak Pengeluaran Riil</span>	
													</li>
												</a>		
									</u>
									</div>
									
									<div class="bs-glyphicons">
                                            <ul class="bs-glyphicons-list">
												
												<a target="_blank" href="laporan/menku/f_menku.php" style="cursor:pointer;">
													<li>
														<span class="badge bg-orange"><i class="fa fa-exclamation"></i></span>
														<span class="glyphicon glyphicon-print" ></span>
														<span class="glyphicon-class">Cetak PPK</span>	
													</li>
												</a>	
												
												<a target="_blank" href="laporan/menku/f_menkuOn.php?id_spt=<?php echo $id_spt ?>" style="cursor:pointer;">
													<li>
														<span class="badge bg-orange"><i class="fa fa-exclamation"></i></span>
														<span class="glyphicon glyphicon-print" ></span>
														<span class="glyphicon-class">Cetak PPK Baru</span>	
													</li>
												</a>	
									</u>
									</div>     									
									   
									<!-- menuak -->
									 <?php
									 }
									 else{
										echo "Halaman tidak dapat diakses";
									 }
									 ?>
									
									
									
									
									
								<div class="modal fade bs-example-modal-lg-form" tabindex="-1" role="dialog" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
										<form method="post" action="<?php echo $aksi."?module=update_form" ?>">
										<?php
											$queryForm=mysql_query("SELECT * FROM tbl_spt, tbl_kegiatan, tbl_pegawai, tbl_provinsi WHERE tbl_provinsi.id_provinsi=tbl_kegiatan.pergi AND tbl_spt.id_kegiatan=tbl_kegiatan.id_kegiatan AND tbl_spt.id_pegawai=tbl_pegawai.id_pegawai AND tbl_spt.id_spt=$id_spt");
											$rF=mysql_fetch_array($queryForm);
										?>
                                            <div class="modal-header">
                                                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">×</span>
                                                </button>
                                                <h4 class="modal-title" id="myModalLabel">Form Surat Perjalanan Dinas (SPD)</h4>
                                            </div>
                                           	<input type="hidden" name="id_spt" id="fullname" class="form-control" value="<?php echo $id_spt; ?>"/>										
											<table class="table table-striped">
                                        <tbody>
										
                                            <tr>
                                                <th>1</th>
                                                <th>Pejabat Pembuat Komitmen</th>
                                                <th colspan="2">
							
                                                        <select class="form-control" name="t1">
														
															
														<option disabled selected>Pilih</option>
															<?php
															
																$queryKom=mysql_query("SELECT * FROM tbl_pegawai");
																while($r=mysql_fetch_array($queryKom)){
																
																if($rF['pem_komitmen']==$r['id_pegawai']){
															?>
															
															<option value="<?php echo $r['id_pegawai'] ?>" selected><?php echo $r['nama']." / ".$r['pangkat']." (".$r['pangkat'].")"; ?></option>
															<?php
															}
															else{
															?>
															
															<option value="<?php echo $r['id_pegawai'] ?>"><?php echo $r['nama']." / ".$r['pangkat']." (".$r['pangkat'].")"; ?></option>
															<?php
															}
															}
															?>
														</select>
                                           
												</th>
                                            </tr>
											<tr>
                                                <th>2</th>
												
                                                <th>Nama/NIP Peagawai yang melaksanakan <br> perjalan dinas</th>
                                                <th colspan="2"><input type="text" id="fullname" class="form-control" disabled value="<?php echo $rF['nama']; ?> / <?php echo $rF['nip']; ?>"/></th>
                                            </tr>
											<tr>
                                                <th>3</th>
                                                <th>
												a. Pangkat dan Gologan
												
												</th>
                                                <th colspan="2">
												<input type="text" id="fullname" class="form-control" disabled value="<?php echo $rF['pangkat']; ?> / <?php echo $rF['gol']; ?>" />
												
												</th>
                                            </tr>
											<tr>
                                                <th></th>
                                                <th>
												b. Jabatan / Instansi
												
												</th>
                                                <th colspan="2">
												<input type="text" id="fullname" class="form-control" disabled value="<?php echo $rF['jabatan']." / ".$rF['instansi']; ?>" />
												
												</th>
                                            </tr>
											<tr>
                                                <th></th>
                                                <th>
												c. Tingkat Biaya Perjalanan Dinas *)
												
												</th>
                                                <th colspan="2">
												<input type="text" id="fullname" class="form-control" name="t2" value="<?php echo $rF['ting_biayapd']; ?>"/>
												
												</th>
                                            </tr>
											<tr>
                                                <th>4</th>
                                                <th>Maksud Perjalanan Dinas</th>
                                                <th colspan="2">
												<textarea class="form-control" rows="3" disabled><?php echo $rF['keperluan']; ?></textarea>
												</th>
                                            </tr>
											<tr>
                                                <th>5</th>
                                                <th>Alat angkut yang dipergunakan</th>
                                                <th colspan="2"><input type="text" id="fullname" class="form-control" disabled value="<?php echo $rF['berkendaraan']; ?>" /></th>
                                            </tr>
											<tr>
                                                <th>6</th>
                                                <th>
												a. Tempat Berangkat
												</th>
                                                <th colspan="2">
												<input type="text" id="fullname" class="form-control" name="t3" value="<?php echo $rF['tempat_berangkat']; ?>"/>
												</th>
                                            </tr>
											<tr>
                                                <th></th>
                                                <th>
												b. Tempat Tujuan
												</th>
                                                <th colspan="2">
												<input type="text" id="fullname" class="form-control" disabled value="<?php echo $rF['nama_provinsi']; ?>" />
												</th>
                                            </tr>
											<tr>
                                                <th>7</th>
                                                <th>a. Lamanya Perjalanan Dinas</th>
												<?php
												$tgl1=$rF['tglmulai'];
												$tgl2=$rF['tglselesai'];
												
												$lamaPd=$tgl2-$tgl1;
				
												?>
                                                <th colspan="2"><input type="number" id="fullname" name="t4" class="form-control" value="<?php echo $lamaPd; ?>"/></th>
                                            </tr>
											<tr>
                                                <th></th>
                                                <th>b. Tanggal Berangkat</th>
                                                <th colspan="2"><input type="text" class="form-control" name="t5" data-inputmask="'mask': '99/99/9999'" value="<?php echo $rF['tglmulai']; ?>"></th>
                                            </tr>
											<tr>
                                                <th></th>
                                                <th>c. Tanggal harus kembali/tiba di<br>tempat baru *)</th>
                                                <th colspan="2"><input type="text" class="form-control" name="t6" data-inputmask="'mask': '99/99/9999'" value="<?php echo $rF['tglselesai']; ?>"></th>
                                            </tr>
											<?php
												
											?>
											<tr>
                                                <th>8</th>
                                                <th>Pengikut : Nama<br>
												<?php
													$quPeng=mysql_query("SELECT * FROM tbl_pengikut WHERE id_spt=$id_spt");
												$no=1;
													while($rP=mysql_fetch_array($quPeng)){
														echo $no.". ".$rP['nama_pengikut']."<br>";
													$no++;
													}
												?>
												</th>
                                                <th>
												Tanggal Lahir<br>
												<?php
												$quPeng=mysql_query("SELECT * FROM tbl_pengikut WHERE id_spt=$id_spt");
												
													while($rL=mysql_fetch_array($quPeng)){
														echo tgl_indo($rL['tgl_lahir'])."<br>";
													
													}
												?>
												</th>
												<th>
												Keterangan<br>
												<?php
												$quPeng=mysql_query("SELECT * FROM tbl_pengikut WHERE id_spt=$id_spt");
												
													while($rK=mysql_fetch_array($quPeng)){
														echo $rK['ket']."<br>";
													
													}
												?>
												</th>
                                                
                                            </tr>
											<tr>
                                                <th>9</th>
                                                <th>Pembebanan Anggaran
												
												</th>
                                                <th colspan="2">
												 <br>
												</th>
                                                
                                            </tr>
											<tr>
                                                <th></th>
                                                <th>a. Instansi
												
												</th>
                                                <th colspan="2">
												<input type="text" id="fullname" class="form-control" disabled value="PEMERINTAH KABUPATEN BOJONEGORO" />
												</th>
                                                
                                            </tr>
											<tr>
                                                <th></th>
                                                <th>b. Akun
												
												</th>
                                                <th colspan="2">
												<input type="text" id="fullname" class="form-control" name="t7" value="<?php echo $rF['akun']; ?>"/>
												</th>
                                                
                                            </tr>
											<tr>
                                                <th>10</th>
                                                <th>Keterangan Lain-Lain</th>
                                                <th colspan="2">
												<textarea class="form-control" name="t8" rows="1"><?php echo $rF['ket_lain']; ?></textarea>
												<textarea class="form-control" name="ketlain2" rows="1"><?php echo $rF['ket_lain2']; ?></textarea>
												<textarea class="form-control" name="ketlain3" rows="1"><?php echo $rF['ket_lain3']; ?></textarea>
												
												</th>
                                            </tr>
                                        </tbody>
                                    </table>
									
                                            <div class="modal-footer">
                                               
                                                <button type="submit" class="btn btn-primary">Simpan</button>
                                            </div>
										</form>
                                        </div>
                                    </div>
                                </div>	
								
								
									
									
									
									
									<div class="modal fade bs-example-modal-lg-spd-menandatangani" tabindex="-1" role="dialog" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
										<form method="post" action="<?php echo $aksi."?module=update_ttd" ?>">
										<?php
										$query=mysql_query("SELECT * FROM tbl_spt WHERE id_spt='$id_spt' AND id_pegawai='$id_pegawai'");
										$r=mysql_fetch_array($query);
											$queryTtd=mysql_query("SELECT * FROM ttd_spd WHERE id_ttd=1");
											$rT=mysql_fetch_array($queryTtd);
										?>
                                            <div class="modal-header">
                                                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">×</span>
                                                </button>
                                                <h4 class="modal-title" id="myModalLabel">Yang Menandatangani</h4>
                                            </div>
                                           										
										<input type="hidden" id="fullname" class="form-control" name="id" value="<?php echo $r['id_spt']; ?>" />	
									 <div class="modal-body">
											<label for="fullname">Lembar Ke :</label>
                                        <input type="text" id="fullname" class="form-control" name="t4" value="<?php echo $rT['lembarke']; ?>" />
										<label for="fullname">Kode No :</label>
                                        <input type="text" id="fullname" class="form-control" name="t5" value="<?php echo $rT['kodeno']; ?>" />
										<label for="fullname">Nomor Surat:</label>
                                        <input type="text" id="fullname" class="form-control" name="t6" value="<?php echo $r['nomor_sppd']; ?>" />
										
                                                <label for="fullname">Dikeluarkan di :</label>
                                        <input type="text" id="fullname" class="form-control" name="t1" value="<?php echo $rT['dikeluarkandi']; ?>" />

                                        <label for="email">Tanggal Dikeluarkan :</label>
                                        <input type="text" class="form-control" data-inputmask="'mask': '99/99/9999'" name="t2" value="<?php echo date('d-m-Y'); ?>" >
                                           
										<label for="fullname">Pejabat Pembuat Komitmen :</label>
                                        <input type="text" id="fullname" class="form-control" name="t3"  value="<?php echo $rT['komitmen']; ?>" />
										
                                            </div>
                                            <div class="modal-footer">
                                               
                                                <button type="submit" class="btn btn-primary">Simpan</button>
                                            </div>
										</form>
                                        </div>
                                    </div>
                                </div>
									
									<!-- AKSI UPLOAD FOTO -->

									<p>
										<div class="modal fade bs-example-modal-lg-bukti-foto" tabindex="-1" role="dialog" aria-hidden="true">
											<div class="modal-dialog modal-lg">
												<div class="modal-content">
													<form method="post" action="<?php echo $aksi."?module=update_pberkas" ?>">
														<?php
															$queryForm=mysql_query("SELECT * FROM tbl_spt WHERE id_spt=$id_spt");
															$rZz=mysql_fetch_array($queryForm);
														?>
														<div class="modal-header">
                                                			<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">×</span></button>
                                                			<h4 class="modal-title" id="myModalLabel">Bukti Foto Kegiatan</h4>
                                            			</div>

                                            			<div class="modal-body">
                                            				<input type="hidden" id="last-name" name="id" class="form-control col-md-7 col-xs-12" value="<?php echo $rF['id_spt']; ?>">
                                            				
                                            				<label for="fullname">Foto Kegiatan 1:</label>
                                            				<input type="file" id="fullname" class="form-control" name="gmb1" value="<?php echo $rZz['gambar1']; ?>">
                                            				<br>
                                            				<label for="fullname">Foto Kegiatan 2:</label>
                                            				<input type="file" id="fullname" class="form-control" name="gmb2" value="<?php echo $rZz['gambar2']; ?>">
                                            			</div>
                                            			<br><br>&nbsp; &nbsp;<label for="fullname">*File gambar berupa JPG / PNG</label>
                                            			<div class="modal-footer">
                                               				<button type="submit" class="btn btn-primary">Upload</button>
                                            			</div>
													</form>
													
												</div>
											</div>
										</div>
									</p>

								
									<p>
									<div class="modal fade bs-example-modal-lg-bukti-berkas" tabindex="-1" role="dialog" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
										<form method="post" action="<?php echo $aksi."?module=update_pberkas" ?>">
										<?php
											$queryForm=mysql_query("SELECT * FROM tbl_spt WHERE id_spt=$id_spt");
											$rF=mysql_fetch_array($queryForm);
										?>
                                            <div class="modal-header">
                                                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">×</span>
                                                </button>
                                                <h4 class="modal-title" id="myModalLabel">Bukti Penyerahan Berkas</h4>
                                            </div>
                                           										
											
									 <div class="modal-body">
										
										<input type="hidden" id="last-name" name="id" class="form-control col-md-7 col-xs-12" value="<?php echo $rF['id_spt']; ?>">
                                        <table class="table">
			<tr class="judul"  valign="middle">
				<td class="cel1">NO.</td><td class="cel2">BERKAS</td><td class="cel3">ADA</td><td class="cel4">TIDAK ADA</td><td class="cel5">KETERANGAN</td>
			</tr>
			<tr class="baris">
				<td>1</td><td>RINCIAN PERJALANAN DINAS</td>
				<?php
				$buk1=$rF['buk_rpd'];
				if(empty($buk1)){
				?>
				<td><input type="radio" value="Y" name="buk1"></td>
				<td><input type="radio" value="N" name="buk1"></td>
				<?php
				}
				else{
					if($buk1=='Y'){
				?>
					<td><input type="radio" value="Y" name="buk1" checked></td>
					<td><input type="radio" value="N" name="buk1"></td>
				<?php
					}
					else{
					?>
					<td><input type="radio" value="Y" name="buk1"></td>
					<td><input type="radio" value="N" name="buk1" checked></td>
					<?php
					}
				}
				?>
				<td><input type="text" id="last-name" name="ket1" class="form-control col-md-7 col-xs-12" value="<?php echo $rF['ket1']; ?>"></td>
			</tr>
			<tr class="baris">
				<td>2</td><td>SPPD</td>
				<?php
				$buk2=$rF['buk_sppd'];
				if(empty($buk2)){
				?>
				<td><input type="radio" value="Y" name="buk2"></td>
				<td><input type="radio" value="N" name="buk2"></td>
				<?php
				}
				else{
					if($buk2=='Y'){
					?>
					<td><input type="radio" value="Y" name="buk2" checked></td>
					<td><input type="radio" value="N" name="buk2"></td>
					<?php
					}
					else{
					?>
					<td><input type="radio" value="Y" name="buk2"></td>
					<td><input type="radio" value="N" name="buk2" checked></td>
					<?php
					}
				}
				?>
				<td><input type="text" id="last-name" name="ket2" class="form-control col-md-7 col-xs-12" value="<?php echo $rF['ket2']; ?>"></td>
			</tr>
			<tr class="baris">
				<td>3</td><td>SPT</td>
				<?php
				$buk3=$rF['buk_spt'];
				if(empty($buk3)){
				?>
				<td><input type="radio" value="Y" name="buk3"></td>
				<td><input type="radio" value="N" name="buk3"></td>
				<?php
				}
				else{
					if($buk3=='Y'){
					?>
					<td><input type="radio" value="Y" name="buk3" checked></td>
					<td><input type="radio" value="N" name="buk3"></td>
					<?php
					}
					else{
					?>
					<td><input type="radio" value="Y" name="buk3"></td>
					<td><input type="radio" value="N" name="buk3" checked></td>
					<?php
					}
				}
				?>
				<td><input type="text" id="last-name" name="ket3" class="form-control col-md-7 col-xs-12" value="<?php echo $rF['ket3']; ?>"></td>
			</tr>
			<tr class="baris">
				<td>4</td><td>TIKET</td>
				<?php
				$buk4=$rF['buk_tiket'];
				if(empty($buk4)){
				?>
				<td><input type="radio" value="Y" name="buk4"></td>
				<td><input type="radio" value="N" name="buk4"></td>
				<?php
				}
				else{
					if($buk4=='Y'){
					?>
					<td><input type="radio" value="Y" name="buk4" checked></td>
					<td><input type="radio" value="N" name="buk4"></td>
					<?php
					}
					else{
					?>
					<td><input type="radio" value="Y" name="buk4"></td>
					<td><input type="radio" value="N" name="buk4" checked></td>
					<?php
					}
				}
				?>
				<td><input type="text" id="last-name" name="ket4" class="form-control col-md-7 col-xs-12" value="<?php echo $rF['ket4']; ?>"></td>
			</tr>
			<tr class="baris">
				<td>5</td><td>AIRPORT TAX</td>
				<?php
				$buk5=$rF['buk_tax'];
				if(empty($buk5)){
				?>
				<td><input type="radio" value="Y" name="buk5"></td>
				<td><input type="radio" value="N" name="buk5"></td>
				<?php
				}
				else{
					if($buk5=='Y'){
					?>
					<td><input type="radio" value="Y" name="buk5" checked></td>
					<td><input type="radio" value="N" name="buk5"></td>
					<?php
					}
					else{
					?>
					<td><input type="radio" value="Y" name="buk5"></td>
					<td><input type="radio" value="N" name="buk5" checked></td>
					<?php
					}
				}
				?>
				<td><input type="text" id="last-name" name="ket5" class="form-control col-md-7 col-xs-12" value="<?php echo $rF['ket5']; ?>"></td>
			</tr>
			<tr class="baris">
				<td>6</td><td>BOARDING PASS</td>
				<?php
				$buk6=$rF['buk_pass'];
				if(empty($buk6)){
				?>
				<td><input type="radio" value="Y" name="buk6"></td>
				<td><input type="radio" value="N" name="buk6"></td>
				<?php
				}
				else{
					if($buk6=='Y'){
					?>
					<td><input type="radio" value="Y" name="buk6" checked></td>
					<td><input type="radio" value="N" name="buk6"></td>
					<?php
					}
					else{
					?>
					<td><input type="radio" value="Y" name="buk6"></td>
					<td><input type="radio" value="N" name="buk6" checked></td>
					<?php
					}
				}
				?>
				<td><input type="text" id="last-name" name="ket6" class="form-control col-md-7 col-xs-12" value="<?php echo $rF['ket6']; ?>"></td>
			</tr>
			<tr class="baris">
				<td>7</td><td>PENGINAPAN</td>
				<?php
				$buk7=$rF['buk_pass'];
				if(empty($buk7)){
				?>
				<td><input type="radio" value="Y" name="buk7"></td>
				<td><input type="radio" value="N" name="buk7"></td>
				<?php
				}
				else{
					if($buk7=='Y'){
					?>
					<td><input type="radio" value="Y" name="buk7" checked></td>
					<td><input type="radio" value="N" name="buk7"></td>
					<?php
					}
					else{
					?>
					<td><input type="radio" value="Y" name="buk7"></td>
					<td><input type="radio" value="N" name="buk7" checked></td>
					<?php
					}
				}
				?>
				<td><input type="text" id="last-name" name="ket7" class="form-control col-md-7 col-xs-12" value="<?php echo $rF['ket7']; ?>"></td>
			</tr>
			<tr class="baris">
				<td>8</td><td>DAFTAR PENGELUARAN RIIL</td>
				<?php
				$buk8=$rF['buk_pengriil'];
				if(empty($buk8)){
				?>
				<td><input type="radio" value="Y" name="buk8"></td>
				<td><input type="radio" value="N" name="buk8"></td>
				<?php
				}
				else{
					if($buk8=='Y'){
					?>
					<td><input type="radio" value="Y" name="buk8" checked></td>
					<td><input type="radio" value="N" name="buk8"></td>
					<?php
					}
					else{
					?>
					<td><input type="radio" value="Y" name="buk8"></td>
					<td><input type="radio" value="N" name="buk8" checked></td>
					<?php
					}
				}
				?>
				<td><input type="text" id="last-name" name="ket8" class="form-control col-md-7 col-xs-12" value="<?php echo $rF['ket8']; ?>"></td>
			</tr>
			<tr class="baris">
				<td>9</td><td>SURAT PERNYATAAN</td>
				<?php
				$buk9=$rF['buk_pernyataan'];
				if(empty($buk9)){
				?>
				<td><input type="radio" value="Y" name="buk9"></td>
				<td><input type="radio" value="N" name="buk9"></td>
				<?php
				}
				else{
					if($buk9=='Y'){
					?>
					<td><input type="radio" value="Y" name="buk9" checked></td>
					<td><input type="radio" value="N" name="buk9"></td>
					<?php
					}
					else{
					?>
					<td><input type="radio" value="Y" name="buk9"></td>
					<td><input type="radio" value="N" name="buk9" checked></td>
					<?php
					}
				}
				?>
				<td><input type="text" id="last-name" name="ket9" class="form-control col-md-7 col-xs-12" value="<?php echo $rF['ket9']; ?>"></td>
			</tr>
			<tr class="baris">
				<td>10</td><td>KWITANSI / SURAT KETERANGAN SEWA<br>KENDARAAN (BERMATERAI)</td>
				<?php
				$buk10=$rF['buk_kwitansi'];
				if(empty($buk10)){
				?>
				<td><input type="radio" value="Y" name="buk10"></td>
				<td><input type="radio" value="N" name="buk10"></td>
				<?php
				}
				else{
					if($buk10=='Y'){
					?>
					<td><input type="radio" value="Y" name="buk10" checked></td>
					<td><input type="radio" value="N" name="buk10"></td>
					<?php
					}
					else{
					?>
					<td><input type="radio" value="Y" name="buk10"></td>
					<td><input type="radio" value="N" name="buk10" checked></td>
					<?php
					}
				}
				?>
				<td><input type="text" id="last-name" name="ket10" class="form-control col-md-7 col-xs-12" value="<?php echo $rF['ket10']; ?>"></td>
			</tr>
			<tr class="baris">
				<td>11</td><td>RINCIAN PERJALANAN DINAS</td>
				<?php
				$buk11=$rF['buk_lap'];
				if(empty($buk11)){
				?>
				<td><input type="radio" value="Y" name="buk11"></td>
				<td><input type="radio" value="N" name="buk11"></td>
				<?php
				}
				else{
					if($buk11=='Y'){
					?>
					<td><input type="radio" value="Y" name="buk11" checked></td>
					<td><input type="radio" value="N" name="buk11"></td>
					<?php
					}
					else{
					?>
					<td><input type="radio" value="Y" name="buk11"></td>
					<td><input type="radio" value="N" name="buk11" checked></td>
					<?php
					}
				}
				?>
				<td><input type="text" id="last-name" name="ket11" class="form-control col-md-7 col-xs-12" value="<?php echo $rF['ket11']; ?>"></td>
			</tr>
		</table>
                                            </div>
                                            <div class="modal-footer">
                                               
                                                <button type="submit" class="btn btn-primary">Simpan</button>
                                            </div>
										</form>
                                        </div>
                                    </div>
                                </div>
									
									<p>
								
								
									<div class="modal fade bs-example-modal-lg-verifikasi-biaya" tabindex="-1" role="dialog" aria-hidden="true">
                                    <div class="modal-dialog modal-lg">
                                        <div class="modal-content">
										<form method="post" action="<?php echo $aksi."?module=update_verifikasi" ?>">
										<?php
											$queryForm=mysql_query("SELECT * FROM tbl_spt, tbl_kegiatan WHERE tbl_kegiatan.id_kegiatan=tbl_kegiatan.id_kegiatan AND tbl_spt.id_spt=$id_spt");
											$rF=mysql_fetch_array($queryForm);
										?>
                                            <div class="modal-header">
                                                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">×</span>
                                                </button>
                                                <h4 class="modal-title" id="myModalLabel">Verifikasi Biaya Perjalanan Dinas</h4>
                                            </div>
                                           										
											
									 <div class="modal-body">
										
										<input type="hidden" id="last-name" name="id" class="form-control col-md-7 col-xs-12" value="<?php echo $rF['id_spt']; ?>">
										<input type="hidden" id="last-name" name="tim_ver" class="form-control col-md-7 col-xs-12" value="<?php echo $idLog; ?>">
                                        
										 <label for="email">Diserahkan Tanggal :</label>
                                        <input type="text" class="form-control" data-inputmask="'mask': '99/99/9999'" name="tgl" value="<?php echo $rF['tgl_diserahkan']; ?>">
                                          
										<table class="table">
			<tr class="judul" valign="middle">
				<td class="cel1">NO.</td><td class="cel2">URAIAN</td><td class="cel3">USULAN(Rp)</td><td class="cel4">DISETUJUI (Rp)</td><td class="cel5">KETERANGAN</td>
			</tr>
			<tr class="baris">
			
				<td>1</td><td>Uang Harian</td><td>
				<input type="text" id="fullname" class="form-control" name="u1" value="<?php echo $rF['usulan1']; ?>"/>
				</td><td><input type="text" id="fullname" class="form-control" name="d1" value="<?php echo $rF['setuju1']; ?>"/></td><td><input type="text" id="fullname" class="form-control" name="k1" value="<?php echo $rF['kete1']; ?>"/></td>
			</tr>
			<tr class="baris">
				<td>2</td><td>Transportasi</td><td></td><td></td><td></td>
			</tr>
			<tr class="baris">
				<td></td><td>a. Dari Kantor ke Bandara/Terminal/Stasiun/PP</td><td>
				
				
				<input type="text" class="form-control" name="u2" value="<?php echo $rF['usulan2']; ?>"/>
			

			</td><td>
			<?php
				$myqTak=mysql_query("SELECT * FROM tbl_spt, tbl_kegiatan, tbl_biayataksi WHERE tbl_spt.id_spt='$id_spt' AND tbl_spt.id_kegiatan=tbl_kegiatan.id_kegiatan AND tbl_kegiatan.pergi=tbl_biayataksi.provinsi");
				$rTak=mysql_fetch_array($myqTak);
				$myqPengikut=mysql_query("SELECT * FROM tbl_pengikut WHERE id_spt='$id_spt'");
				$hitPengikut=mysql_num_rows($myqPengikut);
				$biayataksi=$rTak['biaya'];
				$nn=1+$hitPengikut;
				$tottak=$biayataksi*$nn;
				?>
			
			
                <?php
                    if($rF['setuju2']==""){
                         ?>
                            <input type="text" id="usulantaksi" class="form-control" name="d2" value="<?php echo $tottak; ?>"/>
                        <?php
                    }
                    else{
                    ?>
                    <input type="text" id="usulantaksi" class="form-control" name="d2" value="<?php echo $rF['setuju2']; ?>"/>
                <?php
                           
                       }
                ?>
				
			
			
			</td><td><input type="text" id="fullname" class="form-control" name="k2"  value="<?php echo $rF['kete3']; ?>"/></td>
			</tr>
			<tr class="baris">
				<td></td><td>b. Tiket</td><td><input type="text" id="fullname" class="form-control" name="u3" value="<?php echo $rF['usulan3']; ?>"/></td><td><input type="text" id="fullname" class="form-control" name="d3"  value="<?php echo $rF['setuju3']; ?>"/></td><td><input type="text" id="fullname" class="form-control" name="k3" value="<?php echo $rF['kete3']; ?>"/></td>
			</tr>
			<tr class="baris">
				<td></td><td>c. Lain-lain</td><td><input type="text" id="fullname" class="form-control" name="u4" value="<?php echo $rF['usulan4']; ?>"/></td><td><input type="text" id="fullname" class="form-control" name="d4" value="<?php echo $rF['setuju4']; ?>"/></td><td><input type="text" id="fullname" class="form-control" name="k4" value="<?php echo $rF['kete4']; ?>"/></td>
			</tr>
			<tr class="baris">
			<?php
			$queryInap=mysql_query("SELECT * FROM tbl_spt, tbl_pegawai, tbl_kegiatan, tbl_biayapenginapan WHERE tbl_spt.id_spt='$id_spt' AND tbl_spt.id_kegiatan=tbl_kegiatan.id_kegiatan AND tbl_pegawai.id_pegawai=tbl_spt.id_pegawai AND tbl_kegiatan.pergi=tbl_biayapenginapan.provinsi");
			$rI=mysql_fetch_array($queryInap);
			?>
				<td>3</td><td>Penginapan</td><td>
				<input type="text" id="fullname" class="form-control" name="u5" value="<?php echo $rI['usulan5']; ?>"/>
				</td><td>
				<?php
				$id=$rI['id_biapeng'];			
				$queri=mysql_query("SELECT * FROM tbl_biayapenginapan WHERE id_biapeng='$id'");
				$rii=mysql_fetch_array($queri);
				if($rI['gol']=="I/a" OR $rI['gol']=="I/b" OR $rI['gol']=="I/c" OR $rI['gol']=="I/d"){			
				?>
                    <?php
                        if($rF['setuju5']==""){
                    ?>
					<input type="text" id="fullname" class="form-control" name="d5" value="<?php echo $rii['pnpeI']; ?>"/>
                    <?php
                    }
                    else{
                        ?>
       
					<input type="text" id="fullname" class="form-control" name="d5" value="<?php echo $rF['setuju4']; ?>"/>
                    <?php
                    }
				}
				elseif($rI['gol']=="II/a" OR $rI['gol']=="II/b" OR $rI['gol']=="II/c" OR $rI['gol']=="II/d"){			
				?>
					 <?php
                        if($rF['setuju5']==""){
                    ?>
					<input type="text" id="fullname" class="form-control" name="d5" value="<?php echo $rii['pnpeII']; ?>"/>
                    <?php
                        }
                    else{
                    ?>
                <input type="text" id="fullname" class="form-control" name="d5" value="<?php echo $rF['setuju5']; ?>"/>
				<?php
                    }
				}
				elseif($rI['gol']=="III/a" OR $rI['gol']=="III/b" OR $rI['gol']=="III/c" OR $rI['gol']=="III/d"){				
				?>
					 <?php
                        if($rF['setuju5']==""){
                    ?>
					<input type="text" id="fullname" class="form-control" name="d5" value="<?php echo $rii['peIVgolIII']; ?>"/>
                    <?php
                        }
                    else{
                     ?>   
                    <input type="text" id="fullname" class="form-control" name="d5" value="<?php echo $rF['setuju5']; ?>"/>
				<?php
                    }
				}
				elseif($rI['gol']=="IV/a" OR $rI['gol']=="IV/b" OR $rI['gol']=="IV/c" OR $rI['gol']=="IV/d"){					
				?>
			          <?php
                        if($rF['setuju5']==""){
                    ?>
					<input type="text" id="fullname" class="form-control" name="d5" value="<?php echo $rii['pnpeIIIgolIV']; ?>"/>
                <?php
                        }
                    else{
                        ?>
                <input type="text" id="fullname" class="form-control" name="d5" value="<?php echo $rF['setuju5']; ?>"/>
				<?php
                    }
				}
				else{
					?>
					<input type="text" id="fullname" class="form-control" disabled value="Gol Error"/>
					<?php
				}
			
				?>
				
				
				</td>
				<td><input type="text" id="fullname" class="form-control" name="k5" value="<?php echo $rF['kete5']; ?>"/></td>
			</tr>
			<tr class="baris">
				<td>4</td><td>Biaya Pengeluaran Riil</td><td><input type="text" id="fullname" class="form-control" name="u6" value="<?php echo $rF['usulan6']; ?>"/></td><td><input type="text" id="fullname" class="form-control" name="d6" value="<?php echo $rF['setuju6']; ?>"/></td><td><input type="text" id="fullname" class="form-control" name="k6"  value="<?php echo $rF['kete6']; ?>"/></td>
			</tr>
			<tr class="baris">
				<td>5</td><td>Uang Representatif</td><td>
				<input type="text" id="fullname" class="form-control" name="u7" value="<?php echo $rF['usulan7']; ?>"/>
				
				</td><td><input type="text" id="fullname" class="form-control" name="d7" value="<?php echo $rF['setuju7']; ?>"/></td><td><input type="text" id="fullname" class="form-control" name="k7"  value="<?php echo $rF['kete7']; ?>"/></td>
			</tr>
			<tr class="baris">
				<td>6</td><td><input type="text" name="la1" value="<?php echo $rF['la1']; ?>" placeholder="Lain-lain" class="form-control"></td><td><input type="text" id="fullname" class="form-control" name="la2" value="<?php echo $rF['la2']; ?>"/></td><td><input type="text" id="fullname" class="form-control" name="la3" value="<?php echo $rF['la3']; ?>"/></td><td><input type="text" id="fullname" class="form-control" name="la4"  value="<?php echo $rF['la4']; ?>"/></td>
			</tr>
			<tr class="baris">
				<td>7</td><td><input type="text" name="lb1" value="<?php echo $rF['lb1']; ?>" placeholder="Lain-lain" class="form-control"></td><td><input type="text" id="fullname" class="form-control" name="lb2" value="<?php echo $rF['lb2']; ?>"/></td><td><input type="text" id="fullname" class="form-control" name="lb3" value="<?php echo $rF['lb3']; ?>"/></td><td><input type="text" id="fullname" class="form-control" name="lb4"  value="<?php echo $rF['lb4']; ?>"/></td>
			</tr>
			<tr class="baris">
				<td>8</td><td><input type="text" name="lc1" value="<?php echo $rF['lc1']; ?>" placeholder="Lain-lain" class="form-control"></td><td><input type="text" id="fullname" class="form-control" name="lc2" value="<?php echo $rF['lc2']; ?>"/></td><td><input type="text" id="fullname" class="form-control" name="lc3" value="<?php echo $rF['lc3']; ?>"/></td><td><input type="text" id="fullname" class="form-control" name="lc4"  value="<?php echo $rF['lc4']; ?>"/></td>
			</tr>
		
			
	
			
		</table>
                                            </div>
                                            <div class="modal-footer">
                                               
                                                <button type="submit" class="btn btn-primary">Simpan</button>
                                            </div>
										</form>
                                        </div>
                                    </div>
                                </div>
									
									<br>
										
								
								
								
								
									
								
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
