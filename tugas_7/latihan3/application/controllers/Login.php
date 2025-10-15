<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends CI_Controller {
    function __construct(){
        parent::__construct();
		$this->load->model('Mlogin','Mlogin');
    }
    
	function index(){
        if($this->session->userdata('logged') !=TRUE){
            $this->load->view('view-login');
        }else{
            $url=base_url('penjualan');
            redirect($url);
        };
    }
    
    function autentikasi(){
        $email = $this->input->post('email');
        $password = $this->input->post('pass');
                
        $validasi_email = $this->Mlogin->query_validasi_email($email);
        if($validasi_email->num_rows() > 0){
            $validate_ps=$this->Mlogin->query_validasi_password($email,$password);
            if($validate_ps->num_rows() > 0){
                $x = $validate_ps->row_array();
                if($x['user_status']=='1'){
                    $this->session->set_userdata('logged',TRUE);
                    $this->session->set_userdata('user',$email);
                    $id=$x['user_id'];
                    if($x['user_akses']=='1'){ //Administrator
                        $name = $x['user_name'];
                        $this->session->set_userdata('access','Administrator');
                        $this->session->set_userdata('id',$id);
                        $this->session->set_userdata('name',$name);
                        $this->session->set_flashdata('welcome', 'Selamat datang ' . $x['user_name'] . '!');

                        redirect('penjualan');

                    }else if($x['user_akses']=='2'){ //Dosen
                        $name = $x['user_name'];
                        $this->session->set_userdata('access','Dosen');
                        $this->session->set_userdata('id',$id);
                        $this->session->set_userdata('name',$name);
                        $this->session->set_flashdata('welcome', 'Selamat datang ' . $x['user_name'] . '!');

                        redirect('penjualan');

                    }else if($x['user_akses']=='3'){ //Mahasiswa
                        $name = $x['user_name'];
                        $this->session->set_userdata('access','Mahasiswa');
                        $this->session->set_userdata('id',$id);
                        $this->session->set_userdata('name',$name);
                        $this->session->set_flashdata('welcome', 'Selamat datang ' . $x['user_name'] . '!');

                        redirect('penjualan');
                    }
                }else{
                    $url=base_url('login');
                    echo $this->session->set_flashdata('msg','<span onclick="this.parentElement.style.display=`none`" class="w3-button w3-large w3-display-topright">&times;</span>
                    <h3>Uupps!</h3>
                    <p>Akun kamu telah di blokir. Silahkan hubungi admin.</p>');
                    redirect($url);
                }
            }else{
                $url=base_url('login');
                echo $this->session->set_flashdata('msg','<span onclick="this.parentElement.style.display=`none`" class="w3-button w3-large w3-display-topright">&times;</span>
                    <h3>Uupps!</h3>
                    <p>Password yang kamu masukan salah.</p>');
                redirect($url);
            }

        }else{
            $url=base_url('login');
            echo $this->session->set_flashdata('msg','<span onclick="this.parentElement.style.display=`none`" class="w3-button w3-large w3-display-topright">&times;</span>
            <h3>Uupps!</h3>
            <p>Email yang kamu masukan salah.</p>');
            redirect($url);
        }

    }

    function logout(){
        $this->session->sess_destroy();
        $url=base_url('login');
        redirect($url);
    }

    function change_password(){
    if($this->session->userdata('logged') != TRUE){
        redirect('login');
    } else {
        $this->load->view('view-change-password');
    }
}

function change_password_action(){
    $old_pass = $this->input->post('old_pass');
    $new_pass = $this->input->post('new_pass');
    $confirm_pass = $this->input->post('confirm_pass');
    $email = $this->session->userdata('user');

    // Validasi password lama
    $check = $this->Mlogin->query_validasi_password($email, $old_pass);
    if ($check->num_rows() > 0) {
        if ($new_pass == $confirm_pass) {
            $this->Mlogin->update_password($email, $new_pass);
            $this->session->set_flashdata('msg', '<p class="w3-panel w3-green">Password berhasil diganti.</p>');
            redirect('penjualan');
        } else {
            $this->session->set_flashdata('msg', '<p class="w3-panel w3-red">Konfirmasi password tidak cocok.</p>');
            
        }
    } else {
        $this->session->set_flashdata('msg', '<p class="w3-panel w3-red">Password lama salah.</p>');
    }

    redirect('login/change_password');
}

// Tampilkan form register
function register() {
    $this->load->view('view-register');
}

// Proses aksi register
function register_action(){
    $name = $this->input->post('name');
    $email = $this->input->post('email');
    $role = $this->input->post('role'); // ambil role dari input
    $pass = $this->input->post('pass');
    $confirm = $this->input->post('confirm');

    $cek = $this->Mlogin->query_validasi_email($email);
    if ($cek->num_rows() > 0) {
        $this->session->set_flashdata('msg','<p class="w3-panel w3-red">Email sudah terdaftar.</p>');
        redirect('login/register');
    } elseif ($pass != $confirm) {
        $this->session->set_flashdata('msg','<p class="w3-panel w3-red">Password tidak cocok.</p>');
        redirect('login/register');
    } else {
        $data = array(
            'user_name' => $name,
            'user_email' => $email,
            'user_password' => hash('sha224', $pass),
            'user_akses' => $role,
            'user_status' => 1
        );
        $this->db->insert('table_user', $data);
        $this->session->set_flashdata('msg','<p class="w3-panel w3-green">Registrasi berhasil. Silahkan login.</p>');
        redirect('login');
    }
}



}