<?php
include("../../config/koneksi.php");
$q=$_POST['q'];
$aksi="modul/mod_admin/aksi_admin.php";
?>
<table class="table table-bordered">
                                        <thead>
                                            <tr>
                                               
                                                <th>Nama Pegawai</th>
                                                <th>Username</th>
                                                <th>Password</th>
												<th></th>
                                            </tr>
                                        </thead>
                                        <tbody>
										<?php
											$query=mysql_query("SELECT * FROM tbl_admin WHERE nama LIKE '%".$q."%' ");
											$num=mysql_num_rows($query);
											$no=1;
											while($r=mysql_fetch_array($query)){
										?>
                                            <tr>
                                               
                                                <td><?php echo $r['nama']; ?></td>
                                                <td><?php echo $r['username']; ?></td>
                                                <td><?php echo $r['password']; ?></td>
												<th>
													<button type="button" class="btn btn-success" data-toggle="tooltip" data-placement="top" title="Update" onclick="window.location='media.php?module=admin_aplikasi&&act=update&&id_admin=<?php echo $r['id_admin']; ?>'"><i class="fa fa-retweet"></i> Update</button>
													<button type="button" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Delete" onclick="window.location='<?php echo $aksi."?module=delete&&id=".$r['id_admin']; ?>'"><i class="fa fa-trash"></i> Delete</button>
												</th>
                                            </tr>
										<?php
											}
										?>
                                        </tbody>
                                    </table>