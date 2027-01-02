<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produk extends MY_Controller {

    private $upload_path = './assets/img/produk/';

    public function __construct() {
        parent::__construct();
        $this->load->model('Produk_model');
        $this->load->model('Kategori_model');
        $this->load->helper('app');

        if (!is_dir($this->upload_path)) {
            mkdir($this->upload_path, 0777, TRUE);
        }
    }

    public function index() {
        $data['title']  = 'Data Produk';
        $data['produk'] = $this->Produk_model->get_all();

        $this->load->view('layout/header', $data);
        $this->load->view('produk/index', $data);
        $this->load->view('layout/footer');
    }

    public function detail($id) {
        $produk = $this->Produk_model->get_by_id($id);
        if (!$produk) {
            show_404();
        }

        $data['title']  = 'Detail Produk';
        $data['produk'] = $produk;

        $this->load->view('layout/header', $data);
        $this->load->view('produk/detail', $data);
        $this->load->view('layout/footer');
    }

    public function tambah() {
        $data['title']        = 'Tambah Produk';
        $data['produk']       = null;
        $data['kategori']     = $this->Kategori_model->get_all();
        $data['upload_error'] = '';

        $this->load->view('layout/header', $data);
        $this->load->view('produk/form', $data);
        $this->load->view('layout/footer');
    }

    public function edit($id) {
        $produk = $this->Produk_model->get_by_id($id);
        if (!$produk) {
            show_404();
        }

        $data['title']        = 'Ubah Produk';
        $data['produk']       = $produk;
        $data['kategori']     = $this->Kategori_model->get_all();
        $data['upload_error'] = '';

        $this->load->view('layout/header', $data);
        $this->load->view('produk/form', $data);
        $this->load->view('layout/footer');
    }

    private function _set_validation($is_edit = FALSE, $old_kode = '') {
        $kategori = $this->Kategori_model->get_all();
        $list_id  = array_map(function($k) { return $k->kategori_id; }, $kategori);
        $in_list  = !empty($list_id) ? implode(',', $list_id) : '0';

        $kode_input = trim($this->input->post('produk_kode', TRUE));
        $rule_kode  = 'required|trim|alpha_numeric|max_length[10]';
        if (!$is_edit || $kode_input !== $old_kode) {
            $rule_kode .= '|is_unique[produk.produk_kode]';
        }

        $this->form_validation->set_rules('produk_kode', 'Kode Produk', $rule_kode, val_message_id());
        $this->form_validation->set_rules('produk_name', 'Nama Produk', 'required|trim|min_length[3]|max_length[100]', val_message_id());
        $this->form_validation->set_rules('kategori_id', 'Kategori', 'required|in_list[' . $in_list . ']', val_message_id());
        $this->form_validation->set_rules('produk_harga', 'Harga', 'required|integer|greater_than[0]', val_message_id());
        $this->form_validation->set_rules('produk_stok', 'Stok', 'required|integer|greater_than_equal_to[0]', val_message_id());
        $this->form_validation->set_rules('produk_kondisi', 'Kondisi', 'required|in_list[baru,bekas]', val_message_id());
        $this->form_validation->set_rules('produk_deskripsi', 'Deskripsi', 'max_length[5000]', val_message_id());
        $this->form_validation->set_rules('produk_status', 'Status', 'required|in_list[0,1]', val_message_id());
    }

    private function _upload_gambar() {
        if (empty($_FILES['produk_gambar']['name'])) {
            return array('status' => 'empty', 'file_name' => null, 'error' => '');
        }

        $config['upload_path']   = $this->upload_path;
        $config['allowed_types'] = 'jpg|jpeg|png';
        $config['max_size']      = 2048; // 2 MB
        $config['encrypt_name']  = TRUE;

        $this->load->library('upload', $config);
        $this->upload->initialize($config);

        if (!$this->upload->do_upload('produk_gambar')) {
            return array('status' => 'error', 'file_name' => null, 'error' => $this->upload->display_errors('', ''));
        }

        $upload_data = $this->upload->data();
        return array('status' => 'ok', 'file_name' => $upload_data['file_name'], 'error' => '');
    }

    public function simpan() {
        if ($this->input->method() !== 'post') {
            show_404();
        }

        $this->_set_validation(FALSE);

        if ($this->form_validation->run() == FALSE) {
            $this->tambah();
            return;
        }

        $upload = $this->_upload_gambar();
        if ($upload['status'] === 'error') {
            $data['title']        = 'Tambah Produk';
            $data['produk']       = null;
            $data['kategori']     = $this->Kategori_model->get_all();
            $data['upload_error'] = $upload['error'];
            $this->load->view('layout/header', $data);
            $this->load->view('produk/form', $data);
            $this->load->view('layout/footer');
            return;
        }

        $data = array(
            'produk_kode'      => $this->input->post('produk_kode', TRUE),
            'produk_name'      => $this->input->post('produk_name', TRUE),
            'kategori_id'      => $this->input->post('kategori_id', TRUE),
            'produk_harga'     => $this->input->post('produk_harga', TRUE),
            'produk_stok'      => $this->input->post('produk_stok', TRUE),
            'produk_kondisi'   => $this->input->post('produk_kondisi', TRUE),
            'produk_deskripsi' => $this->input->post('produk_deskripsi', FALSE),
            'produk_status'    => $this->input->post('produk_status', TRUE),
            'produk_gambar'    => $upload['file_name'],
        );

        $this->Produk_model->insert($data);
        $this->session->set_flashdata('success', 'Produk berhasil ditambahkan.');
        redirect('produk');
    }

    public function update($id) {
        if ($this->input->method() !== 'post') {
            show_404();
        }

        $produk = $this->Produk_model->get_by_id($id);
        if (!$produk) {
            show_404();
        }

        $this->_set_validation(TRUE, $produk->produk_kode);

        if ($this->form_validation->run() == FALSE) {
            $this->edit($id);
            return;
        }

        $upload = $this->_upload_gambar();
        if ($upload['status'] === 'error') {
            $data['title']        = 'Ubah Produk';
            $data['produk']       = $produk;
            $data['kategori']     = $this->Kategori_model->get_all();
            $data['upload_error'] = $upload['error'];
            $this->load->view('layout/header', $data);
            $this->load->view('produk/form', $data);
            $this->load->view('layout/footer');
            return;
        }

        $nama_gambar = $produk->produk_gambar;
        if ($upload['status'] === 'ok') {
            if (!empty($produk->produk_gambar) && file_exists($this->upload_path . $produk->produk_gambar)) {
                unlink($this->upload_path . $produk->produk_gambar);
            }
            $nama_gambar = $upload['file_name'];
        }

        $data = array(
            'produk_kode'      => $this->input->post('produk_kode', TRUE),
            'produk_name'      => $this->input->post('produk_name', TRUE),
            'kategori_id'      => $this->input->post('kategori_id', TRUE),
            'produk_harga'     => $this->input->post('produk_harga', TRUE),
            'produk_stok'      => $this->input->post('produk_stok', TRUE),
            'produk_kondisi'   => $this->input->post('produk_kondisi', TRUE),
            'produk_deskripsi' => $this->input->post('produk_deskripsi', FALSE),
            'produk_status'    => $this->input->post('produk_status', TRUE),
            'produk_gambar'    => $nama_gambar,
        );

        $this->Produk_model->update($id, $data);
        $this->session->set_flashdata('success', 'Produk berhasil diperbarui.');
        redirect('produk');
    }

    public function hapus($id) {
        if ($this->input->method() !== 'post') {
            show_404();
        }

        $produk = $this->Produk_model->get_by_id($id);
        if (!$produk) {
            show_404();
        }

        if (!empty($produk->produk_gambar) && file_exists($this->upload_path . $produk->produk_gambar)) {
            unlink($this->upload_path . $produk->produk_gambar);
        }

        $this->Produk_model->delete($id);
        $this->session->set_flashdata('success', 'Produk berhasil dihapus.');
        redirect('produk');
    }
}