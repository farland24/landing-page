<div class="row">
        <!-- left column -->
        <div class="col-md-12">
        <?= ($this->session->userdata('pesan')) ? $this->session->userdata('pesan') : ""; ?>
          <!-- general form elements -->
          <div class="box box-info">
            <div class="box-header with-border">
              <h3 class="box-title">Edit Sanksi Pelanggaran</b></h3><span style="float:right;"><a href="<?php echo base_url("Admin/"); ?>sanksipelanggaran" class="btn btn-circle btn-primary"><i class="glyphicon glyphicon-th-list"></i> Data Sanksi</a></span>
            </div>
            <!-- form start -->
            <form method="post" action="<?php echo base_url("Admin/"); ?>editsanksipelanggaran/<?= $data['sanksi']['c_sanksi'] ?>/edit">
              <div class="box-body">
                <div class="form-group">
                  <label>KRITERIA PELANGGARAN</label>
                  <input type="text" name="kriteria" class="form-control" value="<?php echo $data['sanksi']['kriteria']; ?>">
                </div>
                <div class="row">
                  <div class="col-xs-6">
                    <label>BOBOT DARI</label>
                    <input type="" name="bobot_dari" class="form-control" onkeypress="return hanyaangka(event)" value="<?php echo $data['sanksi']['bobot_dari']; ?>">
                  </div>
                  <div class="col-xs-6">
                    <label>BOBOT SAMPAI</label>
                    <input type="" name="bobot_sampai" class="form-control" onkeypress="return hanyaangka(event)" value="<?php echo $data['sanksi']['bobot_sampai']; ?>">
                  </div>
                </div><br>
                <div class="form-group">
                  <label>SANKSI DAN PEMBINAAN</label>
                  <textarea type="text" name="sanksi" class="form-control" placeholder="Gunakan <br> untuk mengganti baris"><?php echo $data['sanksi']['sanksi']; ?></textarea> 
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