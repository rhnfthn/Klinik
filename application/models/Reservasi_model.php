<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Reservasi_model extends CI_Model {
    
    public function __construct() {
        parent::__construct();
        $this->load->database();
    }
    
    public function get_all_reservasi() {
        $this->db->select('reservasi.*, users.nama_lengkap, dokter.nama as nama_dokter, layanan.nama_layanan');
        $this->db->from('reservasi');
        $this->db->join('users', 'users.id = reservasi.user_id');
        $this->db->join('dokter', 'dokter.id = reservasi.dokter_id');
        $this->db->join('layanan', 'layanan.id = reservasi.layanan_id');
        return $this->db->get()->result();
    }
    
    public function get_reservasi_by_user($user_id) {
        $this->db->select('reservasi.*, dokter.nama as nama_dokter, layanan.nama_layanan');
        $this->db->from('reservasi');
        $this->db->join('dokter', 'dokter.id = reservasi.dokter_id');
        $this->db->join('layanan', 'layanan.id = reservasi.layanan_id');
        $this->db->where('reservasi.user_id', $user_id);
        return $this->db->get()->result();
    }
    
    public function add_reservasi($data) {
        return $this->db->insert('reservasi', $data);
    }
    
    public function update_status($id, $status) {
        $this->db->where('id', $id);
        return $this->db->update('reservasi', ['status' => $status]);
    }
    
    public function delete_reservasi($id) {
        $this->db->where('id', $id);
        return $this->db->delete('reservasi');
    }
    
    public function get_dashboard_stats() {
        $stats = array();
        
        // Total reservasi
        $stats['total'] = $this->db->count_all('reservasi');
        
        // Reservasi diterima
        $this->db->where('status', 'diterima');
        $stats['diterima'] = $this->db->count_all_results('reservasi');
        
        // Reservasi menunggu
        $this->db->where('status', 'menunggu');
        $stats['menunggu'] = $this->db->count_all_results('reservasi');
        
        return $stats;
    }
} 