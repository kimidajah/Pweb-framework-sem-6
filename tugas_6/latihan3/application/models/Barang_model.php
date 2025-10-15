<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Barang_model extends CI_Model {

    // Mengambil semua data barang
    public function get_all_barang()
    {
        return $this->db->get('barang')->result_array();
    }

    // Method untuk mendapatkan data barang berdasarkan kode barang
    public function get_barang_by_kdbrg($kdbrg)
    {
        $this->db->where('kdbrg', $kdbrg);
        $query = $this->db->get('barang');
        return $query->row_array();  // Mengembalikan satu baris data barang
    }

    // Menambahkan data barang
    public function insert_barang($data)
    {
        $this->db->insert('barang', $data);
    }

    // Method untuk mengupdate data barang
    public function update_barang($data)
    {
        $this->db->where('kdbrg', $data['kdbrg']);
        $this->db->update('barang', $data);  // Update data barang berdasarkan kdbrg
    }

    // Menghapus data barang
    public function delete_barang($kdbrg)
    {
        $this->db->where('kdbrg', $kdbrg);
        $this->db->delete('barang');
    }

    
}

