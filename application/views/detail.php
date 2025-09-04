
        <!--**********************************
            Content body start
        ***********************************-->
        <div class="content-body">
            <div class="container-fluid">
                <div class="row page-titles mx-0">
                    <div class="col-sm-6 p-md-0">
                        <div class="welcome-text">
                            <h4>Data Lengkap Peserta Didik</h4>
                            <p class="mb-0">SMK Negeri 1 Garut</p>
                        </div>
                    </div>
                    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:void(0)">App</a></li>
                            <li class="breadcrumb-item active"><a href="javascript:void(0)">Profile</a></li>
                        </ol>
                    </div>
                </div>
                <!-- row -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="profile">
                            <div class="profile-head">
                                <div class="photo-content">
                                    <div class="cover-photo"></div>
                                    <div class="profile-photo">
                                        <?php                                        
                                            $filename = './public/images/pd/'.$pd['peserta_didik_id'].'.jpg';

                                            if (file_exists($filename)) {
                                                $foto = base_url().'public/images/pd/'.$pd['peserta_didik_id'].'.jpg';
                                            } else {
                                                $foto = base_url().'public/images/pd/no_image.jpg';
                                            }
                                        ?>
                                        <img src="<?=$foto?>" class="img-fluid rounded-circle" alt="">
                                    </div>
                                </div>
                                <div class="profile-info">
                                    <div class="row justify-content-center">
                                        <div class="col-xl-7">
                                        <a href="#" target="_blank" class="btn btn-xs btn-rounded btn-primary" data-toggle="modal" data-target="#uploadModal"><span
                                            class="btn-icon-left text-primary"><i class="fa fa-upload"></i>
                                        </span>Unggah Foto</a>
                                        <div class="modal fade" id="uploadModal">
                                            <div class="modal-dialog" role="document">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">Unggah Foto</h5>
                                                        <button type="button" class="close" data-dismiss="modal"><span>&times;</span>
                                                        </button>
                                                    </div>
                                                    <form action="<?=base_url()?>admin/upload/<?=$pd['peserta_didik_id']?>" method="post" enctype="multipart/form-data">
                                                    <div class="modal-body">
                                                            <div class="input-group mb-3">
                                                                <div class="input-group-prepend">
                                                                    <span class="input-group-text">Unggah</span>
                                                                </div>
                                                                <div class="custom-file">
                                                                    <input type="file" class="custom-file-input" name="fileToUpload">
                                                                    <label class="custom-file-label">Pilih Foto</label>
                                                                </div>
                                                            </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Batal</button>
                                                        <button type="submit" name="submit" class="btn btn-primary">Unggah</button>
                                                    </div>
                                                    </form>
                                                </div>
                                            </div>
                                        </div>
                                            <div class="row">
                                                <div class="col-xl-7 col-sm-7 border-right-1 prf-col">
                                                    <div class="profile-name">
                                                        <h4 class="text-primary"><?=$pd['nama']?></h4>
                                                        <p><?=$pd['no_induk']." / ".$pd['nisn']?></p>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-5">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Detail Peserta Didik</h4>
                                <a href="javascript: history.go(-1)" class="btn btn-rounded btn-warning"><span
                                        class="btn-icon-left text-warning"><i class="fa fa-arrow-left color-warning"></i>
                                    </span>Kembali</a>                                                  
                            </div>
                            <div class="card-body">
                                <table>
                                    <tr>
                                        <td width="5%">1.</td>
                                        <td width="40%">Nama Lengkap </td>
                                        <td width="2%">:</td>
                                        <td width="53%" valign="top"><?=$pd['nama']?></td>
                                    </tr>
                                    <tr>
                                        <td valign="top">2.</td>
                                        <td valign="top">Jenis Kelamin </td>
                                        <td valign="top">:</td>
                                        <td valign="top"><?php
                                        if($pd['jenis_kelamin']=="P"){
                                            echo "Perempuan";
                                        } else {
                                            echo "Laki-laki";
                                        }
                                        ?></td>
                                    </tr>
                                    <tr>
                                        <td valign="top">3.</td>
                                        <td valign="top">Tempat, Tanggal Lahir </td>
                                        <td valign="top">:</td>
                                        <td valign="top"><?=$pd['tempat_lahir'].", ".date_indo($pd['tanggal_lahir'])?></td>
                                    </tr>
                                    <tr>
                                        <td valign="top">4.</td>
                                        <td valign="top">Warga Negara</td>
                                        <td valign="top">:</td>
                                        <td valign="top">Indonesia</td>
                                    </tr>
                                    <tr>
                                        <td valign="top">5.</td>
                                        <td valign="top">Agama </td>
                                        <td valign="top">:</td>
                                        <td valign="top"><?php
                                        $agama = $this->Pd_model->getAgama($pd['agama_id']);
                                            echo $agama['nama'];
                                        ?></td>
                                    </tr>
                                    <tr>
                                        <td valign="top">6.</td>
                                        <td valign="top">Alamat/tempat tinggal siswa </td>
                                        <td valign="top">:</td>
                                        <td valign="top"><?=$pd['alamat'].", RT.".$pd['rt']."/".$pd['rw'].", ".$pd['desa_kelurahan'].", ".$pd['kecamatan']?></td>
                                    </tr>
                                    <tr>
                                        <td valign="top">7.</td>
                                        <td valign="top">Nama Orang Tua </td>
                                        <td valign="top"></td>
                                        <td valign="top"></td>
                                    </tr>
                                    <tr>
                                        <td valign="top"></td>
                                        <td valign="top">a. Ayah</td>
                                        <td valign="top">:</td>
                                        <td valign="top"><?=$pd['nama_ayah']?></td>
                                    </tr>
                                    <tr>
                                        <td valign="top"></td>
                                        <td valign="top">b. Ibu</td>
                                        <td valign="top">:</td>
                                        <td valign="top"><?=$pd['nama_ibu']?></td>
                                    </tr>
                                    <tr>
                                        <td valign="top">8.</td>
                                        <td valign="top">Pekerjaan </td>
                                        <td valign="top"></td>
                                        <td valign="top"></td>
                                    </tr>
                                    <tr>
                                        <td valign="top"></td>
                                        <td valign="top">a. Ayah</td>
                                        <td valign="top">:</td>
                                        <td valign="top">
                                        <?php
                                        $pekerjaan = $this->Pd_model->getPekerjaan($pd['kerja_ayah']);
                                            echo $pekerjaan['nama'];
                                        ?>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td valign="top"></td>
                                        <td valign="top">b. Ibu</td>
                                        <td valign="top">:</td>
                                        <td valign="top">
                                        <?php
                                        $pekerjaan = $this->Pd_model->getPekerjaan($pd['kerja_ibu']);
                                            echo $pekerjaan['nama'];
                                        ?>    
                                        </td>
                                    </tr>
                                    <tr>
                                        <td valign="top">9.</td>
                                        <td valign="top">Alamat Rumah </td>
                                        <td valign="top">:</td>
                                        <td valign="top"><?=$pd['alamat'].", RT.".$pd['rt']."/".$pd['rw'].", ".$pd['desa_kelurahan'].", ".$pd['kecamatan']?></td>
                                    </tr>
                                    <tr>
                                        <td valign="top">10.</td>
                                        <td valign="top">Nama Wali Siswa </td>
                                        <td valign="top">:</td>
                                        <td valign="top"><?=$pd['nama_wali']?></td>
                                    </tr>
                                    <tr>
                                        <td valign="top">11.</td>
                                        <td valign="top">Pekerjaan Wali </td>
                                        <td valign="top">:</td>
                                        <td valign="top">                                        
                                        <?php
                                        $pekerjaan = $this->Pd_model->getPekerjaan($pd['kerja_wali']);
                                            echo $pekerjaan['nama'];
                                        ?>        
                                        </td>
                                    </tr>
                                    <tr>
                                        <td valign="top">12.</td>
                                        <td valign="top">Alamat Rumah Wali </td>
                                        <td valign="top">:</td>
                                        <td valign="top"><?=$pd['alamat_wali']?></td>
                                    </tr>
                                    <tr>
                                        <td valign="top">13.</td>
                                        <td valign="top">Diterima Menjadi Siswa </td>
                                        <td valign="top"></td>
                                        <td valign="top"></td>
                                    </tr>
                                    <tr>
                                        <td valign="top"></td>
                                        <td valign="top">a. Di kelas</td>
                                        <td valign="top">:</td>
                                        <td valign="top"><?=$pd['diterima_kelas']?></td>
                                    </tr>
                                    <tr>
                                        <td valign="top"></td>
                                        <td valign="top">b. Mulai tanggal</td>
                                        <td valign="top">:</td>
                                        <td valign="top"><?=date_indo($pd['diterima'])?></td>
                                    </tr>
                                    <tr>
                                        <td valign="top"></td>
                                        <td valign="top">c. Asal Sekolah</td>
                                        <td valign="top">:</td>
                                        <td valign="top"><?=$pd['sekolah_asal']?></td>
                                    </tr>
                                    <tr>
                                        <td valign="top">14.</td>
                                        <td valign="top">No. Ijazah </td>
                                        <td valign="top">:</td>
                                        <td valign="top">-</td>
                                    </tr>
                                    <tr>
                                        <td valign="top">15.</td>
                                        <td valign="top">Tanggal Ijazah </td>
                                        <td valign="top">:</td>
                                        <td valign="top">-</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-7">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Daftar Nilai Peserta Didik</h4>
                                <a href="<?=base_url()?>admin/cetakpd/<?=$pd['peserta_didik_id']?>" target="_blank" class="btn btn-rounded btn-primary"><span
                                    class="btn-icon-left text-primary"><i class="fa fa-print"></i>
                                </span>Cetak</a>
                            </div>
                            <div class="card-body">
                                <ul class="nav nav-pills mb-4">
                                    <?php
                                        $data_rombel = $this->Pd_model->getAllRombel($pd['peserta_didik_id']);
                                        $no = 1;
                                        foreach ($data_rombel as $key => $drom):                                        
                                    ?>
                                        <li class="nav-item">
                                        <a href="#tab-<?=$drom['semester_id']?>" class="nav-link<?php if($no === 1){echo " active";}?>" data-toggle="tab" aria-expanded="<?php if ($key === array_key_last($data_rombel)) {
                                        echo 'true'; } else { echo 'false'; } ?>"><?=$drom['semester_id']?></a>
                                        </li>
                                    <?php
                                        $no++;
                                        endforeach;
                                    ?>
                                </ul>
                                <div class="tab-content">
                                    <?php
                                    $no = 1;
                                    foreach ($data_rombel as $drom):
                                    ?>
                                    <div id="tab-<?=$drom['semester_id']?>" class="tab-pane<?php if($no === 1){echo " active";}?>">
                                        <div class="row">
                                            <div class="col-md-12"> 
                                                <div class="card-body">
                                                    Kelas : <?=$drom['nama']?><br>
                                                    Tahun Pelajaran : <?=sem_tapel($drom['semester_id'])?><br>
                                                    <?php 
                                                        $datakuri = $this->Pd_model->getKurikulum($drom['kurikulum_id']);
                                                        if (strpos($datakuri['nama_kurikulum'], 'REV') !== false) {
                                                            $kurikulum = 2017;
                                                        } elseif (strpos($datakuri['nama_kurikulum'], 'KTSP') !== false) {
                                                            $kurikulum = 2006;
                                                        } elseif (strpos($datakuri['nama_kurikulum'], 'Pusat') !== false) {
                                                            $kurikulum = 2021;
                                                        } elseif (strpos($datakuri['nama_kurikulum'], 'Merdeka') !== false) {
                                                        $kurikulum = 2022;
                                                    } else {
                                                            $kurikulum = 2013;
                                                        }

                                                    ?>
                                                </div>
                                                <div class="card-header">
                                                    <h4 class="card-title">Daftar Nilai Peserta Didik</h4>
                                                </div>
                                                <div class="card-body">
                                                    <div class="table-responsive">
                                                        <table class="table table-hover table-responsive-sm">
                                                            <thead>
                                                                <tr>
                                                                    <th>#</th>
                                                                    <th>Mata Pelajaran</th>
                                                                    <?php
                                                                    if ($kurikulum == "2017"){
                                                                    ?>
                                                                    <th>NP</th>
                                                                    <th>NK</th>
                                                                    <?php
                                                                    } else if ($kurikulum == "2021" or $kurikulum == "2022" ){
                                                                        ?>
                                                                        <th>NA</th>
                                                                        <?php } ?>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <?php
                                                                $data_kelompok = $this->Pd_model->getKelompok($kurikulum);
                                                                foreach ($data_kelompok as $dkel):
                                                                    ?>
                                                                <tr>
                                                                    <th colspan="4"><?=$dkel['nama_kelompok']?></th>
                                                                </tr>
                                                                <?php
                                                                $data_mapel = $this->Pd_model->getDaftarMapel($drom['rombongan_belajar_id'],$dkel['kelompok_id']);
                                                                $nomap = 1;
                                                                    foreach ($data_mapel as $dmap):                                                                                                                                    
                                                                    ?>
                                                                    <tr>
                                                                        <td><?=$nomap?></td>
                                                                        <td><?=$dmap['nama_mata_pelajaran']?></td>                                                                    
                                                                        <td>
                                                                        <?php   
                                                                        if($kurikulum == "2017") {                                                                 
                                                                        $np = $this->Pd_model->getNilaiAP($dmap['pembelajaran_id'],$drom['anggota_rombel_id']);
                                                                        if($np['nilai']<>NULL){echo $np['nilai'];}
                                                                        ?></td>
                                                                        <td>
                                                                            <?php
                                                                        $nk = $this->Pd_model->getNilaiAK($dmap['pembelajaran_id'],$drom['anggota_rombel_id']);
                                                                        if($nk['nilai']<>NULL){echo $nk['nilai'];}
                                                                    } elseif($kurikulum == " 2022") {
                                                                        $na = $this->Pd_model->getNilaiNA($dmap['pembelajaran_id'],$drom['anggota_rombel_id']);
                                                                        if($na['nilai']<>NULL){echo $na['nilai'];}
                                                                    } else {
                                                                            $npk = $this->Pd_model->getNilaiPK($dmap['pembelajaran_id'],$drom['anggota_rombel_id']);
                                                                            if($npk['nilai']<>NULL){echo $npk['nilai'];}
                                                                        }
                                                                        ?>
                                                                        </td>
                                                                    </tr>
                                                                    
                                                                    <?php
                                                                        $nomap++;
                                                                    endforeach;
                                                                endforeach;
                                                                ?>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <?php
                                    $no++;
                                    endforeach;
                                    ?>
                                </div>                                
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!--**********************************
            Content body end
        ***********************************-->

