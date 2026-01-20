      <div class="row">
        <div class="col-xs-12 col-md-12 col-lg-12">
        <?= ($this->session->userdata('pesan')) ? $this->session->userdata('pesan') : ""; ?>
          <div class="box box-info">
            <div class="box-header  with-border">
              <h3 class="box-title">&nbsp;History Input Pelanggaran Siswa</h3><span class="pull-right"><a href="<?php echo base_url("Guru/"); ?>inputpelanggaran" class="btn bg-navy btn-sm"><i class="glyphicon glyphicon-plus"></i> Input Pelanggaran</a> <a target="_blank" class="btn bg-blue btn-sm" href="<?php echo base_url("Guru/").'printpelanggaranguru/'.$this->session->userdata('c_guru'); ?>"><i class="glyphicon glyphicon-print"></i> Print</a></span>
            </div>
            <!-- /.box-header -->
            <div class="box-body table-responsive">
              <table id="example1" class="table table-bordered table-hover">
                <thead>
                <tr>
                  <th width="1%">NO</th>
                  <th>NAMA SISWA</th>
                  <th width="40%">BENTUK PELANGGARAN</th>
                  <th width="1%">B</th>
                  <th width="10%">PADA</th>
                  <th>OPSI</th>
                </tr>
                </thead>
                <tbody>
<?php foreach ($data['pelanggaran'] as $key => $value): ?>
  <?php if ($value['guru']['c_guru'] == $this->session->userdata('c_guru')): ?>
                <tr>
                  <td><?php echo $key+1; ?></td>
                  <td><?php echo $value['siswa']['nama']; ?><br>(<?php echo $value['kelas']['kelas']; ?>)</td>
                  <td><?php echo $value['benpel']['benpel']; ?></td>
                  <td><?php echo $value['bobot']; ?></td>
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
              <a href="<?php echo base_url("Guru/"); ?>hapuspelanggaran/<?= $value['c_pelanggaran']; ?>" class="btn btn-primary btn-circle"><i class="glyphicon glyphicon-ok"></i> Lanjutkan</a> 
              <button class="btn btn-danger" data-dismiss="modal"><i class="glyphicon glyphicon-remove"></i> Tutup</button>
            </div>
            </div>
        </div>
    </div>
  <?php endif ?>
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