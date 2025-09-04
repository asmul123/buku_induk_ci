<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Transkrip Nilai - <?= $pd['nama']; ?></title>
    <style>
        @page { 
            margin: 10px; 
        }
        body {
            background-image: url("https://smknegeri1garut.sch.id/tampilan/img/logo.png");
            background-repeat: no-repeat;
            background-attachment: fixed;
            background-position: center center;
            background-size: 500px;
            opacity: 0.3;
            margin: 10px;
        }
        #table {
            font-family: "Trebuchet MS", Arial, Helvetica, sans-serif;
            font-size: 12px;
            border-collapse: collapse;
        }
        #bio {
            font-family: "Trebuchet MS", Arial, Helvetica, sans-serif;
            font-size: 12px;
        }

        #table td,
        #table th {
            border: 1px solid #000;
            padding-left: 8px;
            padding-right: 8px;
            padding-top: 3px;
            padding-bottom: 3px;
        }

        #table tr:hover {
            background-color: #ddd;
        }

        #table th {
            font-size: 12px;
            text-align: center;
        }
        .pem{
            font-family: "Trebuchet MS", Arial, Helvetica, sans-serif;
            font-size: 18px;
        }
        .dis{
            font-family: "Trebuchet MS", Arial, Helvetica, sans-serif;
            font-size: 20px;
        }
        .smk{
            font-family: "Trebuchet MS", Arial, Helvetica, sans-serif;
            font-size: 22px;
        }
        .bawah{
            font-family: "Trebuchet MS", Arial, Helvetica, sans-serif;
            font-size: 12px;
        }
        .gbr{
                img {
            display: block;
            object-fit: cover; /* or object-fit: contain; */
            }
        }
        #kop{
            border-collapse: collapse;
        }
        tr.border_bottom td {
            border-bottom: 2px solid black;
        }
     
    </style>
</head>

<body>
    <table width="100%">
        <tr>
            <td widht="15%">&nbsp;</td>
            <td ><img src="https://jabarprov.go.id/logo.png" width="100px"></td>
            <td align="center" width="85%"><span class="pem"><b>PEMERINTAH DAERAH PROVINSI JAWA BARAT</b></span><br>
            <span class="dis"><strong>DINAS PENDIDIKAN</strong></span><br>
            <span class="smk"><b>SMK NEGERI 1 GARUT</b></span><br>
            <span class="bawah">Jalan Cimanuk No.309 A. Telp. (0262) 233316<br>
            Fax: (0262) 233316 Website : smknegeri1garut.sch.id. Email : smkn1garut@ymail.com<br>
            Tarogong Kidul - Garut 44151</span>
        </td>
    </tr>
