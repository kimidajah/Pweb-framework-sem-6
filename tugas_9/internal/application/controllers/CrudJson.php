<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class CrudJson extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Crud_model');
    }

    public function index() {
        $data['events'] = $this->Crud_model->getAll();
        $this->load->view('crudjson/index', $data);
    }

    public function tambah() {
        $this->load->view('crudjson/form');
    }

    public function simpan() {
        $input = $this->input->post(null, TRUE);
        $this->Crud_model->insert($input);
        redirect('CrudJson');
    }

    public function edit($no) {
        $data['event'] = $this->Crud_model->getByNo($no);
        $this->load->view('crudjson/form', $data);
    }

    public function update($no) {
        $input = $this->input->post(null, TRUE);
        $this->Crud_model->update($no, $input);
        redirect('CrudJson');
    }

    public function hapus($no) {
        $this->Crud_model->delete($no);
        redirect('CrudJson');
    }

    public function detail($no) {
        $data['event'] = $this->Crud_model->getByNo($no);
        $this->load->view('crudjson/detail', $data);
    }

}
