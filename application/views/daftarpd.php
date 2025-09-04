
        <!--**********************************
            Content body start
        ***********************************-->
        <div class="content-body">
            <div class="container-fluid">
                <div class="row page-titles mx-0">
                    <div class="col-sm-6 p-md-0">
                        <div class="welcome-text">
                            <h4>Daftar Peserta Didik</h4>
                            <span class="ml-1">Tahun Pelajaran 
                                <?=sem_tapel($sem)?>
                            </span>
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
                                <h4 class="card-title">Pilih Rombongan Belajar</h4>
                            </div>
                            <div class="card-body">
                                <div class="basic-form">
                                    <form>
                                        <div class="form-group">
                                            <select class="form-control form-control-sm" id="rombel_id" name="semester_id">
                                                <option>Pilih Rombongan Belajar</option>
                                                <?php
                                                $rombel = $this->Pd_model->getRombelSem($sem);
                                                foreach ($rombel as $rb):
                                                ?>
                                                <option value="<?=base_url()?>admin/daftarpd/<?=$sem?>/<?=$rb['rombongan_belajar_id']?>" <?php if ($RomID==$rb['rombongan_belajar_id']){echo "selected=\"selected\"";}?>><?=$rb['nama']?></option>
                                                <?php
                                                endforeach;
                                                ?>
                                            </select>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Daftar Peserta Didik Tahun Pelajaran 
                                <?=sem_tapel($sem)?>
                                </h4>
                                <a href="<?=base_url()?>admin/nilaipd/<?=$sem?>/<?=$RomID?>" target="_blank" class="btn btn-rounded btn-primary"><span
                                    class="btn-icon-left text-success"><i class="fa fa-download"></i>
                                </span>Download Leger Gabung</a>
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
                                                <th>Kelas</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>

                                        <?php
                                        foreach ($pesertadidik as $pd):
                                        $filename = './public/images/pd/'.$pd['peserta_didik_id'].'.jpg';

                                        if (file_exists($filename)) {
                                            $foto = base_url().'public/images/pd/'.$pd['peserta_didik_id'].'.jpg';
                                        } else {
                                            $foto = base_url().'public/images/pd/no_image.jpg';
                                        }
                                        ?>
                                            <tr>
                                                <td><img src="<?=$foto?>" width="50px"></td>
                                                <td><?=$pd['no_induk']?></td>
                                                <td><?=$pd['nisn']?></td>
                                                <td><?=$pd['nama']?></td>
                                                <td><?=$pd['nama_rombel']?></td>
                                                <td>
                                                    <a href="<?=base_url();?>admin/detail/<?=$pd['peserta_didik_id']?>" class="btn btn-primary"><i class="fa fa-list"></i></a>
                                                    <a href="<?=base_url();?>admin/cetaktranskrip/<?=$pd['peserta_didik_id']?>" target="_blank" class="btn btn-primary"><i class="fa fa-print"></i></a>
                                            </td>
                                            </tr>

                                        <?php endforeach; ?>
                                        </tbody>
                                        <tfoot>
                                            <tr>
                                                <th>Foto</th>
                                                <th>NIS</th>
                                                <th>NISN</th>
                                                <th>Nama Peserta Didik</th>
                                                <th>Kelas</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </tfoot>
                                    </table>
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
