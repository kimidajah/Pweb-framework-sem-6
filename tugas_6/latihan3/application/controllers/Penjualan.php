<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Penjualan extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model("Penjualan_model");
    }

    public function index() {
        $data['daftar'] = $this->Penjualan_model->find_mpenjualan_all();
        $this->load->view('penjualan/vpenjualan_daftar', $data);
    }

    public function display($id) {
        $data['mpenjualan'] = $this->Penjualan_model->find_mpenjualan_id($id);
        $data['dpenjualan'] = $this->Penjualan_model->find_dpenjualan($id);
        $this->load->view('penjualan/vpenjualan_display', $data);
    }

    public function tambah() {
        $data['barang'] = $this->db->get("barang")->result_array();
        $data['pelanggan'] = $this->db->get("pelanggan")->result_array(); // Tambahkan baris ini
        $this->load->view('penjualan/vpenjualan_tambah', $data);
    }
    
    

    public function simpan_tambah() {
      if ($this->input->post('simpan')) {
          $data = [
              'nonota'     => $this->input->post('nonota'),
              'pelanggan'  => $this->input->post('pelanggan'),
              'tanggal'    => $this->input->post('tanggal'),
              'totalitem'  => $this->input->post('totalitem'),
              'totalharga' => $this->input->post('totalharga')
          ];
  
          $this->Penjualan_model->insert_penjualan($data);
  
          // Proses detail barang
          $kdbrg   = $this->input->post('kdbrg');
          $jumlah  = $this->input->post('jumlah');
          $nonota  = $this->input->post('nonota');
          $detail  = [];
  
          for ($i = 0; $i < count($kdbrg); $i++) {
              $detail[] = [
                  'nonota' => $nonota,
                  'kdbrg'  => $kdbrg[$i],
                  'jumlah' => $jumlah[$i]
              ];
          }
  
          if (!empty($detail)) {
              $this->Penjualan_model->insert_detail_penjualan($detail);
          }
  
          redirect("penjualan");
      } else {
          redirect("penjualan");
      }
  }
  

    public function edit($id) {
        $data['mpenjualan'] = $this->Penjualan_model->find_mpenjualan_id($id);
        $data['dpenjualan'] = $this->Penjualan_model->find_dpenjualan($id);
        $this->load->view('penjualan/vpenjualan_edit', $data);
    }

    public function simpan_edit() {
      if ($this->input->post('simpan')) {
          $nonota     = $this->input->post('nonota');
          $totalitem  = $this->input->post('totalitem');
          $totalharga = $this->input->post('totalharga');
          $kdbrg      = $this->input->post('kdbrg');
          $jumlah     = $this->input->post('jumlah');
  
          // Update mpenjualan
          $this->Penjualan_model->update_penjualan($nonota, $totalitem, $totalharga);

          // Hapus dpenjualan lama
          $this->Penjualan_model->hapus_detail($nonota);
  
          // Tambah ulang dpenjualan
          $detail = [];
          for ($i = 0; $i < count($kdbrg); $i++) {
              $detail[] = [
                  'nonota' => $nonota,
                  'kdbrg'  => $kdbrg[$i],
                  'jumlah' => $jumlah[$i]
              ];
          }
          $this->Penjualan_model->insert_detail_penjualan($detail);
  
          redirect('penjualan');
      } else {
          redirect('penjualan');
      }
  }
  

    public function hapus($id) {
        $this->Penjualan_model->delete($id);
        redirect("penjualan");
    }
    
}