<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Mhs extends CI_Controller {

  private $api_url = 'https://restapi.nama-ku.com/mhs/';

  public function __construct() {
    parent::__construct();
  }

  private function panggil_api($method, $param = '', $data = null) {
    $curl = curl_init();
    $url = $this->api_url . $param;
    $arr = [
      CURLOPT_URL => $url,
      CURLOPT_RETURNTRANSFER => true,
      CURLOPT_ENCODING => '',
      CURLOPT_MAXREDIRS => 10,
      CURLOPT_TIMEOUT => 0,
      CURLOPT_FOLLOWLOCATION => true,
      CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
      CURLOPT_CUSTOMREQUEST => $method,
    ];

    if ($method == 'POST' || $method == 'PUT') {
      $arr[CURLOPT_POSTFIELDS] = ($method == 'POST') ? $data : http_build_query($data);
    }

    curl_setopt_array($curl, $arr);
    $response = curl_exec($curl);
    curl_close($curl);
    return $response;
  }

  public function index() {
    $response = $this->panggil_api('GET');
    $data['mhs'] = json_decode($response, true);
    $this->load->view('mhs/index', $data);
  }

  public function detail() {
    $nim = $this->uri->segment(3);
    $response = $this->panggil_api('GET', $nim);
    $data = json_decode($response, true);
    $this->load->view('mhs/detail', $data[0]);
  }

  public function form($nim = null) {
    $data = [
      'nim' => '',
      'nama' => '',
      'jurusan' => '',
      'jk' => ''
    ];

    if ($nim != null) {
      $response = $this->panggil_api('GET', $nim);
      $data = json_decode($response, true)[0];
    }

    $this->load->view('mhs/form', $data);
  }

  public function save() {
    $nim = $this->input->post('nim');
    $data = [
        'nim' => $nim,
        'nama' => $this->input->post('nama'),
        'jurusan' => $this->input->post('jurusan'),
        'jk' => $this->input->post('jk'),
    ];

    if ($this->input->post('is_edit')) {
        // update pakai PUT
        $this->panggil_api('PUT', $nim, $data);
    } else {
        // tambah pakai POST
        $this->panggil_api('POST', '', $data);
    }

    redirect('mhs');
}


  public function update($nim) {
    $data = [
      'nama' => $this->input->post('nama'),
      'jurusan' => $this->input->post('jurusan'),
      'jk' => $this->input->post('jk'),
    ];

    $this->panggil_api('PUT', $nim, $data);
    redirect('mhs');
  }

public function delete($nim = null) {
    if ($nim != null) {
        $this->panggil_api('DELETE', $nim);
    }
    redirect('mhs');
}

}
