<div class="right_col" role="main">
                <!-- top tiles -->
                <div class="row tile_count">
                    <div class="animated flipInY col-md-2 col-sm-4 col-xs-4 tile_stats_count">
                        <div class="left"></div>
                        <div class="right">
                            <span class="count_top"><i class="fa fa-clock-o"></i> Tahun</span>
                            <div class="count"><?php echo date('Y') ?></div>
                            
                        </div>
                    </div>
                    <div class="animated flipInY col-md-2 col-sm-4 col-xs-4 tile_stats_count">
                        <div class="left"></div>
                        <div class="right">
                            <span class="count_top"><i class="fa fa-clock-o"></i> Perjalanan Aktif</span>
                            <div class="count">
							<?php
							$tglsekarang=date('d/m/y');
							$aktif=mysql_query("SELECT * FROM tbl_spt WHERE status='Y'");
							echo $num=mysql_num_rows($aktif);
							?>
							</div>
                           
                        </div>
                    </div>
                    <div class="animated flipInY col-md-2 col-sm-4 col-xs-4 tile_stats_count">
                        <div class="left"></div>
                        <div class="right">
                            <span class="count_top"><i class="fa fa-user"></i> Perjalanan Rampung</span>
                            <div class="count green">
							<?php
							$tglsekarang=date('d/m/y');
							$tglselesais=date('10/10/3010');
							$aktif1=mysql_query("SELECT * FROM tbl_spt WHERE status='N'");
							echo $num=mysql_num_rows($aktif1);
							?>
							</div>
                            
                        </div>
                    </div>
                    <div class="animated flipInY col-md-2 col-sm-4 col-xs-4 tile_stats_count">
                        <div class="left"></div>
                        <div class="right">
                            <span class="count_top"><i class="fa fa-user"></i> Jumlah Pegawai							
							</span>
                            <div class="count"><?php
							$qu=mysql_query("SELECT * FROM tbl_pegawai");
							echo $n=mysql_num_rows($qu);
							?></div>
                           
                        </div>
                    </div>
                    <div class="animated flipInY col-md-4 col-sm-4 col-xs-4 tile_stats_count">
                        <div class="left"></div>
                        <div class="right">
                            <span class="count_top"><i class="fa fa-user"></i> Total Biaya PD</span>
                            <div class="count">
							<?php
					$tot=mysql_query("SELECT sum(total_pengeluaran) AS total FROM tbl_spt WHERE status='N'");
					$rt=mysql_fetch_array($tot);
					echo format_rupiah($rt['total']);
					?>
							</div>
                           
                        </div>
                    </div>
                   

                </div>
                <!-- /top tiles -->


                


                <div class="clearfix"></div>

                    <div class="row">
                        <div class="col-md-12">
                            <div class="x_panel">
                                <div class="x_title">
                                    <h2><i class="fa fa-dashboard"></i> Aplikasi SPD <small>Sistem Informasi Surat Perjalanan Dinas</small></h2>
                                    <ul class="nav navbar-right panel_toolbox">
                                        <li><a class="collapse-link"><i class="fa fa-chevron-up"></i></a>
                                        </li>
                                       
                                        <li><a class="close-link"><i class="fa fa-close"></i></a>
                                        </li>
                                    </ul>
                                    <div class="clearfix"></div>
                                </div>
                                <div class="x_content">

                                    <div class="col-md-6 col-lg-6 col-sm-7">
                                        <!-- blockquote -->
                                        <blockquote>
										
                                            <p>Selamat datang di Aplikasi Perjalanan Dinas</p>
                                            
											<p><img src="images/logo_perhunungan.png" alt="Avatar" style="width:30%;float:left;margin-right:10px;">SPD adalah surat yang memuat keterangan tentang penugasan seseorang pejabat/pegawai suatu kantor, untuk bertugas ke suatu wilayah dengan biaya kantor untuk jangka waktu yang ditentukan. Dalam dinas pemerintahan sering disebut Surat Perintah Perjalanan Dinas (SPPD) yang ditujukan kepada seorang pegawai untuk melakukan tugas tertentu. Yang dimaksud dengan perjalanan dinas adalah perjalanan ke luar dari tempat kedudukan yang jaraknya minimal 5km dari batas kota, dilakukan atas perintah dan wewenang untuk keperluan Negara.</p>
                                            <footer><?php echo date('Y');?> <cite title="Source Title">PEMERINTAH KABUPATEN BOJONEGORO</cite>
                                            </footer>
                                        </blockquote>

                                        <blockquote class="blockquote-reverse">
                                            <p>SPD berguna sebagai pelengkap keterangan bagi si pemilik agar dalam melaksankan tugas dinas dapat berjalan dengan efisien sesuai dengan jadwal waktu yang sudah tersedia.</p>
                                            <footer><?php echo date('Y');?> <cite title="Source Title">PEMERINTAH KABUPATEN BOJONEGORO</cite>
                                            </footer>
                                        </blockquote>
                                    </div>
                                    <div class="col-md-6 col-lg-6 col-sm-5">
                                        <div class="x_content">
                                <ul class="list-unstyled timeline">
                                    <li>
                                        <div class="block">
                                            <div class="tags">
                                                <a href="" class="tag">
                                                    <span>Perjalanan</span>
                                                </a>
                                            </div>
                                            <div class="block_content">
                                                <h2 class="title">
                                        <a>Input Dinas Yang Berpergian</a>
                                    </h2>
                                                <div class="byline">
                                                    <span>&nbsp;</span></a>
                                                </div>
                                                
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="block">
                                            <div class="tags">
                                                <a href="" class="tag">
                                                    <span>Penugasan</span>
                                                </a>
                                            </div>
                                            <div class="block_content">
                                                <h2 class="title">
                                        <a>Cetak Surat Penugasan</a>
                                    </h2>
                                                <div class="byline">
                                                    <span>&nbsp;</span></a>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="block">
                                            <div class="tags">
                                                <a href="" class="tag">
                                                    <span>Kegiatan</span>
                                                </a>
                                            </div>
                                            <div class="block_content">
                                                <h2 class="title">
                                        <a>Input Kegiatan / Entri Kegiatan SPD</a>
                                    </h2>
                                                <div class="byline">
                                                    <span>&nbsp;</span></a>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="block">
                                            <div class="tags">
                                                <a href="" class="tag">
                                                    <span>Rekap</span>
                                                </a>
                                            </div>
                                            <div class="block_content">
                                                <h2 class="title">
                                        <a>Rekap Kegiatan</a>
                                    </h2>
                                                <div class="byline">
                                                    <span>&nbsp;</span></a>
                                                </div>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                                    </div>
                                    <div class="clearfix"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                    </div>