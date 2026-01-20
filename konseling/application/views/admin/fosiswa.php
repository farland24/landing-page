      <div class="row">
        <div class="col-xs-12 col-md-12 col-lg-12">
        <?= ($this->session->userdata('pesan')) ? $this->session->userdata('pesan') : ""; ?>
        <div class="box box-info">
            <div class="box-header with-border">
				<h3 class="box-title"></span>&nbsp;Portofolio Seluruh Siswa</h3>
            </div>
            
            <div class="box-body table-responsive">
              <table id="example1" class="table table-bordered table-hover">
                <thead>
                <tr>
                  <th width="5%">NO</th>
                  <th>KELAS</th>
                  <th>NISN</th>
                  <th>NAMA</th>
				          <th width="25%">POIN</th>
                  <th width="15%">OPSI</th>
                </tr>
                </thead>
                <tbody>
                  <?php foreach($data['siswa'] as $key => $value): ?>
                <tr>
                  <td><?php echo ($key+1); ?></td>
                  <td><?= $value['kelas']['kelas'] ?></td>
                  <td><?php echo $value['nisn']; ?></td>
                  <td><?php echo $value['nama']; ?></a></td>
				          <td><?php echo $value['poin']; ?></a>
                  <td>
                  <a target="_blank" class="btn bg-blue btn-sm" href="<?php echo base_url("Admin/").'printpelanggaransiswa/'.$value['c_siswa']; ?>"><i class="glyphicon glyphicon-print"></i> Print</a></td></td>
                  
                  </td>
                </tr>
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