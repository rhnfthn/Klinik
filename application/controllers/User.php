<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model(['User_model', 'Dokter_model', 'Layanan_model', 'Reservasi_model']);
        $this->load->library('session');
        $this->load->helper('url');
        
        if(!$this->session->userdata('logged_in') || $this->session->userdata('role') != 'user') {
            redirect('auth');
        }
    }
    
    public function dashboard() {
        $data['reservasi'] = $this->Reservasi_model->get_reservasi_by_user($this->session->userdata('user_id'));
        $this->load->view('user/dashboard', $data);
    }
    
    public function dokter() {
        $data['dokter'] = $this->Dokter_model->get_all_dokter();
        $this->load->view('user/dokter', $data);
    }
    
    public function reservasi() {
        $data['dokter'] = $this->Dokter_model->get_all_dokter();
        $data['layanan'] = $this->Layanan_model->get_all_layanan();
        $data['reservasi'] = $this->Reservasi_model->get_reservasi_by_user($this->session->userdata('user_id'));
        $this->load->view('user/reservasi', $data);
    }
    
    public function add_reservasi() {
        $data = array(
            'user_id' => $this->session->userdata('user_id'),
            'dokter_id' => $this->input->post('dokter_id'),
            'layanan_id' => $this->input->post('layanan_id'),
            'nama' => $this->input->post('nama'),
            'umur' => $this->input->post('umur'),
            'alamat' => $this->input->post('alamat'),
            'no_hp' => $this->input->post('no_hp'),
            'keluhan' => $this->input->post('keluhan'),
            'tanggal' => $this->input->post('tanggal'),
            'waktu' => $this->input->post('waktu')
        );
        
        if($this->Reservasi_model->add_reservasi($data)) {
            $this->session->set_flashdata('success', 'Reservasi berhasil ditambahkan');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambahkan reservasi');
        }
        
        redirect('user/reservasi');
    }
} 