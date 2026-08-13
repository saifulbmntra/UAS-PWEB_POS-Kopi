<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Transaction_model extends CI_Model {

    public function __construct() {
        parent::__construct();
        $this->load->database();
    }

    public function get_all() {
        $this->db->order_by('date', 'DESC');
        $query = $this->db->get('transactions');
        return $query->result_array();
    }

    public function insert($data) {
        return $this->db->insert('transactions', $data);
    }
}
