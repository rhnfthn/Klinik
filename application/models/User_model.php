<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {
    
    public function __construct() {
        parent::__construct();
        $this->load->database();
    }
    
    public function login($username, $password) {
        $this->db->where('username', $username);
        $query = $this->db->get('users');
        
        if($query->num_rows() == 1) {
            $user = $query->row();
            if(password_verify($password, $user->password)) {
                return $user;
            }
        }
        return false;
    }
    
    public function register($data) {
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
        return $this->db->insert('users', $data);
    }
    
    public function get_user_by_id($id) {
        return $this->db->get_where('users', ['id' => $id])->row();
    }
} 