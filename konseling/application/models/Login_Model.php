<?php 
defined('BASEPATH') OR exit('No direct script access allowed');

class Login_Model extends CI_Model {

    public function cek($tipe, $username, $password)
    {
        $cek = $this->db->query("SELECT * from $tipe where username='$username' AND password='$password'");
        if ($cek->num_rows() > 0) {
            foreach ($cek->result_array() as $key => $value) {
                $hasil = $value;
            }
        } else {
            $hasil = false;
        }

        return $hasil;
    }

}

/* End of file Login_Model.php */
