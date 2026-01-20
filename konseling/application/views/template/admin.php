
<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Admin PPS</title>
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no" name="viewport">

  <?php $this->load->view('template/_main/css'); ?>

  <style type="text/css">
    body{font-family:arial;}
    .judul{width: 100%; background-color: #FFF; padding: 10px;margin-bottom: 10px; }
  </style>
</head>
<body class="skin-green hold-transition fixed" 
oncontextmenu="return false">
<!--modal ganti foto-->

<script src="<?= base_url() ?>cdn/php/olahangka.js"></script>
<div class="wrapper">
  <header class="main-header">
    <!-- Logo -->
    <a href="#" class="logo">
      <!-- mini logo for sidebar mini 50x50 pixels -->
      <span class="logo-mini"><b>AKH</b></span>
      <!-- logo for regular state and mobile devices -->
      <span class="logo-lg"><b>TATA TERTIB</b></span>
    </a>
    <!-- Header Navbar: style can be found in header.less -->
    <nav class="navbar navbar-static-top" role="navigation">
      <!-- Sidebar toggle button-->
     <a href="#" class="glyphicon glyphicon-th" data-toggle="offcanvas" role="button" style="color: #fff;margin-top: 15px;margin-left: 15px;font-size: 15px;"> Menu
      </a>

      <div class="navbar-custom-menu">
        <ul class="nav navbar-nav">
          
                  <!-- User Account: style can be found in dropdown.less -->
          <li class="dropdown notifications-menu">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
              <i class="glyphicon glyphicon-search"></i> Cari Siswa
            </a>
            <ul class="dropdown-menu" style="border-bottom: 2px solid#aaa;">
              <li class="header text-center">Masukkan NISN Atau NAMA Siswa</li>
              <li>
              <form action="<?= base_url(); ?>Admin/showsiswa" method="get">
                <ul class="menu">
                  <li>
                    <input autofocus="" autocomplete="off" required="" type="text" name="search" class="form-control" style="margin-left:5%;width:90%;">
                  </li>
                </ul>
              </li>
              <li class="footer text-center" style="padding:10px;"><button class="btn btn-success btn-sm btn-flat" style="width:96%;">Mulai Mencari...</button></li>
              </form>
            </ul>
          </li>

          <li class="dropdown user user-menu">
            <a href="#" class="dropdown-toggle" data-toggle="dropdown">
            <?php $foto = empty($this->session->userdata('foto')) ? base_url("cdn/php/img/avatar1.png") : base_url("cdn/img/logo/" . $this->session->userdata('foto')); ?>
            <img src="<?= $foto; ?>" class="user-image" alt="User Image">
              <span class="hidden-xs"><?= $this->session->userdata('nama') ?></span>
            </a>
            <ul class="dropdown-menu">
              <!-- User image -->
              <li class="user-header">
                <img src="<?= $foto; ?>" class="img-circle" alt="User Image">
                <p>
                  <?= $this->session->userdata('nama') ?><small></small>
                </p>
              </li>
              <!-- Menu Footer-->
              <li class="user-footer">
                <div class="pull-right">
                  <a href="<?= base_url(); ?>logout" class="btn btn-default btn-flat"><i class="glyphicon glyphicon-off"></i> Sign out</a>
                </div>
                <div class="pull-left">
                  <a href="<?= base_url(); ?>Admin/setting" class="btn btn-default btn-flat"><i class="glyphicon glyphicon-cog"></i> akun</a>
                </div>
              </li>
            </ul>
          </li>
          <li>
            <a href="#" data-toggle="control-sidebar"><i class="glyphicon glyphicon-cog"></i></a>
          </li>
        </ul>
      </div>
    </nav>
  </header>

  <!-- Left side column. contains the logo and sidebar -->
  <aside class="main-sidebar">
    <!-- sidebar: style can be found in sidebar.less -->
    <section class="sidebar">
      <!-- Sidebar user panel -->
      <div class="user-panel">
        <div class="pull-left image">
          <img src="<?= $foto; ?>" class="img-circle" alt="User Image">
        </div>
        <div class="pull-left info">
          <p><?= $this->session->userdata('nama') ?></p>
          <i class="glyphicon glyphicon-time"></i> <?= $tanggal ?></div>
      </div>
      <ul class="sidebar-menu">
        <li class="header">MAIN NAVIGATION</li>
        <li class="<?= (uri_string() == 'Admin' || $keterangan[1] == 'Dashboard') ? "active" : "" ?>">
          <a href="<?= base_url(); ?>Admin/">
            <i class="glyphicon glyphicon-th"></i> <span>Dashboard</span>
          </a>
        </li>
        <li class="<?= ($keterangan[1] == 'kategoripelanggaran' || $keterangan[1] == 'bentukpelanggaran' || $keterangan[1] == 'sanksipelanggaran' || $keterangan[1] == 'tambahsanksipelanggaran' || $keterangan[1] == 'editsanksipelanggaran') ? "active" : "" ?>">
          <a href="#">
            <i class="glyphicon glyphicon-menu-hamburger"></i>
            <span>Data Tata Tertib</span>
          </a>
          <ul class="treeview-menu">
            <li class="<?= ($keterangan[1] == 'kategoripelanggaran') ? "active" : "" ?>"><a href="<?= base_url(); ?>Admin/kategoripelanggaran"><i class="glyphicon glyphicon-education"></i> Kategori Pelanggaran</a></li>
            <li class="<?= ($keterangan[1] == 'bentukpelanggaran') ? "active" : "" ?>"><a href="<?= base_url(); ?>Admin/bentukpelanggaran"><i class="glyphicon glyphicon-education"></i> Bentuk Pelanggaran</a></li>
            <li class="<?= ($keterangan[1] == 'sanksipelanggaran' || $keterangan[1] == 'tambahsanksipelanggaran' || $keterangan[1] == 'editsanksipelanggaran') ? "active" : "" ?>"><a href="<?= base_url(); ?>Admin/sanksipelanggaran"><i class="glyphicon glyphicon-education"></i> Sanksi Pelanggaran</a></li>
          </ul>
        </li>
        <li class="<?= ($keterangan[1] == 'pelanggaransiswa') ? "active" : "" ?>">
          <a href="<?= base_url(); ?>Admin/pelanggaransiswa">
            <i class="glyphicon glyphicon-remove-circle"></i> <span>Pelanggaran Siswa</span>
          </a>
        </li>

        <li class="<?= ($keterangan[1] == 'kelas') ? "active" : "" ?>">
          <a href="<?= base_url(); ?>Admin/kelas">
            <i class="glyphicon glyphicon-tags"></i> <span>Kelas</span>
          </a>
        </li>
        <li class="<?= ($keterangan[1] == 'siswa' || $keterangan[1] == 'editsiswa' || $keterangan[1] == 'tambahsiswa' || $keterangan[1] == 'showsiswa') ? "active" : "" ?>">
          <a href="<?= base_url(); ?>Admin/siswa">
            <i class="glyphicon glyphicon-education"></i> <span>Siswa</span>
          </a>
        </li>
        <li class="<?= ($keterangan[1] == 'dataguru' || $keterangan[1] == 'tambahguru' || $keterangan[1] == 'editguru') ? "active" : "" ?>">
          <a href="<?= base_url(); ?>Admin/dataguru">
            <i class="glyphicon glyphicon-blackboard"></i> <span>Guru</span>
          </a>
        </li>
        <li class="<?= ($keterangan[1] == 'walimurid' || $keterangan[1] == 'walisiswa') ? "active" : "" ?>">
          <a href="<?= base_url(); ?>Admin/walimurid">
            <i class="glyphicon glyphicon-user"></i> <span>Wali Murid</span>
          </a>
        </li>
		<li class="<?= ($keterangan[1] == 'fosiswa') ? "active" : "" ?>">
          <a href="#">
            <i class="glyphicon glyphicon-print"></i>
            <span>Data Laporan</span>
          </a>
          <ul class="treeview-menu">
            <li class="<?= ($keterangan[1] == 'fosiswa') ? "active" : "" ?>"><a href="<?= base_url(); ?>Admin/fosiswa"><i class="glyphicon glyphicon-floppy-disk"></i> Portofolio Siswa</a></li>
          </ul>
        </li>
		<li class="<?= ($keterangan[1] == 'instansi') ? "active" : "" ?>">
          <a href="#">
            <i class="glyphicon glyphicon-cog"></i>
            <span>Pengaturan Aplikasi</span>
          </a>
          <ul class="treeview-menu">
            <li class="<?= ($keterangan[1] == 'instansi') ? "active" : "" ?>"><a href="<?= base_url(); ?>Admin/instansi"><i class="glyphicon glyphicon-home"></i> Instansi</a></li>
          </ul>
        </li>
      </ul>
    </section>
    <!-- /.sidebar -->
  </aside>
   <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">

    </section>

    <!-- Main content -->
    <section class="content">

    <?php empty($halaman) ? "" : $this->load->view('admin/'. $halaman); ?>
    </section>
    <!-- /.content -->
  </div>
</div>
  <!-- /.content-wrapper -->
  <footer class="main-footer">
    <div class="pull-right hidden-xs">
      <b>Version</b> 1.0
    </div>
    <strong>Copyright &copy; 2022 <a href="">SMK NEGERI 5 SAMARINDA</a></strong> 
  </footer>
  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Create the tabs -->
    <ul class="nav nav-tabs nav-justified control-sidebar-tabs">
      <li><a href="#control-sidebar-home-tab" data-toggle="tab"><i class="fa fa-home"></i></a></li>
      <li><a href="#control-sidebar-settings-tab" data-toggle="tab"><i class="fa fa-gears"></i></a></li>
    </ul>
    <!-- Tab panes -->
    <div class="tab-content">
      <!-- Home tab content -->
      <div class="tab-pane" id="control-sidebar-home-tab">
        <h3 class="control-sidebar-heading">Recent Activity</h3>
        <ul class="control-sidebar-menu">
          <li>
            <a href="javascript:void(0)">
              <i class="menu-icon fa fa-birthday-cake bg-red"></i>

              <div class="menu-info">
                <h4 class="control-sidebar-subheading">Langdon's Birthday</h4>

                <p>Will be 23 on April 24th</p>
              </div>
            </a>
          </li>
          <li>
            <a href="javascript:void(0)">
              <i class="menu-icon fa fa-user bg-yellow"></i>

              <div class="menu-info">
                <h4 class="control-sidebar-subheading">Frodo Updated His Profile</h4>

                <p>New phone +1(800)555-1234</p>
              </div>
            </a>
          </li>
          <li>
            <a href="javascript:void(0)">
              <i class="menu-icon fa fa-envelope-o bg-light-blue"></i>

              <div class="menu-info">
                <h4 class="control-sidebar-subheading">Nora Joined Mailing List</h4>

                <p>nora@example.com</p>
              </div>
            </a>
          </li>
          <li>
            <a href="javascript:void(0)">
              <i class="menu-icon fa fa-file-code-o bg-green"></i>

              <div class="menu-info">
                <h4 class="control-sidebar-subheading">Cron Job 254 Executed</h4>

                <p>Execution time 5 seconds</p>
              </div>
            </a>
          </li>
        </ul>
        <!-- /.control-sidebar-menu -->

        <h3 class="control-sidebar-heading">Tasks Progress</h3>
        <ul class="control-sidebar-menu">
          <li>
            <a href="javascript:void(0)">
              <h4 class="control-sidebar-subheading">
                Custom Template Design
                <span class="label label-danger pull-right">70%</span>
              </h4>

              <div class="progress progress-xxs">
                <div class="progress-bar progress-bar-danger" style="width: 70%"></div>
              </div>
            </a>
          </li>
          <li>
            <a href="javascript:void(0)">
              <h4 class="control-sidebar-subheading">
                Update Resume
                <span class="label label-success pull-right">95%</span>
              </h4>

              <div class="progress progress-xxs">
                <div class="progress-bar progress-bar-success" style="width: 95%"></div>
              </div>
            </a>
          </li>
          <li>
            <a href="javascript:void(0)">
              <h4 class="control-sidebar-subheading">
                Laravel Integration
                <span class="label label-warning pull-right">50%</span>
              </h4>

              <div class="progress progress-xxs">
                <div class="progress-bar progress-bar-warning" style="width: 50%"></div>
              </div>
            </a>
          </li>
          <li>
            <a href="javascript:void(0)">
              <h4 class="control-sidebar-subheading">
                Back End Framework
                <span class="label label-primary pull-right">68%</span>
              </h4>

              <div class="progress progress-xxs">
                <div class="progress-bar progress-bar-primary" style="width: 68%"></div>
              </div>
            </a>
          </li>
        </ul>
        <!-- /.control-sidebar-menu -->

      </div>
      <!-- /.tab-pane -->
      <!-- Stats tab content -->
      <div class="tab-pane" id="control-sidebar-stats-tab">Stats Tab Content</div>
      <!-- /.tab-pane -->
      <!-- Settings tab content -->
      <div class="tab-pane" id="control-sidebar-settings-tab">
        <form method="post">
          <h3 class="control-sidebar-heading">General Settings</h3>

          <div class="form-group">
            <label class="control-sidebar-subheading">
              Report panel usage
              <input type="checkbox" class="pull-right" checked>
            </label>

            <p>
              Some information about this general settings option
            </p>
          </div>
          <!-- /.form-group -->

          <div class="form-group">
            <label class="control-sidebar-subheading">
              Allow mail redirect
              <input type="checkbox" class="pull-right" checked>
            </label>

            <p>
              Other sets of options are available
            </p>
          </div>
          <!-- /.form-group -->

          <div class="form-group">
            <label class="control-sidebar-subheading">
              Expose author name in posts
              <input type="checkbox" class="pull-right" checked>
            </label>

            <p>
              Allow the user to show his name in blog posts
            </p>
          </div>
          <!-- /.form-group -->

          <h3 class="control-sidebar-heading">Chat Settings</h3>

          <div class="form-group">
            <label class="control-sidebar-subheading">
              Show me as online
              <input type="checkbox" class="pull-right" checked>
            </label>
          </div>
          <!-- /.form-group -->

          <div class="form-group">
            <label class="control-sidebar-subheading">
              Turn off notifications
              <input type="checkbox" class="pull-right">
            </label>
          </div>
          <!-- /.form-group -->

          <div class="form-group">
            <label class="control-sidebar-subheading">
              Delete chat history
              <a href="javascript:void(0)" class="text-red pull-right"><i class="fa fa-trash-o"></i></a>
            </label>
          </div>
          <!-- /.form-group -->
        </form>
      </div>
      <!-- /.tab-pane -->
    </div>
  </aside>
  <!-- /.control-sidebar -->
  <!-- Add the sidebar's background. This div must be placed
       immediately after the control sidebar -->
  <div class="control-sidebar-bg"></div>
</div>
<!-- ./wrapper -->

<?php $this->load->view('template/_main/js'); ?>
</body>
</html>
