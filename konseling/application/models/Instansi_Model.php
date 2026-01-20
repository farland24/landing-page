<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Instansi_Model extends CI_Model {

	protected $table = "instansi";

	public function ambil($id)
	{
		$hasil = $this->db->get_where($this->table, ['id' => $id])->row_array();
		return $hasil;
	}

	public function edit($data, $id)
	{
		$instansi = $this->db->get_where($this->table, ['id' => $id])->row_array();
		
		if (empty($instansi)) {
			$data['id'] = $id;
			$this->db->insert($this->table, $data);
		} else {
			$this->db->update($this->table, $data, ['id' => $id]);
			unlink(FCPATH . "cdn/img/instansi/" . $instansi['logo']);
		}
	}

}

/* End of file Instansi_Model.php */
/* Location: ./application/models/Instansi_Model.php */