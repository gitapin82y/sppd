<?php
	include ("../../config/koneksi.php");
	$q=$_POST['q'];
	$aksi="modul/mod_biayakendaraan/aksi_biayakendaraan.php";
?>
<table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>No</th>
                                                <th>PROVINSI</th>
                                                <th>SATUAN</th>
												<th>RODA 4</th>
												<th>RODA 6 / BUS SEDANG</th>
												<th>RODA 6 / BUS BESAR</th>
												<th></th>
                                            </tr>
											
                                        </thead>
                                        <tbody>
										<?php
											$query=mysql_query("SELECT * FROM tbl_provinsi, tbl_biayakendaraan WHERE tbl_provinsi.id_provinsi=tbl_biayakendaraan.provinsi AND tbl_provinsi.nama_provinsi LIKE '%".$q."%'");
											$num=mysql_num_rows($query);
											$no=1;
											while($r=mysql_fetch_array($query)){
										?>
                                            <tr>
                                               
                                                <td><?php echo $no; ?></td>
                                                <td><?php echo $r['nama_provinsi']; ?></td>
												<td><?php echo $r['satuan']; ?></td>
												<td><?php echo $r['rodaempat']; ?></td>
                                                <td><?php echo $r['bussedang']; ?></td>
												<td><?php echo $r['busbesar']; ?></td>
                                               
												
												<th>
													<button type="button" class="btn btn-success" data-toggle="tooltip" data-placement="top" title="Update" onclick="window.location='media.php?module=biayakendaraan&&act=update&&id_kend=<?php echo $r['id_biayakendaraan']; ?>'"><i class="fa fa-retweet"></i> Update</button>
													<button type="button" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Delete" onclick="window.location='<?php echo $aksi."?module=delete&&id_kend=".$r['id_biayakendaraan']; ?>'"><i class="fa fa-trash"></i> Delete</button>
												</th>
                                            </tr>
										<?php
										$no++;
										}
										?>
                                        </tbody>
                                    </table>