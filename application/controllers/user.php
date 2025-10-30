<?php
class User extends CI_Controller
{

	public function __construct()
	{
		parent::__construct();
		$this->load->helper('url');
		$this->load->library('form_validation');
		$this->load->model('user_model');
		$this->load->database();
		$this->load->library('session');
	}

	public function signup()
	{


		$this->load->view('signup_form');
	}

	public function submit()
	{
		$this->load->library('form_validation');

		$this->form_validation->set_rules('email', 'Email', 'required|valid_email');
		$this->form_validation->set_rules('name', 'Name', 'required');
		$this->form_validation->set_rules('password', 'Password', 'required');

		if ($this->form_validation->run() == FALSE) {

			$this->load->view('signup_form');
		} else {

			$data = [
				'name' => $this->input->post('name'),
				'email' => $this->input->post('email'),
				'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT) // Hash password
			];

			$this->load->model('user_model');


			$response = $this->user_model->store($data);

			if ($response) {

				$this->load->library('session');


				$this->session->set_userdata([
					'user_id' => $response,
					'username' => $data['name'],
					'logged_in' => TRUE
				]);


				redirect('user/home');
			} else {
				echo 'Failed to register';
			}
		}
	}

	//login section 
	public function login()
	{

		if ($this->session->has_userdata('id')) {
			redirect('user/home');
		}


		$this->load->view('login_form');
	}

	public function login_user()
	{


		$this->form_validation->set_rules('email', 'Email', 'required');
		$this->form_validation->set_rules('password', 'Password', 'required');

		if ($this->form_validation->run() == FALSE) {
			$this->load->view('login_form');
		} else {
			$email = $this->input->post('email');
			$password = $this->input->post('password');
			$this->load->database();
			$this->load->model('user_model');
			if ($user = $this->user_model->getUser($email)) {
				if ($user->password == $password) {

					$this->load->library('session');
					$this->session->set_userdata('id', $user->id);
					redirect('user/home');

				} else {
					echo "Login Error!";
				}
			} else {
				echo "No account exists with this email!";
			}
		}


	}

	public function home()
	{

		$this->load->view('home');
	}
	public function add_to_cart($product_id)
	{

		$product = $this->User_model->get_product($product_id);

		if ($product) {

			$cart = $this->session->userdata('cart') ? $this->session->userdata('cart') : [];


			if (isset($cart[$product_id])) {
				$cart[$product_id]['quantity'] += 1;
			} else {
				$cart[$product_id] = [
					'id' => $product->id,
					'name' => $product->name,
					'price' => $product->price,
					'quantity' => 1
				];
			}


			$this->session->set_userdata('cart', $cart);


			redirect('user/home');
		} else {
			echo "Product not found!";
		}
	}
	

	public function logout()
	{


		$this->session->unset_userdata('id');
		redirect('user/login');
	}
}


?>