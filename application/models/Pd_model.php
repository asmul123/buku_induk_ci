<?php

class Pd_model extends CI_model {
    public function getAllPd()
    {
        return $this->db->get_where('peserta_didik', array('active' => '1'))->result_array();
    }
    public function getAllRombel($idPD)
    {
        $this->db->select('*, rombongan_belajar.nama as kelas');
        $this->db->from('anggota_rombel');
        $this->db->join('rombongan_belajar','rombongan_belajar.rombongan_belajar_id = anggota_rombel.rombongan_belajar_id');
        $this->db->where('anggota_rombel.peserta_didik_id', $idPD);
        $this->db->where('rombongan_belajar.jenis_rombel', '1');
        $this->db->order_by('rombongan_belajar.semester_id', 'ASC');
        return $this->db->get()->result_array();
    }
    public function getRombelSem($SemID)
    {
        $this->db->select('rombongan_belajar_id, nama');
        $this->db->from('rombongan_belajar');
        $this->db->where('semester_id', $SemID);
        $this->db->where('jenis_rombel', '1');
        $this->db->order_by('nama', 'ASC');
        return $this->db->get()->result_array();
    }
    public function getPDRombel($Semester,$Rombel)
    {
        $this->db->select('*, rombongan_belajar.nama as nama_rombel');
        $this->db->from('anggota_rombel');
        $this->db->join('rombongan_belajar','rombongan_belajar.rombongan_belajar_id = anggota_rombel.rombongan_belajar_id','left');
        $this->db->join('peserta_didik','peserta_didik.peserta_didik_id = anggota_rombel.peserta_didik_id','right');
        $this->db->where('rombongan_belajar.semester_id', $Semester);
        $this->db->where('rombongan_belajar.rombongan_belajar_id', $Rombel);
        $this->db->where('rombongan_belajar.jenis_rombel', '1');
        $this->db->order_by('rombongan_belajar.nama', 'ASC');
        $this->db->order_by('peserta_didik.nama', 'ASC');
        return $this->db->get()->result_array();
    }
    public function getPDByID($Id_PD)
    {
        return $this->db->get_where('peserta_didik', array('peserta_didik_id' => $Id_PD))->row_array();        
    }
    public function getAgama($agamaID)
    {
        return $this->db->get_where('ref.agama', array('agama_id' => $agamaID))->row_array();
    }
    public function getPekerjaan($pekerjaanID)
    {
        return $this->db->get_where('ref.pekerjaan', array('pekerjaan_id' => $pekerjaanID))->row_array();
    }
    public function getKurikulum($kurikulumID)
    {
        return $this->db->get_where('ref.kurikulum', array('kurikulum_id' => $kurikulumID))->row_array();
    }
    public function getRombel($RomID)
    {
        return $this->db->get_where('rombongan_belajar', array('rombongan_belajar_id' => $RomID))->row_array();
    }
    public function getKelompok($kurikulum)
    {
        $this->db->select('*');
        $this->db->from('ref.kelompok');
        $this->db->where('kurikulum', $kurikulum);
        // $this->db->or_where('kurikulum', '0');
        $this->db->order_by('kelompok_id', 'ASC');
        return $this->db->get()->result_array();
    }
    public function getDaftarMapel($IDRombel,$KelID)
    {
        $this->db->select('*');
        $this->db->from('pembelajaran');
        $this->db->where('rombongan_belajar_id', $IDRombel);
        $this->db->where('kelompok_id', $KelID);
        $this->db->order_by('kelompok_id', 'ASC');
        $this->db->order_by('no_urut', 'ASC');
        return $this->db->get()->result_array();
    }
    public function getNilaiAP($PemID,$AngID)
    {
        $this->db->select('nilai');
        $this->db->from('nilai_akhir');
        $this->db->where('pembelajaran_id', $PemID);
        $this->db->where('anggota_rombel_id', $AngID);
        $this->db->where('kompetensi_id', '1');
        return $this->db->get()->row_array();
    }
    public function getNilaiAK($PemID,$AngID)
    {
        $this->db->select('nilai');
        $this->db->from('nilai_akhir');
        $this->db->where('pembelajaran_id', $PemID);
        $this->db->where('anggota_rombel_id', $AngID);
        $this->db->where('kompetensi_id', '2');
        return $this->db->get()->row_array();
    }
    public function getNilaiPK($PemID,$AngID)
    {
        $this->db->select('nilai');
        $this->db->from('nilai_akhir');
        $this->db->where('pembelajaran_id', $PemID);
        $this->db->where('anggota_rombel_id', $AngID);
        $this->db->where('kompetensi_id', '3');
        return $this->db->get()->row_array();
    }
    public function getNilaiNA($PemID,$AngID)
    {
        $this->db->select('nilai');
        $this->db->from('nilai_akhir');
        $this->db->where('pembelajaran_id', $PemID);
        $this->db->where('anggota_rombel_id', $AngID);
        $this->db->where('kompetensi_id', '4');
        return $this->db->get()->row_array();
    }
    public function getTapel($SORT)
    {
        $this->db->select('*');
        $this->db->from('ref.tahun_ajaran');
        $this->db->where('periode_aktif', '1');
        $this->db->order_by('tahun_ajaran_id', $SORT);
        return $this->db->get()->result_array();
    }
    public function countPD()
    {
        $this->db->select('*');
        $this->db->from('peserta_didik');
        $this->db->where('active', '1');
        return $this->db->count_all_results();
    }
    public function countPDL()
    {
        $this->db->select('*');
        $this->db->from('peserta_didik');
        $this->db->where('active', '1');
        $this->db->where('jenis_kelamin', 'L');
        return $this->db->count_all_results();
    }
    public function countPDP()
    {
        $this->db->select('*');
        $this->db->from('peserta_didik');
        $this->db->where('active', '1');
        $this->db->where('jenis_kelamin', 'P');
        return $this->db->count_all_results();
    }
    public function countPDK()
    {
        $this->db->select('*');
        $this->db->from('peserta_didik');
        $this->db->where('active', '0');
        return $this->db->count_all_results();
    }
    public function countPDTA($nis,$jk)
    {
        $this->db->select('*');
        $this->db->from('peserta_didik');
        $this->db->like('no_induk', $nis);
        $this->db->where('jenis_kelamin', $jk);
        $this->db->where('active', '1');
        return $this->db->count_all_results();
    }
    public function getNilaiCetak($SemID,$MapelID,$PdID,$KomID)
    {
        $this->db->select('nilai');
        $this->db->from('nilai_akhir');
        $this->db->join('anggota_rombel','anggota_rombel.anggota_rombel_id = nilai_akhir.anggota_rombel_id','left');
        $this->db->join('pembelajaran','pembelajaran.pembelajaran_id = nilai_akhir.pembelajaran_id','right');
        $this->db->where('pembelajaran.semester_id', $SemID);
        $this->db->where('mata_pelajaran_id', $MapelID);
        $this->db->where('peserta_didik_id', $PdID);
        $this->db->where('kompetensi_id', $KomID);
        return $this->db->get()->row_array();
    }
    public function getNilaiRata($MapelID,$PdID,$KomID)
    {
        $this->db->select('AVG(nilai) as ratanilai');
        $this->db->from('nilai_akhir');
        $this->db->join('anggota_rombel','anggota_rombel.anggota_rombel_id = nilai_akhir.anggota_rombel_id','left');
        $this->db->join('pembelajaran','pembelajaran.pembelajaran_id = nilai_akhir.pembelajaran_id','right');
        $this->db->where('mata_pelajaran_id', $MapelID);
        $this->db->where('peserta_didik_id', $PdID);
        $this->db->where('kompetensi_id', $KomID);
        return $this->db->get()->row_array();
    }
    public function getKomPD($pdID)
    {
        $this->db->select('nama_jurusan_sp');
        $this->db->from('rombongan_belajar');
        $this->db->join('anggota_rombel','anggota_rombel.rombongan_belajar_id = rombongan_belajar.rombongan_belajar_id','left');
        $this->db->join('jurusan_sp','jurusan_sp.jurusan_sp_id = rombongan_belajar.jurusan_sp_id','right');
        $this->db->where('peserta_didik_id', $pdID);
        $this->db->order_by('rombongan_belajar.semester_id', 'DESC');        
        return $this->db->get()->row_array();
    }
}