<div class="row">
        <!-- left column -->
        <div class="col-md-5">
          <div class="box box-info">
            <div class="box-header with-border">
              <h3 class="box-title">Logo</h3>
            </div>
            <form action="<?= base_url() ?>Admin/gantilogo/<?= $this->session->userdata('c_admin'); ?>" enctype="multipart/form-data" method="post">
            <div class="box-body">
              <div class="form-group">
                <style>
                  .shadow {
                    box-shadow: 0px 0px 5px gray;
                  }
                </style>
                <div class="shadow" style="width: 100%; height: 200px; padding: 20px;" align="center">
                  <?php $foto = empty($data['akun']['foto']) ? "" : base_url("cdn/img/logo/".$data['akun']['foto']); ?>
                  <img src="<?= $foto ?>" style="max-height: 100%; width: auto;" class="foto">
                </div>
              </div>
              <div class="form-group">
                <input type="file" name="foto" class="form-control">
                <script>
                  function base64(selector, callback) {
                    var file = document.querySelector(selector).files[0];
                    var reader = new FileReader();
                    reader.readAsDataURL(file);
                    reader.onload = function() {
                      callback(reader.result);
                    }
                  }

                  $(document).on('change', '[name=foto]', function() {
                    base64('[name=foto]', function(req) {
                      $('img.foto').attr('src', req);
                    });
                  });
                </script>
              </div>
            </div>
            <div class="box-footer">
              <button class="btn btn-success" type="submit"><i class="glyphicon glyphicon-ok"></i> Simpan Logo</button>
            </div>
            </form>
          </div>
        </div>
        <div class="col-md-7">
        <?= ($this->session->userdata('pesan')) ? $this->session->userdata('pesan') : ""; ?>
          <!-- general form elements -->
          <div class="box box-info">
            <div class="box-header with-border">
              <h3 class="box-title">Setting Password</b></h3><span style="float:right;">
            </div>
            <!-- form start -->
            <form role="form" method="post" enctype="multipart/form-data" action="<?php echo base_url("Admin/"); ?>editsetting/<?= $data['akun']['c_admin'] ?>">
            
              <div class="box-body">
                <div class="form-group">
                  <label>Nama</label>
                  <input type="text" name="nama" class="form-control" value="<?php echo $data['akun']['nama']; ?>">
                </div>
                <div class="form-group">
                  <label>Username</label>
                  <input type="text" name="username" class="form-control" value="<?php echo $data['akun']['username']; ?>"> 
                </div>
                <div class="form-group">
                  <label>Password</label>
                  <input type="password" name="password" class="form-control" value="<?php echo $data['akun']['password']; ?>"> 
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