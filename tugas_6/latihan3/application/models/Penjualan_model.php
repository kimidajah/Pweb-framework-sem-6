<?php
class Penjualan_model extends CI_Model {

    public function __construct(){
        parent::__construct();
    }

    public function find_barang_all(){
        return $this->db->get('barang')->result_array();
    }

    public function find_barang_id($id){
        return $this->db->get_where('barang', ['kdbrg' => $id])->row_array();
    }

    public function find_mpenjualan_all(){
        return $this->db->get('mpenjualan')->result_array();
    }

    public function find_mpenjualan_id($id){
        $this->db->select('mpenjualan.*, pelanggan.nama AS pelanggan');
        $this->db->from('mpenjualan');
        $this->db->join('pelanggan', 'pelanggan.nopel = mpenjualan.pelanggan'); // sesuaikan jika nama field beda
        $this->db->where('mpenjualan.nonota', $id);
        return $this->db->get()->row_array();
    }
    

    public function find_dpenjualan($id){
        return $this->db->query("
            SELECT d.nonota,
                   d.kdbrg,
                   b.nmbrg,
                   b.hargasat,
                   d.jumlah,
                   b.hargasat * d.jumlah AS subtotal 
            FROM mpenjualan m
            JOIN dpenjualan d ON m.nonota = d.nonota
            JOIN barang b ON d.kdbrg = b.kdbrg
            WHERE m.nonota = '$id'
        ")->result_array();
    }

    public function insert_penjualan($data){
        return $this->db->insert('mpenjualan', $data);
    }

    public function update($id, $data){
        $this->db->where('nonota', $id);
        return $this->db->update('mpenjualan', $data);
    }

    public function delete($id){
        $this->db->trans_start(); // mulai transaksi
        $this->db->where('nonota', $id);
        $this->db->delete('dpenjualan');
        $this->db->where('nonota', $id);
        $this->db->delete('mpenjualan');
        $this->db->trans_complete(); // selesai transaksi
    }
    public function insert_detail_penjualan($data){
        return $this->db->insert_batch('dpenjualan', $data);
    }
    
    public function update_penjualan($nonota, $totalitem, $totalharga) {
        $data = [
            'totalitem' => $totalitem,
            'totalharga' => $totalharga
        ];
    
        $this->db->where('nonota', $nonota);
        return $this->db->update('mpenjualan', $data); 
    }
    

    public function update_detail_penjualan($nonota, $barang_list) {
        foreach ($barang_list as $barang) {
            $this->db->where('nonota', $nonota);
            $this->db->where('kdbrg', $barang['kdbrg']);
            $this->db->update('dpenjualan', [
                'jumlah' => $barang['jumlah'],
                'subtotal' => $barang['subtotal']
            ]);
        }
    }
    public function hapus_detail($nonota) {
        $this->db->where('nonota', $nonota);
        return $this->db->delete('dpenjualan');
    }
    
}