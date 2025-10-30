<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Admin extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->library(['form_validation', 'session', 'upload']);
        $this->load->database();
        $this->load->model('Admin_model'); // Load your model here
    }


    public function addproduct()
    {
        $this->load->view('adminview');
    }


    public function submit()
    {
        if ($this->input->post()) {

            $this->form_validation->set_rules('name', 'Product Name', 'required');
            $this->form_validation->set_rules('price', 'Price', 'required|numeric');
            $this->form_validation->set_rules('quantity', 'Quantity', 'required|numeric');

            if ($this->form_validation->run() == FALSE) {

                $this->load->view('');
            } else {

                $config['upload_path'] = './uploads/';
                $config['allowed_types'] = 'gif|jpg|png|jpeg';
                $config['max_size'] = 2048;

                $this->upload->initialize($config);

                if (!$this->upload->do_upload('image')) {

                    $error = $this->upload->display_errors();
                    $this->session->set_flashdata('error', $error);
                   
                    print_r();
                    exit;
                    // redirect('admin/addproduct');
                } else {

                    $file_data = $this->upload->data();

                    $data = [
                        'name' => $this->input->post('name'),
                        'price' => $this->input->post('price'),
                        'quantity' => $this->input->post('quantity'),
                        'description' => $this->input->post('description'),
                        'image' => $file_data['file_name']
                    ];

                    if ($this->Admin_model->store($data)) {
                        $this->session->set_flashdata('success', 'Product added successfully!');
                    } else {
                        $this->session->set_flashdata('error', 'Failed to add product.');
                    }

                    redirect('admin/addproduct');
                }
            }
        }
    }
}
?>