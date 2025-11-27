<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Admin Controller
 * 
 * Controller untuk menangani halaman admin buku tamu
 * Menampilkan daftar semua pesan, filter berdasarkan tanggal, dan export ke CSV
 * 
 * CATATAN KEAMANAN:
 * - Controller ini TIDAK menggunakan autentikasi (sesuai requirement)
 * - Untuk production, sebaiknya tambahkan sistem login/autentikasi
 * 
 * @package    Aplikasi Buku Tamu
 * @subpackage Controllers
 * @category   Controller
 * @author     Your Name
 * @version    1.0
 */
class Admin extends CI_Controller {

    /**
     * Constructor
     * Load semua dependencies yang diperlukan
     */
    public function __construct()
    {
        parent::__construct();
        
        // Load model untuk akses database
        $this->load->model('guest_model');
        
        // Load helper untuk URL dan download
        $this->load->helper(['url', 'download']);
    }

    /**
     * Halaman utama admin - Menampilkan daftar semua pesan
     * 
     * URL: /admin atau /index.php/admin
     * Method: GET
     * Access: Public (TIDAK ADA AUTENTIKASI - sesuai requirement)
     * 
     * Menampilkan tabel berisi semua pesan tamu dengan opsi filter berdasarkan tanggal
     * 
     * Query Parameters:
     * - start_date: Tanggal mulai (format: YYYY-MM-DD)
     * - end_date: Tanggal akhir (format: YYYY-MM-DD)
     * 
     * Contoh:
     * /admin?start_date=2025-01-01&end_date=2025-12-31
     */
    public function index()
    {
        // ========================================
        // Ambil filter dari query string (GET parameter)
        // ========================================
        $filter = [];
        $filter['start_date'] = $this->input->get('start_date'); // Tanggal mulai (opsional)
        $filter['end_date'] = $this->input->get('end_date');     // Tanggal akhir (opsional)

        // ========================================
        // Ambil data dari database sesuai filter
        // ========================================
        $data['entries'] = $this->guest_model->get_entries($filter);
        $data['filter'] = $filter; // Kirim filter ke view untuk keperluan form

        // ========================================
        // Tampilkan view admin list
        // ========================================
        $this->load->view('admin_list', $data);
    }

    /**
     * Export data tamu ke file CSV
     * 
     * URL: /admin/export_csv atau /index.php/admin/export_csv
     * Method: GET
     * Access: Public
     * 
     * Mengexport data tamu ke format CSV dan otomatis download
     * Mendukung filter berdasarkan tanggal (sama seperti halaman list)
     * 
     * Query Parameters:
     * - start_date: Tanggal mulai (format: YYYY-MM-DD)
     * - end_date: Tanggal akhir (format: YYYY-MM-DD)
     * 
     * Contoh:
     * /admin/export_csv?start_date=2025-01-01&end_date=2025-12-31
     * 
     * Output:
     * File CSV dengan nama: guestbook_export_YYYYMMDD_HHMMSS.csv
     */
    public function export_csv()
    {
        // ========================================
        // Ambil filter dari query string (GET parameter)
        // ========================================
        $filter = [];
        $filter['start_date'] = $this->input->get('start_date');
        $filter['end_date'] = $this->input->get('end_date');

        // ========================================
        // Generate konten CSV dari database
        // ========================================
        $csv = $this->guest_model->export_csv($filter);
        
        // ========================================
        // Buat nama file dengan timestamp
        // ========================================
        $filename = 'guestbook_export_'.date('Ymd_His').'.csv';

        // ========================================
        // Set header untuk download file CSV
        // ========================================
        $this->output
            ->set_content_type('text/csv')  // Set content type sebagai CSV
            ->set_header('Content-Disposition: attachment; filename="'.$filename.'"')  // Trigger download
            ->set_output($csv);  // Output konten CSV
    }
}
