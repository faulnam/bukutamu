<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Guestbook Controller
 * 
 * Controller untuk menangani halaman publik buku tamu
 * Semua pengunjung dapat mengakses dan mengisi form buku tamu
 * 
 * @package    Aplikasi Buku Tamu
 * @subpackage Controllers
 * @category   Controller
 * @author     Your Name
 * @version    1.0
 */
class Guestbook extends CI_Controller {

    /**
     * Constructor
     * Load semua dependencies yang diperlukan
     */
    public function __construct()
    {
        parent::__construct();
        
        // Load model untuk akses database
        $this->load->model('guest_model');
        
        // Load helper untuk URL dan Form
        $this->load->helper(['url', 'form']);
        
        // Load library untuk validasi form
        $this->load->library('form_validation');
    }

    /**
     * Halaman utama - Menampilkan form buku tamu
     * 
     * URL: /guestbook atau /index.php/guestbook
     * Method: GET
     * Access: Public (semua orang bisa akses)
     * 
     * Menampilkan form untuk pengunjung mengisi nama, email, dan pesan
     */
    public function index()
    {
        // Tampilkan view form buku tamu
        $this->load->view('guest_form');
    }

    /**
     * Proses submit form buku tamu
     * 
     * URL: /guestbook/submit atau /index.php/guestbook/submit
     * Method: POST
     * Access: Public
     * 
     * Memvalidasi input dan menyimpan data ke database
     * Jika validasi gagal, tampilkan kembali form dengan pesan error
     * Jika berhasil, redirect ke halaman form dengan pesan sukses
     */
    public function submit()
    {
        // ========================================
        // Set aturan validasi untuk setiap field
        // ========================================
        
        // Validasi Nama (wajib, maksimal 200 karakter)
        $this->form_validation->set_rules('name', 'Nama', 'trim|required|max_length[200]', [
            'required' => 'Nama harus diisi',
            'max_length' => 'Nama maksimal 200 karakter'
        ]);
        
        // Validasi Email (opsional, tapi jika diisi harus valid, maksimal 200 karakter)
        $this->form_validation->set_rules('email', 'Email', 'trim|valid_email|max_length[200]', [
            'valid_email' => 'Format email tidak valid',
            'max_length' => 'Email maksimal 200 karakter'
        ]);
        
        // Validasi Pesan (wajib)
        $this->form_validation->set_rules('message', 'Pesan', 'trim|required', [
            'required' => 'Pesan harus diisi'
        ]);

        // ========================================
        // Cek apakah validasi berhasil
        // ========================================
        if ($this->form_validation->run() === FALSE) {
            // Validasi gagal - tampilkan kembali form dengan pesan error
            // Error akan otomatis ditampilkan di view menggunakan form_error()
            $this->load->view('guest_form');
            return;
        }

        // ========================================
        // Validasi berhasil - simpan data ke database
        // ========================================
        
        // Ambil data dari form dengan XSS filtering
        $data = [
            'name' => $this->input->post('name', true),    // true = XSS clean
            'email' => $this->input->post('email', true),
            'message' => $this->input->post('message', true),
        ];

        // Simpan ke database melalui model
        $insert_id = $this->guest_model->insert_entry($data);

        // Set pesan sukses menggunakan flashdata (hanya muncul sekali)
        $this->session->set_flashdata('success', 'Terima kasih! Pesan Anda telah berhasil disimpan.');
        
        // Redirect kembali ke halaman form
        redirect('guestbook');
    }
}
