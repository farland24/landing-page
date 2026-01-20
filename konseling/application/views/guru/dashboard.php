<script type="text/javascript">
$(function () {
    var chart;
    $(document).ready(function() {
        chart = new Highcharts.Chart({
            chart: {
                renderTo: 'containertm', 
                type: 'column',  
                marginRight: 0,
                marginBottom: 50
            },
            title: {
                text: '',
                x: -20 
            },
            subtitle: {
                text: '',
                x: -20
            },
            xAxis: {  
                categories: [
                'Total Pelanggaran',             
                ]
            },
            yAxis: {
                title: {
                    text: ''
                },
                plotLines: [{
                    value: 0,
                    width: 1,
                    color: '#808080'
                }]
            },
            tooltip: { 
                formatter: function() {
                        return '<b>'+ this.series.name +'</b><br/>'+
                        this.x +': '+ this.y ;
                }
            },
            legend: {
                layout: 'vertical',
                align: 'left',
                verticalAlign: 'top',
                x: -10,
                y: 0,
                borderWidth: 0
            },
            series: [
            <?php foreach ($data['kelas'] as $key => $value): ?>
              {  
                name: '<?= $value['kelas']; ?>',
                data: [<?= count($value['pelanggaran']); ?>]
              },
            <?php endforeach ?>
            ]
        });
    });
    
});
</script>
<?= ($this->session->userdata('pesan')) ? $this->session->userdata('pesan') : ""; ?>
<div class="judul">
  Top 4 Pelanggaran Siswa
</div>
<div class="row">
  <?php foreach($data['pelanggar_top'] as $key => $value) : ?>
  <div class="col-md-3">
    <div class="box box-primary">
      <div class="box-body box-profile">
        <h4 class="profile-username text-center" style="font-size: 16px;"><?= $value['siswa']['nama'] ?></h4>
        <p class="text-muted text-center"><?= $value['kelas']['kelas'] ?></p>
        <ul class="list-group list-group-unbordered">
          <li class="list-group-item">
            <b>Poin Pelanggaran<a class="pull-right" style="font-size: 28px;margin-top: -10px;"><?= $value['jumlah_pelanggaran'] ?></a></b>
          </li>
        </ul>
        <a href="<?= base_url(); ?>Guru/showsiswa/<?= $value['siswa']['nisn']; ?>/pelanggaran" class="btn btn-primary btn-block"><b>Lihat Pelanggaran</b></a>
      </div>
    </div>
  </div>
  <?php endforeach; ?>
</div>
<div class="row">
  <div class="col-md-4">
    <div class="box">
      <div class="box-header">
        <p>Top 5 Pelanggaran Yang Sering Dilakukan</p>
        <div class="box-tools">
          <button type="button" class="btn btn-box-tool" data-widget="collapse"><i class="glyphicon glyphicon-minus"></i></button>
        </div>
      </div>
      <div class="box-body">
      <table class="table table-hover">
        <thead></thead>
        <tbody>
        <?php foreach($data['pelanggaran_sering_dilakukan'] as $key => $value) : ?>
          <tr>
            <td><?= $value['benpel']['benpel']; ?></td>
            <td><?= $value['jumlah']; ?></td>
          </tr>
        <?php endforeach ?>
        </tbody>
      </table>
      </div>
    </div>
  </div>
  <div class="col-xs-12 col-md-8 col-lg-8">
    <div class="box">
      <div class="box-header">
        <h5 class="text-center"></h5>
      </div>
      <div class="box-body">
      <table>
        <div id="containertm" style="width:90%;"></div>
      </table>
      </div>
    </div>
  </div>
</div>