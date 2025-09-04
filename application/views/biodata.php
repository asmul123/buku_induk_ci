
        <!--**********************************
            Content body start
        ***********************************-->
        <div class="content-body">
            <div class="container-fluid">
                <div class="row page-titles mx-0">
                    <div class="col-sm-6 p-md-0">
                        <div class="welcome-text">
                            <h4>Daftar Peserta Didik</h4>
                            <span class="ml-1">Pilih Tahun Angkatan</span>
                        </div>
                    </div>
                    <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="javascript:void(0)">App</a></li>
                            <li class="breadcrumb-item active"><a href="javascript:void(0)">Biodata</a></li>
                        </ol>
                    </div>
                </div>
                <!-- row -->


                <div class="row">
                    <div class="col-12">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Pilih Tahun Pelajaran</h4>
                            </div>
                            <div class="card-body">
                                <div class="basic-form">
                                    <form>
                                        <div class="form-group">
                                            <select class="form-control form-control-sm" id="semester_id" name="semester_id">
                                                <option>Pilih Tahun Pelajaran</option>
                                                <?php
                                                $tapel = $this->Pd_model->getTapel('DESC');
                                                foreach ($tapel as $tp):
                                                ?>
                                                <option value="<?=base_url()?>admin/biodata/<?=$tp['tahun_ajaran_id']?>2" <?php if ($SemID==$tp['tahun_ajaran_id']."2"){echo "selected=\"selected\"";}?>><?=$tp['nama']?> Genap</option>
                                                <option value="<?=base_url()?>admin/biodata/<?=$tp['tahun_ajaran_id']?>1" <?php if ($SemID==$tp['tahun_ajaran_id']."1"){echo "selected=\"selected\"";}?>><?=$tp['nama']?> Ganjil</option>
                                                <?php
                                                endforeach;
                                                ?>
                                            </select>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php 
                        if($SemID){
                            ?>
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Pilih Rombongan Belajar</h4>
                            </div>
                            <div class="card-body">
                                <div class="basic-form">
                                    <form>
                                        <div class="form-group">
                                            <select class="form-control form-control-sm" id="rombel_id" name="semester_id">
                                                <option>Pilih Rombongan Belajar</option>
                                                <?php
                                                $rombel = $this->Pd_model->getRombelSem($SemID);
                                                foreach ($rombel as $rb):
                                                ?>
                                                <option value="<?=base_url()?>admin/daftarpd/<?=$SemID?>/<?=$rb['rombongan_belajar_id']?>"><?=$rb['nama']?></option>
                                                <?php
                                                endforeach;
                                                ?>
                                            </select>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <?php
                        }
                        ?>
                        <!-- <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Daftar Peserta Didik Tahun Pelajaran</h4>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table id="example" class="display" style="min-width: 845px">
                                        <thead>
                                            <tr>
                                                <th>Foto</th>
                                                <th>NIS</th>
                                                <th>NISN</th>
                                                <th>Nama Peserta Didik</th>
                                                <th>Riwayat Kelas</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                        <?php
                                        // foreach ($pesertadidik as $pd):
                                        ?>
                                            <tr>
                                                <td><img src="<?=base_url();?>public/images/pd/profile.png" width="50px"></td>
                                                <td><?php //$pd['no_induk']?></td>
                                                <td><?php //$pd['nisn']?></td>
                                                <td><?php //$pd['nama']?></td>
                                                <td><?php
                                                //$this->load->model('Pd_model');
                                                //$data_rombel = $this->Pd_model->getAllRombel($pd['peserta_didik_id']);
                                                //foreach ($data_rombel as $drom):
                                                //    echo $drom['nama']."<br>";
                                                //endforeach;
                                                ?></td>
                                                <td>Detail, Update, Mutasi</td>
                                            </tr>

                                        <?php //endforeach; ?> 
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th>Foto</th>
                                                <th>NIS</th>
                                                <th>NISN</th>
                                                <th>Nama Peserta Didik</th>
                                                <th>Riwayat Kelas</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </tfoot>
                                    </table>
                                </div>
                            </div>
                        </div> -->
                    </div>                    
                </div>
            </div>
        </div>
        <!--**********************************
            Content body end
        ***********************************-->
