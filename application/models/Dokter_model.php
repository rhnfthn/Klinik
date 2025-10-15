<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dokter_model extends CI_Model {
    
    public function __construct() {
        parent::__construct();
        $this->load->database();
    }
    
    public function get_all_dokter() {
        return $this->db->get('dokter')->result();
    }
    
    public function get_dokter_by_id($id) {
        return $this->db->get_where('dokter', ['id' => $id])->row();
    }
    
    public function add_dokter($data) {
        return $this->db->insert('dokter', $data);
    }
    
    public function update_dokter($id, $data) {
        $this->db->where('id', $id);
        return $this->db->update('dokter', $data);
    }
    
    public function delete_dokter($id) {
        $this->db->where('id', $id);
        return $this->db->delete('dokter');
    }
} 