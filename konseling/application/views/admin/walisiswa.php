<div class="row">
        <!-- left column -->
        <div class="col-md-12">
        <?= ($this->session->userdata('pesan')) ? $this->session->userdata('pesan') : ""; ?>
          <!-- general form elements -->
          <div class="box box-info">
            <div class="box-header with-border">
              <span style="float:right;"><a class="btn btn-circle btn-primary btn-sm" href="<?php echo base_url("Admin/"); ?>walimurid"><i class="glyphicon glyphicon-list"></i> Wali Murid</a></span>
              
              <h3 class="box-title">Setting Wali Murid Dari</h3><br>
              <p>NISN : <?php echo $data['siswa']['nisn']; ?><br>NAMA : <?php echo $data['siswa']['nama']; ?></p>
            </div>
            <!-- form start -->
            <form role="form" method="post" enctype="multipart/form-data" action="<?php echo base_url("Admin/"); ?>editwalisiswa/<?= $data['siswa']['c_siswa'] ?>/<?= $data['wali']['c_orangtua'] ?>">
              <div class="box-body">
                <div class="form-group">
                  <label>NAMA</label>
                  <input type="text" name="nama" class="form-control" value="<?php echo $data['wali']['nama']; ?>">
                </div>
                <div class="form-group">
                  <label>USERNAME</label>
                  <input type="text" name="username" class="form-control" value="<?php echo $data['wali']['username']; ?>">
                </div>
                <div class="form-group">
                  <label>PASSWORD</label>
                  <input type="text" name="password" class="form-control" value="<?php echo $data['wali']['password']; ?>">
                </div>
              </div>
              <!-- /.box-body -->

              <div class="box-footer">
                <button type="submit" class="btn btn-success btn-circle"><i class="glyphicon glyphicon-ok"></i> Simpan</button>
              </div>
            </form>
          </div>
          <!-- /.box -->
        </div>
</div>