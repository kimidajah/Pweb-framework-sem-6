<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Barang extends CI_Controller {

    public function __construct() {
        parent::__construct();
        // Memuat model Barang_model
        $this->load->model('Barang_model');
    }

    // Menampilkan daftar barang
    public function index() {
        // Mengambil semua data barang dari model
        $data['barang'] = $this->Barang_model->get_all_barang();
        // Menampilkan view daftar barang
        $this->load->view('vdaftar_barang', $data);
    }

    // Menampilkan form tambah barang
    public function tambah() {
        // Menampilkan form tambah barang
        $this->load->view('vtambah_barang');
    }

    // Menyimpan data barang baru
    public function simpan_tambah() {
        $data = array(
            'kdbrg' => $this->input->post('kdbrg'),
            'nmbrg' => $this->input->post('nmbrg'),
            'hargasat' => $this->input->post('hargasat'),
        );
        // Memanggil fungsi untuk menyimpan barang baru
        $this->Barang_model->insert_barang($data);
        // Redirect ke halaman daftar barang
        redirect('barang');
    }

// Menampilkan form ubah barang
public function ubah($kdbrg) {
    // Mengambil data barang berdasarkan kode barang
    $data['barang'] = $this->Barang_model->get_barang_by_id($kdbrg);

    // Cek apakah barang ada atau tidak
    if (!$data['barang']) {
        show_404(); // Menampilkan halaman 404 jika barang tidak ditemukan
    }

    // Menampilkan form ubah jika barang ditemukan
    $this->load->view('vubah_barang', $data);
}



public function simpan_ubah($kdbrg) {
    $data = array(
        'kdbrg' => $this->input->post('kdbrg'),
        'nmbrg' => $this->input->post('nmbrg'),
        'hargasat' => $this->input->post('hargasat'),
    );
    
    // Panggil fungsi update_barang dengan parameter kdbrg
    $this->Barang_model->update_barang($kdbrg, $data);
    
    // Redirect ke halaman daftar barang
    redirect('barang');
}


    // Menghapus barang
    public function hapus($kdbrg) {
        // Memanggil fungsi untuk menghapus barang
        $this->Barang_model->delete_barang($kdbrg);
        // Redirect ke halaman daftar barang
        redirect('barang');
    }
}
