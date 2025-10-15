<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Api extends CI_Controller {

    private $dataFile;

    public function __construct() {
        parent::__construct();
        $this->dataFile = FCPATH . 'data/data.json';
        header("Content-Type: application/json");
    }

    public function index() {
        echo json_encode(["message" => "Gunakan endpoint /api/data"]);
    }

    public function view() {
    $data['users'] = json_decode(file_get_contents($this->dataFile), true);
    $this->load->view('user_view', $data);
}


    public function data() {
        $method = $_SERVER['REQUEST_METHOD'];
        $data = json_decode(file_get_contents($this->dataFile), true);

        switch ($method) {
            case 'GET':
                echo json_encode($data, JSON_PRETTY_PRINT);
                break;

            case 'POST':
                $name = $this->input->post('name');
                $age = $this->input->post('age');
                $email = $this->input->post('email');

                if ($name && $age && $email) {
                    foreach ($data as $item) {
                        if ($item['email'] === $email) {
                            http_response_code(400);
                            echo json_encode(["message" => "Email sudah digunakan."]);
                            return;
                        }
                    }

                    $data[] = [
                        'name' => $name,
                        'age' => (int)$age,
                        'email' => $email
                    ];
                    file_put_contents($this->dataFile, json_encode($data, JSON_PRETTY_PRINT));
                    echo json_encode(["message" => "Data berhasil ditambahkan."]);
                } else {
                    http_response_code(400);
                    echo json_encode(["message" => "Data tidak lengkap."]);
                }
                break;

            case 'PUT':
                parse_str(file_get_contents("php://input"), $_PUT);
                $email = $_PUT['email'] ?? null;
                $name = $_PUT['name'] ?? null;
                $age = $_PUT['age'] ?? null;
                $found = false;

                foreach ($data as &$item) {
                    if ($item['email'] === $email) {
                        if ($name !== null) $item['name'] = $name;
                        if ($age !== null) $item['age'] = (int)$age;
                        $found = true;
                        break;
                    }
                }

                if ($found) {
                    file_put_contents($this->dataFile, json_encode($data, JSON_PRETTY_PRINT));
                    echo json_encode(["message" => "Data berhasil diupdate."]);
                } else {
                    http_response_code(404);
                    echo json_encode(["message" => "Email tidak ditemukan."]);
                }
                break;

            case 'DELETE':
                parse_str(file_get_contents("php://input"), $_DELETE);
                $email = $_DELETE['email'] ?? null;

                if ($email) {
                    $index = -1;
                    foreach ($data as $key => $item) {
                        if ($item['email'] === $email) {
                            $index = $key;
                            break;
                        }
                    }

                    if ($index !== -1) {
                        array_splice($data, $index, 1);
                        file_put_contents($this->dataFile, json_encode($data, JSON_PRETTY_PRINT));
                        echo json_encode(["message" => "Data berhasil dihapus."]);
                    } else {
                        http_response_code(404);
                        echo json_encode(["message" => "Email tidak ditemukan."]);
                    }
                } else {
                    http_response_code(400);
                    echo json_encode(["message" => "Email harus disertakan."]);
                }
                break;

            default:
                http_response_code(405);
                echo json_encode(["message" => "Metode tidak didukung."]);
        }
    }
}
