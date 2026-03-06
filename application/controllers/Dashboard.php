<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if ($this->session->userdata('role') != 'admin') {
            redirect('auth');
        }
        $this->load->model('User_model');
        $this->load->model('Absensi_model');
    }

    public function index() {
        $data['title'] = 'Dashboard Admin';
        $data['page_title'] = 'Dashboard Overview';
        
        // Statistik
        $data['total_pegawai'] = $this->db->where('role', 'pegawai')->count_all_results('users');
        $data['hadir_hari_ini'] = $this->db->where('tanggal', date('Y-m-d'))->count_all_results('absensi');
        
        // Data Absensi Terbaru (Limit 5)
        $this->db->select('absensi.*, users.nama, users.foto');
        $this->db->from('absensi');
        $this->db->join('users', 'users.id = absensi.id_pegawai');
        $this->db->order_by('absensi.created_at', 'DESC');
        $this->db->limit(5);
        $data['absensi_terbaru'] = $this->db->get()->result_array();

        // Data Absensi Hari Ini untuk Peta
        $this->db->select('absensi.*, users.nama, users.foto');
        $this->db->from('absensi');
        $this->db->join('users', 'users.id = absensi.id_pegawai');
        $this->db->where('tanggal', date('Y-m-d'));
        $data['absensi_hari_ini'] = $this->db->get()->result_array();

        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar');
        $this->load->view('layout/topbar');
        $this->load->view('admin/dashboard', $data);
        $this->load->view('layout/footer');
    }

    public function tambah_pegawai() {
        $data = [
            'nip' => $this->input->post('nip'),
            'nama' => $this->input->post('nama'),
            'jabatan' => $this->input->post('jabatan'),
            'username' => $this->input->post('username'),
            'password' => password_hash($this->input->post('password'), PASSWORD_BCRYPT),
            'role' => 'pegawai'
        ];
        $this->User_model->insert_user($data);
        redirect('dashboard');
    }

    public function hapus_pegawai($id) {
        $this->User_model->delete_user($id);
        redirect('dashboard');
    }

    public function export_excel() {
        $absensi = $this->Absensi_model->get_all_absensi_join_user();
        
        header("Content-type: application/vnd-ms-excel");
        header("Content-Disposition: attachment; filename=Laporan_Absensi_".date('Y-m-d').".xls");
        
        echo "<table border='1'>";
        echo "<tr><th>Tanggal</th><th>NIP</th><th>Nama</th><th>Jam Masuk</th><th>Lokasi Masuk</th><th>Jam Pulang</th><th>Lokasi Pulang</th></tr>";
        foreach ($absensi as $row) {
            echo "<tr>";
            echo "<td>{$row['tanggal']}</td>";
            echo "<td>{$row['nip']}</td>";
            echo "<td>{$row['nama']}</td>";
            echo "<td>{$row['jam_masuk']}</td>";
            echo "<td>{$row['lat_masuk']}, {$row['lng_masuk']}</td>";
            echo "<td>{$row['jam_pulang']}</td>";
            echo "<td>{$row['lat_pulang']}, {$row['lng_pulang']}</td>";
            echo "</tr>";
        }
        echo "</table>";
    }

    // --- Profil & Pengaturan for Admin ---

    public function profil() {
        $data['title'] = 'Profil Admin';
        $data['page_title'] = 'Profil Saya';
        $user_id = $this->session->userdata('user_id');
        $data['user'] = $this->User_model->get_user_by_id($user_id);

        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar');
        $this->load->view('layout/topbar');
        $this->load->view('admin/profil', $data);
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
        $this->load->view('admin/pengaturan', $data);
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
            redirect('admin/pengaturan');
        }

        if ($new_pass !== $conf_pass) {
            $this->session->set_flashdata('error', 'Konfirmasi password tidak cocok!');
            redirect('admin/pengaturan');
        }

        $hash = password_hash($new_pass, PASSWORD_BCRYPT);
        $this->User_model->update_user($user_id, ['password' => $hash]);
        $this->session->set_flashdata('success', 'Password berhasil diubah!');
        redirect('admin/pengaturan');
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
            redirect('admin/pengaturan');
        } else {
            $data = $this->upload->data();
            $file_name = $data['file_name'];

            // Update DB
            $this->User_model->update_user($user_id, ['foto' => $file_name]);

            // Update Session (Optional, if session stores foto)
            $this->session->set_userdata('foto', $file_name);
            
            $this->session->set_flashdata('success', 'Foto profil berhasil diperbarui!');
            redirect('admin/pengaturan');
        }
    }
}
