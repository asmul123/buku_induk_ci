<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Registrasi extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->library('form_validation');
	}

	/**
	 * Index Page for this controller.
	 *
	 * Maps to the following URL
	 * 		http://example.com/index.php/welcome
	 *	- or -
	 * 		http://example.com/index.php/welcome/index
	 *	- or -
	 * Since this controller is set as the default controller in
	 * config/routes.php, it's displayed at http://example.com/
	 *
	 * So any other public methods not prefixed with an underscore will
	 * map to /index.php/welcome/<method_name>
	 * @see https://codeigniter.com/userguide3/general/urls.html
	 */

	public function index()
	{
		$this->form_validation->set_rules('name', 'Nama Lengkap', 'required|trim');
		$this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|is_unique[users.email]');
		$this->form_validation->set_rules('password', 'Kata Sandi', 'required|trim|min_length[6]');
		$this->form_validation->set_rules('password2', 'Konfirmasi Kata Sandi', 'required|trim|matches[password]');
		if ($this->form_validation->run() == false) {
			$data['judul'] = 'Halaman Registrasi';
			$this->load->view('registrasi', $data);
		} else {
			$data = [
				'user_id' => '124cbcff-67bb-46fc-b460-33f9027de1c5',
				'name' => htmlspecialchars($this->input->post('name', true)),
				'email' => htmlspecialchars($this->input->post('email', true)),
				'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
				'password_dapo' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
				'last_sync' => '2019-12-06 06:29:21'

			];
			$this->db->insert('users', $data);
			$this->session->set_flashdata('pesan', '<div class="alert alert-success" role="alert">Selamat! Registrasi Berhasil</div>');
			redirect('login');
		}
	}
}
