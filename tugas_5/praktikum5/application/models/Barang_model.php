<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Barang_model extends CI_Model {

    // Mengambil semua data barang
    public function get_all_barang() {
        $query = $this->db->get('barang'); // Gantilah 'barang' dengan nama tabel yang sesuai
        return $query->result_array();
    }

    // Mengambil data barang berdasarkan kdbrg
    public function get_barang_by_id($kdbrg) {
        $query = $this->db->get_where('barang', array('kdbrg' => $kdbrg)); // Gantilah 'barang' dengan nama tabel yang sesuai
        return $query->row_array(); // Mengambil satu data berdasarkan kdbrg
    }

    // Menambahkan barang baru
    public function insert_barang($data) {
        $this->db->insert('barang', $data); // Gantilah 'barang' dengan nama tabel yang sesuai
    }

    public function update_barang($kdbrg, $data) {
        // Update barang berdasarkan kode barang (kdbrg)
        $this->db->where('kdbrg', $kdbrg);  // Menggunakan kdbrg, bukan id
        $this->db->update('barang', $data);
    }
    
    
    // Menghapus barang berdasarkan kdbrg
    public function delete_barang($kdbrg) {
        $this->db->where('kdbrg', $kdbrg); // Menggunakan kdbrg sebagai acuan
        $this->db->delete('barang'); // Gantilah 'barang' dengan nama tabel yang sesuai
    }
}
