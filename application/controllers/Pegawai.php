<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pegawai extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if ($this->session->userdata('role') != 'pegawai') {
            redirect('auth');
        }
        $this->load->model('Absensi_model');
        $this->load->model('User_model');
    }

    public function index() {
        $data['title'] = 'Absensi Pegawai';
        $data['page_title'] = 'Dashboard Pegawai';
        $user_id = $this->session->userdata('user_id');
        $today = date('Y-m-d');
        
        $data['absensi_hari_ini'] = $this->Absensi_model->get_absensi_hari_ini($user_id, $today);
        // Limit riwayat to 3 for dashboard
        $data['riwayat'] = $this->Absensi_model->get_riwayat_by_user($user_id, 3);

        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar');
        $this->load->view('layout/topbar');
        $this->load->view('pegawai/dashboard', $data);
        $this->load->view('layout/footer');
    }

    public function riwayat() {
        $data['title'] = 'Riwayat Absensi';
        $data['page_title'] = 'Riwayat Absensi Saya';
        $user_id = $this->session->userdata('user_id');
        
        // Fetch all history
        $data['riwayat'] = $this->Absensi_model->get_riwayat_by_user($user_id);

        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar');
        $this->load->view('layout/topbar');
        $this->load->view('pegawai/riwayat', $data);
        $this->load->view('layout/footer');
    }

    public function submit_absensi() {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        }

        $user_id = $this->session->userdata('user_id');
        $lat = $this->input->post('lat');
        $lng = $this->input->post('lng');
        $today = date('Y-m-d');
        $now = date('H:i:s');

        // Batas waktu
        $limit_masuk = "09:00:00";
        $limit_pulang = "18:00:00";

        // Cek status absensi hari ini
        $existing = $this->Absensi_model->get_absensi_hari_ini($user_id, $today);

        if (!$existing) {
            // Absen Masuk
            if ($now > $limit_masuk) {
                echo json_encode(['status' => 'error', 'message' => 'Batas waktu absen masuk (09:00) sudah lewat. Anda tidak bisa absen masuk.']);
                return;
            }
            $data = [
                'id_pegawai' => $user_id,
                'tanggal' => $today,
                'jam_masuk' => $now,
                'lat_masuk' => $lat,
                'lng_masuk' => $lng,
            ];
            $this->Absensi_model->insert_absensi($data);
            echo json_encode(['status' => 'success', 'message' => 'Absen MASUK berhasil!', 'type' => 'masuk']);
        } else if ($existing['jam_pulang'] == NULL) {
            // Absen Pulang
            if ($now > $limit_pulang) {
                echo json_encode(['status' => 'error', 'message' => 'Batas waktu absen pulang (18:00) sudah lewat. Anda tidak bisa absen pulang.']);
                return;
            }
            $data = [
                'jam_pulang' => $now,
                'lat_pulang' => $lat,
                'lng_pulang' => $lng,
            ];
            $this->Absensi_model->update_absensi($existing['id'], $data);
            echo json_encode(['status' => 'success', 'message' => 'Absen PULANG berhasil!', 'type' => 'pulang']);
        } else {
            // Sudah selesai
            echo json_encode(['status' => 'error', 'message' => 'Anda sudah menyelesaikan absensi hari ini.']);
        }
    }

    public function profil() {
        $data['title'] = 'Profil Saya';
        $data['page_title'] = 'Profil Saya';
        $user_id = $this->session->userdata('user_id');
        $data['user'] = $this->User_model->get_user_by_id($user_id);

        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar');
        $this->load->view('layout/topbar');
        $this->load->view('pegawai/profil', $data);
        $this->load->view('layout/footer');
    }

    public function pengaturan() {
        $data['title'] = 'Pengaturan Akun';
        $data['page_title'] = 'Pengaturan Akun';
        $user_id = $this->session->userdata('user_id');
        $data['user'] = $this->User_model->get_user_by_id($user_id);

        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar');
        $this->load->view('layout/topbar');
        $this->load->view('pegawai/pengaturan', $data);
        $this->load->view('layout/footer');
    }

    public function update_password() {
        $user_id = $this->session->userdata('user_id');
        $old_pass = $this->input->post('old_password');
        $new_pass = $this->input->post('new_password');
        $conf_pass = $this->input->post('confirm_password');

        $user = $this->User_model->get_user_by_id($user_id);

        if (!password_verify($old_pass, $user['password'])) {
            $this->session->set_flashdata('error', 'Password lama salah!');
            redirect('pegawai/pengaturan');
        }

        if ($new_pass !== $conf_pass) {
            $this->session->set_flashdata('error', 'Konfirmasi password tidak cocok!');
            redirect('pegawai/pengaturan');
        }

        $hash = password_hash($new_pass, PASSWORD_BCRYPT);
        $this->User_model->update_user($user_id, ['password' => $hash]);
        $this->session->set_flashdata('success', 'Password berhasil diubah!');
        redirect('pegawai/pengaturan');
    }

    public function update_foto() {
        $user_id = $this->session->userdata('user_id');
        
        $config['upload_path']          = './assets/uploads/profil/';
        $config['allowed_types']        = 'gif|jpg|png|jpeg';
        $config['max_size']             = 2048; // 2MB
        $config['file_name']            = 'profil_' . $user_id . '_' . time();

        $this->load->library('upload', $config);

        if (!$this->upload->do_upload('foto')) {
            $error = $this->upload->display_errors();
            $this->session->set_flashdata('error', $error);
            redirect('pegawai/pengaturan');
        } else {
            $data = $this->upload->data();
            $file_name = $data['file_name'];

            // Update DB
            $this->User_model->update_user($user_id, ['foto' => $file_name]);
            
            // Update Session (Optional, if session stores foto)
            $this->session->set_userdata('foto', $file_name);

            $this->session->set_flashdata('success', 'Foto profil berhasil diperbarui!');
            redirect('pegawai/pengaturan');
        }
    }
}
