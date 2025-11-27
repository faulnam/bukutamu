<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Guest_model
 * 
 * Model untuk mengelola data buku tamu
 * Berisi fungsi-fungsi untuk insert, menampilkan, dan export data tamu
 * 
 * @package    Aplikasi Buku Tamu
 * @subpackage Models
 * @category   Model
 * @author     Your Name
 * @version    1.0
 */
class Guest_model extends CI_Model {

    /**
     * Nama tabel database
     * @var string
     */
    protected $table = 'guestbook_entries';

    /**
     * Constructor
     * Memanggil constructor parent class
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Menyimpan data tamu baru ke database
     * 
     * @param array $data Data tamu yang akan disimpan
     *                    Format: ['name' => string, 'email' => string, 'message' => string]
     * @return int ID dari entri yang baru disimpan
     * 
     * Contoh penggunaan:
     * $data = [
     *     'name' => 'John Doe',
     *     'email' => 'john@example.com',
     *     'message' => 'Terima kasih!'
     * ];
     * $id = $this->guest_model->insert_entry($data);
     */
    public function insert_entry($data)
    {
        // Siapkan data yang akan diinsert
        $insert = [
            'name' => $data['name'],
            'email' => !empty($data['email']) ? $data['email'] : null, // Email bersifat opsional
            'message' => $data['message'],
            'created_at' => date('Y-m-d H:i:s') // Timestamp otomatis
        ];

        // Insert ke database
        $this->db->insert($this->table, $insert);
        
        // Kembalikan ID yang baru di-insert
        return $this->db->insert_id();
    }

    /**
     * Mengambil semua data tamu dengan filter opsional berdasarkan tanggal
     * 
     * @param array $filter Filter berdasarkan tanggal (opsional)
     *                      Format: ['start_date' => 'YYYY-MM-DD', 'end_date' => 'YYYY-MM-DD']
     * @return array Array berisi semua entri yang sesuai dengan filter
     * 
     * Contoh penggunaan:
     * // Tanpa filter (ambil semua data)
     * $all_entries = $this->guest_model->get_entries();
     * 
     * // Dengan filter tanggal
     * $filtered = $this->guest_model->get_entries([
     *     'start_date' => '2025-01-01',
     *     'end_date' => '2025-12-31'
     * ]);
     */
    public function get_entries($filter = [])
    {
        // Filter berdasarkan tanggal mulai (jika ada)
        if (!empty($filter['start_date'])) {
            $this->db->where('created_at >=', $filter['start_date'].' 00:00:00');
        }
        
        // Filter berdasarkan tanggal akhir (jika ada)
        if (!empty($filter['end_date'])) {
            $this->db->where('created_at <=', $filter['end_date'].' 23:59:59');
        }

        // Urutkan dari yang terbaru
        $this->db->order_by('created_at', 'DESC');
        
        // Ambil data dari database
        $query = $this->db->get($this->table);
        
        // Kembalikan hasil sebagai array
        return $query->result_array();
    }

    /**
     * Export data tamu ke format CSV
     * 
     * @param array $filter Filter berdasarkan tanggal (opsional)
     *                      Format sama dengan get_entries()
     * @return string Konten CSV dalam bentuk string
     * 
     * Contoh penggunaan:
     * $csv_content = $this->guest_model->export_csv([
     *     'start_date' => '2025-01-01',
     *     'end_date' => '2025-12-31'
     * ]);
     */
    public function export_csv($filter = [])
    {
        // Ambil data sesuai filter
        $entries = $this->get_entries($filter);
        
        // Buat file CSV di memory (tidak disimpan ke disk)
        $output = fopen('php://memory', 'w');
        
        // Tulis header kolom CSV
        fputcsv($output, ['ID', 'Nama', 'Email', 'Pesan', 'Tanggal Dibuat']);
        
        // Tulis setiap baris data
        foreach ($entries as $row) {
            fputcsv($output, [
                $row['id'], 
                $row['name'], 
                $row['email'], 
                $row['message'], 
                $row['created_at']
            ]);
        }
        
        // Reset pointer ke awal file
        rewind($output);
        
        // Baca semua konten CSV
        $csv = stream_get_contents($output);
        
        // Tutup file handle
        fclose($output);
        
        // Kembalikan konten CSV
        return $csv;
    }
}
