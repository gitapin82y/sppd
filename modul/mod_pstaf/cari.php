<?php
include("../../config/koneksi.php");
$q=$_POST['q'];
$aksi="modul/mod_pstaf/aksi_pstaf.php";
?>
<table class="table table-bordered">
                                        <thead>
                                            <tr>
                                               
                                                <th>Nama</th>
                                                <th>NIP</th>
                                                <th>Jabatan</th>
												<th>Pangkat</th>
												<th>Gol</th>
												
												<th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
										<?php
											$query=mysql_query("SELECT * FROM tbl_pegawai WHERE nama LIKE '%".$q."%'");
											$num=mysql_num_rows($query);
											$no=1;
											while($r=mysql_fetch_array($query)){
										?>
                                            <tr>
                                               
                                                <td><?php echo $r['nama']; ?></td>
                                                <td><?php echo $r['nip']; ?></td>
                                                <td><?php echo $r['jabatan']; ?></td>
												<td><?php echo $r['pangkat']; ?></td>
												<td><?php echo $r['gol']; ?></td>
												<th>
													<button type="button" class="btn btn-success" data-toggle="tooltip" data-placement="top" title="Update" onclick="window.location='media.php?module=pstaf&&act=update&&id_pegawai=<?php echo $r['id_pegawai']; ?>'"><i class="fa fa-retweet"></i> Update</button>
													<button type="button" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Delete" onclick="window.location='<?php echo $aksi."?module=delete&&id=".$r['id_pegawai']; ?>'"><i class="fa fa-trash"></i> Delete</button>
												</th>
                                            </tr>
										<?php
										
										}
										?>
                                        </tbody>
                                    </table>