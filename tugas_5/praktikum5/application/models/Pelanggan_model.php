<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pelanggan_model extends CI_Model {

    // Mendapatkan semua data pelanggan
    public function get_all_pelanggan() {
        return $this->db->get('pelanggan')->result_array();
    }

    // Menyimpan data pelanggan baru
    public function insert_pelanggan($data) {
        $this->db->insert('pelanggan', $data);
    }

    // Mendapatkan data pelanggan berdasarkan kode pelanggan
    public function get_pelanggan_by_kd($kd) {
        return $this->db->get_where('pelanggan', ['nopel' => $kd])->row_array();
    }

    // Mengupdate data pelanggan
    public function update_pelanggan($kd, $data) {
        $this->db->where('nopel', $kd);
        $this->db->update('pelanggan', $data);
    }

    // Menghapus data pelanggan
    public function delete_pelanggan($kd) {
        $this->db->where('nopel', $kd);
        $this->db->delete('pelanggan');
    }
}
?>
