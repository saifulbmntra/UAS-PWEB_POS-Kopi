<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('User_model');
        // Ensure session library is loaded
        $this->load->library('session');
        $this->load->helper('url');
    }

    public function index() {
        // If already logged in, redirect to POS
        if ($this->session->userdata('logged_in')) {
            redirect('pos');
        }
        $this->load->view('login_view');
    }

    public function process_login() {
        $username = $this->input->post('username', TRUE);
        $password = $this->input->post('password', TRUE);

        $user = $this->User_model->get_user($username);

        if ($user && password_verify($password, $user['password'])) {
            // Set session data
            $session_data = array(
                'user_id'      => $user['id'],
                'username'     => $user['username'],
                'display_name' => $user['display_name'],
                'logged_in'    => TRUE
            );
            $this->session->set_userdata($session_data);
            
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Invalid username or password']);
        }
    }

    public function logout() {
        $this->session->sess_destroy();
        redirect('auth');
    }
}
