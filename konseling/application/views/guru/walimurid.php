      <div class="row">
        <div class="col-xs-12 col-md-12 col-lg-12">
        <?= ($this->session->userdata('pesan')) ? $this->session->userdata('pesan') : ""; ?>
          <div class="box box-info">
            <div class="box-header with-border">
              <h3 class="box-title"></span>&nbsp;Seluruh Wali Murid</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body table-responsive">
              <table id="example1" class="table table-bordered table-hover">
                <thead>
                <tr>
                  <th width="5%">NO</th>
                  <th>WALI MURID</th>
                  <th>SISWA</th>
                  <th>KELAS</th>
                  <th>OPSI</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($data['walimurid'] as $key => $value): ?>
                <tr>
                  <td><?php echo $key+1; ?></td>
                  <td><?php echo $value['nama']; ?></td>
                  <td><?php echo $value['siswa']['nama']; ?></td>
                  <td><?php echo $value['kelas']['kelas']; ?></td>
                  <td align="center">
                  <?php if ($value['relasichat'] <= 0): ?>
                    <a href="<?php echo base_url("Guru/"); ?>tambahrelasichat/<?= $value['c_orangtua']; ?>" class="btn btn-primary btn-sm"><i class="glyphicon glyphicon-plus"></i> Tambah Percakapan</a>
                  <?php else: ?>
                    <a href="<?php echo base_url("Guru/"); ?>pesan/<?php echo $value['c_orangtua']; ?>" class="btn btn-warning btn-sm"><i class="glyphicon glyphicon-comment"></i> Kirim Pesan</a>
                  <?php endif ?>
                  </td>
                </tr>
                <?php endforeach ?>
                </tbody>
              </table>
            </div>
            <!-- /.box-body -->
          </div>
          <!-- /.box -->
        </div>
        <!-- /.col -->
      </div>
      <!-- /.row -->