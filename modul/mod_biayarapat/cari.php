<?php
	include ("../../config/koneksi.php");
	$q=$_POST['q'];
	$aksi="modul/mod_biayarapat/aksi_biayarapat.php";
?>
<table class="table table-bordered">
                                        <thead>
                                            <tr>
                                               
                                                <th>No</th>
                                                <th>PROVINSI</th>
                                                <th>SATUAN</th>
												<th>FULLBOARD DI LUAR KOTA</th>
												<th>FULLBOARD DI DALAM KOTA</th>
												<th>FULLDAY/HALFDAY DI DALAM KOTA</th>
												<th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
										<?php
											$query=mysql_query("SELECT * FROM tbl_biayarapat,tbl_provinsi WHERE tbl_provinsi.id_provinsi=tbl_biayarapat.provinsi AND tbl_provinsi.nama_provinsi LIKE '%".$q."%'");
											$num=mysql_num_rows($query);
											$no=1;
											while($r=mysql_fetch_array($query)){
										?>
                                            <tr>
                                               
                                                <td><?php echo $no; ?></td>
                                                <td><?php echo $r['nama_provinsi']; ?></td>
                                                <td><?php echo $r['satuan']; ?></td>
												<td><?php echo $r['fullboardluar']; ?></td>
                                                <td><?php echo $r['fullboarddalam']; ?></td>
												<td><?php echo $r['fulldaydalam']; ?></td>
												
												<th>
													<button type="button" class="btn btn-success" data-toggle="tooltip" data-placement="top" title="Update" onclick="window.location='media.php?module=biayarapat&&act=update&&id_biayrap=<?php echo $r['id_biarap']; ?>'"><i class="fa fa-retweet"></i> Update</button>
													<button type="button" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Delete" onclick="window.location='<?php echo $aksi."?module=delete&&iduang=".$r['id_biarap']; ?>'"><i class="fa fa-trash"></i> Delete</button>
												</th>
                                            </tr>
										<?php
										$no++;
										}
										?>
                                        </tbody>
                                    </table>