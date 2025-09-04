<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buku Induk - <?= $pd['nama']; ?></title>
    <style>
        #table {
            font-family: "Trebuchet MS", Arial, Helvetica, sans-serif;
            font-size: 12px;
            border-collapse: collapse;
        }

        #table2 {
            font-family: "Trebuchet MS", Arial, Helvetica, sans-serif;
            font-size: 12px;
            border-collapse: collapse;
        }

        #table td,
        #table th {
            border: 1px solid #ddd;
            padding-left: 8px;
            padding-right: 8px;
            padding-top: 3px;
            padding-bottom: 3px;
            background-color: #f3f3f3;
            vertical-align: top;
        }

        #table tr:hover {
            background-color: #ddd;
        }

        #table th {
            font-size: 14px;
            padding-top: 10px;
            padding-bottom: 10px;
            text-align: center;
            background-color: #0c195e;
            color: white;
        }
    </style>
</head>

<body>
    <table width="100%">
        <tr>
            <td width="30%">
                <table width="100%" id="table2">
                    <tr>
                                    <td colspan="2">
                                        <?php
                                        $filename = './public/images/pd/' . $pd['peserta_didik_id'] . '.jpg';

                                        if (file_exists($filename)) {
                                            $foto = base_url() . 'public/images/pd/' . $pd['peserta_didik_id'] . '.jpg';
                                        } else {
                                            $foto = base_url() . 'public/images/pd/no_image.jpg';
                                        }
                                        ?>
                                        <img src="<?= $foto ?>" width="40%"><br>
                                    </td>
                                    <td colspan="2" valign="top">
                                        NIS : <?= $pd['no_induk'] ?><br>
                                        NISN : <?= $pd['nisn'] ?>
                                    </td>
                    </tr>
                    <tr>
                        <td colspan="4">
                            <hr>
                        </td>
                    </tr>
                    <tr>
                        <td width="5%">1.</td>
                        <td width="40%">Nama Lengkap </td>
                        <td width="2%">:</td>
                        <td width="53%" valign="top"><?= $pd['nama'] ?></td>
                    </tr>
                    <tr>
                        <td valign="top">2.</td>
                        <td valign="top">Jenis Kelamin </td>
                        <td valign="top">:</td>
                        <td valign="top"><?php
                                            if ($pd['jenis_kelamin'] == "P") {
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
                        <td valign="top"><?= $pd['tempat_lahir'] . ", " . date_indo($pd['tanggal_lahir']) ?></td>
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
                        <td valign="top"><?= $pd['alamat'] . ", RT." . $pd['rt'] . "/" . $pd['rw'] . ", " . $pd['desa_kelurahan'] . ", " . $pd['kecamatan'] ?></td>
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
                        <td valign="top"><?= $pd['nama_ayah'] ?></td>
                    </tr>
                    <tr>
                        <td valign="top"></td>
                        <td valign="top">b. Ibu</td>
                        <td valign="top">:</td>
                        <td valign="top"><?= $pd['nama_ibu'] ?></td>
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
                        <td valign="top"><?= $pd['alamat'] . ", RT." . $pd['rt'] . "/" . $pd['rw'] . ", " . $pd['desa_kelurahan'] . ", " . $pd['kecamatan'] ?></td>
                    </tr>
                    <tr>
                        <td valign="top">10.</td>
                        <td valign="top">Nama Wali Siswa </td>
                        <td valign="top">:</td>
                        <td valign="top"><?= $pd['nama_wali'] ?></td>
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
                        <td valign="top"><?= $pd['alamat_wali'] ?></td>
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
                        <td valign="top"><?= $pd['diterima_kelas'] ?></td>
                    </tr>
                    <tr>
                        <td valign="top"></td>
                        <td valign="top">b. Mulai tanggal</td>
                        <td valign="top">:</td>
                        <td valign="top"><?= date_indo($pd['diterima']) ?></td>
                    </tr>
                    <tr>
                        <td valign="top"></td>
                        <td valign="top">c. Asal Sekolah</td>
                        <td valign="top">:</td>
                        <td valign="top"><?= $pd['sekolah_asal'] ?></td>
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
            </td>
            <td width="70%" valign="top">

                <div style="text-align:center">
                    <h3 style="font-family:Trebuchet MS, Arial, Helvetica, sans-serif">HASIL PRESTASI BELAJAR</h3>
                </div>
                <?php
                $data_rombel = $this->Pd_model->getAllRombel($pd['peserta_didik_id']);
                foreach ($data_rombel as $drom) :
                endforeach;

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
                $data_kelompok = $this->Pd_model->getKelompok($kurikulum);
                $jml_brs = 0;
                foreach ($data_rombel as $rc) :
                    $jml_brs++;
                endforeach;
                $no = 1;

                ?>
                <table id="table">
                    <thead>
                        <tr>
                            <th rowspan="2">No</th>
                            <th rowspan="2">Mata Pelajaran</th>
                            <?php
                            foreach ($data_rombel as $drom) :
                                if (substr($drom['semester_id'], 4) == "1") {
                                    $periode = "Ganjil";
                                } else {
                                    $periode = "Genap";
                                }
                            ?>
                                <th colspan="2"><?= sem_tapel($drom['semester_id']) ?>
                                    <hr><?= $drom['kelas'] ?>
                                </th>
                            <?php
                                ${'np' . $drom['semester_id']} = 0;
                                ${'nk' . $drom['semester_id']} = 0;
                                ${'na' . $drom['semester_id']} = 0;
                                ${'jmp' . $drom['semester_id']} = 0;
                            endforeach;
                            ?>
                        </tr>
                        <tr>
                            <?php
                            foreach ($data_rombel as $drom) :
                            ?>
                            <?php
                            if ($kurikulum == "2017"){
                            ?>
                                <th>NP</th>
                                <th>NK</th>
                                <?php } else if($kurikulum == "2021") {
                                    ?>                    
                            <th colspan="2">NILAI</th>
                            <?php                    
                            }
                        endforeach;
                        ?>
                        </tr>
                    </thead>
                    <tbody>

                        <?php
                        $idrombel1 = NULL;
                        $idrombel2 = NULL;
                        $idrombel3 = NULL;
                        $idrombel4 = NULL;
                        $idrombel5 = NULL;
                        $idrombel6 = NULL;
                        $noid = 1;
                        $nomapel = 1;
                        foreach ($data_rombel as $drom) :
                            ${"idrombel" . $noid} = $drom['rombongan_belajar_id'];
                            $noid++;
                        endforeach;
                        foreach ($data_kelompok as $dkel) :
                            $data_struktur = $this->Struktur_model->getStruktur6($idrombel1, $idrombel2, $idrombel3, $idrombel4, $idrombel5, $idrombel6);
                            $mapel_id = "";
                            $nokol = $noid * 2;
                            ?>
                            <tr>
                                <td colspan="<?= $nokol ?>"><strong><?= $dkel['nama_kelompok'] ?></strong></td>
                            </tr>
                            <?php
                            foreach ($data_struktur as $ds) :
                                if ($dkel['kelompok_id'] === $ds['kelompok_id']) {
                                    if ($mapel_id !== $ds['mata_pelajaran_id']) {
                                        ?>
                                        <tr>
                                            <td align="center"><?= $nomapel ?></td>
                                            <td><?= $ds['nama_mata_pelajaran'] ?></td>
                                            <?php
                                            foreach ($data_rombel as $dnil) :
                                                
                                                $data_nilai_p = $this->Pd_model->getNilaiCetak($dnil['semester_id'], $ds['mata_pelajaran_id'], $pd['peserta_didik_id'], '1');
                                                ${'np' . $dnil['semester_id']} = ${'np' . $dnil['semester_id']} + $data_nilai_p['nilai'];
                                                if ($data_nilai_p['nilai'] != "") {
                                                    ${'jmp' . $dnil['semester_id']}++;
                                                }
                                                $data_nilai_k = $this->Pd_model->getNilaiCetak($dnil['semester_id'], $ds['mata_pelajaran_id'], $pd['peserta_didik_id'], '2');
                                                ${'nk' . $dnil['semester_id']} = ${"nk" . $dnil['semester_id']} + $data_nilai_k['nilai'];
                                                
                                                if($kurikulum == "2021"){
                                                    $data_nilai_a = $this->Pd_model->getNilaiCetak($dnil['semester_id'], $ds['mata_pelajaran_id'], $pd['peserta_didik_id'], '3');
                                                    ${'na' . $dnil['semester_id']} = ${"na" . $dnil['semester_id']} + $data_nilai_a['nilai'];
                                                    if ($data_nilai_a['nilai'] != "") {
                                                        ${'jmp' . $dnil['semester_id']}++;
                                                    }
                                                } else if ($kurikulum == "2022"){
                                                    $data_nilai_a = $this->Pd_model->getNilaiCetak($dnil['semester_id'], $ds['mata_pelajaran_id'], $pd['peserta_didik_id'], '4');
                                                    ${'na' . $dnil['semester_id']} = ${"na" . $dnil['semester_id']} + $data_nilai_a['nilai'];
                                                    if ($data_nilai_a['nilai'] != "") {
                                                        ${'jmp' . $dnil['semester_id']}++;
                                                    }
                                                }
                                                
                                                if ($kurikulum == "2017"){
                                                    ?>
                                                <td align="center"><?= $data_nilai_p['nilai'] ?></td>
                                                <td align="center"><?= $data_nilai_k['nilai'] ?></td>
                                                <?php
                                                } else if ($kurikulum == "2021" or $kurikulum == "2022") {
                                                    ?>
                                                <td colspan="2" align="center"><?= $data_nilai_a['nilai'] ?></td>
                                                
                                            <?php
                                                }
                                            endforeach;
                                            ?>
                                        </tr>
                                        <?php
                                        //echo $ds['kelompok_id']."-".$ds['mata_pelajaran_id']."-".$ds['nama_mata_pelajaran']."-".$ds['semester_id']."<br>";
                                        $nomapel++;
                                    }
                                }
                                $mapel_id = $ds['mata_pelajaran_id'];
                            endforeach;
                        endforeach;
                        ?>
                        <tr>
                            <td colspan="2">Jumlah Nilai</td>
                            <?php
                            foreach ($data_rombel as $drom) :
                                if ($kurikulum == "2017"){
                                    ?>
                                <td align="center"><?= ${'np' . $drom['semester_id']} ?></td>
                                <td align="center"><?= ${'nk' . $drom['semester_id']} ?></td>
                                <?php
                                } else if($kurikulum == "2021" or $kurikulum == "2022") {
                                    ?>
                                    <td colspan="2" align="center"><?= ${'na' . $drom['semester_id']} ?></td>
                                    <?php
                                }
                            endforeach;
                            ?>
                        </tr>
                        <tr>
                            <td colspan="2">Rata-rata</td>
                            <?php
                            foreach ($data_rombel as $drom) :
                                if ($kurikulum == "2017"){
                            ?>
                                <td align="center"><?= number_format(${'np' . $drom['semester_id']} / ${'jmp' . $drom['semester_id']}, 2) ?></td>
                                <td align="center"><?= number_format(${'nk' . $drom['semester_id']} / ${'jmp' . $drom['semester_id']}, 2) ?></td>
                                <?php
                                } else if ($kurikulum == "2021" or $kurikulum == "2022") {
                                    ?>
                                <td colspan="2" align="center"><?= number_format(${'na' . $drom['semester_id']} / ${'jmp' . $drom['semester_id']}, 2) ?></td>
                                <?php
                                }
                            endforeach;
                            ?>
                        </tr>
                    </tbody>
                </table>
            </td>
        </tr>
    </table>


</body>

</html>