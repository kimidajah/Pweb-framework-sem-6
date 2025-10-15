<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pelanggan extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Memuat model Pelanggan_model
        $this->load->model('Pelanggan_model');
    }

    // Menampilkan daftar pelanggan
    public function index() {
        $data['pelanggan'] = $this->Pelanggan_model->get_all_pelanggan();
        $this->load->view('vdaftar_pelanggan', $data);
    }

    // Menampilkan form tambah pelanggan
    public function tambah() {
        $this->load->view('vtambah_pelanggan');
    }

    // Menyimpan data pelanggan baru
    public function simpan_tambah() {
        $data = array(
            'nopel' => $this->input->post('nopel'),
            'nama' => $this->input->post('nama'),
            'telp' => $this->input->post('telp'),
            'alamat' => $this->input->post('alamat'),
        );
        $this->Pelanggan_model->insert_pelanggan($data);
        redirect('pelanggan');
    }

    // Menampilkan form ubah pelanggan
    public function ubah($kd) {
        $data['pelanggan'] = $this->Pelanggan_model->get_pelanggan_by_kd($kd);
        $this->load->view('vubah_pelanggan', $data);
    }

    // Menyimpan perubahan pelanggan
    public function simpan_ubah($kd) {
        $data = array(
            'nopel' => $this->input->post('nopel'),
            'nama' => $this->input->post('nama'),
            'telp' => $this->input->post('telp'),
            'alamat' => $this->input->post('alamat'),
        );
        $this->Pelanggan_model->update_pelanggan($kd, $data);
        redirect('pelanggan');
    }

    // Menghapus pelanggan
    public function hapus($kd) {
        $this->Pelanggan_model->delete_pelanggan($kd);
        redirect('pelanggan');
    }
}
?>
