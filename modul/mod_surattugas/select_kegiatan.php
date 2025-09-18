<?php
	include ("../../config/koneksi.php");
	$no_surat=$_POST['q'];
	$query=mysql_query("SELECT * FROM tbl_kegiatan, tbl_provinsi WHERE tbl_provinsi.id_provinsi=tbl_kegiatan.pergi AND tbl_kegiatan.no_kegiatan='$no_surat' ORDER BY tbl_kegiatan.id_kegiatan DESC");
	$k=mysql_fetch_array($query);
?>
<input type="hidden" name="t1" class="form-control" value="<?php echo $k['id_kegiatan']; ?>">
<div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Pergi Ke 
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input type="text" class="form-control" readonly="readonly" placeholder="<?php echo $k['nama_provinsi']; ?>">
                                            </div>
                                        </div>
										
                                        <div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="first-name">Keperluan 
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <textarea class="form-control" rows="3" disabled><?php echo $k['keperluan']; ?></textarea>
                                            </div>
                                        </div>
                                        
										<div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="last-name">Berkendaraan
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input type="text" class="form-control" readonly="readonly" placeholder="<?php echo $k['berkendaraan']; ?>">
                                            </div>
                                        </div>
										<div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="last-name">Berangkat Tanggal
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input type="text" class="form-control" readonly="readonly" placeholder="<?php echo $k['tglberangkat']; ?>">
                                                <span class="fa fa-calendar form-control-feedback right" aria-hidden="true"></span>
                                            </div>
                                        </div>
										<div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="last-name">Mulai
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input type="text" class="form-control" readonly="readonly" placeholder="<?php echo $k['tglmulai']; ?>">
                                                <span class="fa fa-calendar form-control-feedback right" aria-hidden="true"></span>
                                            </div>
                                        </div>
										<div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="last-name">Selesai
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <input type="text" class="form-control" readonly="readonly" placeholder="<?php echo $k['tglselesai']; ?>">
                                                <span class="fa fa-calendar form-control-feedback right" aria-hidden="true"></span>
                                            </div>
                                        </div>
										<div class="form-group">
                                            <label class="control-label col-md-3 col-sm-3 col-xs-12" for="last-name">Keterangan
                                            </label>
                                            <div class="col-md-6 col-sm-6 col-xs-12">
                                                <textarea class="form-control" rows="3" disabled><?php echo $k['keter']; ?>
												<?php echo $k['keter2']; ?>
												<?php echo $k['keter3']; ?></textarea>
                                            </div>
                                        </div>       