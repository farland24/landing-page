<div class="row">
  <div class="col-md-12">
    <?= ($this->session->userdata('pesan')) ? $this->session->userdata('pesan') : "" ?>
  </div>
  <div class="col-md-4">
    <div class="box box-solid">
      <div class="box-header with-border">
      	<h3 class="box-title">Wali Murid</h3>
      	<div class="box-tools">
          <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="glyphicon glyphicon-minus"></i></button>
        </div>
      </div>
      <div class="box-body no-padding">
        <ul class="nav nav-pills nav-stacked">
        <?php foreach ($data['wali'] as $wali): ?>
          <li class="<?= ($this->uri->segment(3) == $wali['c_orangtua']) ? "active" : ""; ?>"><a href="<?php echo base_url("Guru/") ?>pesan/<?php echo $wali['c_orangtua']; ?>"><?php echo $wali['nama']; ?></a></li>
        <?php endforeach ?>
        </ul>
      </div>
    </div>
  </div>
  <div class="col-md-8">
  	<?php if(empty($this->uri->segment(3))) { ?>
  		<div class="box box-primary box-solid direct-chat direct-chat-primary">
        <div class="box-header">
        </div><!-- /.box-header -->
        <div class="box-body">
  
          <div class="direct-chat-messages">
            <div class="direct-chat-msg">
              <img class="direct-chat-img" src="<?php echo base_url(); ?>cdn/dist/img/user1-128x128.jpg" alt="message user image">
              <div class="direct-chat-text">
                Pilih Salah Satu Percakapan...
              </div>
            </div>
          </div>
        </div>
      </div>
    <?php }else { ?>
    	<div class="box box-primary box-solid direct-chat direct-chat-primary" style="">
        <div class="box-header">
          <h3 class="box-title">Percakapan Anda Dengan <?php echo $data['waliterpilih']['nama']; ?></h3>
          <a data-target="#hapus" data-toggle="modal" class="pull-right"><i class="glyphicon glyphicon-remove"></i></a>
        </div><!-- /.box-header -->
        <div class="box-body">
          <div class="direct-chat-messages">
            <div id="data-pesan"></div>
          </div>
        </div>
    		<div class="box-footer">
        	<form method="post" action="<?= base_url() ?>Guru/tambahpesan/<?= $data['waliterpilih']['c_orangtua']; ?>">
            <div class="input-group">
              <span class="input-group-btn">
                <button type="reset" class="btn btn-danger btn-flat"><i class="glyphicon glyphicon-refresh"></i></button>
              </span>
              <input required="" autocomplete="off" type="text" name="pesan" placeholder="Tulis Pesan..." class="form-control">
              <span class="input-group-btn">
                <button type="submit" id="tombol-simpan" class="btn btn-primary btn-flat">Kirim <i class="glyphicon glyphicon-send"></i></button>
              </span>
            </div>
          </form>
        </div><!-- /.box-footer-->  
      </div>
<div id="hapus" class="modal" tabindex="-2" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
          <button type="button" class="close" data-dismiss="modal" aria-hidden="true">×</button>
          <h4 class="modal-title" id="myModalLabel">Konfirmasi Hapus Percakapan</h4>
        </div>
        <div class="modal-body">
          <p>Jika Anda Menghapus Data Ini, Akan Berpengaruh Pada</p>
          <b>1. Seluruh Percakapan Dengan (<?php echo $data['waliterpilih']['nama']; ?>) Secara Keseluruhan Juga Terhapus</b>
        </div>
        <div class="modal-footer">
          <a href="<?php echo base_url("Guru/"); ?>hapuspesan/<?= $this->uri->segment(3); ?>" class="btn btn-primary btn-circle"><i class="glyphicon glyphicon-ok"></i> Lanjutkan</a> 
          <button class="btn btn-danger" data-dismiss="modal"><i class="glyphicon glyphicon-remove"></i> Tutup</button>
        </div>
        </div>
    </div>
</div>
    <?php } ?>
 	</div>
</div>