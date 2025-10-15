<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Lat1 extends CI_Controller {

  public function tampil1(){
    $this->load->view('vtampil1');
  }

  public function tampil2(){
    $data["nama"]="Agus";
    $data["asal"]="Bandung";
    $this->load->view('vtampil2',$data);
  }

  public function tampil3(){
    $array1=[10,20,30,40,50];
    $data["daftar"]=$array1;
    $this->load->view('vtampil3',$data);
  }

  public function tampil4(){
    $tabel=array(  //array 2D 3 baris 2 kolom
      array("nama" => "Agus","asal" => "Bandung"),
      array("nama" => "Budi","asal" => "Jakarta"),
      array("nama" => "Roni","asal" => "Surabaya")
    );
    $data["daftar"]=$tabel;
    $this->load->view('vtampil4',$data);
  }
}
