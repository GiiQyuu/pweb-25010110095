<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori_model extends CI_Model {

    private $table = 'kategori';

    public function get_all() {
        $this->db->select('k.*, COUNT(p.produk_id) AS jumlah_produk');
        $this->db->from($this->table . ' k');
        $this->db->join('produk p', 'p.kategori_id = k.kategori_id', 'left');
        $this->db->group_by('k.kategori_id');
        $this->db->order_by('k.kategori_id', 'DESC');
        return $this->db->get()->result();
    }

    public function get_by_id($id) {
        return $this->db->get_where($this->table, array('kategori_id' => $id))->row();
    }

    public function count_produk($id) {
        return $this->db->where('kategori_id', $id)->count_all_results('produk');
    }

    public function insert($data) {
        return $this->db->insert($this->table, $data);
    }

    public function update($id, $data) {
        return $this->db->where('kategori_id', $id)->update($this->table, $data);
    }

    public function delete($id) {
        return $this->db->where('kategori_id', $id)->delete($this->table);
    }
}