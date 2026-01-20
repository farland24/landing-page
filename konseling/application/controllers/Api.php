<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Api extends CI_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Pesan_Model');
	}

	public function response($value = null)
	{
		if (!empty($value)) {
			header('Content-Type: application/json; charset=UTF-8');
			echo json_encode($value);
		}
	}

	public function chat()
	{
		$input = $this->input->post();
		$c_guru = $input['c_guru'];
		$c_orangtua = $input['c_orangtua'];
		$tipe = $input['tipe'];

		if (empty($c_guru) || empty($c_orangtua) || empty($tipe)) {
			$hasil = [
				'error' => true,
				'message' => "kesalahan! Chat tidak ditemukan"
			];
			goto output;
		}

		$hasil['error'] = false;
		$hasil['message'] = "pesan tidak ditemukan";
		$hasil['data'] = [];

		$pesan = $this->Pesan_Model->tampil($c_guru, $c_orangtua, $tipe);
		foreach ($pesan as $key => $value) {
			$hasil['error']= false;
			$hasil['message'] = "pesan ditemukan";
			$hasil['data'][$key++] = $value;
		}

		output:
		return $this->response($hasil);
	}

}

/* End of file Api.php */
/* Location: ./application/controllers/Api.php */