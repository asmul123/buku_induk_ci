
<?php
$nama_rombel = $this->Pd_model->getRombel($RomID);
header("Content-Type:application/vnd.ms-excel");
header('Content-Disposition:attachment; filename="LegerGabung"'.$nama_rombel['nama'].'".xls"');
                                    foreach ($pesertadidik as $pd):
                                    endforeach;
                                    $data_rombel = $this->Pd_model->getAllRombel($pd['peserta_didik_id']);                                    
                                    ?>
                                    <table border="1">
                                        <thead>
                                            <tr>
                                                <th rowspan="3">NO</th>
                                                <th rowspan="3">NIS</th>
                                                <th rowspan="3">NISN</th>
                                                <th rowspan="3">Nama Peserta Didik</th>
                                                <?php
                                                foreach ($data_rombel as $drom) :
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
                                                    if (substr($drom['semester_id'], 4) == "1") {
                                                        $periode = "Ganjil";
                                                    } else {
                                                        $periode = "Genap";
                                                    }
                                                    $jml_mapel = $this->Struktur_model->countMapel($drom['rombongan_belajar_id']);
                                                    $mapelpk = $jml_mapel*2;
                                                    ?>
                                                    <th colspan="<?=$mapelpk?>"><?= sem_tapel($drom['semester_id']) ?>
                                                    <hr><?= $drom['kelas'] ?>
                                                </th>
                                                <?php
                                                endforeach;
                                                
                                                ?>
                                            </tr>
                                            <tr>
                                            <?php                                                
                                                foreach ($data_rombel as $drom) :
                                                    $data_struktur = $this->Struktur_model->getStruktur($drom['rombongan_belajar_id']);
                                                    foreach ($data_struktur as $ds) :
                                                    ?>
                                                    <th colspan="2"><?=$ds['nama_mata_pelajaran']?></th>                                                    
                                                    <?php
                                                    endforeach;
                                                endforeach;
                                                ?>
                                            </tr>
                                            <tr>
                                            <?php                                                
                                                foreach ($data_rombel as $drom) :
                                                    $data_struktur = $this->Struktur_model->getStruktur($drom['rombongan_belajar_id']);
                                                    foreach ($data_struktur as $ds) :
                                                        if ($kurikulum == "2017"){
                                                            ?>
                                                            <th>P</th>
                                                            <th>K</th>
                                                            <?php
                                                            } else {
                                                                ?>
                                                                <th colspan="2">NA</th>
                                                                <?php } ?>                                                  
                                                    <?php
                                                    endforeach;
                                                endforeach;
                                                ?>
                                            </tr>
                                        </thead>
                                        <tbody>
                                        <?php
                                        $no=0;
                                        foreach ($pesertadidik as $pd):
                                            $no++;
                                        ?>
                                            <tr>
                                                <td><?=$no?></td>
                                                <td><?=$pd['no_induk']?></td>
                                                <td>'<?=$pd['nisn']?></td>
                                                <td><?=$pd['nama']?></td>
                                                <?php

                                                foreach ($data_rombel as $dnil) :
                                                $data_struktur = $this->Struktur_model->getStruktur($dnil['rombongan_belajar_id']);
                                                    foreach ($data_struktur as $ds) :    
                                                    $data_nilai_p = $this->Pd_model->getNilaiCetak($dnil['semester_id'], $ds['mata_pelajaran_id'], $pd['peserta_didik_id'], '1');
                                                    $data_nilai_k = $this->Pd_model->getNilaiCetak($dnil['semester_id'], $ds['mata_pelajaran_id'], $pd['peserta_didik_id'], '2');
                                                    if ($kurikulum == "2017"){
                                                    ?>
                                                    <td align="center"><?= $data_nilai_p['nilai'] ?></td>
                                                    <td align="center"><?= $data_nilai_k['nilai'] ?></td>
                                                    <?php
                                                } else if ($kurikulum == "2021"){
                                                    $data_nilai_pk = $this->Pd_model->getNilaiCetak($dnil['semester_id'], $ds['mata_pelajaran_id'], $pd['peserta_didik_id'], '3');
                                                    ?>
                                                    <td align="center" colspan="2"><?= $data_nilai_pk['nilai'] ?></td>
                                                    <?php } else if ($kurikulum == "2022"){
                                                    $data_nilai_pk = $this->Pd_model->getNilaiCetak($dnil['semester_id'], $ds['mata_pelajaran_id'], $pd['peserta_didik_id'], '4');
                                                    ?>
                                                    <td align="center" colspan="2"><?= $data_nilai_pk['nilai'] ?></td>
                                                    <?php }

                                                    endforeach;
                                                endforeach;
                                                ?>
                                            </tr>

                                        <?php endforeach; ?>
                                        </tbody>
                                    </table>
