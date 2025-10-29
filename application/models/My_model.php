<?php 

    class My_model extends CI_Model{

        function ambildata($table){
            return $this->db->get($table);
        }

        function tambahdata($data,$table){
            $this->db->insert($table,$data);
        }

        function ambilId($data,$where){
            return $this->db->get_where($data,$where);
        }

        function updatedata($where,$data,$table){
            $this->db->where($where);
            $this->db->ipdates($table,$data);
        }

        function hapusdata($where,$table){
            $this->db->where($where);
            $this->db->delete($table);
        }

    }

?>