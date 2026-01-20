
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Wali Murid PPS</title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">
  <?php $this->load->view('template/_main/css'); ?>
</head>
<!-- ADD THE CLASS layout-top-nav TO REMOVE THE SIDEBAR. -->
<body class="hold-transition skin-green layout-top-nav fixed">
<div class="wrapper">

  <header class="main-header">
    <a href="#" class="logo">
      <span class="logo-mini"><b>WALIMURID</b></span>
      <span class="logo-lg"><b>WALIMURID</b></span>
    </a>
    <nav class="navbar navbar-static-top">
      <div class="container">
        <!-- Navbar Right Menu -->
        <div class="navbar-custom-menu navbar">
          <ul class="nav navbar-nav navbar-left">
            <li class="<?= ($keterangan[1] == '') ? "active" : "" ?>"><a href="<?= base_url("Orangtua") ?>/"><i class="glyphicon glyphicon-list"></i> Pelanggaran Siswa</a></li>
            <li class="<?= ($keterangan[1] == 'dataguru') ? "active" : "" ?>"><a href="<?= base_url("Orangtua") ?>/dataguru"><i class="glyphicon glyphicon-user"></i> Guru</a></li>
            <li  class="<?= ($keterangan[1] == 'pesan') ? "active" : "" ?>"><a href="<?= base_url("Orangtua") ?>/pesan"><i class="glyphicon glyphicon-comment"></i> Percakapan <span id="pesanbaru"></span></a></li>
            <li class="user user-menu"><a href="<?= base_url('logout') ?>"><img src="http://localhost/pelanggaran/php/img/ortu.png" class="user-image" alt="User Image"><span>&nbsp;Sutimah <i class="glyphicon glyphicon-log-out"></i></span></a></li>
          </ul>
        </div>
        <!-- /.navbar-custom-menu -->
      </div>
      <!-- /.container-fluid -->
    </nav>
  </header>
  <!-- Full Width Column -->
  <div class="content-wrapper">
    <div class="">
      <!-- Main content -->
      <section class="content">
        <?php empty($halaman) ? "" : $this->load->view('orangtua/'.$halaman); ?>
              </section>
      <!-- /.content -->
    </div>
    <!-- /.container -->
  </div>
  <!-- /.content-wrapper -->
  <footer class="main-footer">
    <div class="container">
      <div class="pull-right hidden-xs">
        <b>Version</b> 2.3.8
      </div>
      <strong>Copyright &copy; 2020 <a href="http://Pangkep.net">Pangkep.net</a>.</strong> All rights
      reserved.
    </div>
    <!-- /.container -->
  </footer>
</div>
<?php $this->load->view('template/_main/js'); ?>
</body>
</html>
