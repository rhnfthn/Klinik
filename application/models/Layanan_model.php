<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Layanan_model extends CI_Model {
    
    public function __construct() {
        parent::__construct();
        $this->load->database();
    }
    
    public function get_all_layanan() {
        return $this->db->get('layanan')->result();
    }
    
    public function get_layanan_by_id($id) {
        return $this->db->get_where('layanan', ['id' => $id])->row();
    }
    
    public function add_layanan($data) {
        return $this->db->insert('layanan', $data);
    }
    
    public function update_layanan($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('layanan', $data);
    }
    
    public function delete_layanan($id) {
        $this->db->where('id', $id);
        return $this->db->delete('layanan');
    }
} 