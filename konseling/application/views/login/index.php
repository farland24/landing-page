<form action="<?= base_url() ?>Login/cek" method="post">
    <div class="form-group has-feedback">
    <input type="text" name="username" class="form-control" placeholder="Username" required="" autocomplete="" autofocus="">
    <span class="glyphicon glyphicon-user form-control-feedback"></span>
    </div>
    <div class="form-group has-feedback">
    <input type="password" name="password" class="form-control" placeholder="Password" required="" autocomplete="off">
    <span class="glyphicon glyphicon-lock form-control-feedback"></span>
    </div>
    <div class="row">
    <div class="col-xs-12">
        <div class="form-group">
        <label>Masuk Sebagai</label>
        <select class="form-control" name="v">
            <option disabled="">Pilih Akses</option>
            <option value="admin">Admin</option>
            <option value="guru">Guru</option>
            <option value="orangtua">Wali Murid</option>
        </select>  
        </div>
    </div>
    </div>
    <button class="btn btn-primary btn-flat btn-lg" type="submit" style="width:100%;">Log In <i class="glyphicon glyphicon-log-in"></i></button>
</form>