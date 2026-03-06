<?php
defined('BASEPATH') OR exit('No direct script access allowed');

#[AllowDynamicProperties]
class Laporan extends CI_Controller {

    public function __construct() {
        parent::__construct();
        if ($this->session->userdata('role') != 'admin') {
            redirect('auth');
        }
        $this->load->model('Absensi_model');
        $this->load->model('User_model');
    }

    private function generate_full_report($start_date, $end_date, $user_id) {
        $raw_laporan = $this->Absensi_model->get_filtered_absensi($start_date, $end_date, $user_id);
        
        // Indexing for faster lookup
        $absensi_map = [];
        foreach($raw_laporan as $row) {
            $absensi_map[$row['tanggal'] . '_' . $row['id_pegawai']] = $row;
        }

        $full_laporan = [];
        $begin = new DateTime($start_date);
        $end = new DateTime($end_date);
        $end->modify('+1 day'); // Include end date

        $interval = DateInterval::createFromDateString('1 day');
        $period = new DatePeriod($begin, $interval, $end);

        // Determine target pegawai
        if ($user_id) {
            $p = $this->User_model->get_user_by_id($user_id);
            $target_pegawai = $p ? [$p] : [];
        } else {
            $target_pegawai = $this->User_model->get_all_pegawai();
        }

        foreach ($period as $dt) {
            $curr_date = $dt->format('Y-m-d');
            
            // Skip future dates if needed? 
            // User requirement doesn't say. But "Tidak Hadir" for tomorrow is weird.
            // Let's assume report is up to today or selected end date.
            // If end_date is future, it will show Red. That's acceptable for "Plan" or just reality.
            // But usually we stop at "today" if end_date > today.
            if ($curr_date > date('Y-m-d')) continue;

            foreach ($target_pegawai as $p) {
                $key = $curr_date . '_' . $p['id'];
                
                if (isset($absensi_map[$key])) {
                    $row = $absensi_map[$key];
                    // Logic Status
                    if ($row['jam_pulang']) {
                        // Check In & Check Out -> Biru (Hadir)
                        $row['status_text'] = 'Hadir';
                        $row['status_class'] = 'bg-primary'; 
                    } else {
                        // Check In Only
                        $today = date('Y-m-d');
                        $now = date('H:i:s');
                        if ($row['tanggal'] == $today && $now < "18:00:00") {
                            $row['status_text'] = 'Belum Pulang';
                            $row['status_class'] = 'bg-warning text-dark';
                        } else {
                            $row['status_text'] = 'Hadir Tidak Lengkap';
                            $row['status_class'] = 'bg-danger';
                        }
                    }
                    $full_laporan[] = $row;
                } else {
                    // Tidak CI/CO -> Merah (Alpa)
                    $full_laporan[] = [
                        'tanggal' => $curr_date,
                        'nama' => $p['nama'],
                        'nip' => $p['nip'],
                        'jam_masuk' => '-',
                        'jam_pulang' => '-',
                        'lat_masuk' => null,
                        'lng_masuk' => null,
                        'lat_pulang' => null,
                        'lng_pulang' => null,
                        'status_text' => 'Alpa',
                        'status_class' => 'bg-danger'
                    ];
                }
            }
        }
        
        // Sort by Date DESC
        usort($full_laporan, function($a, $b) {
            return strtotime($b['tanggal']) - strtotime($a['tanggal']);
        });

        return $full_laporan;
    }

    public function index() {
        $data['title'] = 'Laporan Absensi';
        $data['page_title'] = 'Laporan & Rekapitulasi';
        
        $start_date = $this->input->get('start_date') ?? date('Y-m-01');
        $end_date = $this->input->get('end_date') ?? date('Y-m-d');
        $user_id = $this->input->get('user_id');

        $data['start_date'] = $start_date;
        $data['end_date'] = $end_date;
        $data['selected_user'] = $user_id;
        
        $data['pegawai'] = $this->User_model->get_all_pegawai();
        $data['laporan'] = $this->generate_full_report($start_date, $end_date, $user_id);

        $this->load->view('layout/header', $data);
        $this->load->view('layout/sidebar');
        $this->load->view('layout/topbar');
        $this->load->view('admin/laporan/index', $data);
        $this->load->view('layout/footer');
    }

    public function export() {
        $start_date = $this->input->get('start_date');
        $end_date = $this->input->get('end_date');
        $user_id = $this->input->get('user_id');

        $laporan = $this->generate_full_report($start_date, $end_date, $user_id);

        header("Content-type: application/vnd-ms-excel");
        header("Content-Disposition: attachment; filename=Laporan_Absensi_".date('Ymd').".xls");

        echo "<table border='1'>";
        echo "<thead>
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>NIP</th>
                    <th>Nama</th>
                    <th>Status</th>
                    <th>Jam Masuk</th>
                    <th>Jam Pulang</th>
                    <th>Lokasi Masuk (Lat, Lng)</th>
                    <th>Lokasi Pulang (Lat, Lng)</th>
                </tr>
              </thead>";
        echo "<tbody>";
        $no = 1;
        foreach ($laporan as $row) {
            $status_color = ($row['status_text'] == 'Hadir') ? 'Blue' : (($row['status_text'] == 'Alpa') ? 'Red' : (($row['status_text'] == 'Hadir Tidak Lengkap') ? 'Orange' : 'Yellow'));
            
            echo "<tr>";
            echo "<td>".$no++."</td>";
            echo "<td>".$row['tanggal']."</td>";
            echo "<td>'".$row['nip']."</td>";
            echo "<td>".$row['nama']."</td>";
            echo "<td>".$row['status_text']."</td>";
            echo "<td>".$row['jam_masuk']."</td>";
            echo "<td>".($row['jam_pulang'] ?? '-')."</td>";
            echo "<td>".($row['lat_masuk'] ? $row['lat_masuk'].", ".$row['lng_masuk'] : '-')."</td>";
            echo "<td>".($row['lat_pulang'] ? $row['lat_pulang'].", ".$row['lng_pulang'] : '-')."</td>";
            echo "</tr>";
        }
        echo "</tbody>";
        echo "</table>";
    }
}
