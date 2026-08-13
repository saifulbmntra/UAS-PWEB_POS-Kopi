<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Api extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Product_model');
        $this->load->model('Transaction_model');
        $this->load->library('session');
        
        // Ensure JSON response
        header('Content-Type: application/json');

        if (!$this->session->userdata('logged_in')) {
            echo json_encode(['status' => 'error', 'message' => 'Unauthorized']);
            exit;
        }
    }

    // --- PRODUCTS API ---

    public function get_products() {
        $products = $this->Product_model->get_all();
        // Ensure price is int for frontend math
        foreach ($products as &$p) {
            $p['id'] = (int)$p['id'];
            $p['price'] = (int)$p['price'];
        }
        echo json_encode($products);
    }

    public function add_product() {
        $data = json_decode(file_get_contents('php://input'), true);
        if ($data) {
            $insert_data = array(
                'name' => $data['name'],
                'price' => $data['price'],
                'category' => $data['category'],
                'icon' => $data['icon']
            );
            $id = $this->Product_model->insert($insert_data);
            echo json_encode(['status' => 'success', 'id' => $id]);
        } else {
            echo json_encode(['status' => 'error']);
        }
    }

    public function update_product($id) {
        $data = json_decode(file_get_contents('php://input'), true);
        if ($data && $id) {
            $update_data = array(
                'name' => $data['name'],
                'price' => $data['price'],
                'category' => $data['category'],
                'icon' => $data['icon']
            );
            $this->Product_model->update($id, $update_data);
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error']);
        }
    }

    public function delete_product($id) {
        if ($id) {
            $this->Product_model->delete($id);
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error']);
        }
    }

    // --- TRANSACTIONS API ---

    public function get_transactions() {
        $transactions = $this->Transaction_model->get_all();
        echo json_encode($transactions);
    }

    public function add_transaction() {
        $data = json_decode(file_get_contents('php://input'), true);
        if ($data) {
            $insert_data = array(
                'id' => $data['id'],
                'date' => date('Y-m-d H:i:s'), // MySQL datetime format
                'items' => $data['items'],
                'total' => $data['total'],
                'cashier_name' => $this->session->userdata('display_name')
            );
            $this->Transaction_model->insert($insert_data);
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error']);
        }
    }
}
