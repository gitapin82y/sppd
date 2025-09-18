<?php
	include ("../../config/koneksi.php");
	$q=$_POST['q'];
	$aksi="modul/mod_biayapenginapan/aksi_biayapenginapan.php";
?>
<table class="table table-bordered">
    <thead>
                                            <tr>
                                                <th rowspan="2">No</th>
                                                <th rowspan="2">PROVINSI</th>
                                                <th rowspan="2">SATUAN</th>
												<th colspan="5">TARIF HOTEL</th>
												<th rowspan="2"></th>
                                            </tr>
											<tr>
												<th width="80px">PEJABAT NEGARA/PEJABAT ESELON I</th>
												<th width="80px">PEJABAT NEGARA/PEJABAT ESELON II</th>
												<th width="80px">PEJABAT ESELON III/GOLONGAN IV</th>
												<th width="80px">PEJABAT ESELON IV/GOLONGAN III</th>
												<th width="80px">GOLONGAN I/II</th>
											</tr>
                                        </thead>
                                        <tbody>
										<?php
											$query=mysql_query("SELECT * FROM tbl_biayapenginapan, tbl_provinsi WHERE tbl_biayapenginapan.id_biapeng=tbl_provinsi.id_provinsi AND tbl_provinsi.nama_provinsi LIKE '%".$q."%'");
											$num=mysql_num_rows($query);
											$no=1;
											while($r=mysql_fetch_array($query)){
										?>
                                            <tr>
                                               
                                                <td><?php echo $no; ?></td>
                                                <td><?php echo $r['nama_provinsi']; ?></td>
												<td><?php echo $r['satuan']; ?></td>
												<td><?php echo $r['pnpeI']; ?></td>
                                                <td><?php echo $r['pnpeII']; ?></td>
												<td><?php echo $r['pnpeIIIgolIV']; ?></td>
                                                <td><?php echo $r['peIVgolIII']; ?></td>
												<td><?php echo $r['golongan']; ?></td>
												
												<th>
													<button type="button" class="btn btn-success" data-toggle="tooltip" data-placement="top" title="Update" onclick="window.location='media.php?module=biayapenginapan&&act=update&&id_uang=<?php echo $r['id_biapeng']; ?>'"><i class="fa fa-retweet"></i> Update</button>
													<button type="button" class="btn btn-danger" data-toggle="tooltip" data-placement="top" title="Delete" onclick="window.location='<?php echo $aksi."?module=delete&&idpeng=".$r['id_biapeng']; ?>'"><i class="fa fa-trash"></i> Delete</button>
												</th>
                                            </tr>
										<?php
										$no++;
										}
										?>
                                        </tbody>
                                    </table>