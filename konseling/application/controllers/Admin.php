<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Admin extends MY_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model(['Siswa_Model', 'Guru_Model', 'Wali_Model', 'Pelanggaran_Model', 'Kelas_Model', 'Admin_Model', 'Instansi_Model']);
        $this->auth();
    }

    public function index()
    {
        $this->dashboard();
    }

    public function dashboard()
    {
        $data = [
            'jumlah_siswa' => count($this->Siswa_Model->tampil()),
            'jumlah_guru' => count($this->Guru_Model->tampil()),
            'jumlah_wali' => count($this->Wali_Model->tampil()),
            'jumlah_pelanggaran' => count($this->Pelanggaran_Model->tampil()),
            'pelanggar_top' => $this->Pelanggaran_Model->siswa_top(),
            'pelanggaran_sering_dilakukan' => $this->Pelanggaran_Model->sering_dilakukan(),
            'kelas' => $this->Kelas_Model->tampil()
        ];
        $this->admin('dashboard', $data);
    }

    // Kategori / Jenis Pelanggaran
    public function kategoripelanggaran()
    {
        $data = [
            'kategori_pelanggaran' => $this->Pelanggaran_Model->kategori()
        ];

        $this->admin('kategoripelanggaran', $data);
    }

    public function tambahjenispelanggaran()
    {
        $input = $this->input->post();
        $katbenpel = $input['katbenpel'];

        if (empty($katbenpel)) {
            $this->notif("katbenpel harus diset", "danger");
            redirect(base_url("Admin/kategoripelanggaran"));
        }

        $c_katbenpel = $this->random(9);
        $this->Pelanggaran_Model->tambahjenispelanggaran($c_katbenpel, $katbenpel);
        $this->notif("kategori pelanggaran berhasil disimpan", "success");
        redirect(base_url("Admin/kategoripelanggaran"));
    }

    public function editjenispelanggaran($c_katbenpel = null)
    {
        if (empty($c_katbenpel)) {
            $this->notif("katbenpel tidak diketahui", "danger");
            redirect(base_url("Admin/kategoripelanggaran"));
        }

        $input = $this->input->post();
        $katbenpel = $input['katbenpel'];

        if (empty($katbenpel) || $katbenpel == '') {
            $this->notif("katbenpel harus diset", "danger");
            redirect(base_url("Admin/kategoripelanggaran"));
        }

        $this->Pelanggaran_Model->editjenispelanggaran($c_katbenpel, $katbenpel);
        $this->notif("kategori pelanggaran berhasil diedit", "info");
        redirect(base_url("Admin/kategoripelanggaran"));
    }

    public function hapusjenispelanggaran($c_katbenpel)
    {
        if (empty($c_katbenpel)) {
            $this->notif("katbenpel tidak diketahui", "danger");
            redirect(base_url("Admin/kategoripelanggaran"));
        }

        $this->Pelanggaran_Model->hapusjenispelanggaran($c_katbenpel);
        $this->notif("kategori pelanggaran berhasil dihapus", "warning");
        redirect(base_url("Admin/kategoripelanggaran"));
    }

    // Bentuk Pelanggaran
    public function bentukpelanggaran()
    {
        $data = [
            'bentuk_pelanggaran' => $this->Pelanggaran_Model->bentukpelanggaran()
        ];
        $this->admin("bentukpelanggaran", $data);
    }

    public function editbentukpelanggaran($c_benpel = null)
    {
        if (empty($c_benpel)) {
            $this->notif("benpel tidak diketahui", "danger");
            goto output;
        }

        $input = $this->input->post();
        $benpel = $input['benpel'];
        $bobot = $input['bobot'];

        if (empty($benpel)) {
            $this->notif("benpel harus diset", "danger");
            goto output;
        }
        if (empty($bobot)) {
            $this->notif("bobot harus diset", "danger");
            goto output;
        }

        $this->Pelanggaran_Model->editbentukpelanggaran($c_benpel, $benpel, $bobot);
        $this->notif("bentuk pelanggaran berhasil diedit", "info");

        output:
        redirect(base_url("Admin/bentukpelanggaran"));
    }

    public function hapusbentukpelanggaran($c_benpel = null)
    {
        if (empty($c_benpel)) {
            $this->notif("benpel tidak diketahui", "danger");
            goto output;
        }

        $this->Pelanggaran_Model->hapusbentukpelanggaran($c_benpel);
        $this->notif("bentuk pelanggaran berhasil dihapus", "warning");

        output:
        redirect(base_url("Admin/bentukpelanggaran"));
    }

    // Sanksi Pelanggaran
    public function sanksipelanggaran()
    {
        $data = [
            'sanksi' => $this->Pelanggaran_Model->sanksipelanggaran()
        ];
        $this->admin("sanksipelanggaran", $data);
    }

    public function tambahsanksipelanggaran($method = null)
    {
        if ($method == "add") {
            $input = $this->input->post();

            $kriteria = $input['kriteria'];
            $bobot_dari = $input['bobot_dari'];
            $bobot_sampai = $input['bobot_sampai'];
            $sanksi = $input['sanksi'];

            $this->session->set_flashdata("kriteria", $kriteria);
            $this->session->set_flashdata("bobot_dari", $bobot_dari);
            $this->session->set_flashdata("bobot_sampai", $bobot_sampai);
            $this->session->set_flashdata("sanksi", $sanksi);

            if (empty($kriteria)) {
                $this->notif("kriteria harus diset", "danger");
                goto output;
            }
            if (empty($bobot_dari)) {
                $this->notif("bobot_dari harus diset", "danger");
                goto output;
            }
            if (empty($bobot_sampai)) {
                $this->notif("bobot_sampai harus diset", "danger");
                goto output;
            }
            if (empty($sanksi)) {
                $this->notif("sanksi harus diset", "danger");
                goto output;
            }

            $data = [
                'kriteria' => $kriteria,
                'bobot_dari' => $bobot_dari,
                'bobot_sampai' => $bobot_sampai,
                'sanksi' => $sanksi
            ];

            $this->Pelanggaran_Model->tambahsanksipelanggaran($data);
            $this->notif("sanksi pelanggaran berhasil disimpan", "success");
            output:
            redirect(base_url("Admin/tambahsanksipelanggaran"));
        } else {
            $this->admin("tambahsanksipelanggaran");
        }
    }

    public function editsanksipelanggaran($c_sanksi = null, $method = null)
    {
        if (empty($c_sanksi)) {
            $this->notif("sanksi tidak diketahui", "danger");
            redirect(base_url("Admin/sanksipelanggaran"));
        }
        if ($method == "edit") {
            $input = $this->input->post();

            $kriteria = $input['kriteria'];
            $bobot_dari = $input['bobot_dari'];
            $bobot_sampai = $input['bobot_sampai'];
            $sanksi = $input['sanksi'];

            if (empty($kriteria)) {
                $this->notif("kriteria harus diset", "danger");
                goto output;
            }
            if (empty($bobot_dari)) {
                $this->notif("bobot_dari harus diset", "danger");
                goto output;
            }
            if (empty($bobot_sampai)) {
                $this->notif("bobot_sampai harus diset", "danger");
                goto output;
            }
            if (empty($sanksi)) {
                $this->notif("sanksi harus diset", "danger");
                goto output;
            }

            $data = [
                'kriteria' => $kriteria,
                'bobot_dari' => $bobot_dari,
                'bobot_sampai' => $bobot_sampai,
                'sanksi' => $sanksi
            ];
            $this->Pelanggaran_Model->editsanksipelanggaran($data, $c_sanksi);
            $this->notif("sanksi pelanggaran berhasil diedit", "info");

            output:
            redirect(base_url("Admin/editsanksipelanggaran/". $c_sanksi));
        } else {
            $data = [
                'sanksi' => $this->Pelanggaran_Model->sanksipelanggaran($c_sanksi)[0]
            ];
            $this->admin("editsanksipelanggaran", $data);
        }
    }

    public function hapussanksipelanggaran($c_sanksi = null)
    {
        if (empty($c_sanksi)) {
            $this->notif("sanksi tidak ditemukan", "danger");
            goto output;
        }

        $this->Pelanggaran_Model->hapussanksipelanggaran($c_sanksi);
        $this->notif("sanksi pelanggaran berhasil dihapus", "warning");

        output:
        redirect(base_url("Admin/sanksipelanggaran"));
    }

    // Pelanggaran Siswa
    public function pelanggaransiswa()
    {
        $data = [
            "pelanggaran" => $this->Pelanggaran_Model->tampil()
        ];
        $this->admin("pelanggaransiswa", $data);
    }

    public function hapuspelanggaransiswa($c_pelanggaran = null)
    {
        if (empty($c_pelanggaran)) {
            $this->notif("pelanggaran siswa tidak diketahui", "danger");
            goto output;
        }
        
        $this->Pelanggaran_Model->hapus($c_pelanggaran);
        $this->notif("pelanggaran siswa berhasil dihapus", "warning");

        output:
        redirect(base_url("Admin/pelanggaransiswa"));
    }

    // Kelas
    public function kelas()
    {
        $data = [
            'kelas' => $this->Kelas_Model->tampil()
        ];
        $this->admin("kelas", $data);
    }

    public function tambahkelas()
    {
        $input = $this->input->post();
        $kelas = $input['kelas'];

        if (empty($kelas)) {
            $this->notif("kelas harus diset", "danger");
            goto output;
        }

        $c_kelas = $this->random(9);
        $this->Kelas_Model->tambah($c_kelas, $kelas);
        $this->notif("kelas berhasil ditambah", "success");

        output:
        redirect(base_url("Admin/kelas"));
    }

    public function editkelas($c_kelas = null)
    {
        if (empty($c_kelas)) {
            $this->notif("kelas tidak diketahui", "danger");
            goto output;
        }

        $input = $this->input->post();
        $kelas = $input['kelas'];

        if (empty($kelas)) {
            $this->notif("kelas harus diset", "danger");
            goto output;
        }

        $this->Kelas_Model->edit($c_kelas, $kelas);
        $this->notif("kelas berhasil diedit", "info");

        output:
        redirect(base_url("Admin/kelas"));
    }

    public function hapuskelas($c_kelas = null)
    {
        if (empty($c_kelas)) {
            $this->notif("kelas tidak diketahui", "danger");
            goto output;
        }
        
        $this->Kelas_Model->hapus($c_kelas);
        $this->notif("kelas berhasil dihapus", "warning");

        output:
        redirect(base_url("Admin/kelas"));
    }

    public function siswa($c_kelas = null)
    {
        if ($c_kelas == "upload") {
            $this->admin("siswaupload");
        } else {
            $data = [
                'siswa' => $this->Siswa_Model->tampil($c_kelas)
            ];
    
            $this->admin("siswa", $data);
        }
    }

    public function uploadsiswa()
    {
        require APPPATH . "libraries/PHPExcel/PHPExcel.php";
        require APPPATH . "libraries/PHPExcel/PHPExcel/IOFactory.php";
        
        $config['upload_path'] = FCPATH . "cdn/";
        $config['allowed_types'] = 'xls|xlsx';
        $config['max_size']  = '99999999999999';
        
        $this->load->library('upload', $config);
        
        if (!$this->upload->do_upload('excel')){
            $this->notif("kesalahan upload siswa", "danger");
            redirect(base_url("Admin/siswa/upload"));
        } else {
            $load_excel = PHPExcel_IOFactory::load(FCPATH . "cdn/" . $this->upload->data('file_name'));
            $sheet = $load_excel->getActiveSheet()->toArray(null, true, true, true);
            foreach ($sheet as $key => $value) {
                if ($key > 1) {
                    $this->Siswa_Model->tambah([
                        'c_siswa' => $this->random(9),
                        'c_kelas' => $value['A'],
                        'nisn' => $value['B'],
                        'nama' => $value['C'],
                        'jk' => $value['D'],
                        'alamat' => $value['E'],
                        'tl' => $value['F']
                    ]);
                }
            }
            unlink(FCPATH . "cdn/" . $this->upload->data('file_name'));
            $this->notif("siswa berhasil diupload", "success");
            redirect(base_url("Admin/siswa"));
        }
        
    }

    public function tambahsiswa($method = null)
    {
        if ($method == "add") {
            $input = $this->input->post();
            $c_kelas = $input['c_kelas'];
            $c_siswa = $this->random(9);
            $nisn = $input['nisn'];
            $nama = $input['nama'];
            $jk = $input['jk'];
            $alamat = $input['alamat'];
            $tl = $input['tl'];

            $this->session->set_flashdata('siswa', $input);

            if (empty($c_kelas)) {
                $this->notif("kelas harus diset", "danger");
                goto output;
            }
            if (empty($nisn)) {
                $this->notif("nisn harus diset", "danger");
                goto output;
            }
            if (empty($nama)) {
                $this->notif("nama harus diset", "danger");
                goto output;
            }
            if (empty($jk)) {
                $this->notif("jenis kelamin harus diset", "danger");
                goto output;
            }
            if (empty($alamat)) {
                $this->notif("alamat harus diset", "danger");
                goto output;
            }
            if (empty($tl)) {
                $this->notif("tanggal lahir harus diset", "danger");
                goto output;
            }

            $this->Siswa_Model->tambah([
                'c_siswa' => $c_siswa,
                'c_kelas' => $c_kelas,
                'nisn' => $nisn,
                'nama' => $nama,
                'jk' => $jk,
                'alamat' => $alamat,
                'tl' => $tl
            ]);

            $this->notif("siswa berhasil ditambah", "success");
            $this->session->unset_userdata('siswa');

            output:
            redirect(base_url("Admin/tambahsiswa"));
        } else {
            $data = [
                'kelas' => $this->Kelas_Model->tampil()
            ];
    
            $this->admin("tambahsiswa", $data);
        }
    }

    public function editsiswa($c_siswa = null, $method = null)
    {
        if (empty($c_siswa)) {
            $this->notif("siswa tidak ditemukan", "danger");
            redirect(base_url("Admin/siswa"));
        }
        if ($method == "edit") {
            $input = $this->input->post();
            $c_kelas = $input['c_kelas'];
            $nisn = $input['nisn'];
            $nama = $input['nama'];
            $jk = $input['jk'];
            $alamat = $input['alamat'];
            $tl = $input['tl'];

            if (empty($c_kelas)) {
                $this->notif("kelas harus diset", "danger");
                goto output;
            }
            if (empty($nisn)) {
                $this->notif("nisn harus diset", "danger");
                goto output;
            }
            if (empty($nama)) {
                $this->notif("nama harus diset", "danger");
                goto output;
            }
            if (empty($jk)) {
                $this->notif("jenis kelamin harus diset", "danger");
                goto output;
            }
            if (empty($alamat)) {
                $this->notif("alamat harus diset", "danger");
                goto output;
            }
            if (empty($tl)) {
                $this->notif("tanggal lahir harus diset", "danger");
                goto output;
            }

            $this->Siswa_Model->edit([
                'c_kelas' => $c_kelas,
                'nisn' => $nisn,
                'nama' => $nama,
                'jk' => $jk,
                'alamat' => $alamat,
                'tl' => $tl
            ], $c_siswa);

            $this->notif("siswa berhasil diedit", "info");

            output:
            redirect(base_url("Admin/editsiswa/".$c_siswa));
        } else {
            $data = [
                'siswa' => $this->Siswa_Model->ambil(['c_siswa' => $c_siswa])->row_array(),
                'kelas' => $this->Kelas_Model->tampil()
            ];

            $this->admin("editsiswa", $data);
        }
    }

    public function hapussiswa($c_siswa = null)
    {
        if (empty($c_siswa)) {
            $this->notif("siswa tidak ditemukan", "danger");
            goto output;
        }

        $this->Siswa_Model->hapus($c_siswa);
        $this->notif("siswa berhasil dihapus", "warning");

        output:
        redirect(base_url("Admin/siswa"));
    }

    public function walisiswa($c_siswa = null)
    {
        if (empty($c_siswa)) {
            $this->notif("siswa tidak ditemukan", "danger");
            redirect(base_url("Admin/siswa"));
        }

        $data = [
            'wali' => $this->Wali_Model->ambil(['c_siswa' => $c_siswa]),
            'siswa' => $this->Siswa_Model->ambil(['c_siswa' => $c_siswa])->row_array()
        ];
        $this->admin("walisiswa", $data);
    }

    public function editwalisiswa($c_siswa = null, $c_orangtua = null)
    {
        if (empty($c_siswa)) {
            $this->notif("siswa tidak ditemukan", "danger");
            goto output;
        }

        $input = $this->input->post();
        $nama = $input['nama'];
        $username = $input['username'];
        $password = $input['password'];

        if (empty($nama)) {
            $this->notif("nama harus diset", "danger");
            goto output;
        }
        if (empty($username)) {
            $this->notif("username harus diset", "danger");
            goto output;
        }
        if (empty($password)) {
            $this->notif("password harus diset", "danger");
            goto output;
        }

        $data = [
            'nama' => $nama,
            'username' => $username,
            'password' => $password,
            'c_siswa' => $c_siswa
        ];

        if (empty($c_orangtua)) {
            $data['c_orangtua'] = $this->random(9);
            $this->Wali_Model->tambah($data);
        } else {
            $this->Wali_Model->update($data, $c_orangtua);
        }
        $this->notif("walimurid siswa berhasil diset", "info"); 

        output:
        redirect(base_url("Admin/walisiswa/". $c_siswa));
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
            $this->admin("lihatpelanggaransiswa", $data);
        } else {
            $this->admin("showsiswa", $data);
        }
    }

    public function dataguru()
    {
        $data = [
            'guru' => $this->Guru_Model->tampil()
        ];
        $this->admin("guru", $data);
    }

    public function tambahguru($method = null)
    {
        if ($method == "add") {
            $input = $this->input->post();
            $this->session->set_flashdata('guru', $input);
            $c_guru = $this->random(9);
            $nama = $input['nama'];
            $username = $input['username'];
            $password = $input['password'];

            if (empty($nama)) {
                $this->notif("nama harus diset", "danger");
                goto output;
            }
            if (empty($username)) {
                $this->notif("username harus diset", "danger");
                goto output;
            }
            if (empty($password)) {
                $this->notif("password harus diset", "danger");
                goto output;
            }

            $data = [
                'c_guru' => $c_guru,
                'nama' => $nama,
                'username' => $username,
                'password' => $password
            ];

            $this->Guru_Model->tambah($data);
            $this->session->unset_userdata("guru");
            $this->notif("guru berhasil ditambah", "success");

            output:
            redirect(base_url("Admin/tambahguru"));
        } else {
            $this->admin("tambahguru");
        }
    }

    public function editguru($c_guru = null, $method = null)
    {
        if (empty($c_guru)) {
            $this->notif("guru tidak diketahui", "danger");
            redirect(base_url("Admin/dataguru"));
        }

        if ($method == "edit") {
            $input = $this->input->post();
            $nama = $input['nama'];
            $username = $input['username'];
            $password = $input['password'];

            if (empty($nama)) {
                $this->notif("nama harus diset", "danger");
                goto output;
            }
            if (empty($username)) {
                $this->notif("username harus diset", "danger");
                goto output;
            }
            if (empty($password)) {
                $this->notif("password harus diset", "danger");
                goto output;
            }

            $data = [
                'nama' => $nama,
                'username' => $username,
                'password' => $password
            ];

            $this->Guru_Model->edit($data, $c_guru);
            $this->notif("guru berhasil diedit", "info");

            output:
            redirect(base_url("Admin/editguru/".$c_guru));
        } else {
            $data = [
                'guru' => $this->Guru_Model->ambil(['c_guru' => $c_guru])
            ];
            $this->admin("editguru", $data);
        }
    }

    public function hapusguru($c_guru = null)
    {
        if (empty($c_guru)) {
            $this->notif("guru tidak diketahui", "danger");
            redirect(base_url("Admin/dataguru"));
        }

        $this->Guru_Model->hapus($c_guru);
        $this->notif("guru berhasil dihapus", "warning");

        redirect(base_url("Admin/dataguru"));
    }

    public function walimurid()
    {
        $data = [
            'walimurid' => $this->Wali_Model->tampil()
        ];

        $this->admin("walimurid", $data);
    }

    public function hapuswalimurid($c_orangtua = null)
    {
        if (empty($c_orangtua)) {
            $this->notif("wali murid tidak diketahui", "danger");
            redirect(base_url("Admin/walimurid"));
        }

        $this->Wali_Model->hapus($c_orangtua);
        $this->notif("wali murid berhasil dihapus", "warning");

        redirect(base_url("Admin/walimurid"));
    }

    public function fosiswa()
    {
        $data = [
            'siswa' => $this->Siswa_Model->tampil()
        ];
        $this->admin("fosiswa", $data);
    }

    public function instansi($method = null)
    {
        if ($method == "edit") {
            $input = $this->input->post();

            $nama = $input['nama'];
            $alamat = $input['alamat'];
            $pimpinan = $input['pimpinan'];
            $nik_pim = $input['nik_pim'];

            if (empty($nama)) {
                $this->notif("nama harus diset", "danger");
                goto output;
            }
            if (empty($alamat)) {
                $this->notif("alamat harus diset", "danger");
                goto output;
            }
            if (empty($pimpinan)) {
                $this->notif("nama pimpinan harus diset", "danger");
                goto output;
            }
            if (empty($nik_pim)) {
                $this->notif("NIK pimpinan instansi harus diset", "danger");
                goto output;
            }

            $data = [
                'nama' => $nama,
                'alamat' => $alamat,
                'pimpinan' => $pimpinan,
                'nik_pim' => $nik_pim
            ];

            $config['upload_path'] = FCPATH . "cdn/img/instansi/";
            $config['allowed_types'] = 'jpeg|jpg|png';
            $config['max_size']  = '999999999999';
            
            $this->load->library('upload', $config);
            
            if (!$this->upload->do_upload('logo')){
                // 
            }
            else{
                $data['logo'] = $this->upload->data('file_name');
            }

            $this->Instansi_Model->edit($data, '1');
            $this->notif("instansi berhasil disimpan", "info");

            output:
            redirect(base_url("Admin/instansi"));
        } else {
            $data['instansi'] = $this->Instansi_Model->ambil('1');
            if (empty($data['instansi'])) {
                $this->notif("instansi belum diatur", "warning");
            }
            $this->admin('instansi', $data);
        }
    }

    public function setting()
    {
        $data = [
            'akun' => $this->Admin_Model->tampil()
        ];
        $this->session->set_userdata($data['akun']);
        $this->admin("setting", $data);
    }

    public function editsetting($c_admin = null)
    {
        if (empty($c_admin)) {
            $this->notif("akun tidak diketahui", "danger");
            goto output;
        }

        $input = $this->input->post();
        $nama = $input['nama'];
        $username = $input['username'];
        $password = $input['password'];

        if (empty($nama)) {
            $this->notif("nama harus diset", "danger");
            goto output;
        }
        if (empty($username)) {
            $this->notif("username harus diset", "danger");
            goto output;
        }
        if (empty($password)) {
            $this->notif("password harus diset", "danger");
            goto output;
        }

        $data = [
            'nama' => $nama,
            'username' => $username,
            'password' => $password
        ];

        $this->Admin_Model->edit($data, $c_admin);
        $this->notif("akun berhasil disimpan", "info");

        output:
        redirect(base_url('Admin/setting'));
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

    public function printpelanggarankelas($c_kelas = null)
    {
        $data = [
            'siswa' => $this->Pelanggaran_Model->tampil(['c_kelas' => $c_kelas]),
            'kelas' => $this->Kelas_Model->ambil(['c_kelas' => $c_kelas])[0]
        ];

        ob_start();
        require APPPATH . "views/admin/printpelanggarankelas.php";
        $html = ob_get_clean();
        ob_clean();

        $this->generate_pdf($html, "LAPORAN PELANGGARAN SISWA KELAS ".$data['kelas']['kelas']);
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

    public function gantilogo($c_admin = null)
    {
        if (empty($c_admin)) {
            $this->notif("kesalahan", "danger");
            goto output;
        }

        $config['upload_path'] = FCPATH . "cdn/img/logo/";
        $config['allowed_types'] = 'jpeg|jpg|png';
        $config['max_size']  = '999999999';
        
        $this->load->library('upload', $config);
        
        if ( ! $this->upload->do_upload('foto')){
            $this->notif($this->upload->display_errors(), "danger");
            goto output;
        }
        else{
            $this->Admin_Model->gantilogo($this->upload->data('file_name'), $c_admin);
            $this->notif("logo berhasil disimpan", "info");
            goto output;
        }

        output:
        redirect(base_url("Admin/setting"));
    }

}

/* End of file Admin.php */
