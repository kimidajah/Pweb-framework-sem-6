<?php
class Buku_model extends CI_Model {

  public function getAll() {
    return $this->db->get('buku')->result();
  }

  public function getById($id) {
    return $this->db->get_where('buku', ['id' => $id])->row();
  }

  public function insert($data) {
    return $this->db->insert('buku', $data);
  }

  public function update($id, $data) {
    return $this->db->where('id', $id)->update('buku', $data);
  }

  public function delete($id) {
    return $this->db->where('id', $id)->delete('buku');
  }
}
