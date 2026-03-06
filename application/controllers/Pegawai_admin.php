<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[AllowDynamicProperties]
class Pegawai_admin extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if ($this->session->userdata('role') != 'admin') {
            redirect('auth');
        }
        $this->load->model('User_model');
    }

    public function index() {
        $data['title'] = 'Data Pegawai';
        $data['page_title'] = 'Manajemen Pegawai';
        $data['pegawai'] = $this->User_model->get_all_pegawai();

        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar');
        $this->load->view('layout/topbar');
        $this->load->view('admin/pegawai/index', $data);
        $this->load->view('layout/footer');
    }

    public function store() {
        $data = [
            'nip' => $this->input->post('nip'),
            'nama' => $this->input->post('nama'),
            'jabatan' => $this->input->post('jabatan'),
            'username' => $this->input->post('username'),
            'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
            'role' => 'pegawai'
        ];

        if ($this->User_model->insert_user($data)) {
            $this->session->set_flashdata('success', 'Data pegawai berhasil ditambahkan');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambahkan pegawai');
        }
        redirect('admin/pegawai');
    }

    public function update() {
        $id = $this->input->post('id');
        $data = [
            'nip' => $this->input->post('nip'),
            'nama' => $this->input->post('nama'),
            'jabatan' => $this->input->post('jabatan'),
            'username' => $this->input->post('username')
        ];

        // Only update password if provided
        $password = $this->input->post('password');
        if (!empty($password)) {
            $data['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        if ($this->User_model->update_user($id, $data)) {
            $this->session->set_flashdata('success', 'Data pegawai berhasil diperbarui');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui pegawai');
        }
        redirect('admin/pegawai');
    }

    public function delete($id) {
        if ($this->User_model->delete_user($id)) {
            $this->session->set_flashdata('success', 'Data pegawai berhasil dihapus');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus pegawai');
        }
        redirect('admin/pegawai');
    }
}
