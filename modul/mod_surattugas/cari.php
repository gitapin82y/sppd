<?php
	include ("../../config/koneksi.php");
	$q=$_POST['q'];
	$aksi="modul/mod_biayataksi/aksi_biayataksi.php";
?>
<table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>PROVINSI</th>
                                                <th>SATUAN</th>
												<th>BIAYA</th>
												<th></th>
                                            </tr>
											
                                        </thead>
                                        <tbody>
										<?php
											$query=mysql_query("SELECT * FROM tbl_biayataksi WHERE provinsi LIKE '%".$q."%'");
											$num=mysql_num_rows($query);
											$no=1;
											while($r=mysql_fetch_array($query)){
										?>
                                            <tr>
                                               
                                                <td><?php echo $no; ?></td>
                                                <td><?php echo $r['provinsi']; ?></td>
												<td><?php echo $r['satuan']; ?></td>
												<td><?php echo $r['biaya']; ?></td>
                                                                                         
												
												<th>
													<button type="button" class="btn btn-success" data-toggle="tooltip" data-placement="top" title="Update" onclick="window.location='media.php?module=biayataksi&&act=update&&id_tak=<?php echo $r['id_biayataksi']; ?>'"><i class="fa fa-retweet"></i> Update</button>
													<button type="button" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Delete" onclick="window.location='<?php echo $aksi."?module=delete&&id_tak=".$r['id_biayataksi']; ?>'"><i class="fa fa-trash"></i> Delete</button>
												</th>
                                            </tr>
										<?php
										$no++;
										}
										?>
                                        </tbody>
                                    </table>