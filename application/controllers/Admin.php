<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Admin extends CI_Controller
{
	function __construct()
	{
		parent::__construct();
		if (!$this->session->userdata('email')) {
			redirect('login');
		}
		$this->load->helper('tgl_indo');
		$this->load->helper('sem_tapel');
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
		$this->load->model('Pd_model');
		$data['countPD'] = $this->Pd_model->countPD();
		$data['countPDL'] = $this->Pd_model->countPDL();
		$data['countPDP'] = $this->Pd_model->countPDP();
		$data['countPDK'] = $this->Pd_model->countPDK();
		$data['judul'] = 'Halaman Beranda';
		$this->load->view('templates/header', $data);
		$this->load->view('beranda', $data);
		$this->load->view('templates/footer');
	}

	public function biodata($SemID = NULL, $RomID = NULL)
	{
		$this->load->model('Pd_model');
		$data['pesertadidik'] = $this->Pd_model->getAllPd();
		$data['judul'] = 'Halaman Biodata';
		$data['SemID'] = $SemID;
		$data['RomID'] = $RomID;
		$this->load->view('templates/header', $data);
		$this->load->view('biodata', $data);
		$this->load->view('templates/footer');
	}

	public function daftarpd($Sem, $RomID)
	{
		$this->load->model('Pd_model');
		$data['pesertadidik'] = $this->Pd_model->getPDRombel($Sem, $RomID);
		$data['judul'] = 'Daftar Peserta Didik';
		$data['sem'] = $Sem;
		$data['RomID'] = $RomID;
		$this->load->view('templates/header', $data);
		$this->load->view('daftarpd', $data);
		$this->load->view('templates/footer');
	}

	public function nilaipd($Sem, $RomID)
	{
		$this->load->model('Pd_model');
		$this->load->model('Struktur_model');
		$data['pesertadidik'] = $this->Pd_model->getPDRombel($Sem, $RomID);
		$data['judul'] = 'Daftar Nilai Peserta Didik';
		$data['sem'] = $Sem;
		$data['RomID'] = $RomID;
		$this->load->view('nilaipd', $data);
	}

	public function ratapd($Sem, $RomID)
	{
		$this->load->model('Pd_model');
		$this->load->model('Struktur_model');
		$data['pesertadidik'] = $this->Pd_model->getPDRombel($Sem, $RomID);
		$data['judul'] = 'Daftar Nilai Peserta Didik';
		$data['sem'] = $Sem;
		$data['RomID'] = $RomID;
		$this->load->view('ratapd', $data);
	}

	public function detail($IdPD)
	{
		$this->load->model('Pd_model');
		$data['judul'] = 'Detail Peserta Didik';
		$data['pd'] = $this->Pd_model->getPDByID($IdPD);
		$data['idpd'] = $IdPD;
		$this->load->view('templates/header', $data);
		$this->load->view('detail', $data);
		$this->load->view('templates/footer');
	}
	public function cetakpd($IdPD)
	{
		// panggil library yang kita buat sebelumnya yang bernama pdfgenerator
		$this->load->library('pdfgenerator');

		// filename dari pdf ketika didownload
		$file_pdf = 'laporan_buku_induk';
		// setting paper
		$paper = '[0, 0, 609.4488, 935.433]';
		//orientasi paper potrait / landscape
		$orientation = "landscape";

		$this->load->model('Pd_model');
		$this->load->model('Struktur_model');
		$data['judul'] = 'Cetak Buku Induk Peserta Didik';
		$data['pd'] = $this->Pd_model->getPDByID($IdPD);
		$data['idpd'] = $IdPD;
		$html = $this->load->view('cetakpd', $data, true);

		$this->pdfgenerator->generate($html, $file_pdf, $paper, $orientation);
	}
	public function cetaktranskrip($IdPD)
	{
		// panggil library yang kita buat sebelumnya yang bernama pdfgenerator
		$this->load->library('pdfgenerator');

		// filename dari pdf ketika didownload
		$file_pdf = 'laporan_buku_induk';
		// setting paper
		// $paper = array(0,0,609.4488,935.433);
		$paper = array(0,0,609.4488,935.433);
		//orientasi paper potrait / landscape
		$orientation = "potrait";

		$this->load->model('Pd_model');
		$this->load->model('Struktur_model');
		$data['judul'] = 'Cetak Buku Induk Peserta Didik';
		$data['pd'] = $this->Pd_model->getPDByID($IdPD);
		$data['idpd'] = $IdPD;
		$html = $this->load->view('cetaktranskrip', $data, true);

		$this->pdfgenerator->generate($html, $file_pdf, $paper, $orientation);
	}
	public function legerpd($IdPD)
	{
		// panggil library yang kita buat sebelumnya yang bernama pdfgenerator

		$this->load->model('Pd_model');
		$this->load->model('Struktur_model');
		$data['judul'] = 'Cetak Leger Peserta Didik';
		$data['pd'] = $this->Pd_model->getPDByID($IdPD);
		$data['idpd'] = $IdPD;
		$html = $this->load->view('legerpd', $data);

	}
	public function keluar()
	{
		$this->session->unset_userdata('email');
		redirect('login');
	}
	public function upload($NIS)
	{
		$target_dir = "./public/images/pd/";
		$target_file = $target_dir . $NIS . ".jpg";
		$uploadOk = 1;
		$imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));

		// Check if image file is a actual image or fake image
		if (isset($_POST["submit"])) {
			$check = getimagesize($_FILES["fileToUpload"]["tmp_name"]);
			if ($check !== false) {
				$uploadOk = 1;
			} else {
				$uploadOk = 0;
			}
		}

		// // Check if file already exists
		// if (file_exists($target_file)) {
		// echo "Sorry, file already exists.";
		// $uploadOk = 0;
		// }

		// Check file size
		if ($_FILES["fileToUpload"]["size"] > 500000) {
			echo "
		<script>
		alert('Maaf File tidak boleh lebih dari 500 kb.');
		window.history.back(-1);
		</script>
		";
			$uploadOk = 0;
		}

		// Allow certain file formats
		if ($imageFileType != "jpg") {
			echo "
		<script>
		alert('Maaf, Gambar Harus jpg.');
		window.history.back(-1);
		</script>
		";
			$uploadOk = 0;
		}

		// Check if $uploadOk is set to 0 by an error
		if ($uploadOk == 0) {
			echo "
		<script>
		alert('Maaf, Maaf Upload Gagal.');
		window.history.back(-1);
		</script>
		";
			// if everything is ok, try to upload file
		} else {
			if (move_uploaded_file($_FILES["fileToUpload"]["tmp_name"], $target_file)) {
				echo "<script>
			alert('Upload Berhasil.');
			window.location = '" . base_url() . "admin/detail/" . $NIS . "';
			</script>";
			} else {
				echo "<script>
			alert('Maaf, Maaf Upload Gagal.');
			window.history.back(-1);
			</script>";
			}
		}
	}
}
