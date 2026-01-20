<?php  ?>
      <div class="row">
        <div class="col-xs-12 col-md-12 col-lg-12">
        <?= ($this->session->userdata('pesan')) ? $this->session->userdata('pesan') : ""; ?>
          <div class="box box-info">
            <div class="box-header with-border">
              <h3 class="box-title"></span>&nbsp;Seluruh Kelas</h3><span style="float:right;"><a class="btn btn-circle btn-primary btn-sm" data-target="#tambah" data-toggle="modal"><i class="glyphicon glyphicon-plus"></i> Tambah Kelas</a></span>
            </div>
            <!-- /.box-header -->
            <div class="box-body table-responsive">
              <table id="example1" class="table table-bordered table-hover">
                <thead>
                <tr>
                  <th width="5%">NO</th>
                  <th>KODE KELAS</th>
                  <th>KELAS</th>
                  <th>SISWA</th>
                  <th>PELANGGARAN</th>
                  <th>POIN</th>
                  <th style="text-align:center;">OPSI</th>
                </tr>
                </thead>
                <tbody>
<?php foreach($data['kelas'] as $key => $value) : ?>
                <tr>
                  <td><?php echo ($key+1); ?></td>
                  <td><?php echo $value['c_kelas'] ; ?></td>
                  <td><?php echo $value['kelas'] ; ?></td>
                  <td><?php echo count($value['siswa']); ?></td>
                  <td><?php echo count($value['pelanggaran']); ?> Kali</td>
                  <td><?php if($value['poin']==NULL){echo '0';}else{echo $value['poin'];} ?></td>
                  <td align="center">
                  <a class="btn btn-success btn-sm" href="<?php echo base_url("Admin/"); ?>siswa/<?php echo $value['c_kelas']; ?>"><i class="glyphicon glyphicon-education"></i> Lihat Siswa</a>
                  <a class="btn btn-circle btn-primary btn-sm" data-target="#edit<?php echo $value['c_kelas']; ?>" data-toggle="modal"><i class="glyphicon glyphicon-eye-open"></i> Edit</a>
                  <a class="btn btn-circle btn-danger btn-sm" data-target="#hapus<?php echo $value['c_kelas']; ?>" data-toggle="modal"><i class="glyphicon glyphicon-remove"></i></a>
                  <a target="_blank" class="btn bg-blue btn-sm" href="<?php echo base_url("Admin/").'printpelanggarankelas/'.$value['c_kelas'].''; ?>"><i class="glyphicon glyphicon-print"></i> Print</a></td>
                </tr>
<div id="edit<?php echo $value['c_kelas']; ?>" class="modal" tabindex="-2" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
<div class="modal-dialog" style="width:50%;">
    <div class="modal-content">
      <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            <h4 class="modal-title" id="myModalLabel">Edit Kelas</h4>
        </div>
        <form action="<?php echo base_url("Admin/"); ?>editkelas/<?= $value['c_kelas'] ?>" method="post">
        <div class="modal-body">
          <div class="form-group">
            <label>KELAS</label>
            <input type="text" name="kelas" class="form-control" value="<?php echo $value['kelas']; ?>">
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-primary btn-circle"><i class="glyphicon glyphicon-ok"></i> Simpan</button> 
          <a class="btn btn-danger" data-dismiss="modal"><i class="glyphicon glyphicon-remove"></i> Tutup</a>
        </div>
        </form>
    </div>
</div>
</div>
<!-- hapus kelas-->
<div id="hapus<?php echo $value['c_kelas']; ?>" class="modal" tabindex="-2" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
<div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            <h4 class="modal-title" id="myModalLabel">Konfirmasi Hapus Kelas</h4>
        </div>
        <div class="modal-body">
          <p>Jika Anda Menghapus Data Kelas <?php echo $value['kelas']; ?>, Akan Berpengaruh Pada</p>
          <b>1. Siswa Dari Kelas (<?php echo $value['kelas']; ?>) Juga Terhapus<br>2. Data Wali Murid Kelas (<?php echo $value['kelas']; ?>) Juga Terhapus<br>3. Pelanggaran Siswa Dari Kelas (<?php echo $value['kelas']; ?>) Juga Terhapus</b>
        </div>
        <div class="modal-footer">
          <a href="<?php echo base_url("Admin/"); ?>hapuskelas/<?= $value['c_kelas']; ?>" class="btn btn-primary btn-circle"><i class="glyphicon glyphicon-ok"></i> Lanjutkan</a> 
          <button class="btn btn-danger" data-dismiss="modal"><i class="glyphicon glyphicon-remove"></i> Tutup</button>
        </div>
        </div>
    </div>
</div>
<?php endforeach; ?>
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
<div id="tambah" class="modal" tabindex="-2" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
<div class="modal-dialog" style="width:50%;">
    <div class="modal-content">
      <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            <h4 class="modal-title" id="myModalLabel">Tambah Kelas</h4>
        </div>
        <form action="<?php echo base_url("Admin/"); ?>tambahkelas" method="post">
        <div class="modal-body">
          <div class="form-group">
            <label>KELAS</label>
            <input type="text" name="kelas" class="form-control">
          </div>
        </div>
        <div class="modal-footer">
          <button class="btn btn-primary btn-circle"><i class="glyphicon glyphicon-ok"></i> Simpan</button> 
          <a class="btn btn-danger" data-dismiss="modal"><i class="glyphicon glyphicon-remove"></i> Tutup</a>
        </div>
        </form>
    </div>
</div>
</div>
