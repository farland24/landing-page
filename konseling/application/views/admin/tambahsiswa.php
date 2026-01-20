<div class="row">
        <!-- left column -->
        <div class="col-md-12">
        <?= ($this->session->userdata('pesan')) ? $this->session->userdata('pesan') : ""; ?>
          <!-- general form elements -->
          <div class="box box-info">
            <div class="box-header with-border">
              <h3 class="box-title">Tambah Siswa</h3><span style="float:right;"><a href="<?php echo base_url("Admin/").'siswa/'; ?>" class="btn btn-circle btn-primary"><i class="glyphicon glyphicon-th-list"></i> Lihat Siswa</a></span>
            </div>
            <!-- form start -->
            <form role="form" method="post" enctype="multipart/form-data" action="<?php echo base_url("Admin/"); ?>tambahsiswa/add">
              <div class="box-body">
              <div class="row">
                  <div class="col-md-8">
                    <div class="form-group">
                        <label>NISN</label>
                        <input type="text" name="nisn" class="form-control">
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-group">
                        <label>KELAS</label>
                        <select name="c_kelas" class="form-control">
                            <option value=""></option>
                            <?php foreach ($data['kelas'] as $key => $value): ?>
                                <option value="<?= $value['c_kelas'] ?>"><?= $value['kelas'] ?></option>
                            <?php endforeach ?>
                        </select>
                    </div>
                  </div>
              </div>
                <div class="form-group">
                  <label>NAMA LENGKAP</label>
                  <input type="text" name="nama" class="form-control">
                </div>
                <div class="row">
                  <div class="col-md-6">
                    <div class="form-group">
                      <label>ALAMAT LAHIR</label>
                      <input type="text" name="alamat" class="form-control">
                    </div>
                  </div>
                  <div class="col-md-4">
                    <div class="form-group">
                      <label>TANGGAL LAHIR</label>
                      <div class="controls input-append date form_date" data-date="1998-10-14" data-date-format="dd MM yyyy" data-link-field="dtp_input1">
                          <input class="form-control" type="text" name="tl">
                          <span class="add-on"><i class="icon-th"></i></span>
                      </div>
                    </div>
                  </div>
                </div>
                <div class="form-group">
                  <label>JENIS KELAMIN</label>&nbsp;&nbsp;&nbsp;
                  <label><input type="radio" name="jk" value="L"> Laki-Laki</label>&nbsp;&nbsp;
                  <label><input type="radio" name="jk" value="P"> Perempuan</label>
                </div>
                
              </div>
              <!-- /.box-body -->

              <div class="box-footer">
                <button type="submit" class="btn btn-success btn-circle"><i class="glyphicon glyphicon-ok"></i> Simpan Siswa</button>
              </div>
            </form>
          </div>
          <!-- /.box -->
        </div>
</div>