<?php
if (!defined('BASEPATH')) exit('No direct script access allowed');

class Upnilai extends CI_Controller
{

    function __construct()
    {
        parent::__construct();
        if (!$this->session->userdata('email')) {
            redirect('login');
        }
        if ($this->session->userdata('role_id') == 4) {
            redirect('login');
        }
        $this->load->helper('tgl_indo');

        // Load form validation library
        $this->load->library('form_validation');

        // Load file helper
        $this->load->helper('file');
    }

    public function index()
    {
        $this->load->view('upnilai', $data);
    }

    public function import()
    {
        $filename = $_FILES["file"]["tmp_name"];
        if ($_FILES["file"]["size"] > 0) {
            $file = fopen($filename, "r");
        }
        $fileName = basename($_FILES["file"]["name"]);
        $fileType = pathinfo($fileName, PATHINFO_EXTENSION);
        $allowTypes = array('csv', 'CSV');
        if (!in_array($fileType, $allowTypes)) {
            $this->session->set_flashdata('pesan', '<div class="alert with-close alert-danger" role="alert">Hanya diizinkan file csv</div>');
            redirect('upnilai');
        } else {
            $diperbaharui = 0;
            while (($getData = fgetcsv($file, 10000, ",")) !== FALSE) {
                $nilai_akhir_id = $getData[0];
                $data = [
                    'nilai' => '75'
                ];
                $this->db->set($data);
                $this->db->where('nilai_akhir_id', $nilai_akhir_id);
                $this->db->update('nilai_akhir');
                $diperbaharui++;
            }
        }
        fclose($file);
        $this->session->set_flashdata('pesan', '<div class="alert with-close alert-success" role="alert">Berhasi memperbaharui ' . $diperbaharui . ' data</div>');
        redirect('upnilai');
    }
}
