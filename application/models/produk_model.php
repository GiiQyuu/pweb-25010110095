<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk_model extends CI_Model {

    private $table = 'produk';

    public function get_all() {
        $this->db->select('p.*, k.kategori_name');
        $this->db->from($this->table . ' p');
        $this->db->join('kategori k', 'k.kategori_id = p.kategori_id', 'left');
        $this->db->order_by('p.produk_id', 'DESC');
        return $this->db->get()->result();
    }

    public function get_by_id($id) {
        $this->db->select('p.*, k.kategori_name');
        $this->db->from($this->table . ' p');
        $this->db->join('kategori k', 'k.kategori_id = p.kategori_id', 'left');
        $this->db->where('p.produk_id', $id);
        return $this->db->get()->row();
    }

    public function insert($data) {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, $data) {
        return $this->db->where('produk_id', $id)->update($this->table, $data);
    }

    public function delete($id) {
        return $this->db->where('produk_id', $id)->delete($this->table);
    }
}