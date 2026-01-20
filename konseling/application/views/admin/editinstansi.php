<div class="row">
        <!-- left column -->
    <div class="col-md-12">
    <?= ($this->session->userdata('pesan')) ? $this->session->userdata('pesan') : ""; ?>
      <!-- general form elements -->
      <div class="box box-info">
        <div class="box-header with-border">
          <h3 class="box-title">Edit Instansi</h3><span style="float:right;"><a href="<?php echo base_url("Admin/").'instansi'; ?>" class="btn btn-circle btn-primary"><i class="glyphicon glyphicon-th-list"></i> Lihat Instansi</a></span>
        </div>
        <!-- form start -->
        <form role="form" method="post" enctype="multipart/form-data" action="<?php echo base_url("Admin/"); ?>editinstansi/<?= $data['instansi']['id'] ?>/edit">
          <div class="box-body">
            <div class="row">
              <div class="col-md-4">
                <style>
                  .shadow {
                    box-shadow: 0px 0px 5px #919191;
                  }
                </style>
                <div class="form-group">
                  <div class="shadow text-center" style="width: 100%; height: 300px; padding: 20px;">
                    <img src="<?= ($data['instansi']['logo']) ? base_url('cdn/img/instansi/' . $data['instansi']['logo']) : "" ?>" style="max-width: 100%; max-height: 100%" id="logo">
                  </div>
                </div>
                <div class="form-group">
                  <input type="file" class="form-control" name="logo">
                </div>
              </div>
              <div class="col-md-8">
                <div class="form-group">
                  <label>Nama</label>
                  <input type="text" class="form-control" name="nama" value="<?= $data['instansi']['nama'] ?>" placeholder="Masukkan Nama">
                </div>
                <div class="form-group">
                  <label>Alamat</label>
                  <textarea class="form-control" name="alamat" placeholder="Masukkan Alamat Instansi" rows="5" style="resize: none;"><?= $data['instansi']['alamat'] ?></textarea>
                </div>
                <div class="form-group">
                  <label>Nama Pimpinan</label>
                  <input type="text" class="form-control" name="pimpinan" value="<?= $data['instansi']['pimpinan'] ?>" placeholder="Masukkan Nama Pimpinan">
                </div>
                <div class="form-group">
                  <label>NIK Pimpinan</label>
                  <input type="text" class="form-control" name="nik_pim" value="<?= $data['instansi']['nik_pim'] ?>" placeholder="Masukkan NIK Pimpinan">
                </div>
              </div>
            </div>
          </div>
          <div class="box-footer">
            <button type="submit" class="btn btn-success btn-circle"><i class="glyphicon glyphicon-ok"></i> Simpan Instansi</button>
          </div>
        </form>
      </div>
    </div>
</div>
<script>
  function base64(selector, callback) {
    var file = document.querySelector(selector);
    var reader = new FileReader();
    reader.readAsDataURL(file.files[0]);
    reader.onload = function() {
      callback(reader.result);
    }
  }

  $(document).on('change', '[name=logo]', function() {
    base64('[name=logo]', function(req) {
      $('#logo').attr('src', req);
    })
  });
</script>