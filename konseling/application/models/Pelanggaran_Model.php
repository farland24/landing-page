<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Pelanggaran_Model extends CI_Model {

    protected $table = "pelanggaran";

    public function tampil($where = null)
    {
        if (empty($where)) {
            $hasil = $this->db->get($this->table)->result_array();
        } else {
            $hasil = $this->db->get_where($this->table, $where)->result_array();
        }
        foreach ($hasil as $key => $value) {
            $hasil[$key]['siswa'] = $this->db->get_where("siswa", ['c_siswa' => $value['c_siswa']])->result_array()[0];
            $hasil[$key]['guru'] = $this->db->get_where("guru", ['c_guru' => $value['c_guru']])->result_array()[0];
            $hasil[$key]['kelas'] = $this->db->get_where("kelas", ['c_kelas' => $value['c_kelas']])->result_array()[0];
            $hasil[$key]['benpel'] = $this->db->get_where("benpel", ['c_benpel' => $value['c_benpel']])->result_array()[0];
            $key++;
        }
        return $hasil;
    }

    public function tambah($data)
    {
        $this->db->insert($this->table, $data);
    }

    public function hapus($c_pelanggaran)
    {
        if ($c_pelanggaran == "semua") {
            $this->db->truncate($this->table);
        } else {
            $this->db->delete($this->table, ['c_pelanggaran' => $c_pelanggaran]);
        }
    }

    public function ambil($where)
    {
        $hasil = $this->db->get_where($this->table, $where)->result_array();
        foreach ($hasil as $key => $value) {
            $hasil[$key]['guru'] = $this->db->get_where("guru", ["c_guru" => $value['c_guru']])->row_array();
            $hasil[$key]['benpel'] = $this->db->get_where("benpel", ["c_benpel" => $value['c_benpel']])->row_array();
            $key++;
        }
        return $hasil;
    }

    public function siswa_top()
    {
        $this->db->from($this->table);
        $this->db->select("c_siswa, SUM(bobot) AS jumlah_pelanggaran");
        $this->db->group_by('c_siswa');
        $this->db->order_by('jumlah_pelanggaran', 'DESC');
        $this->db->limit(4);
        $hasil = $this->db->get()->result_array();

        foreach ($hasil as $key => $value) {
            $hasil[$key]['siswa'] = $this->db->get_where('siswa', ['c_siswa' => $value['c_siswa']])->result_array()[0];
            $hasil[$key]['kelas'] = $this->db->get_where('kelas', ['c_kelas' => $hasil[$key]['siswa']['c_kelas']])->result_array()[0];
            $key++;
        }

        return $hasil;
    }

    public function sering_dilakukan()
    {
        $this->db->from($this->table);
        $this->db->select("c_benpel, COUNT(c_benpel) AS jumlah");
        $this->db->group_by("c_benpel");
        $this->db->order_by("jumlah", "DESC");
        $this->db->limit(5);
        $hasil = $this->db->get()->result_array();

        foreach ($hasil as $key => $value) {
            $hasil[$key]['benpel'] = $this->db->get_where("benpel", ["c_benpel" => $value['c_benpel']])->result_array()[0];
            $key++;
        }

        return $hasil;
    }

    public function kategori()
    {
        $this->db->select("*");
        $this->db->from("katbenpel");
        $this->db->order_by("katbenpel", "ASC");
        $hasil = $this->db->get()->result_array();

        foreach($hasil as $key => $value) {
            $hasil[$key]['benpel'] = $this->db->get_where("benpel", ['c_katbenpel' => $value['c_katbenpel']])->result_array();
            $key++;
        }

        return $hasil;
    }

    public function tambahjenispelanggaran($c_katbenpel, $katbenpel)
    {
        $this->db->insert("katbenpel", ['c_katbenpel' => $c_katbenpel,'katbenpel' => $katbenpel]);
    }

    public function editjenispelanggaran($c_katbenpel, $katbenpel)
    {
        $this->db->update("katbenpel", ['katbenpel' => $katbenpel], ['c_katbenpel' => $c_katbenpel]);
    }

    public function hapusjenispelanggaran($c_katbenpel)
    {
        $this->db->delete("katbenpel", ['c_katbenpel' => $c_katbenpel]);
    }

    public function bentukpelanggaran()
    {
        $this->db->from("benpel");
        $this->db->select("*");
        $this->db->order_by("bobot", "ASC");
        $hasil = $this->db->get()->result_array();

        foreach ($hasil as $key => $value) {
            $hasil[$key]['pelanggaran'] = $this->db->get_where("katbenpel", ['c_katbenpel' => $value['c_katbenpel']])->result_array();
            $key++;
        }

        return $hasil;
    }

    public function editbentukpelanggaran($c_benpel, $benpel, $bobot)
    {
        $this->db->update('benpel', [
            'benpel' => $benpel,
            'bobot' => $bobot
        ], [
            'c_benpel' => $c_benpel
        ]);
        
        $this->db->update('pelanggaran', [
            'bobot' => $bobot
        ], [
            'c_benpel' => $c_benpel
        ]);
    }

    public function hapusbentukpelanggaran($c_benpel)
    {
        $this->db->delete("benpel", ['c_benpel' => $c_benpel]);
        $this->db->delete("pelanggaran", ['c_benpel' => $c_benpel]);
    }

    public function sanksipelanggaran($c_sanksi = null)
    {
        $this->db->order_by("bobot_dari", "ASC");
        empty($c_sanksi) ? "" : $this->db->where("c_sanksi", $c_sanksi);
        $hasil = $this->db->get("sanksi")->result_array();

        return $hasil;
    }

    public function ambilbentukpelanggaran($where)
    {
        $hasil = $this->db->get_where("benpel", $where)->row_array();
        return $hasil;
    }

    public function tambahsanksipelanggaran($data)
    {
        $this->db->insert("sanksi", $data);
    }

    public function editsanksipelanggaran($data, $c_sanksi)
    {
        $this->db->update("sanksi", $data, ['c_sanksi' => $c_sanksi]);
    }

    public function hapussanksipelanggaran($c_sanksi)
    {
        $this->db->delete("sanksi", ['c_sanksi' => $c_sanksi]);
    }

}

/* End of file Pelanggaran_Model.php */
