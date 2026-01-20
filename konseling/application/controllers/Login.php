<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Login extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Login_Model', 'model');
        $this->auth();
    }

    public function index()
    {
        $this->login('index');
    }

    public function cek()
    {
        $input = $this->input->post();

        $v = $input['v'];
        $username = $input['username'];
        $password = $input['password'];

        if (empty($v)) {
            $this->logout();
        }

        $hasil = $this->model->cek($v, $username, $password);
        if (empty($hasil)) {
            $this->session->set_flashdata('pesan', "username atau password salah");
            redirect(base_url());
        }

        $this->session->set_userdata($hasil);
        redirect(base_url(ucfirst($v)));
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect(base_url());
    }

}

/* End of file Login.php */
