<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library('session');
        $this->load->helper('url');
    }
    
    public function index() {
        if($this->session->userdata('logged_in')) {
            redirect($this->session->userdata('role') . '/dashboard');
        }
        $this->load->view('auth/login');
    }
    
    public function login() {
        $username = $this->input->post('username');
        $password = $this->input->post('password');
        
        $user = $this->User_model->login($username, $password);
        
        if($user) {
            $user_data = array(
                'user_id' => $user->id,
                'username' => $user->username,
                'nama_lengkap' => $user->nama_lengkap,
                'role' => $user->role,
                'logged_in' => true
            );
            
            $this->session->set_userdata($user_data);
            redirect($user->role . '/dashboard');
        } else {
            $this->session->set_flashdata('error', 'Username atau password salah');
            redirect('auth');
        }
    }
    
    public function register() {
        $this->load->view('auth/register');
    }
    
    public function process_register() {
        $data = array(
            'username' => $this->input->post('username'),
            'password' => $this->input->post('password'),
            'nama_lengkap' => $this->input->post('nama_lengkap'),
            'role' => 'user'
        );
        
        if($this->User_model->register($data)) {
            $this->session->set_flashdata('success', 'Registrasi berhasil, silahkan login');
            redirect('auth');
        } else {
            $this->session->set_flashdata('error', 'Registrasi gagal');
            redirect('auth/register');
        }
    }
    
    public function logout() {
        $this->session->sess_destroy();
        redirect('auth');
    }
} 