
<?php
$nama_rombel = $this->Pd_model->getRombel($RomID);
header("Content-Type:application/vnd.ms-excel");
header('Content-Disposition:attachment; filename="LegerRata"'.$nama_rombel['nama'].'".xls"');
                                    foreach ($pesertadidik as $pd):
                                    endforeach;
                                    $data_mapel = $this->Struktur_model->getMapelGrup($pd['peserta_didik_id']);
                                    
                                    ?>
                                    <table border="1">
                                        <thead>
                                            <tr>
                                                <th>NO</th>
                                                <th>NIS</th>
                                                <th>NISN</th>
                                                <th>Nama Peserta Didik</th>
                                                <?php
                                                foreach ($data_mapel as $dmap) :
                                                    $nama_mapel = $this->Struktur_model->getKodeMapel($dmap['mata_pelajaran_id']);
                                                    ?>
                                                    <th><?= $nama_mapel['nama_mata_pelajaran'] ?></th>
                                                <?php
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

                                                foreach ($data_mapel as $dmap) :
                                                $data_rata_p = $this->Pd_model->getNilaiRata($dmap['mata_pelajaran_id'],$pd['peserta_didik_id'],'1');
                                                    ?>
                                                    <td align="center"><?= number_format($data_rata_p['ratanilai'],2) ?></td>
                                                    <?php
                                                endforeach;
                                                ?>
                                            </tr>

                                        <?php endforeach; ?>
                                        </tbody>
                                    </table>
