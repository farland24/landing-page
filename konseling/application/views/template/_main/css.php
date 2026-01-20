  <link rel="icon" href="<?= base_url() ?>favicon.ico">
  <link rel="shortcut icon" href="<?= base_url() ?>cdn/img/logo.ico">
  <link rel="stylesheet" href="<?= base_url() ?>cdn/bootstrap/css/bootstrap.min.css">
  <link rel="stylesheet" href="<?= base_url() ?>cdn/plugins/datatables/dataTables.bootstrap.css">
  <link rel="stylesheet" href="<?= base_url() ?>cdn/dist/css/AdminLTE.min.css">
  <link rel="stylesheet" href="<?= base_url() ?>cdn/dist/css/skins/_all-skins.min.css">
  <link rel="stylesheet" href="<?= base_url() ?>cdn/plugins/iCheck/square/blue.css">
  <link rel="stylesheet" href="<?= base_url() ?>cdn/plugins/pace/pace.min.css">
  <link rel="stylesheet" href="<?= base_url() ?>cdn/plugins/select2/select2.min.css">
  <link href="<?= base_url() ?>cdn/datetime/css/bootstrap-datetimepicker.min.css" rel="stylesheet">
  <script src="<?= base_url() ?>cdn/plugins/jQuery/jquery-2.2.3.min.js"></script>
  <script src="<?= base_url() ?>cdn/bootstrap/js/bootstrap.min.js"></script>
  <?php if (!empty($keterangan)): ?>
    <?php if ($keterangan[0] == 'Guru'): ?>
        <?php $foto = base_url(($this->session->userdata('foto')) ? "cdn/img/guru/".$this->session->userdata('foto') : "cdn/php/img/avatar1.png"); ?>
    <?php else: ?>
        <?php $foto = ''; ?>
    <?php endif ?>
  <?php endif ?>
  <script>
    $(document).ready(function() {
      function show_pesan() {
        if ('<?php echo $this->session->userdata('c_guru') ?>' !== '') {
          $.ajax({
            url : "<?php echo base_url() ?>Api/chat",
            method : "POST",
            data : {
              c_guru : "<?= $this->session->userdata('c_guru'); ?>",
              c_orangtua : "<?= $this->uri->segment(3); ?>",
              tipe : 'g'
            },
            success : function(req) {
              pesan = ''
              if (req.data == '' || req.data == null) {
                pesan += '<div align="center">'+req.message+'</div>'
              } else {
                $.each(req.data, function(index, obj) {
                  if (obj.w_g == 'g') {
                    if (obj.sw == 'y') {
                      sw = '<span style="color:#5bc0de;"><i class="glyphicon glyphicon-ok"></i><i class="glyphicon glyphicon-ok"></i></span>';
                    } else {
                      sw = '<span style="color:#d9534f;"><i class="glyphicon glyphicon-arrow-up"></i></span>';
                    }
                    pesan += '<div class="direct-chat-msg right">\
                      <div class="direct-chat-info clearfix">\
                        <span class="direct-chat-name pull-right">'+obj.guru.nama+'</span>\
                        <span class="direct-chat-timestamp pull-left">'+obj.at+'\
                        '+sw+'\
                        </span>\
                      </div>\
                      <img src="<?= $foto; ?>" class="direct-chat-img" alt="User Image">\
                      <div class="direct-chat-text">\
                        '+obj.pesan+'\
                      </div>\
                    </div>'
                  } else {
                    pesan += '<div class="direct-chat-msg">\
                      <div class="direct-chat-info clearfix">\
                        <span class="direct-chat-name pull-left">'+obj.orangtua.nama+'</span>\
                        <span class="direct-chat-timestamp pull-right">\
                          '+obj.at+'</span>\
                      </div><!-- /.direct-chat-info -->\
                      <img class="direct-chat-img" src="<?php echo base_url() ?>cdn/php/img/ortu.png" alt="message user image"><!-- /.direct-chat-img -->\
                      <div class="direct-chat-text">\
                        '+obj.pesan+'\
                      </div><!-- /.direct-chat-text -->\
                    </div>'
                  }
                })
              }
              if ($('#data-pesan').html() !== pesan) {
                $('#data-pesan').html(pesan);
                $('.direct-chat-messages').scrollTop(2000);
              }
            }
          })
        } else if('<?php echo $this->session->userdata('c_orangtua') ?>' !== '') {
          $.ajax({
            url : "<?php echo base_url() ?>Api/chat",
            method : "POST",
            data : {
              c_guru : "<?= $this->uri->segment(3); ?>",
              c_orangtua : "<?= $this->session->userdata('c_orangtua'); ?>",
              tipe : 'w'
            },
            success : function(req) {
              console
              pesan = ''
              if (req.data == '' || req.data == null) {
                pesan += '<div align="center">'+req.message+'</div>'
              } else {
                $.each(req.data, function(index, obj) {
                  if (obj.w_g == 'g') {
                    foto = (obj.guru.foto) ? '<?php echo base_url() ?>cdn/img/guru/'+obj.guru.foto : '<?php echo base_url() ?>cdn/php/img/avatar1.png';
                    pesan += '<div class="direct-chat-msg">\
                      <div class="direct-chat-info clearfix">\
                        <span class="direct-chat-name pull-left">'+obj.guru.nama+'</span>\
                        <span class="direct-chat-timestamp pull-right">\
                          '+obj.at+'</span>\
                      </div><!-- /.direct-chat-info -->\
                      <img class="direct-chat-img" src="'+foto+'" alt="message user image"><!-- /.direct-chat-img -->\
                      <div class="direct-chat-text">\
                        '+obj.pesan+'\
                      </div><!-- /.direct-chat-text -->\
                    </div>'
                  } else {
                    if (obj.sg == 'y') {
                      sw = '<span style="color:#5bc0de;"><i class="glyphicon glyphicon-ok"></i><i class="glyphicon glyphicon-ok"></i></span>';
                    } else {
                      sw = '<span style="color:#d9534f;"><i class="glyphicon glyphicon-arrow-up"></i></span>';
                    }
                    pesan += '<div class="direct-chat-msg right">\
                      <div class="direct-chat-info clearfix">\
                        <span class="direct-chat-name pull-right">'+obj.orangtua.nama+'</span>\
                        <span class="direct-chat-timestamp pull-left">'+obj.at+'\
                        '+sw+'\
                        </span>\
                      </div>\
                      <img src="<?php echo base_url() ?>cdn/php/img/ortu.png" class="direct-chat-img" alt="User Image">\
                      <div class="direct-chat-text">\
                        '+obj.pesan+'\
                      </div>\
                    </div>'
                  }
                })
              }
              if ($('#data-pesan').html() !== pesan) {
                $('#data-pesan').html(pesan);
                $('.direct-chat-messages').scrollTop(2000);
              }
            }
          })
        }
      }
      show_pesan();
      setInterval(function() {
        show_pesan();
      }, 5000);
    });
  </script>
  <style type="text/css">
    body{font-family:arial;}
    .judul{width: 100%; background-color: #FFF; padding: 10px;margin-bottom: 10px; }
  </style>
  <script type="text/javascript">
      $(document).ready(function() {
        $("#cari").keyup(function(){
        $("#fbody").find("tr").hide();
        var data = this.value.split("");
        var jo = $("#fbody").find("tr");
        $.each(data, function(i, v)
        {
              jo = jo.filter("*:contains('"+v+"')");
        });
          jo.fadeIn();

        })
  });
  </script>
  <script src="<?php echo base_url(); ?>cdn/plugins/highcharts/highcharts.js"></script>