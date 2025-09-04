<?php  if ( ! defined('BASEPATH')) exit('No direct script access allowed');
      
    if ( ! function_exists('sem_tapel'))
    {
        function sem_tapel($semid)
        {
            $tahun_awal = substr($semid,0,4);
            $tahun_akhir = $tahun_awal + 1;
            $sem = substr($semid,4);
            if($sem === '1'){
                $semester = "Ganjil";
            } else {
                $semester = "Genap";
            }
            return $tahun_awal.'/'.$tahun_akhir.' '.$semester;
        }
    }
      