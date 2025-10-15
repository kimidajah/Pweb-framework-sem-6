<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Barang extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Barang_model');
    }

     // Method untuk menampilkan halaman tambah barang
     public function tambah()
     {
         // Tampilkan form tambah barang
         $this->load->view('barang/tambah');
     }

    // Menampilkan form tambah barang
    public function form($kdbrg = NULL)
    {
        if ($kdbrg === NULL) {
            // Untuk menambah barang
            $aksi = 'tambah';
            $data = array(
                'kdbrg' => '',
                'nmbrg' => '',
                'hargasat' => '',
                'jumlah' => '',
                'stok' => ''
            );
        } else {
            // Untuk mengedit barang
            $aksi = 'edit';
            $data = $this->Barang_model->get_barang_by_kdbrg($kdbrg);
        }

        // Kirim data ke view
        $this->load->view('barang/form', compact('aksi', 'data'));
    }

// Method untuk menyimpan data barang baru
public function simpan_tambah()
{
    // Ambil data dari form
    $data = array(
        'kdbrg' => $this->input->post('kdbrg'),
        'nmbrg' => $this->input->post('nmbrg'),
        'hargasat' => $this->input->post('hargasat'),
        'jumlah' => $this->input->post('jumlah'),
        'stok' => $this->input->post('stok')
    );

    // Simpan data ke database menggunakan model
    $this->Barang_model->insert_barang($data);

    // Redirect ke halaman barang
    redirect('barang');
}

    // Method untuk menyimpan perubahan data barang
    public function simpan_edit()
    {
        // Ambil data dari form
        $data = array(
            'kdbrg' => $this->input->post('kdbrg'),
            'nmbrg' => $this->input->post('nmbrg'),
            'hargasat' => $this->input->post('hargasat'),
            'jumlah' => $this->input->post('jumlah'),
            'stok' => $this->input->post('stok')
        );

        // Simpan perubahan data barang
        $this->Barang_model->update_barang($data);

        // Redirect ke halaman barang
        redirect('barang');
    }

    // Menampilkan data barang
    public function index()
    {
        $data['barang'] = $this->Barang_model->get_all_barang();
        $this->load->view('barang/index', $data);
    }

    // Menghapus barang
    public function hapus($kdbrg)
    {
        $this->Barang_model->delete_barang($kdbrg);
        redirect('barang');
    }

    // Menampilkan detail barang
    public function detail($kdbrg)
    {
        $data['barang'] = $this->Barang_model->get_barang_by_kdbrg($kdbrg);
        $this->load->view('barang/detail', $data);
    }

    public function edit($kdbrg)
    {
        // Ambil data barang berdasarkan kode barang (kdbrg)
        $data['barang'] = $this->Barang_model->get_barang_by_kdbrg($kdbrg);

        if (empty($data['barang'])) {
            // Jika barang tidak ditemukan, redirect ke halaman barang
            redirect('barang');
        }

        // Tampilkan form edit barang
        $this->load->view('barang/edit', $data);
    }


}

