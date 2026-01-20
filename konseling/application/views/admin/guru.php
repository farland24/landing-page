      <div class="row">
        <div class="col-xs-12 col-md-12 col-lg-12">
        <?= ($this->session->userdata('pesan')) ? $this->session->userdata('pesan') : ""; ?>
          <div class="box box-info">
            <div class="box-header with-border">
              <h3 class="box-title"></span>&nbsp;Seluruh Guru</h3><span style="float:right;"><a href="<?php echo base_url("Admin/"); ?>tambahguru" class="btn btn-circle btn-primary"><i class="glyphicon glyphicon-plus"></i> Tambah Guru</a></span>
            </div>
            <!-- /.box-header -->
            <div class="box-body table-responsive">
              <table id="example1" class="table table-bordered table-hover">
                <thead>
                <tr>
                  <th width="5%">NO</th>
                  <th>NAMA</th>
                  <th>USERNAME</th>
                  <th>PASSWORD</th>
                  <th>OPSI</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($data['guru'] as $key => $value): ?>
                <tr>
                  <td><?php echo ($key+1); ?></td>
                  <td><?php echo $value['nama']; ?></td>
                  <td><?php echo $value['username']; ?></td>
                  <td><?php echo $value['password']; ?></td>
                  <td align="center"><a href="<?php echo base_url("Admin/"); ?>editguru/<?php echo $value['c_guru']; ?>" class="btn btn-primary btn-sm"><i class="glyphicon glyphicon-pencil"></i> Edit</a>&nbsp;<a class="btn btn-danger btn-sm" data-target="#hapus<?php echo $value['c_guru']; ?>" data-toggle="modal"><i class="glyphicon glyphicon-remove"></i></a>
                  <a target="_blank" class="btn bg-blue btn-sm" href="<?php echo base_url("Admin/").'printpelanggaranguru/'.$value['c_guru']; ?>"><i class="glyphicon glyphicon-print"></i> Print</a></td>
                </tr>
<div id="hapus<?php echo $value['c_guru']; ?>" class="modal" tabindex="-2" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
<div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            <h4 class="modal-title" id="myModalLabel">Konfirmasi Hapus Guru</h4>
        </div>
        <div class="modal-body">
          <p>Jika Anda Menghapus Data Ini, Akan Berpengaruh Pada</p>
          <b>1. Data Pelanggaran Siswa Yang Diinputkan Oleh (<?php echo $value['nama']; ?>) Secara Keseluruhan Juga Terhapus<br>2. Percakapan Yang Dilakukan Oleh (<?php echo $value['nama']; ?>) Juga Terhapus</b>
        </div>
        <div class="modal-footer">
          <a href="<?php echo base_url("Admin/"); ?>hapusguru/<?= $value['c_guru']; ?>" class="btn btn-primary btn-circle"><i class="glyphicon glyphicon-ok"></i> Lanjutkan</a> 
          <button class="btn btn-danger" data-dismiss="modal"><i class="glyphicon glyphicon-remove"></i> Tutup</button>
        </div>
        </div>
    </div>
</div>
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