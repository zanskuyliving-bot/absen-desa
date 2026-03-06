<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Absensi_model extends CI_Model {

    public function insert_absensi($data) {
        return $this->db->insert('absensi', $data);
    }

    public function update_absensi($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('absensi', $data);
    }

    public function get_absensi_hari_ini($id_pegawai, $tanggal) {
        return $this->db->get_where('absensi', [
            'id_pegawai' => $id_pegawai, 
            'tanggal' => $tanggal
        ])->row_array();
    }

    public function get_riwayat_by_user($id_pegawai, $limit = null) {
        $this->db->order_by('tanggal', 'DESC');
        if ($limit) {
            $this->db->limit($limit);
        }
        return $this->db->get_where('absensi', ['id_pegawai' => $id_pegawai])->result_array();
    }

    public function get_filtered_absensi($start_date, $end_date, $user_id = null) {
        $this->db->select('absensi.*, users.nama, users.nip');
        $this->db->from('absensi');
        $this->db->join('users', 'users.id = absensi.id_pegawai');
        
        if($start_date) {
            $this->db->where('absensi.tanggal >=', $start_date);
        }
        if($end_date) {
            $this->db->where('absensi.tanggal <=', $end_date);
        }
        if($user_id) {
            $this->db->where('absensi.id_pegawai', $user_id);
        }
        
        $this->db->order_by('absensi.tanggal', 'DESC');
        $this->db->order_by('absensi.jam_masuk', 'DESC');
        return $this->db->get()->result_array();
    }
}
