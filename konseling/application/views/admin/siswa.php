<div class="row">
        <div class="col-xs-12 col-md-12 col-lg-12">
        <?= ($this->session->userdata('pesan')) ? $this->session->userdata('pesan') : ""; ?>
          <div class="box box-info">
            <div class="box-header with-border">
              <?php if (empty($this->uri->segment(3))): ?>
                <h3 class="box-title"></span>&nbsp;Seluruh Siswa</h3> 
              <?php else: ?>
                <h3 class="box-title"></span>&nbsp;Seluruh Siswa Kelas <?= $data['siswa'][0]['kelas']['kelas'] ?></h3> 
              <?php endif ?>
                <span style="float:right;">
                <a href="<?php echo base_url("Admin/"); ?>siswa/upload" class="btn btn-circle btn-primary"><i class="glyphicon glyphicon-upload"></i> Upload Siswa</a>
              | <a class="btn bg-red btn-sm" data-target="#hapus" href="" data-toggle="modal"><i class="glyphicon glyphicon-remove"></i> Hapus</a>
              | <a href="<?php echo base_url("Admin/") ?>tambahsiswa" class="btn btn-circle btn-primary"><i class="glyphicon glyphicon-plus"></i> Tambah Siswa</a></span>
              </span>
            </div>
            <!-- /.box-header -->
            <div class="box-body table-responsive">
              <table id="example1" class="table table-bordered table-hover">
                <thead>
                <tr>
                  <th width="5%">NO</th>
                  <th>KELAS</th>
                  <th>NISN</th>
                  <th>NAMA</th>
                  <th width="25%">OPSI</th>
                  <th width="5%">POIN</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($data['siswa'] as $key => $value) : ?>
                <tr>
                  <td><?php echo ($key+1); ?></td>
                  <td><?php echo $value['kelas']['kelas']; ?></td>
                  <td><?php echo $value['nisn']; ?></td>
                  <td><a href="<?php echo base_url("Admin/"); ?>showsiswa/<?php echo $value['nisn']; ?>"><?php echo $value['nama']; ?></a></td>
                  <td>
                  <a href="<?php echo base_url("Admin/"); ?>walisiswa/<?php echo $value['c_siswa']; ?>" class="btn btn-sm btn-warning"><i class="glyphicon glyphicon-user"></i> Wali Murid</a>
                  <a href="<?php echo base_url("Admin/"); ?>editsiswa/<?php echo $value['c_siswa']; ?>" class="btn btn-primary btn-sm"><i class="glyphicon glyphicon-pencil"></i> Edit</a>
                  <a class="btn btn-danger btn-sm" data-target="#hapus<?php echo $value['c_siswa']; ?>" data-toggle="modal"><i class="glyphicon glyphicon-remove"></i></a>
                  <a target="_blank" class="btn bg-blue btn-sm" href="<?= base_url("Admin/printpelanggaransiswa/" . $value['c_siswa']) ?>"><i class="glyphicon glyphicon-print"></i> Print</a></td></td>
                  <td align="center"><a href="<?php echo base_url("Admin/"); ?>showsiswa/<?php echo $value['nisn']; ?>/pelanggaran"><?php echo $value['poin']; ?></a>
                  </td>
                </tr>
<div id="hapus<?php echo $value['c_siswa']; ?>" class="modal" tabindex="-2" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
<div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
            <h4 class="modal-title" id="myModalLabel">Konfirmasi Hapus Siswa</h4>
        </div>
        <div class="modal-body">
          <p>Jika Anda Menghapus Data Ini, Akan Berpengaruh Pada</p>
          <b>1. Data Wali Murid Dari Siswa (<?php echo $value['nama']; ?>) Juga Terhapus<br>2. Data Pelanggaran Siswa (<?php echo $value['nama']; ?>) Secara Keseluruhan Juga Terhapus</b>
        </div>
        <div class="modal-footer">
          <a href="<?php echo base_url("Admin/"); ?>hapussiswa/<?= $value['c_siswa']; ?>" class="btn btn-primary btn-circle"><i class="glyphicon glyphicon-ok"></i> Lanjutkan</a> 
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
            <h4 class="modal-title" id="myModalLabel">Konfirmasi <b>Hapus Semua</b> Data Siswa, akan berpengaruh pada data pelanggaran dan data orang tua</h4>
        </div>
        <div class="modal-footer">
          <a href="<?php echo base_url("Admin/"); ?>hapussiswa/semua" class="btn btn-primary btn-circle"><i class="glyphicon glyphicon-ok"></i> Lanjutkan</a> 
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