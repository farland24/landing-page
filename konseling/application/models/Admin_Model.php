<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin_Model extends CI_Model {

	protected $table = "admin";

	public function tampil()
	{
		$hasil = $this->db->get($this->table)->row_array();
		return $hasil;
	}

	public function edit($data, $c_admin)
	{
		$this->db->update($this->table, $data, ['c_admin' => $c_admin]);
	}

	public function gantilogo($foto, $c_admin)
	{
		$admin = $this->db->get_where($this->table, ['c_admin' => $c_admin])->row_array();
		$this->db->update($this->table, ['foto' => $foto], ['c_admin' => $c_admin]);
		unlink(FCPATH . "cdn/img/logo/" . $admin['foto']);
	}

}

/* End of file Admin_Model.php */
/* Location: ./application/models/Admin_Model.php */