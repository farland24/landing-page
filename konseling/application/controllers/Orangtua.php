<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Orangtua extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model(['Siswa_Model', 'Guru_Model', 'Wali_Model', 'Pelanggaran_Model', 'Kelas_Model', 'Pesan_Model']);
		$this->auth();
	}

	public function index()
	{
		$data['siswa'] = $this->Siswa_Model->ambil(['c_siswa' => $this->session->userdata('c_siswa')])->row_array();
		$data = [
            'siswa' => $this->Siswa_Model->ambil(['c_siswa' => $this->session->userdata('c_siswa')])->row_array(),
            'kelas' => $this->Kelas_Model->ambil(['c_kelas' => $data['siswa']['c_kelas']])[0],
            'pelanggaran' => $this->Pelanggaran_Model->ambil(['c_siswa' => $data['siswa']['c_siswa']]),
            'poin' => $this->db->query("SELECT sum(bobot) as poin FROM pelanggaran where c_siswa='".$data['siswa']['c_siswa']."'")->row_array()['poin']
        ];
        $data['siswa']['tl'] = $this->tgl($data['siswa']['tl']);
		$this->orangtua("pelanggaransiswa", $data);
	}

	public function dataguru()
	{
		$data['siswa'] = $this->Siswa_Model->ambil(['c_siswa' => $this->session->userdata('c_siswa')])->row_array();
		$data = [
            'siswa' => $this->Siswa_Model->ambil(['c_siswa' => $this->session->userdata('c_siswa')])->row_array(),
            'kelas' => $this->Kelas_Model->ambil(['c_kelas' => $data['siswa']['c_kelas']])[0],
            'pelanggaran' => $this->Pelanggaran_Model->ambil(['c_siswa' => $data['siswa']['c_siswa']]),
            'poin' => $this->db->query("SELECT sum(bobot) as poin FROM pelanggaran where c_siswa='".$data['siswa']['c_siswa']."'")->row_array()['poin']
        ];
        $data['siswa']['tl'] = $this->tgl($data['siswa']['tl']);
        $data['guru'] = $this->Guru_Model->tampil();
        for ($i=0; $i < count($data['guru']); $i++) { 
			$data['guru'][$i]['relasichat'] = count($this->Pesan_Model->relasichat($data['guru'][$i]['c_guru'], $this->session->userdata('c_orangtua')));
		}
		$this->orangtua("guru", $data);
	}

	public function tambahrelasichat($c_guru = null)
	{
		if (empty($c_guru)) {
			$this->notif("guru tidak diketahui", "danger");
			goto output;
		}

		$this->Pesan_Model->tambahrelasichat($c_guru, $this->session->userdata('c_orangtua'));
		$this->notif("relasi chat berhasil ditambahkan", "success");

		output:
		redirect(base_url("Orangtua/dataguru"));
	}

	public function pesan($c_guru = null)
	{
		$data = [
			'guru' => $this->Guru_Model->tampil()
		];
		if (!empty($c_guru)) {
			$data['guruterpilih'] = $this->Guru_Model->ambil(['c_guru' => $c_guru]);
		}

		$this->orangtua("pesan", $data);
	}

	public function tambahpesan($c_guru = null)
	{
		if (empty($c_guru)) {
			$this->notif("kesalahan! pesan tidak diketahui", "danger");
			goto output;
		}
		$input = $this->input->post();
		$pesan = $input['pesan'];
		$this->Pesan_Model->tambah($c_guru, $this->session->userdata('c_orangtua'), $pesan, "w");
		$this->notif("pesan berhasil dikirim", "success");

		output:
		redirect(base_url("Orangtua/pesan/".$c_guru));
	}

	public function hapuspesan($c_guru = null)
	{
		if (empty($c_guru)) {
			$this->notif("data pesan tidak diketahui", "danger");
			goto output;
		}

		$this->Pesan_Model->hapus($c_guru, $this->session->userdata('c_orangtua'));
		$this->notif("pesan berhasil dihapus", "warning");

		output:
		redirect(base_url("Orangtua/pesan/".$c_guru));
	}

	public function printpelanggaransiswa($c_siswa = null)
    {
        $data = [
            "pelanggaran" => $this->Pelanggaran_Model->tampil()
        ];

        if (!empty($c_siswa)) {
        	$data['pelanggaran'] = $this->Pelanggaran_Model->tampil(['c_siswa' => $c_siswa]);
            $data['siswa'] = $this->Siswa_Model->ambil(['c_siswa' => $c_siswa])->result_array()[0];
        }

        ob_start();
        require APPPATH . "views/admin/printpelanggaransiswa.php";
        $html = ob_get_clean();
        ob_clean();
        
        $this->generate_pdf($html, "LAPORAN PELANGGARAN SISWA ".(empty($data['siswa']['nama']) ? "" : $data['siswa']['nama']));
    }

}

/* End of file Orangtua.php */
/* Location: ./application/controllers/Orangtua.php */