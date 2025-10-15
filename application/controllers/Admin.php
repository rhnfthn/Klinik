<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->model(['User_model', 'Dokter_model', 'Layanan_model', 'Reservasi_model']);
        $this->load->library(['session', 'upload']);
        $this->load->helper(['url', 'file']);
        
        if(!$this->session->userdata('logged_in') || $this->session->userdata('role') != 'admin') {
            redirect('auth');
        }
    }
    
    public function dashboard() {
        $data['stats'] = $this->Reservasi_model->get_dashboard_stats();
        $data['reservasi'] = $this->Reservasi_model->get_all_reservasi();
        $this->load->view('admin/dashboard', $data);
    }
    
    public function dokter() {
        $data['dokter'] = $this->Dokter_model->get_all_dokter();
        $this->load->view('admin/dokter', $data);
    }
    
    public function add_dokter() {
        if ($this->input->server('REQUEST_METHOD') === 'POST') {
            // Buat direktori jika belum ada
            $upload_path = './uploads/dokter/';
            if (!is_dir($upload_path)) {
                mkdir($upload_path, 0777, true);
            }
            
            $config['upload_path'] = $upload_path;
            $config['allowed_types'] = 'gif|jpg|png|jpeg';
            $config['max_size'] = 2048;
            $config['encrypt_name'] = TRUE;
            
            $this->upload->initialize($config);
            
            if($this->upload->do_upload('gambar')) {
                $upload_data = $this->upload->data();
                $data = array(
                    'nama' => $this->input->post('nama'),
                    'spesialis' => $this->input->post('spesialis'),
                    'deskripsi' => $this->input->post('deskripsi'),
                    'gambar' => $upload_data['file_name']
                );
                
                if($this->Dokter_model->add_dokter($data)) {
                    $this->session->set_flashdata('success', 'Dokter berhasil ditambahkan');
                } else {
                    $this->session->set_flashdata('error', 'Gagal menambahkan dokter');
                }
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors());
            }
            
            redirect('admin/dokter');
        } else {
            $this->load->view('admin/add_dokter');
        }
    }
    
    public function layanan() {
        $data['layanan'] = $this->Layanan_model->get_all_layanan();
        $this->load->view('admin/layanan', $data);
    }
    
    public function add_layanan() {
        $data = array(
            'nama_layanan' => $this->input->post('nama_layanan'),
            'harga' => $this->input->post('harga'),
            'deskripsi' => $this->input->post('deskripsi')
        );
        
        if($this->Layanan_model->add_layanan($data)) {
            $this->session->set_flashdata('success', 'Layanan berhasil ditambahkan');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambahkan layanan');
        }
        
        redirect('admin/layanan');
    }
    
    public function edit_dokter($id) {
        $data['dokter'] = $this->Dokter_model->get_dokter_by_id($id);
        $this->load->view('admin/edit_dokter', $data);
    }
    
    public function update_dokter() {
        $id = $this->input->post('id');
        
        $upload_path = './uploads/dokter/';
        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0777, true);
        }
        
        $config['upload_path'] = $upload_path;
        $config['allowed_types'] = 'gif|jpg|png|jpeg';
        $config['max_size'] = 2048;
        $config['encrypt_name'] = TRUE;
        
        $this->upload->initialize($config);
        
        $data = array(
            'nama' => $this->input->post('nama'),
            'spesialis' => $this->input->post('spesialis'),
            'deskripsi' => $this->input->post('deskripsi')
        );
        
        if(!empty($_FILES['gambar']['name'])) {
            if($this->upload->do_upload('gambar')) {
                $upload_data = $this->upload->data();
                $data['gambar'] = $upload_data['file_name'];
                
                // Hapus gambar lama jika ada
                $old_gambar = $this->Dokter_model->get_dokter_by_id($id)->gambar;
                if($old_gambar && file_exists($upload_path . $old_gambar)) {
                    unlink($upload_path . $old_gambar);
                }
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors());
                redirect('admin/dokter');
            }
        }
        
        if($this->Dokter_model->update_dokter($id, $data)) {
            $this->session->set_flashdata('success', 'Dokter berhasil diupdate');
        } else {
            $this->session->set_flashdata('error', 'Gagal mengupdate dokter');
        }
        
        redirect('admin/dokter');
    }
    
    public function delete_dokter($id) {
        $dokter = $this->Dokter_model->get_dokter_by_id($id);
        if($dokter) {
            // Hapus gambar dari folder uploads
            $upload_path = './uploads/dokter/';
            if($dokter->gambar && file_exists($upload_path . $dokter->gambar)) {
                unlink($upload_path . $dokter->gambar);
            }
            
            if($this->Dokter_model->delete_dokter($id)) {
                $this->session->set_flashdata('success', 'Dokter berhasil dihapus');
            } else {
                $this->session->set_flashdata('error', 'Gagal menghapus dokter');
            }
        } else {
            $this->session->set_flashdata('error', 'Dokter tidak ditemukan');
        }
        
        redirect('admin/dokter');
    }
    
    public function reservasi() {
        $data['reservasi'] = $this->Reservasi_model->get_all_reservasi();
        $this->load->view('admin/reservasi', $data);
    }

    public function delete_reservasi($id) {
        if($this->Reservasi_model->delete_reservasi($id)) {
            $this->session->set_flashdata('success', 'Reservasi berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus reservasi');
        }
        redirect('admin/reservasi');
    }
    
    public function update_status_reservasi($id, $status) {
        if($this->Reservasi_model->update_status($id, $status)) {
            $this->session->set_flashdata('success', 'Status reservasi berhasil diupdate');
        } else {
            $this->session->set_flashdata('error', 'Gagal mengupdate status reservasi');
        }

        redirect('admin/reservasi');
    }

    public function edit_layanan($id) {
        $data['layanan'] = $this->Layanan_model->get_layanan_by_id($id);
        $this->load->view('admin/edit_layanan', $data);
    }

    public function update_layanan() {
        $id = $this->input->post('id');
        $data = array(
            'nama_layanan' => $this->input->post('nama_layanan'),
            'harga' => $this->input->post('harga'),
            'deskripsi' => $this->input->post('deskripsi')
        );

        if($this->Layanan_model->update_layanan($id, $data)) {
            $this->session->set_flashdata('success', 'Layanan berhasil diupdate');
        } else {
            $this->session->set_flashdata('error', 'Gagal mengupdate layanan');
        }

        redirect('admin/layanan');
    }

    public function delete_layanan($id) {
        if($this->Layanan_model->delete_layanan($id)) {
            $this->session->set_flashdata('success', 'Layanan berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus layanan');
        }

        redirect('admin/layanan');
    }
} 