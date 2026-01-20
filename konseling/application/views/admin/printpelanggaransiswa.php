<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Laporan Pelanggaran Siswa <?= empty($data['siswa']['nama']) ? "" : $data['siswa']['nama']; ?></title>
</head>
<body>
	<header>
    <?php $instansi = $this->db->get_where('instansi', ['id' => '1'])->row_array(); ?>
    <?php if (empty($instansi)): ?>
      <div style="position: fixed; top: 0; left: 5%; width: 90px;">
        <img src="<?= base_url("cdn/img/logo/") . $this->session->userdata('foto') ?>" style="width: 100%; height: auto;">
      </div>
  	  <div align="center">
  	  	<div style="margin: 10px auto; position: relative; max-width: 80%;">
  		  	LAPORAN PELANGGARAN SISWA <?= empty($data['siswa']['nama']) ? "" : '('.strtoupper($data['siswa']['nama']).')'; ?><br>
  		  	<b>NAMA INSTANSI</b> <br>
  		  	<br>
  		  	<small>Alamat Instansi <br>
  		  	TAHUN PELAJARAN <?= date('Y').'-'.date('Y',strtotime('+1 years')); ?></small>
  		  	<hr>
  		</div>
    <?php else: ?>
      <div style="position: fixed; top: 0; left: 5%; width: 90px;">
        <img src="<?= base_url("cdn/img/instansi/") . $instansi['logo']; ?>" style="width: 100%; height: auto;">
      </div>
      <div align="center">
        <div style="margin: 10px auto; position: relative; max-width: 80%;">
          LAPORAN PELANGGARAN SISWA <?= empty($data['siswa']['nama']) ? "" : '('.strtoupper($data['siswa']['nama']).')'; ?><br>
          <b><?= strtoupper($instansi['nama']); ?></b> <br>
          SEKOLAH STANDAR NASIONAL (SSN) Terakreditasi-A <br>
          <small><?= $instansi['alamat'] ?><br>
          TAHUN PELAJARAN <?= date('Y').'-'.date('Y',strtotime('+1 years')); ?></small>
          <hr>
      </div>
    <?php endif ?>
	  </div>
	</header>
  <br>
  <style>
  	td, th {
  		padding: 5px;
  	}
  </style>
  <table border="1" style="width: 100%; border-collapse: collapse;">
    <thead>
    <tr>
      <th width="1%">NO</th>
      <th>NAMA SISWA</th>
      <th width="35%">BENTUK PELANGGARAN</th>
      <th width="1%">BOBOT</th>
      <th>OLEH</th>
      <th width="10%">PADA</th>
    </tr>
    </thead>
    <tbody>
    <?php if (empty($data['pelanggaran'])): ?>
      <tr>
        <td colspan="5" align="center">Data tidak tersedia!</td>
      </tr>
    <?php else: ?>
    	<?php foreach ($data['pelanggaran'] as $key => $value) : ?>
        <?php if (!empty($data['siswa'])): ?>
          <?php if ($data['siswa']['c_siswa'] == $value['siswa']['c_siswa']): ?>
            <tr>
              <td><?php echo ($key+1); ?></td>
              <td><?php echo $value['siswa']['nama']; ?> (<?php echo $value['kelas']['kelas']; ?>)</td>
              <td><?php echo $value['benpel']['benpel']; ?></td>
              <td><?php echo $value['bobot']; ?></td>
              <td><?php echo $value['guru']['nama']; ?></td>
              <td><?php echo date("d/m/Y", strtotime($value['at'])); ?></td>
            </tr>  
          <?php endif ?>
        <?php else: ?>
          <tr>
            <td><?php echo ($key+1); ?></td>
            <td><?php echo $value['siswa']['nama']; ?> (<?php echo $value['kelas']['kelas']; ?>)</td>
            <td><?php echo $value['benpel']['benpel']; ?></td>
            <td><?php echo $value['bobot']; ?></td>
            <td><?php echo $value['guru']['nama']; ?></td>
            <td><?php echo date("d/m/Y", strtotime($value['at'])); ?></td>
          </tr>
        <?php endif ?>
    	<?php endforeach; ?>
    <?php endif ?>
    </tbody>
  </table>
  <div style="position: absolute;bottom: 0;right: 0;">
    Dicetak Pada <?= date('d-m-Y H:i') ?>
  </div>
</body>
</html>