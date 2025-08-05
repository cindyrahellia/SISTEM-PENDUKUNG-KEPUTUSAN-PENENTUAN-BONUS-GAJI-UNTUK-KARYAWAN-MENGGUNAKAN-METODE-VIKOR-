<div class="page-header text-center"> <!-- Tambahkan class "text-center" untuk memposisikan judul di tengah -->
    <h2>SISTEM PENDUKUNG KEPUTUSAN PENENTUAN BONUS GAJI UNTUK KARYAWAN MENGGUNAKAN METODE VIKOR</h2>
</div>
<div class="row justify-content-center"> <!-- Tambahkan class "justify-content-center" untuk memposisikan form di tengah -->
    <div class="col-md-3">
        <form class="form-signin" method="post">
            <?php if ($_POST) include 'aksi.php' ?>
            <div class="form-group">
                <input type="text" class="form-control" placeholder="Username" name="user" autofocus />
            </div>
            <div class="form-group">
                <input type="password" class="form-control" placeholder="Password" name="pass" />
            </div>
            <div class="form-group text-center"> <!-- Tambahkan class "text-center" untuk memposisikan tombol di tengah -->
                <button class="btn btn-primary" type="submit"><span class="fa fa-sign-in-alt"></span> Masuk</button>
                <p class="help-block">User: admin, password: admin</p>
            </div>
        </form>
    </div>
</div>