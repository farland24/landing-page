<div class="row">
  <div class="col-xs-12 col-md-12 col-lg-12">
    <div class="box box-info">
      <div class="box-header with-border">
        <h3 class="box-title">&nbsp;Pelanggaran <?php echo $data['siswa']['nama'] ?></h3>
      </div>
      <div class="box-body">
        <table id="example3" class="table table-hover">
          <thead>
            <tr>
              <th>NO</th>
              <th>PELANGGARAN</th>
              <th>B</th>
              <th>OLEH</th>
              <th>PADA</th>
              <th>OPSI</th>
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
              <td>
                <button class="btn btn-danger" type="button" data-toggle="modal" data-target="#hapus<?= $value['c_pelanggaran'] ?>">
                  <i class="glyphicon glyphicon-remove"></i>
                </button>
              </td>
            </tr>
            <div class="modal fade" id="hapus<?= $value['c_pelanggaran'] ?>">
              <div class="modal-dialog">
                <div class="modal-content">
                  <div class="modal-header">
                    <h3 class="modal-title">Konfirmasi Hapus Pelanggaran</h3>
                  </div>
                  <div class="modal-body"></div>
                  <div class="modal-footer">
                    <a href="<?= base_url(); ?>Admin/hapuspelanggaransiswa/<?= $value['c_pelanggaran']; ?>" class="btn btn-primary">
                      <i class="glyphicon glyphicon-ok"></i> 
                      Lanjutkan
                    </a>
                    <button class="btn btn-danger" type="button" data-dismiss="modal">
                      <i class="glyphicon glyphicon-remove"></i>
                      Batal
                    </button>
                  </div>
                </div>
              </div>
            </div>
<?php endforeach ?>
          </tbody>
        </table>
      </div>
            <!-- /.box-body -->
  </dsiv>
</div>
</div>