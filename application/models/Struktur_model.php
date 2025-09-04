<?php

class Struktur_model extends CI_model {
    
    public function getStruktur($IDRombel)
    {
        $this->db->select('*');
        $this->db->from('pembelajaran');
        $this->db->where('rombongan_belajar_id', $IDRombel);
        $this->db->where('kelompok_id != ', Null);
        $this->db->order_by('kelompok_id', 'ASC');
        $this->db->order_by('no_urut', 'ASC');
        return $this->db->get()->result_array();
    }
    public function getStruktur1($IDRombel,$KelID)
    {
        $this->db->select('*');
        $this->db->from('pembelajaran');
        $this->db->where('rombongan_belajar_id', $IDRombel);
        $this->db->where('kelompok_id', $KelID);
        $this->db->order_by('kelompok_id', 'ASC');
        $this->db->order_by('no_urut', 'ASC');
        return $this->db->get()->result_array();
    }
    public function getStruktur2($IDRombel,$IDRombel2,$KelID)
    {
        $this->db->select('*');
        $this->db->from('pembelajaran');
        $this->db->where('kelompok_id', $KelID);
        $this->db->where('rombongan_belajar_id', $IDRombel);
        $this->db->or_where('rombongan_belajar_id', $IDRombel2);
        $this->db->order_by('kelompok_id', 'ASC');
        $this->db->order_by('no_urut', 'ASC');
        return $this->db->get()->result_array();
    }
    public function getStruktur3($IDRombel,$IDRombel2,$IDRombel3,$KelID)
    {
        $this->db->select('*');
        $this->db->from('pembelajaran');
        $this->db->where('kelompok_id', $KelID);
        $this->db->where('rombongan_belajar_id', $IDRombel);
        $this->db->or_where('rombongan_belajar_id', $IDRombel2);
        $this->db->or_where('rombongan_belajar_id', $IDRombel3);
        $this->db->order_by('kelompok_id', 'ASC');
        $this->db->order_by('no_urut', 'ASC');
        return $this->db->get()->result_array();
    }
    public function getStruktur4($IDRombel,$IDRombel2,$IDRombel3,$IDRombel4,$KelID)
    {
        $this->db->select('*');
        $this->db->from('pembelajaran');
        $this->db->where('kelompok_id', $KelID);
        $this->db->where('rombongan_belajar_id', $IDRombel);
        $this->db->or_where('rombongan_belajar_id', $IDRombel2);
        $this->db->or_where('rombongan_belajar_id', $IDRombel3);
        $this->db->or_where('rombongan_belajar_id', $IDRombel4);
        $this->db->order_by('kelompok_id', 'ASC');
        $this->db->order_by('no_urut', 'ASC');
        return $this->db->get()->result_array();
    }
    public function getStruktur5($KelID,$IDRombel=NULL,$IDRombel2=NULL,$IDRombel3=NULL,$IDRombel4=NULL,$IDRombel5=NULL)
    {
        $this->db->select('*');
        $this->db->from('pembelajaran');
        $this->db->where('kelompok_id', $KelID);
        $this->db->where('rombongan_belajar_id', $IDRombel);
        $this->db->or_where('rombongan_belajar_id', $IDRombel2);
        $this->db->or_where('rombongan_belajar_id', $IDRombel3);
        $this->db->or_where('rombongan_belajar_id', $IDRombel4);
        $this->db->or_where('rombongan_belajar_id', $IDRombel5);
        $this->db->order_by('kelompok_id', 'ASC');
        $this->db->order_by('no_urut', 'ASC');
        return $this->db->get()->result_array();
    }
    public function getStruktur6($IDRombel,$IDRombel2,$IDRombel3,$IDRombel4,$IDRombel5,$IDRombel6)
    {
        $this->db->select('*');
        $this->db->from('pembelajaran');
        $this->db->where('rombongan_belajar_id', $IDRombel);
        $this->db->or_where('rombongan_belajar_id', $IDRombel2);
        $this->db->or_where('rombongan_belajar_id', $IDRombel3);
        $this->db->or_where('rombongan_belajar_id', $IDRombel4);
        $this->db->or_where('rombongan_belajar_id', $IDRombel5);
        $this->db->or_where('rombongan_belajar_id', $IDRombel6);
        $this->db->order_by('kelompok_id', 'ASC');
        $this->db->order_by('mata_pelajaran_id', 'ASC');
        $this->db->order_by('semester_id', 'ASC');
        return $this->db->get()->result_array();
    }
    public function countMapel($IDRombel)
    {
        $this->db->select('*');
        $this->db->from('pembelajaran');
        $this->db->where('rombongan_belajar_id', $IDRombel);
        $this->db->where('kelompok_id != ', Null);
        return $this->db->count_all_results();
    }

    public function getMapelGrup($PdID)
    {
        $this->db->select('mata_pelajaran_id');
        $this->db->from('pembelajaran');
        $this->db->join('anggota_rombel','anggota_rombel.rombongan_belajar_id = pembelajaran.rombongan_belajar_id', 'left');
        $this->db->where('peserta_didik_id', $PdID);
        $this->db->group_by('mata_pelajaran_id');
        $this->db->order_by('mata_pelajaran_id', 'ASC');
        return $this->db->get()->result_array();
    }

    public function getKodeMapel($MapelID)
    {
        $this->db->select('nama_mata_pelajaran');
        $this->db->from('pembelajaran');
        $this->db->where('mata_pelajaran_id', $MapelID);
        return $this->db->get()->row_array();
    }
}