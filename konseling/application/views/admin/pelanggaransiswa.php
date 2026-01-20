
      <div class="row">
        <div class="col-xs-12 col-md-12 col-lg-12">
        <?= ($this->session->userdata('pesan')) ? $this->session->userdata('pesan') : ""; ?>
          <div class="box box-info">
            <div class="box-header  with-border">
              <h3 class="box-title"></span>&nbsp;Seluruh Pelanggaran Siswa</h3><div class="pull-right"><a target="_blank" class="btn bg-blue btn-sm" href="<?php echo base_url("Admin/").'printpelanggaransiswa'; ?>"><i class="glyphicon glyphicon-print"></i> Print</a> |
               <a class="btn bg-red btn-sm" data-target="#hapus" href="" data-toggle="modal"><i class="glyphicon glyphicon-remove"></i> Hapus</a></div>
            </div>
            <!-- /.box-header -->
            <div class="box-body table-responsive">
              <table id="example1" class="table table-bordered table-hover">
                <thead>
                <tr>
                  <th width="1%">NO</th>
                  <th>NAMA SISWA</th>
                  <th width="35%">BENTUK PELANGGARAN</th>
                  <th width="1%">B</th>
                  <th>OLEH</th>
                  <th width="10%">PADA</th>
                  <th>OPSI</th>
                </tr>
                </thead>
                <tbody>
<?php foreach ($data['pelanggaran'] as $key => $value) : ?>
                <tr>
                  <td><?php echo ($key+1); ?></td>
                  <td><?php echo $value['siswa']['nama']; ?><br>(<?php echo $value['kelas']['kelas']; ?>)</td>
                  <td><?php echo $value['benpel']['benpel']; ?></td>
                  <td><?php echo $value['bobot']; ?></td>
                  <td><?php echo $value['guru']['nama']; ?></td>
                  <td><?php echo date("d/m/Y", strtotime($value['at'])); ?></td>
                  <td align="center">
                  <a class="btn btn-danger btn-sm" data-target="#hapus<?php echo $value['c_pelanggaran']; ?>" data-toggle="modal"><i class="glyphicon glyphicon-remove"></i></a></td>
                </tr>
<div id="hapus<?php echo $value['c_pelanggaran']; ?>" class="modal" tabindex="-2" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
<div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            <h4 class="modal-title" id="myModalLabel">Konfirmasi Hapus Pelanggaran Siswa</h4>
        </div>
        <div class="modal-footer">
          <a href="<?php echo base_url("Admin/"); ?>hapuspelanggaransiswa/<?= $value['c_pelanggaran'];?>" class="btn btn-primary btn-circle"><i class="glyphicon glyphicon-ok"></i> Lanjutkan</a> 
          <button class="btn btn-danger" data-dismiss="modal"><i class="glyphicon glyphicon-remove"></i> Tutup</button>
        </div>
        </div>
    </div>
</div>
<div id="hapus" class="modal" tabindex="-2" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
<div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            <h4 class="modal-title" id="myModalLabel">Konfirmasi <b>Hapus Semua</b> Pelanggaran Siswa</h4>
        </div>
        <div class="modal-footer">
          <a href="<?php echo base_url("Admin/"); ?>hapuspelanggaransiswa/semua" class="btn btn-primary btn-circle"><i class="glyphicon glyphicon-ok"></i> Lanjutkan</a> 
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