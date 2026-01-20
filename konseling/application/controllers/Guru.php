<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Guru extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model(['Siswa_Model', 'Guru_Model', 'Wali_Model', 'Pelanggaran_Model', 'Kelas_Model', 'Pesan_Model']);
		$this->auth();
	}

	public function index()
	{
		$guru = $this->Guru_Model->ambil(['c_guru' => $this->session->userdata('c_guru')]);
		$this->session->set_userdata($guru);
		$data = [
            'jumlah_siswa' => count($this->Siswa_Model->tampil()),
            'jumlah_guru' => count($this->Guru_Model->tampil()),
            'jumlah_wali' => count($this->Wali_Model->tampil()),
            'jumlah_pelanggaran' => count($this->Pelanggaran_Model->tampil()),
            'pelanggar_top' => $this->Pelanggaran_Model->siswa_top(),
            'pelanggaran_sering_dilakukan' => $this->Pelanggaran_Model->sering_dilakukan(),
            'kelas' => $this->Kelas_Model->tampil()
        ];
		$this->guru("dashboard", $data);
	}

	public function inputpelanggaran()
	{
		$data = [
			'kelas' => $this->Kelas_Model->tampil()
		];
		if (!empty($this->input->get())) {
			$input = $this->input->get();
			$this->session->set_flashdata('pencarian', $input);
			if (empty($input['c_kelas'])) {
				$this->notif("kelas harus dipilih", "danger");
				redirect(base_url("Guru/inputpelanggaran"));
			}
			$data['siswa'] = $this->Siswa_Model->cari($input['nisn'], $input['c_kelas']);
		}

		$this->guru("inputpelanggaran", $data);
	}

	public function pilihinputpelanggaran()
	{
		$input = $this->input->post();
		$pilihan = $input['pilih'];
		if (count($pilihan)) {
			for ($i=0; $i < count($pilihan); $i++) { 
				$data['siswa'][$i] = $this->Siswa_Model->ambil(['c_siswa' => $pilihan[$i]])->row_array();
				$data['siswa'][$i]['kelas'] = $this->Kelas_Model->ambil(['c_kelas' => $data['siswa'][$i]['c_kelas']])[0];
			}
			$data['pelanggaran'] = $this->Pelanggaran_Model->kategori();
			$this->guru("pilihinputpelanggaran", $data);
		} else {
			$this->notif("tidak ada siswa terpilih", "danger");
			redirect(base_url("Guru/inputpelanggaran"));
		}
	}

	public function konfirmasipelanggaran()
	{
		$input = $this->input->post();
		$siswa = $input['pilihsis'];
		$benpel = $input['pilihben'];
		if (count($siswa) <= 0) {
			$this->notif("siswa harus dipilih", "danger");
			redirect(base_url("Guru/inputpelanggaran"));
		} else {
			for ($i=0; $i < count($siswa); $i++) { 
				for ($j=0; $j < count($benpel); $j++) { 
					$data = [
						'c_pelanggaran' => $this->random(4),
						'c_siswa' => $siswa[$i],
						'c_kelas' => $this->Siswa_Model->ambil(['c_siswa' => $siswa[$i]])->row_array()['c_kelas'],
						'c_benpel' => $benpel[$j],
						'bobot' => $this->Pelanggaran_Model->ambilbentukpelanggaran(['c_benpel' => $benpel[$j]])['bobot'],
						'c_guru' => $this->session->userdata('c_guru'),
						'at' => date('Y-m-d H:i:s')
					];
					$this->Pelanggaran_Model->tambah($data);
				}
			}
			$this->notif("pelanggaran siswa berhasil ditambahkan", "success");
			redirect(base_url("Guru/inputpelanggaran"));
		}
	}

	public function sanksi()
	{
		$data = [
            'sanksi' => $this->Pelanggaran_Model->sanksipelanggaran()
        ];
		$this->guru("sanksi", $data);
	}

	public function pesan($c_orangtua = null)
	{
		$data = [
			'wali' => $this->Wali_Model->tampil()
		];
		if (!empty($c_orangtua)) {
			$data['waliterpilih'] = $this->Wali_Model->ambil(['c_orangtua' => $c_orangtua]);
		}

		$this->guru("pesan", $data);
	}

	public function tambahpesan($c_orangtua = null)
	{
		if (empty($c_orangtua)) {
			$this->notif("kesalahan! pesan tidak diketahui", "danger");
			goto output;
		}
		$input = $this->input->post();
		$pesan = $input['pesan'];
		$this->Pesan_Model->tambah($this->session->userdata('c_guru'), $c_orangtua, $pesan, "g");
		$this->notif("pesan berhasil dikirim", "success");

		output:
		redirect(base_url("Guru/pesan/".$c_orangtua));
	}

	public function hapuspesan($c_orangtua = null)
	{
		if (empty($c_orangtua)) {
			$this->notif("data pesan tidak diketahui", "danger");
			goto output;
		}

		$this->Pesan_Model->hapus($this->session->userdata('c_guru'), $c_orangtua);
		$this->notif("pesan berhasil dihapus", "warning");

		output:
		redirect(base_url("Guru/pesan/".$c_orangtua));
	}

	public function walimurid()
	{
		$data = [
			'walimurid' => $this->Wali_Model->tampil()
		];
		for ($i=0; $i < count($data['walimurid']); $i++) { 
			$data['walimurid'][$i]['relasichat'] = count($this->Pesan_Model->relasichat($this->session->userdata('c_guru'), $data['walimurid'][$i]['c_orangtua']));
		}
		$this->guru("walimurid", $data);
	}

	public function tambahrelasichat($c_orangtua = null)
	{
		if (empty($c_orangtua)) {
			$this->notif("walimurid tidak diketahui", "danger");
			goto output;
		}

		$this->Pesan_Model->tambahrelasichat($this->session->userdata('c_guru'), $c_orangtua);
		$this->notif("relasi chat berhasil ditambahkan", "success");

		output:
		redirect(base_url("Guru/walimurid"));
	}

	public function history()
	{
		$data = [
			'pelanggaran' => $this->Pelanggaran_Model->tampil()
		];

		$this->guru("history", $data);
	}

	public function hapuspelanggaran($c_pelanggaran = null)
	{
		if (empty($c_pelanggaran)) {
			$this->notif("pelanggaran tidak diketahui", "danger");
			goto output;
		}

		$this->Pelanggaran_Model->hapus($c_pelanggaran);
		$this->notif("pelanggaran berhasil dihapus", "warning");

		output:
		redirect(base_url("Guru/history"));
	}

	public function showsiswa($nisn = null, $tipe = null)
    {
        $nisn = empty($this->input->get('search')) ? $nisn : $this->input->get('search');
        if (empty($nisn)) {
            redirect(base_url("Admin/siswa"));
        }

        $siswa = $this->Siswa_Model->ambil(['nisn' => $nisn])->row_array();
        $data['siswa'] = empty($siswa) ? $this->Siswa_Model->ambil(['nama' => $nisn])->row_array() : $siswa;
        if (!empty($data['siswa'])) {
            $data = [
            	'siswa' => empty($siswa) ? $this->Siswa_Model->ambil(['nama' => $nisn])->row_array() : $siswa,
                'kelas' => $this->Kelas_Model->ambil(['c_kelas' => $data['siswa']['c_kelas']])[0],
                'pelanggaran' => $this->Pelanggaran_Model->ambil(['c_siswa' => $data['siswa']['c_siswa']]),
                'poin' => $this->db->query("SELECT sum(bobot) as poin FROM pelanggaran where c_siswa='".$data['siswa']['c_siswa']."'")->row_array()['poin'],
                'walimurid' => $this->Wali_Model->ambil(['c_siswa' => $data['siswa']['c_siswa']])
            ];
            $data['siswa']['tl'] = $this->tgl($data['siswa']['tl']);
        }

        if ($tipe == "pelanggaran") {
            $this->guru("lihatpelanggaransiswa", $data);
        } else {
            $this->guru("showsiswa", $data);
        }
    }

    public function gantifoto()
    {
    	$config['upload_path'] = 'cdn/img/guru/';
    	$config['allowed_types'] = 'jpeg|jpg|png';
    	$config['max_size']  = '999999999';
    	
    	$this->load->library('upload', $config);
    	
    	if ( ! $this->upload->do_upload('foto')){
    		$this->notif($this->upload->display_errors(), "danger");
    		goto output;
    	}
    	else{
    		$this->Guru_Model->ubahfoto($this->session->userdata('c_guru'), $this->upload->data('file_name'));
    		$this->notif("foto berhasil disimpan", "info");
    		goto output;
    	}

    	output:
    	redirect(base_url("Guru"));
    }

    public function printpelanggaranguru($c_guru = null)
    {
        $data = [
            'siswa' => $this->Pelanggaran_Model->tampil(['c_guru' => $c_guru]),
            'guru' => $this->Guru_Model->ambil(['c_guru' => $c_guru])
        ];

        ob_start();
        require APPPATH . "views/admin/printpelanggaranguru.php";
        $html = ob_get_clean();
        ob_clean();

        $this->generate_pdf($html, "LAPORAN PELANGGARAN SISWA OLEH ".$data['guru']['nama']);
    }

}

/* End of file Guru.php */
/* Location: ./application/controllers/Guru.php */