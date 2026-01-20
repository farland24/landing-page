<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Wali_Model extends CI_Model {

    protected $table = "orangtua";

    public function tampil()
    {
        $hasil = $this->db->get($this->table)->result_array();
        foreach ($hasil as $key => $value) {
            $hasil[$key]['siswa'] = $this->db->get_where('siswa', ['c_siswa' => $value['c_siswa']])->row_array();
            $hasil[$key]['kelas'] = $this->db->get_where('kelas', ['c_kelas' => $hasil[$key]['siswa']['c_kelas']])->row_array();
            $key++;
        }
        return $hasil;
    }

    public function ambil($where)
    {
        $hasil = $this->db->get_where($this->table, $where)->row_array();
        return $hasil;
    }

    public function tambah($data)
    {
        $this->db->insert($this->table, $data);
    }

    public function update($data, $c_orangtua)
    {
        $this->db->update($this->table, $data, ['c_orangtua' => $c_orangtua]);
    }

    public function hapus($c_orangtua)
    {
        $this->db->delete($this->table, ['c_orangtua' => $c_orangtua]);
        $this->db->delete("chat", ['c_orangtua' => $c_orangtua]);
        $this->db->delete("relasichat", ['c_orangtua' => $c_orangtua]);
    }

}

/* End of file Wali_Model.php */
