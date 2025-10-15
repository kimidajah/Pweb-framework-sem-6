<?php
class Pelanggan extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Pelanggan_model');
    }

    public function index()
    {
        $data['pelanggan'] = $this->Pelanggan_model->get_all();
        $this->load->view('pelanggan/index', $data);
    }

    public function tambah()
    {
        if ($this->input->post()) {
            $data = [
                'nama' => $this->input->post('nama'),
                'telp' => $this->input->post('telp'),
                'alamat' => $this->input->post('alamat'),
                'telepon' => $this->input->post('telepon'),
            ];
            $this->Pelanggan_model->insert($data);
            redirect('pelanggan');
        }
        $this->load->view('pelanggan/form');
    }

    public function edit($id)
    {
        $data['pelanggan'] = $this->Pelanggan_model->get_by_id($id);
        if ($this->input->post()) {
            $update = [
                'nama' => $this->input->post('nama'),
                'telp' => $this->input->post('telp'),
                'alamat' => $this->input->post('alamat'),
                'telepon' => $this->input->post('telepon'),
            ];
            $this->Pelanggan_model->update($id, $update);
            redirect('pelanggan');
        }
        $this->load->view('pelanggan/form', $data);
    }

    public function detail($id)
    {
        $data['pelanggan'] = $this->Pelanggan_model->get_by_id($id);
        $this->load->view('pelanggan/detail', $data);
    }

    public function hapus($id)
    {
        $this->Pelanggan_model->delete($id);
        redirect('pelanggan');
    }
}
