<?php

class Banner_model extends CI_model {
    public function getAllBanner()
    {
        return $this->db->get_where('tbl_banner', array('show' => '1'))->result_array();
    }
}