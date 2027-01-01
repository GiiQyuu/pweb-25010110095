<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
    }

    public function index() {
        if ($this->session->userdata('user_id')) {
            redirect('produk');
        }

        $data['title'] = 'Login Admin';
        $this->load->view('auth/login', $data);
    }

    public function login() {
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email', val_message_id());
        $this->form_validation->set_rules('password', 'Password', 'required', val_message_id());

        if ($this->form_validation->run() == FALSE) {
            $this->index();
            return;
        }

        $email    = $this->input->post('email', TRUE);
        $password = $this->input->post('password');
        $user     = $this->User_model->get_by_email($email);

        if ($user && password_verify($password, $user->user_password)) {
            $this->session->set_userdata(array(
                'user_id'    => $user->user_id,
                'user_name'  => $user->user_name,
                'user_email' => $user->user_email,
            ));
            redirect('produk');
        } else {
            $this->session->set_flashdata('error', 'Email atau password salah.');
            redirect('auth');
        }
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('auth');
    }
}