<div class="row">
  <div class="col-md-4">
          <!-- Widget: user widget style 1 -->
    <div class="box box-widget widget-user-2">
            <!-- Add the bg color to the header using any of the bg-* classes -->
      <div class="widget-user-header bg-green">
        <p class="text-center" style="font-size: 20px;border-bottom: 1px solid #fff;">Wali Murid Dari Siswa</p>
        <div class="widget-user-image">
          <img class="img-circle" src="<?php echo base_url(); ?>cdn/php/img/siswa.png" alt="User Avatar">
        </div>
              <!-- /.widget-user-image -->
        <h4 class="widget-user-username" style="font-size: 20px;"><?php echo $data['siswa']['nama']; ?></h4>
        <h5 class="widget-user-desc"><?php echo $data['kelas']['kelas']; ?></h5>
      </div>
      <div class="box-footer no-padding">
        <ul class="nav nav-stacked">
          <li><a>Total Pelanggaran <span style="font-size: 20px;margin-top:-3px;color: #428bca;" class="pull-right"><?= count($data['pelanggaran']); ?></span></a><li>
          <li><a>Poin Pelanggaran <span style="font-size: 20px;margin-top:-3px;color: #d9534f;" class="pull-right"><?= ceil($data['poin']) ?></span></a></li>
        </ul>
      </div>
    </div>
          <!-- /.widget-user -->
  </div>
  <div class="col-xs-12 col-md-8 col-lg-8">
        <?= ($this->session->userdata('pesan')) ? $this->session->userdata('pesan') : ""; ?>
          <div class="box box-info">
            <div class="box-header with-border">
              <h3 class="box-title"></span>&nbsp;Seluruh Guru</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body">
              <table class="table table-hover">
                <thead></thead>
                <tbody>
                  <?php foreach ($data['guru'] as $key => $value): ?>
                <tr>
                  <td><?php echo $key+1; ?></td>
                  <td><?php echo $value['nama']; ?></td>
                  <td align="center">
                    <?php if ($value['relasichat'] <= 0): ?>
                      <a href="<?php echo base_url("Orangtua/") ?>tambahrelasichat/<?= $value['c_guru']; ?>" class="btn btn-primary btn-sm"><i class="glyphicon glyphicon-plus"></i> Tambah Percakapan</a>
                    <?php else: ?>
                      <a href="<?php echo base_url("Orangtua/") ?>pesan/<?= $value['c_guru']; ?>" class="btn btn-warning btn-sm"><i class="glyphicon glyphicon-comment"></i> Kirim Pesan</a>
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
</div>
