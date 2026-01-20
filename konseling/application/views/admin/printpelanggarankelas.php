<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Laporan Pelanggaran Siswa <?= $data['kelas']['kelas'] ?></title>
</head>
<body>
<header>
  <div align="center">
  	<?php $instansi = $this->db->get_where('instansi', ['id' => '1'])->row_array(); ?>
    <?php if (empty($instansi)): ?>
      <div style="position: fixed; top: 0; left: 5%; width: 90px;">
        <img src="<?= base_url("cdn/img/logo/") . $this->session->userdata('foto') ?>" style="width: 100%; height: auto; margin-top: 20px">
      </div>
      <div align="center">
        <div style="margin: 10px auto; position: relative; max-width: 80%;">
          LAPORAN PELANGGARAN SISWA<br>
          KELAS <?= strtoupper($data['kelas']['kelas']); ?><br>
          <b>NAMA INSTANSI</b> <br>
          <br>
          <small>Alamat Instansi <br>
          TAHUN PELAJARAN <?= date('Y').'-'.date('Y',strtotime('+1 years')); ?></small>
          <hr>
      </div>
    <?php else: ?>
      <div style="position: fixed; top: 0; left: 5%; width: 90px;">
        <img src="<?= base_url("cdn/img/instansi/") . $instansi['logo']; ?>" style="width: 100%; height: auto; margin-top: 20px">
      </div>
      <div align="center">
        <div style="margin: 10px auto; position: relative; max-width: 80%;">
          LAPORAN PELANGGARAN SISWA<br>
          KELAS <?= strtoupper($data['kelas']['kelas']); ?><br>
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
      <td width="1%">NO</td>
      <td>NAMA SISWA</td>
      <td width="35%">BENTUK PELANGGARAN</td>
      <td width="1%">BOBOT</td>
      <td>GURU BK</td>
      <td width="10%">TANGGAL</td>
    </tr>
    </thead>
    <tbody>
	<?php if (empty($data['siswa'])): ?>
		<tr>
			<td colspan="6" align="center">Data tidak tersedia!</td>
		</tr>
	<?php else: ?>
	    <?php foreach ($data['siswa'] as $key => $value) : ?>
			<tr>
				<td><?= $key+1 ?></td>
				<td><?= $value['siswa']['nama'] ?></td>
				<td><?= $value['benpel']['benpel'] ?></td>
				<td><?= $value['bobot'] ?></td>
				<td><?= $value['guru']['nama'] ?></td>
				<td><?= date("d/m/Y", strtotime($value['at'])); ?></td>
			</tr>
		<?php endforeach ?>
    <?php endif ?>
    </tbody>
  </table>
	<div style="position: absolute;bottom: 0;right: 0;">
		Dicetak Pada <?= date('d-m-Y H:i') ?>
	</div>
</body>
</html>