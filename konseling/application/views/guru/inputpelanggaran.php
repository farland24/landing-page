<div class="row">
  <div class="col-xs-12 col-md-12 col-lg-12">
    <div class="box box-info">
      <div class="box-header with-border">
       <h3 class="box-title">Cari Siswa</h3>
       	<div class="pull-right box-tools">
         	<button class="btn btn-default btn-xs" data-widget="collapse" data-toggle="tooltip" title="Sembunyikan/Tampilkan">
          <i class="glyphicon glyphicon-minus"></i></button>
       	</div>
      </div>
      <div class="box-body">
      <form action="<?php echo base_url("Guru/"); ?>inputpelanggaran" method="get">
      	<div class="row">
      		<div class="col-md-4 col-xs-12">
      			<div class="form-group">
              <select name="c_kelas" class="form-control select2" required="">
            		<option disabled="" selected="">Pilih Kelas</option>
	            <?php foreach($data['kelas'] as $kelas => $value): ?>
	              <option value="<?php echo $value['c_kelas']; ?>"><?php echo $value['kelas']; ?></option>
	            <?php endforeach ?>
            	</select>
            </div>
      		</div>
      		<div class="col-md-4 col-xs-12">
      			<div class="form-group">
            	<input type="text" name="nisn" class="form-control" placeholder="NISN / NAMA">
            </div>
      		</div>
      		<div class="col-md-4 col-xs-12">
      			<div class="form-group">
            	<button class="btn btn-success"><i class="glyphicon glyphicon-search"></i> Mencari...</button>
            </div>
      		</div>
      	</div>
      </form>
      </div>
    </div>
  </div>
  <div class="col-md-12">
    <?php if (!empty($data['siswa'])) : ?>
    <div class="box box-info">
      <?php foreach($data['siswa'] as $key => $value): ?>
      <div class="box-header with-border">
       <h3 class="box-title">Hasil pencarian dari KELAS <b><?= $value['kelas'] ?></b> dan NISN / NAMA <b><?= $this->session->userdata('pencarian')['nisn']; ?></b></h3>
        <div class="pull-right box-tools">
          <button class="btn btn-default btn-xs" data-widget="collapse" data-toggle="tooltip" title="Sembunyikan/Tampilkan">
          <i class="glyphicon glyphicon-minus"></i></button>
        </div>
      </div>
      <form action="<?= base_url("Guru/") ?>pilihinputpelanggaran" method="post">
      <div class="box-body">
        <table class="table table-bordered table-hover">
          <thead>
          <tr>
            <th>NAMA</th>
            <th>OPSI</th>
          </tr>
          </thead>
          <tbody>          
          <tr>
            <?php if (count($value['siswa']) <= 0): ?>
                <td colspan="2" align="center">Data tidak tersedia!</td>
            <?php else: ?>
                <?php foreach ($value['siswa'] as $siswa): ?>
                  <td><?= $siswa['nama']; ?></td>
                  <td><label><input type="checkbox" name="pilih[]" value="<?= $siswa['c_siswa']; ?>">&nbsp;Pilih Siswa</label></td>
                <?php endforeach ?>
            <?php endif ?>
          </tr>
          </tbody>
       </table>
      </div>
      <?php if (count($value['siswa']) > 0): ?>
        <div class="box-footer">
          <button class="btn btn-primary" type="submit">Selanjutnya <i class="glyphicon glyphicon-menu-right"></i></button>
        </div>
      <?php endif ?>
      </form>
      <?php endforeach ?>
    </div>
    <?php endif ?>
    <?php if (!empty($this->session->userdata('pesan'))): ?>
      <?php echo $this->session->userdata('pesan'); ?>
    <?php endif ?>
  </div>
</div>