<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Kelas_Model extends CI_Model {

    protected $table = "kelas";

    public function tampil()
    {
        $this->db->order_by("kelas", "ASC");
        $hasil = $this->db->get("kelas")->result_array();
        foreach ($hasil as $key => $value) {
            $hasil[$key]['siswa'] = $this->db->get_where("siswa", ['c_kelas' => $value['c_kelas']])->result_array();
            $hasil[$key]['pelanggaran'] = $this->db->get_where("pelanggaran", ['c_kelas' => $value['c_kelas']])->result_array();
            $hasil[$key]['poin'] = $this->db->query("SELECT SUM(bobot) AS poin FROM pelanggaran WHERE c_kelas = '$value[c_kelas]'")->row_array()['poin'];
            $key++;
        }

        return $hasil;
    }

    public function tambah($c_kelas, $kelas)
    {
        $this->db->insert($this->table, ['c_kelas' => $c_kelas, 'kelas' => $kelas]);
    }

    public function edit($c_kelas, $kelas)
    {
        $this->db->update($this->table, ['kelas' => $kelas], ['c_kelas' => $c_kelas]);
    }

    public function hapus($c_kelas)
    {
        $this->db->delete($this->table, ['c_kelas' => $c_kelas]);
        $siswa = $this->db->get_where("siswa", ['c_kelas' => $c_kelas])->result_array();
        foreach ($siswa as $key => $value) {
            $this->db->delete("siswa", ['c_kelas' => $value['c_kelas']]);
            $this->db->delete("orangtua", ['c_siswa' => $value['c_siswa']]);
            $this->db->delete("pelanggaran", ['c_siswa' => $value['c_siswa']]);
        }
    }

    public function ambil($where)
    {
        $hasil = $this->db->get_where($this->table, $where)->result_array();
        return $hasil;
    }

}

/* End of file Kelas_Model.php */
