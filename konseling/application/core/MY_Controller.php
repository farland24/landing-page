<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

require APPPATH . 'libraries/dompdf/autoload.inc.php';

class MY_Controller extends CI_Controller {

    public function url()
    {
        $url = explode('/', uri_string());
        for ($i=0; $i < 5; $i++) { 
            $url[$i] = empty($url[$i]) ? "" : $url[$i];
        }
        return $url;
    }

    public function tgl($date)
    {
        $array_bulan = array(1=>'Januari','Februari','Maret', 'April', 'Mei', 'Juni','Juli','Agustus','September','Oktober', 'November','Desember');
        $date = strtotime($date);
        $tanggal = date ('j', $date);
        $bulan = $array_bulan[date('n',$date)];
        $tahun = date('Y',$date); 
        $result = $tanggal ." ". $bulan ." ". $tahun;       
        return($result);  
    }

    public function random($length){
        $data='1234567890AaBbCcDdEeFfGgHhIiJjKkLlMmNnOoPpQqRrSstuuUvVwWxXyYyZz';
        $string='';
        for($i=1;$i<=$length;$i++){
            $pos=rand(0,strlen($data)-1);
            $string.=$data[$pos];
        }
        return $string;
    }

    public function notif($message, $type)
    {
        return $this->session->set_flashdata('pesan', '
            <div class="alert alert-'.$type.'">
                '.$message.'
                <button class="close float-right" type="button" data-dismiss="alert">x</button>
            </div>
        ');
    }

    public function auth()
    {
        if (uri_string() == 'Login' || uri_string() == '') {
            if (!empty($this->session->userdata('c_admin'))) {
                redirect(base_url('Admin'));
            } else if (!empty($this->session->userdata('c_guru'))) {
                redirect(base_url('Guru'));
            } else if (!empty($this->session->userdata('c_orangtua'))) {
                redirect(base_url('Wali'));
            }
        } else if ($this->url()[0] == "Admin") {
            if (empty($this->session->userdata('c_admin'))) {
                redirect(base_url());
            } else if (!empty($this->session->userdata('c_guru'))) {
                redirect(base_url('Guru'));
            } else if (!empty($this->session->userdata('c_orangtua'))) {
                redirect(base_url('Wali'));
            }
        } else if ($this->url()[0] == "Guru") {
            if (empty($this->session->userdata('c_guru'))) {
                redirect(base_url());
            } else if (!empty($this->session->userdata('c_admin'))) {
                redirect(base_url('Admin'));
            } else if (!empty($this->session->userdata('c_orangtua'))) {
                redirect(base_url('Wali'));
            }
        } else if ($this->url()[0] == "Wali") {
            if (empty($this->session->userdata('c_orangtua'))) {
                redirect(base_url());
            } else if (!empty($this->session->userdata('c_guru'))) {
                redirect(base_url('Guru'));
            } else if (!empty($this->session->userdata('c_admin'))) {
                redirect(base_url('Admin'));
            }
        }
    }

    public function login($halaman = null, $data = null)
    {
        $this->load->view('template/auth', compact('halaman', 'data'));
    }

    public function admin($halaman = null, $data = null)
    {
        $keterangan = $this->url();
        $tanggal = $this->tgl(date('d-m-Y'));
        $this->load->view('template/admin', compact('keterangan', 'tanggal', 'halaman', 'data'));
    }

    public function guru($halaman = null, $data = null)
    {
        $keterangan = $this->url();
        $tanggal = $this->tgl(date('d-m-Y'));
        $this->load->view('template/guru', compact('keterangan', 'tanggal', 'halaman', 'data'));
    }

    public function orangtua($halaman = null, $data = null)
    {
        $keterangan = $this->url();
        $tanggal = $this->tgl(date('d-m-Y'));
        $this->load->view('template/orangtua', compact('keterangan', 'tanggal', 'halaman', 'data'));
    }

    public function generate_pdf($content, $judul)
    {
        $option = new Dompdf\Options();
        $option->set('isRemoteEnabled', true);

        $dompdf = new Dompdf\Dompdf($option);

        $httpContext = stream_context_create([
            'ssl' => [
                'verify_peer' => FALSE,
                'verify_peer_name' => FALSE,
                'allow_self_signed' => TRUE
            ]
        ]);

        $dompdf->setHttpContext($httpContext);

        $dompdf->loadHtml($content);

        $dompdf->setPaper('A4', 'Potrait');

        $dompdf->render();

        $dompdf->stream($judul,  ['Attachment' => FALSE]);
    }

}

/* End of file MY_Controller.php */
