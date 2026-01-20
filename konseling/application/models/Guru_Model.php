<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Guru_Model extends CI_Model {

    protected $table = "guru";

    public function tampil()
    {
        $hasil = $this->db->get($this->table)->result_array();
        return $hasil;
    }

    public function tambah($data)
    {
    	$this->db->insert($this->table, $data);
    }

    public function edit($data, $c_guru)
    {
    	$this->db->update($this->table, $data, ['c_guru' => $c_guru]);
    }

    public function hapus($c_guru)
    {
    	$this->db->delete($this->table, ['c_guru' => $c_guru]);
        $this->db->delete("pelanggaran", ['c_guru' => $c_guru]);
        $this->db->delete("chat", ['c_guru' => $c_guru]);
        $this->db->delete("relasichat", ['c_guru' => $c_guru]);
    }

    public function ambil($where)
    {
    	$hasil = $this->db->get_where($this->table, $where)->row_array();
    	return $hasil;
    }

    public function ubahfoto($c_guru, $foto)
    {
        $data = $this->db->get_where($this->table, ['c_guru' => $c_guru])->row_array();
        $this->db->update($this->table, ['foto' => $foto], ['c_guru' => $c_guru]);
        if (!empty($data['foto'])) {
            unlink(FCPATH . "cdn/img/guru/". $data['foto']);
        }
    }

}

/* End of file Guru_Model.php */
