<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Laporan extends CI_Controller {

    public function index() {
        $data['title'] = 'Laporan';
        $data['content'] = 'laporan/index';
        $this->load->view('layout/laporan', $data);
    }
    
    public function about() {
        $data['title'] = 'Tentang Kami';
        $data['content'] = 'laporan/about';
        $this->load->view('layout/laporan', $data);
    }
    
    public function contact() {
        $data['title'] = 'Kontak Kami';
        $data['content'] = 'laporan/contact';
        $this->load->view('layout/laporan', $data);
    }
    
}
