<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Siswa_Model extends CI_Model {

    protected $table = "siswa";

    public function tampil($c_kelas = null)
    {
        $hasil = empty($c_kelas) ? $this->db->get($this->table) : $this->db->get_where($this->table, ['c_kelas' => $c_kelas]);
        $hasil = $hasil->result_array();
        foreach ($hasil as $key => $value) {
            $hasil[$key]['kelas'] = $this->db->get_where("kelas", ['c_kelas' => $value['c_kelas']])->row_array();
            $hasil[$key]['poin']= $this->db->query("SELECT sum(bobot) as poin from pelanggaran where c_siswa='$value[c_siswa]'")->row_array()['poin'];
            $key++;
        }
        return $hasil;
    }

    public function tambah($data)
    {
        $this->db->insert($this->table, $data);
    }

    public function ambil($where)
    {
        $hasil = $this->db->get_where($this->table, $where);
        return $hasil;
    }

    public function edit($data, $c_siswa)
    {
        $this->db->update($this->table, $data, ['c_siswa' => $c_siswa]);
    }

    public function hapus($c_siswa)
    {
        if ($c_siswa == "semua") {
            $this->db->truncate($this->table);
            $this->db->truncate("orangtua");
            $this->db->truncate("pelanggaran");
        } else {
            $this->db->delete($this->table, ['c_siswa' => $c_siswa]);
            $this->db->delete("orangtua", ['c_siswa' => $c_siswa]);
            $this->db->delete("pelanggaran", ['c_siswa' => $c_siswa]);
        }
    }

    public function cari($nisn = null, $c_kelas)
    {
        $hasil = $this->db->get_where("kelas", ['c_kelas' => $c_kelas])->result_array();
        foreach ($hasil as $key => $value) {
            $hasil[$key]['siswa'] = empty($nisn) ? $this->db->get_where($this->table, ['c_kelas' => $value['c_kelas']])->result_array() : $this->db->query("SELECT * FROM siswa WHERE c_kelas = '".$value['c_kelas']."' AND (nisn LIKE '%$nisn%' OR nama LIKE '%$nisn%')")->result_array();
            $key++;
        }
        return $hasil;
    }

}

/* End of file Siswa_Model.php */
