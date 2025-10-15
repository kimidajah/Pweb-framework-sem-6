<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Buku extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function index() {
        $data['judul'] = "Daftar Buku";
        $data['buku'] = $this->db->get('buku')->result();
        $this->load->view('buku/index', $data);
    }

    public function tambah() {
        if ($this->input->post()) {
            $config['upload_path'] = './uploads/';
            $config['allowed_types'] = 'jpg|png|jpeg|gif';
            $config['max_size'] = 2048; // 2MB
    
            $this->load->library('upload', $config);
    
            $gambar = '';
            if ($this->upload->do_upload('gambar')) {
                $gambar = $this->upload->data('file_name');
            }
    
            $data = [
                'isbn' => $this->input->post('isbn'),
                'judul' => $this->input->post('judul'),
                'pengarang' => $this->input->post('pengarang'),
                'tanggal_rilis' => $this->input->post('tanggal_rilis'),
                'jumlah_halaman' => $this->input->post('jumlah_halaman'),
                'sinopsis' => $this->input->post('sinopsis'),
                'gambar' => $gambar
            ];
    
            $this->db->insert('buku', $data);
            redirect('buku');
        }
        $this->load->view('buku/form');
    }
    
    public function ubah($id) {
        $data['buku'] = $this->db->get_where('buku', ['id' => $id])->row();
    
        if ($this->input->post()) {
            $config['upload_path'] = './uploads/';
            $config['allowed_types'] = 'jpg|png|jpeg|gif';
            $config['max_size'] = 2048;
    
            $this->load->library('upload', $config);
    
            $gambar = $data['buku']->gambar;
            if ($this->upload->do_upload('gambar')) {
                $gambar = $this->upload->data('file_name');
            }
    
            $update = [
                'isbn' => $this->input->post('isbn'),
                'judul' => $this->input->post('judul'),
                'pengarang' => $this->input->post('pengarang'),
                'tanggal_rilis' => $this->input->post('tanggal_rilis'),
                'jumlah_halaman' => $this->input->post('jumlah_halaman'),
                'sinopsis' => $this->input->post('sinopsis'),
                'gambar' => $gambar
            ];
    
            $this->db->update('buku', $update, ['id' => $id]);
            redirect('buku');
        }
    
        $this->load->view('buku/form', $data);
    }
    

    public function detail($id) {
        $data['buku'] = $this->db->get_where('buku', ['id' => $id])->row();
        $this->load->view('buku/detail', $data);
    }


    public function hapus($id) {
        $this->db->delete('buku', ['id' => $id]);
        redirect('buku');
    }
}
