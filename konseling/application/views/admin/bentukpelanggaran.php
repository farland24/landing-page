<?php 
?>
      <div class="row">
        <div class="col-xs-12 col-md-12 col-lg-12">
        <?= ($this->session->userdata('pesan')) ? $this->session->userdata('pesan') : ""; ?>
          <div class="box box-info">
            <div class="box-header  with-border">
              <h3 class="box-title"></span>&nbsp;Bentuk Pelanggaran</h3>
            </div>
            <!-- /.box-header -->
            <div class="box-body table-responsive">
              <table id="example1" class="table table-bordered table-hover">
                <thead>
                <tr>
                  <th width="5%">NO</th>
                  <th>KATEGORI</th>
                  <th>BENTUK PELANGGARAN</th>
                  <th width="10%">BOBOT</th>
                  <th width="20%">OPSI</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach($data['bentuk_pelanggaran'] as $key => $value): ?>
                <tr>
                  <td><?php echo ($key+1); ?></td>
                  <td><?php echo empty($value['pelanggaran'][0]['katbenpel']) ? "" : $value['pelanggaran'][0]['katbenpel'] ?></td>
                  <td><?php echo $value['benpel']; ?></td>
                  <td><?php echo $value['bobot']; ?></td>
                  <td align="center">
                  <a data-target="#edit<?php echo $value['c_benpel']; ?>" data-toggle="modal" class="btn btn-primary btn-sm"><i class="glyphicon glyphicon-pencil"></i> Edit</a>
                  &nbsp;<a class="btn btn-danger btn-sm" data-target="#hapus<?php echo $value['c_benpel']; ?>" data-toggle="modal"><i class="glyphicon glyphicon-remove"></i></a></td>
                </tr>
                <div id="hapus<?php echo $value['c_benpel']; ?>" class="modal" tabindex="-2" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                    <div class="modal-header">
                            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                            <h4 class="modal-title" id="myModalLabel">Konfirmasi Hapus Bentuk Pelanggaran</h4>
                        </div>
                        <div class="modal-body">
                        <p>Jika Anda Menghapus Data Ini, Akan Berpengaruh Pada</p>
                        <b>1. Data Pelanggaran Siswa Yang Berhubungan Dengan (<?php echo $value['benpel']; ?>) Secara Keseluruhan Juga Terhapus</b>
                        </div>
                        <div class="modal-footer">
                        <a href="<?php echo base_url("Admin/"); ?>hapusbentukpelanggaran/<?= $value['c_benpel']; ?>" class="btn btn-primary btn-circle"><i class="glyphicon glyphicon-ok"></i> Lanjutkan</a>
                        <button class="btn btn-danger" data-dismiss="modal"><i class="glyphicon glyphicon-remove"></i> Tutup</button>
                        
                        </div>
                        </div>
                    </div>
                </div>
                <div id="edit<?php echo $value['c_benpel']; ?>" class="modal" tabindex="-2" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content">
                    <div class="modal-header">
                        <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
                        <h4 class="modal-title" id="myModalLabel">Edit Bentuk Pelanggaran</h4>
                    </div>
                    <form method="post" action="<?php echo base_url("Admin/"); ?>editbentukpelanggaran/<?= $value['c_benpel'] ?>">
                        <div class="box-body">
                            <div class="form-group">
                            <label>BENTUK PELANGGARAN</label>
                            <textarea type="text" name="benpel" class="form-control"><?php echo $value['benpel']; ?></textarea> 
                            </div>
                            <div class="form-group">
                            <label>BOBOT</label>
                            <input type="text" name="bobot" class="form-control" onkeypress="return hanyaangka(event)" value="<?php echo $value['bobot']; ?>">
                            </div>
                        </div>
                        <div class="box-footer">
                        <button type="submit" class="btn btn-success btn-circle"><i class="glyphicon glyphicon-ok"></i> Simpan</button>
                        </div>
                    </form>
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