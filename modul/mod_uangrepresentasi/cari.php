<?php
	include ("../../config/koneksi.php");
	$q=$_POST['q'];
	$aksi="modul/mod_uangrepresentasi/aksi_uangrepresentasi.php";
?>
<table class="table table-bordered">
                                        <thead>
                                            <tr>
                                               
                                                <th>No</th>
                                                <th>URAIAN</th>
                                                <th>SATUAN</th>
												<th>LUAR KOTA</th>
												<th width="200px">DALAM KOTA LEBIH DARI 8 (DELAPAN) JAM</th>
												<th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
										<?php
											$query=mysql_query("SELECT * FROM tbl_representasi WHERE uraian LIKE '%".$q."%'");
											$num=mysql_num_rows($query);
											$no=1;
											while($r=mysql_fetch_array($query)){
										?>
                                            <tr> 
                                                <td><?php echo $no; ?></td>
                                                <td><?php echo $r['uraian']; ?></td>
                                                <td><?php echo $r['satuan']; ?></td>
												<td><?php echo $r['luarkota']; ?></td>
                                                <td><?php echo $r['dalamkota']; ?></td>												
												<th>
													<button type="button" class="btn btn-success" data-toggle="tooltip" data-placement="top" title="Update" onclick="window.location='media.php?module=uangrepresentasi&&act=update&&id_rep=<?php echo $r['id_representasi']; ?>'"><i class="fa fa-retweet"></i> Update</button>
													<button type="button" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Delete" onclick="window.location='<?php echo $aksi."?module=delete&&id_rep=".$r['id_representasi']; ?>'"><i class="fa fa-trash"></i> Delete</button>
												</th>
                                            </tr>
										<?php
										$no++;
										}
										?>
                                        </tbody>
                                    </table>