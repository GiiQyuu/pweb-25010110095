<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kategori extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Kategori_model');
    }

    public function index() {
        $data['title']    = 'Data Kategori';
        $data['kategori'] = $this->Kategori_model->get_all();

        $this->load->view('layout/header', $data);
        $this->load->view('kategori/index', $data);
        $this->load->view('layout/footer');
    }

    public function tambah() {
        $data['title']    = 'Tambah Kategori';
        $data['kategori'] = null;

        $this->load->view('layout/header', $data);
        $this->load->view('kategori/form', $data);
        $this->load->view('layout/footer');
    }

    public function simpan() {
        if ($this->input->method() !== 'post') {
            show_404();
        }

        $this->form_validation->set_rules(
            'kategori_name',
            'Nama Kategori',
            'required|trim|min_length[3]|max_length[50]|is_unique[kategori.kategori_name]',
            val_message_id()
        );
        $this->form_validation->set_rules(
            'kategori_keterangan',
            'Keterangan',
            'trim|max_length[255]',
            val_message_id()
        );

        if ($this->form_validation->run() == FALSE) {
            $this->tambah();
            return;
        }

        $data = array(
            'kategori_name'       => $this->input->post('kategori_name', TRUE),
            'kategori_keterangan' => $this->input->post('kategori_keterangan', TRUE),
        );

        $this->Kategori_model->insert($data);
        $this->session->set_flashdata('success', 'Kategori berhasil ditambahkan.');
        redirect('kategori');
    }

    public function edit($id) {
        $kategori = $this->Kategori_model->get_by_id($id);
        if (!$kategori) {
            show_404();
        }

        $data['title']    = 'Edit Kategori';
        $data['kategori'] = $kategori;

        $this->load->view('layout/header', $data);
        $this->load->view('kategori/form', $data);
        $this->load->view('layout/footer');
    }

    public function update($id) {
        if ($this->input->method() !== 'post') {
            show_404();
        }

        $kategori = $this->Kategori_model->get_by_id($id);
        if (!$kategori) {
            show_404();
        }

        $nama_baru = trim($this->input->post('kategori_name', TRUE));
        $rule_nama = 'required|trim|min_length[3]|max_length[50]';
        if ($nama_baru !== $kategori->kategori_name) {
            $rule_nama .= '|is_unique[kategori.kategori_name]';
        }

        $this->form_validation->set_rules('kategori_name', 'Nama Kategori', $rule_nama, val_message_id());
        $this->form_validation->set_rules('kategori_keterangan', 'Keterangan', 'trim|max_length[255]', val_message_id());

        if ($this->form_validation->run() == FALSE) {
            $this->edit($id);
            return;
        }

        $data = array(
            'kategori_name'       => $nama_baru,
            'kategori_keterangan' => $this->input->post('kategori_keterangan', TRUE),
        );

        $this->Kategori_model->update($id, $data);
        $this->session->set_flashdata('success', 'Kategori berhasil diperbarui.');
        redirect('kategori');
    }

    public function hapus($id) {
        if ($this->input->method() !== 'post') {
            show_404();
        }

        $kategori = $this->Kategori_model->get_by_id($id);
        if (!$kategori) {
            show_404();
        }

        $jumlah = $this->Kategori_model->count_produk($id);
        if ($jumlah > 0) {
            $this->session->set_flashdata('error', "Kategori masih dipakai {$jumlah} produk.");
            redirect('kategori');
            return;
        }

        $this->Kategori_model->delete($id);
        $this->session->set_flashdata('success', 'Kategori berhasil dihapus.');
        redirect('kategori');
    }
}