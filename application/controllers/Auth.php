<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
    }

    public function index() {
        if ($this->session->userdata('user_id')) {
            $this->redirect_based_on_role();
        }
        $this->load->view('auth/login');
    }

    public function admin() {
        if ($this->session->userdata('user_id')) {
            $this->redirect_based_on_role();
        }
        $this->load->view('auth/login_admin');
    }

    public function login() {
        $this->_process_login('pegawai');
    }

    public function login_admin() {
        $this->_process_login('admin');
    }

    private function _process_login($required_role) {
        $username = $this->input->post('username');
        $password = $this->input->post('password');

        $user = $this->User_model->get_user_by_username($username);

        if ($user) {
            // Verify password
            if (password_verify($password, $user['password'])) {
                
                // Enforce Role Check
                if ($user['role'] !== $required_role) {
                    $error_msg = ($required_role == 'admin') 
                        ? 'Akun ini bukan akun Admin!' 
                        : 'Admin harus login melalui portal Admin!';
                    
                    // Allow admin to login via user page? Maybe not, request said "different form".
                    // Let's be strict.
                    if ($required_role == 'admin' && $user['role'] != 'admin') {
                        $this->session->set_flashdata('error', 'Akses ditolak! Anda bukan Admin.');
                        redirect('auth/admin');
                        return;
                    }
                    
                    // If Admin tries to login via Pegawai page, maybe redirect them to Admin page or just allow it?
                    // Usually better to redirect.
                    if ($required_role == 'pegawai' && $user['role'] == 'admin') {
                         $this->session->set_flashdata('error', 'Admin silakan login di Portal Admin.');
                         redirect('auth/admin');
                         return;
                    }
                }

                $this->set_session($user);
            } else {
                $this->session->set_flashdata('error', 'Password salah!');
                if ($required_role == 'admin') {
                    redirect('auth/admin');
                } else {
                    redirect('auth');
                }
            }
        } else {
            $this->session->set_flashdata('error', 'Username tidak ditemukan!');
            if ($required_role == 'admin') {
                redirect('auth/admin');
            } else {
                redirect('auth');
            }
        }
    }

    public function lupa_password() {
        $this->load->view('auth/lupa_password');
    }

    private function set_session($user) {
        $data = [
            'user_id' => $user['id'],
            'username' => $user['username'],
            'nama' => $user['nama'],
            'role' => $user['role'],
            'logged_in' => TRUE
        ];
        $this->session->set_userdata($data);
        $this->redirect_based_on_role();
    }

    private function redirect_based_on_role() {
        if ($this->session->userdata('role') == 'admin') {
            redirect('dashboard');
        } else {
            redirect('pegawai');
        }
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('auth');
    }
}