</table>
<table width="100%">
<tr class="border_bottom">
    <td>
        </td>
    </tr>
    </table>
    <table width="100%" id="bio">
        <tr>
            <td colspan="3" align="center">
                <B><U>TRANSKRIP NILAI</U></B><br>
                Nomor : 421.5/392-SMKN1GARUT-Cadisdik Wil XI
            </td>
        </tr>
        <tr>
            <td width="40%">Nama Lengkap </td>
            <td width="2%">:</td>
            <td width="58%" valign="top"><b><?= strtoupper($pd['nama']) ?></b></td>
        </tr>
        <tr>
            <td valign="top">Tempat, Tanggal Lahir </td>
            <td valign="top">:</td>
            <td valign="top"><?= $pd['tempat_lahir'] . ", " . date_indo($pd['tanggal_lahir']) ?></td>
        </tr>
        <tr>
            <td valign="top">NIPD</td>
            <td valign="top">:</td>
            <td valign="top"><?= $pd['no_induk'] ?></td>
        </tr>
        <tr>
            <td valign="top">NISN</td>
            <td valign="top">:</td>
            <td valign="top"><?= $pd['nisn'] ?></td>
        </tr>
        <tr>
            <td valign="top">Kompetensi Keahlian</td>
            <td valign="top">:</td>
            <td valign="top"> 
                <?php
                $kom = $this->Pd_model->getKomPD($pd['peserta_didik_id']);
                echo $kom['nama_jurusan_sp']
                ?></td>
        </tr>
        <tr>
    <td width="100%" valign="top" colspan="4">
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
        <table id="table" widht="100%">
            <thead>
                <tr>
                    <th rowspan="3" width="10px">No</th>
                    <th rowspan="3" width="<?php if($jml_brs<=6){ echo "300";} else {echo "180";} ?>px">Mata Pelajaran</th>
                    <th colspan="<?php $cl=$jml_brs*2; echo $cl; ?>">Semester</th>
                </tr>
                <tr>
                    <?php
                    foreach ($data_rombel as $drom) :
                    ?>
                        <th colspan="2" width="15px"><?=++$smstr?>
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
                                    <td width="30%"><?= $ds['nama_mata_pelajaran'] ?></td>
                                    <?php
                                    foreach ($data_rombel as $dnil) :
                                        
                                        $data_nilai_p = $this->Pd_model->getNilaiCetak($dnil['semester_id'], $ds['mata_pelajaran_id'], $pd['peserta_didik_id'], '1');
                                        ${'np' . $dnil['semester_id']} = ${'np' . $dnil['semester_id']} + $data_nilai_p['nilai'];
                                        if ($data_nilai_p['nilai'] != "") {
                                            ${'jmp' . $dnil['semester_id']}++;
                                        }
                                        $data_nilai_k = $this->Pd_model->getNilaiCetak($dnil['semester_id'], $ds['mata_pelajaran_id'], $pd['peserta_didik_id'], '2');
                                        ${'nk' . $dnil['semester_id']} = ${"nk" . $dnil['semester_id']} + $data_nilai_k['nilai'];
                                        
                                        $data_nilai_a = $this->Pd_model->getNilaiCetak($dnil['semester_id'], $ds['mata_pelajaran_id'], $pd['peserta_didik_id'], '3');
                                        ${'na' . $dnil['semester_id']} = ${"na" . $dnil['semester_id']} + $data_nilai_a['nilai'];
                                        if ($data_nilai_a['nilai'] != "") {
                                            ${'jmp' . $dnil['semester_id']}++;
                                        }
                                        
                                        if ($kurikulum == "2017"){
                                            ?>
                                        <td align="center" <?php if($data_nilai_p['nilai']==""){ echo "class='kosong'";}?>><?= $data_nilai_p['nilai'] ?></td>
                                        <td align="center" <?php if($data_nilai_k['nilai']==""){ echo "class='kosong'";}?>><?= $data_nilai_k['nilai'] ?></td>
                                        <?php
                                        } else if ($kurikulum == "2021") {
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
                <!-- <tr> -->
                    <!-- <td colspan="2">Jumlah Nilai</td> -->
                    <?php
                    foreach ($data_rombel as $drom) :
                        if ($kurikulum == "2017"){
                            ?>
                        <!-- <td align="center"><?= ${'np' . $drom['semester_id']} ?></td> -->
                        <!-- <td align="center"><?= ${'nk' . $drom['semester_id']} ?></td> -->
                        <?php
                        } else if($kurikulum == "2021") {
                            ?>
                            <!-- <td colspan="2" align="center"><?= ${'na' . $drom['semester_id']} ?></td> -->
                            <?php
                        }
                    endforeach;
                    ?>
                <!-- </tr>
                <tr>
                    <td colspan="2">Rata-rata</td> -->
                    <?php
                    foreach ($data_rombel as $drom) :
                        if ($kurikulum == "2017"){
                    ?>
                        <!-- <td align="center"><?= number_format(${'np' . $drom['semester_id']} / ${'jmp' . $drom['semester_id']}, 2) ?></td> -->
                        <!-- <td align="center"><?= number_format(${'nk' . $drom['semester_id']} / ${'jmp' . $drom['semester_id']}, 2) ?></td> -->
                        <?php
                        } else if ($kurikulum == "2021") {
                            ?>
                        <!-- <td colspan="2" align="center"><?= number_format(${'na' . $drom['semester_id']} / ${'jmp' . $drom['semester_id']}, 2) ?></td> -->
                        <?php
                        }
                    endforeach;
                    ?>
                <!-- </tr> -->
            </tbody>
        </table>
    </td>
    </tr>
    </table>
    <table width="100%" class="bawah">
        <tr>
            <td valign="top">
                Catatan :<br>
                NP : Nilai Pengetahuan<br>
                NK : Nilai Keterampilan<br>
            </td>                
            <td width="30%">
                Garut, 04 Juni 2022<br>
                Kepala SMK Negeri 1 Garut<br>
            </td>
        </tr>
        <tr>
            <td height="55px"></td>
            <td>
                <!-- <img src="https://kotretan.smknegeri1garut.sch.id/ttd_trf.png" width="60px" class="gbr"> -->
            </td>
        </tr>
        <tr>
            <td></td>
            <td>
                <b><u>H. Bejo Siswoyo, S.TP., M.Pd.</u></b><br>
                NIP. 19640919 198703 1 007
            </td>
        </tr>


</body>

</html>