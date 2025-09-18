<?php
	include ("../../config/koneksi.php");
	$q=$_POST['q'];
	$aksi="modul/mod_uangharian/aksi_uangharian.php";
?>
<table class="table table-bordered">
                                        <thead>
                                            <tr>
                                               
                                                <th>No</th>
                                                <th>PROVINSI</th>
                                                <th>SATUAN</th>
												<th>LUAR KOTA</th>
												<th width="200px">DALAM KOTA LEBIH DARI 8 (DELAPAN) JAM</th>
												<th>DIKLAT</th>
												<th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
										<?php
											$query=mysql_query("SELECT * FROM tbl_uangharian,tbl_provinsi WHERE tbl_uangharian.provinsi=tbl_provinsi.id_provinsi AND tbl_provinsi.nama_provinsi LIKE '%".$q."%'");
											$num=mysql_num_rows($query);
											$no=1;
											while($r=mysql_fetch_array($query)){
										?>
                                            <tr>
                                               
                                                <td><?php echo $no; ?></td>
                                                <td><?php echo $r['nama_provinsi']; ?></td>
                                                <td><?php echo $r['satuan']; ?></td>
												<td><?php echo $r['luarkota']; ?></td>
                                                <td><?php echo $r['dalamkota']; ?></td>
												<td><?php echo $r['diklat']; ?></td>
												
												<th>
													<button type="button" class="btn btn-success" data-toggle="tooltip" data-placement="top" title="Update" onclick="window.location='media.php?module=uangharian&&act=update&&id_uang=<?php echo $r['id_uangharian']; ?>'"><i class="fa fa-retweet"></i> Update</button>
													<button type="button" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Delete" onclick="window.location='<?php echo $aksi."?module=delete&&iduang=".$r['id_uangharian']; ?>'"><i class="fa fa-trash"></i> Delete</button>
												</th>
                                            </tr>
										<?php
										$no++;
										}
										?>
                                        </tbody>
                                    </table>