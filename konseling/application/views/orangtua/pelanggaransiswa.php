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
    <div class="box box-info">
      <div class="box-header with-border">
        <h3 class="box-title">&nbsp;Pelanggaran <?php echo $data['siswa']['nama'] ?></h3><p class="pull-right"><a target="_blank" class="btn bg-blue btn-sm" href="<?php echo base_url("Orangtua/").'printpelanggaransiswa/'.$data['siswa']['c_siswa'].''; ?>"><i class="glyphicon glyphicon-print"></i> Print</a></p>
      </div>
      <div class="box-body">
        <table class="table table-hover">
          <thead></thead>
          <tbody>
          <?php if (count($data['pelanggaran']) <= 0): ?>
            <tr>
              <td colspan="4" align="center">tidak tersedia pelanggaran</td>
            </tr>
          <?php else:?>
            <?php foreach ($data['pelanggaran'] as $key => $value): ?>
              <tr>
                <td><?php echo $key+1; ?></td>
                <td><?php echo $value['benpel']['benpel']; ?></td>
                <td><?php echo $value['guru']['nama']; ?></td>
                <td><?php echo date("d/m/Y", strtotime($value['at'])); ?></td>
              </tr>
            <?php endforeach ?>
          <?php endif ?>
          </tbody>
        </table>
      </div>
            <!-- /.box-body -->
  </dsiv>
</div>
</div>
