<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Crud_model extends CI_Model {

    private $file = APPPATH . 'data/data.json';

    private function loadData() {
        $data = file_get_contents($this->file);
        return json_decode($data, true);
    }

    private function saveData($data) {
        file_put_contents($this->file, json_encode($data, JSON_PRETTY_PRINT));
    }

    public function getAll() {
        return $this->loadData();
    }

    public function getByNo($no) {
        $data = $this->loadData();
        foreach ($data as $item) {
            if ($item['no'] == $no) {
                return $item;
            }
        }
        return null;
    }

    public function insert($input) {
        $data = $this->loadData();
        $input['no'] = count($data) > 0 ? end($data)['no'] + 1 : 1;
        $data[] = $input;
        $this->saveData($data);
    }

    public function update($no, $input) {
        $data = $this->loadData();
        foreach ($data as $i => $item) {
            if ($item['no'] == $no) {
                $input['no'] = $no;
                $data[$i] = $input;
                break;
            }
        }
        $this->saveData($data);
    }

    public function delete($no) {
        $data = $this->loadData();
        foreach ($data as $i => $item) {
            if ($item['no'] == $no) {
                unset($data[$i]);
                break;
            }
        }
        $this->saveData(array_values($data));
    }
}
