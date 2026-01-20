<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Login PPS</title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <?php $this->load->view('template/_main/css'); ?>
</head>
<body class="hold-transition login-page" style="background:url(<? base_url(); ?>cdn/dist/img/photo4.jpg) no-repeat center center fixed; background-size: cover; -webkit-background-size: cover; -moz-background-size: cover; -o-background-size: cover;"><div class="login-box">
  <div class="login-logo">
    <?php 
    $instansi = $this->db->get_where('instansi', ['id' => '1'])->row_array();
    if (!empty($instansi['logo'])) {
      echo '<img src="' . base_url("cdn/img/instansi/") . $instansi['logo'] . '" style="height: 110px; width: auto">';
    }
    ?>
    <h3><?= $instansi['nama'] ?></h3></a>
  </div>
  <div class="login-box-body">
    <p class="login-box-msg">Masukkan Username dan Password</p>
    <p><i class="btn btn-block btn-success btn-flat"></i></p>  
    <?php if (!empty($this->session->userdata('pesan'))) { ?>
        <p><div style="display: none;" class="alert alert-danger alert-dismissable">
            <?= $this->session->userdata('pesan'); ?>
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
        </div></p>
    <?php } ?>
    <?php empty($halaman) ? "" : $this->load->view('login/'.$halaman); ?>
  </div>
</div>
<?php $this->load->view('template/_main/js') ?>
</body>
</html>
