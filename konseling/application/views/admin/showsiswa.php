<div class="judul">Hasil Pencarian Dari <?php echo $this->uri->segment(3).$this->input->get('search'); ?> </div>
<?php if (!empty($data['siswa'])): ?>
<div class="row">
  <div class="col-md-4">
          <!-- Widget: user widget style 1 -->
    <div class="box box-widget widget-user-2">
            <!-- Add the bg color to the header using any of the bg-* classes -->
      <div class="widget-user-header bg-green">
        <div class="widget-user-image">
          <img class="img-circle" src="<?php echo base_url(); ?>cdn/php/img/siswa.png" alt="User Avatar">
        </div>
              <!-- /.widget-user-image -->
        <h4 class="widget-user-username" style="font-size: 20px;"><?php echo $data['siswa']['nama']; ?></h4>
        <h5 class="widget-user-desc"><?php echo $data['kelas']['kelas']; ?></h5>
        <h5 class="widget-user-desc"><?php echo $data['siswa']['alamat'].', '.$data['siswa']['tl']; ?></h5>
        <h5 class="widget-user-desc"><?php if($data['siswa']['jk']=='L'){echo 'Laki - Laki';}elseif($data['siswa']['jk']=='P'){echo 'Perempuan';} ?></h5>
      </div>
      <div class="box-footer no-padding">
        <ul class="nav nav-stacked">
          <li><a>Total Pelanggaran <span style="font-size: 20px;margin-top:-3px;color: #428bca;" class="pull-right"><?php echo count($data['pelanggaran']); ?></span></a><li>
          <li><a>Poin Pelanggaran <span style="font-size: 20px;margin-top:-3px;color: #d9534f;" class="pull-right"><?php if($data['poin']>0){echo $data['poin'];}else{echo "0";} ?></span></a></li>
          <li><a>Wali Murid <span class="pull-right"><?php if($data['walimurid']['nama']==NULL){echo '-';}else{ echo $data['walimurid']['nama'];} ?></span></a><li>
        </ul>
      </div>
    </div>
          <!-- /.widget-user -->
  </div>
  <div class="col-xs-12 col-md-8 col-lg-8">
    <div class="box box-info">
      <div class="box-header with-border">
        <h3 class="box-title">&nbsp;Pelanggaran <?php echo $data['siswa']['nama'] ?></h3>
      </div>
      <div class="box-body">
        <table id="example3" class="table table-hover">
          <thead>
            <tr><b>
              <td>NO</td>
              <td>PELANGGARAN</td>
              <td>B</td>
              <td>OLEH</td>
              </b><td>PADA</td>
            </tr>
          </thead>
          <tbody>
<?php foreach($data['pelanggaran'] as $key => $value) : ?>  
            <tr>
              <td><?php echo ($key+1); ?></td>
              <td><?php echo $value['benpel']['benpel']; ?></td>
              <td><?php echo $value['bobot']; ?></td>
              <td><?php echo $value['guru']['nama']; ?></td>
              <td><?php echo date("d/m/Y", strtotime($value['at'])); ?></td>
            </tr>
<?php endforeach ?>
          </tbody>
        </table>
      </div>
            <!-- /.box-body -->
  </dsiv>
</div>
<?php else: ?>
  <div align="center">Siswa tidak ditemukan</div>
<?php endif ?>
</div>