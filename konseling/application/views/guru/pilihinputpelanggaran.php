<form action="<?php echo base_url("Guru/"); ?>konfirmasipelanggaran" method="post">
<div class="row">
  <div class="col-xs-12 col-md-12 col-lg-12">
    <div class="box box-info">
      <div class="box-header with-border">
       <h3 class="box-title">Siswa Yang Melanggar</h3>
      </div>
      <div class="box-body">
        <table class="table table-bordered table-hover">
          <thead>
          <tr>
            <th width="1%"></th>
            <th>NISN</th>
            <th>NAMA</th>
            <th>KELAS</th>
          </tr>
          </thead>
          <tbody>
            <?php foreach($data['siswa'] as $key => $value): ?>
            <tr>
              <td><input checked="" type="checkbox" name="pilihsis[]" value="<?php echo $value['c_siswa']; ?>"></td>
              <td><?php echo $value['nisn']; ?></td>
              <td><?php echo $value['nama']; ?></td>
              <td><?php echo $value['kelas']['kelas']; ?></td>
            </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
			</div>
		</div>
	</div>
</div>

<div class="row">
  <div class="col-xs-12">
  <div class="box box-primary">
  <div class="box-header with-border">Pilih Pelanggaran Yang Dilakukan Siswa Tersebut
  </div>
    <div class="nav-tabs-custom">
      <ul class="nav nav-tabs">
        <?php foreach ($data['pelanggaran'] as $key => $value): ?>
          <li><a href="#<?php echo $value['c_katbenpel']; ?>" data-toggle="tab"><?php echo $value['katbenpel']; ?></a></li>
        <?php endforeach ?>
        <li><a href="#selesai" data-toggle="tab">Selesai</a></li>
      </ul>
      <div class="tab-content">
      <?php foreach ($data['pelanggaran'] as $pelanggaran): ?>
        <div class="tab-pane" id="<?php echo $pelanggaran['c_katbenpel']; ?>">
          <table class="table table-bordered table-hover">
          <thead>
          <tr>
            <th>BENTUK PELANGGARAN</th>
            <th>BOBOT</th>
            <th>OPSI</th>
          </tr>
          </thead>
          <tbody>
          <?php foreach ($pelanggaran['benpel'] as $benpel): ?>
            <tr>
              <td><?php echo $benpel['benpel']; ?></td>
              <td><?php echo $benpel['bobot']; ?></td>
              <td><label><input type="checkbox" name="pilihben[]" value="<?php echo $benpel['c_benpel']; ?>">&nbsp;Melanggar</label></td>
            </tr>
          <?php endforeach ?>
          </tbody>
        </table>
        </div>
        <?php endforeach ?>
        <div class="tab-pane" id="selesai">
        <p>Pastikan Anda Telah Memilih Pelanggaran Yang Siswa Lalukan</p>
          <button class="btn btn-success">Selesaikan <i class="glyphicon glyphicon-ok"></i></button>
        </div>
      </div>
    </div>
  </div>
  </div>
</div>
</form>