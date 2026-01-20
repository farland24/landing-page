<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Pesan_Model extends CI_Model {

	protected $table = "chat";

	public function tampil($c_guru, $c_orangtua, $tipe)
	{
		if ($tipe == 'g') {
			$this->db->update($this->table, [
				'sg' => 'y'
			], [
				'c_guru' => $c_guru,
				'c_orangtua' => $c_orangtua
			]);	
		} else {
			$this->db->update($this->table, [
				'sw' => 'y'
			], [
				'c_guru' => $c_guru,
				'c_orangtua' => $c_orangtua
			]);
		}
		$this->db->order_by("at", "ASC");
		$hasil = $this->db->get_where($this->table, ['c_guru' => $c_guru, 'c_orangtua' => $c_orangtua])->result_array();

		foreach ($hasil as $key => $value) {
			$hasil[$key]['guru'] = $this->db->get_where("guru", ['c_guru' => $c_guru])->row_array();
			$hasil[$key]['orangtua'] = $this->db->get_where("orangtua", ['c_orangtua' => $c_orangtua])->row_array();
			$key++;
		}

		return $hasil;
	}

	public function tambah($c_guru, $c_orangtua, $pesan, $tipe)
	{
		$this->db->insert($this->table, [
			'c_guru' => $c_guru,
			'c_orangtua' => $c_orangtua,
			'pesan' => $pesan,
			'at' => date('Y-m-d h:i:s'),
			'w_g' => $tipe,
			'sg' => ($tipe == 'g') ? "y" : "n",
			'sw' => ($tipe == 'w') ? "y" : "n"
		]);
	}

	public function relasichat($c_guru, $c_orangtua)
	{
		$hasil = $this->db->get_where('relasichat', ['c_guru' => $c_guru, 'c_orangtua' => $c_orangtua])->result_array();
		return $hasil;
	}

	public function tambahrelasichat($c_guru, $c_orangtua)
	{
		$this->db->insert("relasichat", ['c_guru' => $c_guru, 'c_orangtua' => $c_orangtua]);
	}

	public function hapus($c_guru, $c_orangtua)
	{
		$this->db->delete($this->table, ['c_guru' => $c_guru, 'c_orangtua' => $c_orangtua]);
	}

}

/* End of file Pesan_Model.php */
/* Location: ./application/models/Pesan_Model.php */