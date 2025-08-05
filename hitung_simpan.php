<div class="page-header">
    <h1>Simpan Hasil Perhitungan</h1>
</div>
<div class="row">
    <div class="col-sm-6">
        <?php if ($_POST) include 'aksi.php' ?>
        <form method="post" enctype="multipart/form-data">
            <div class="form-group">
                <label>Periode <span class="text-danger">*</span></label>
                <input class="form-control" type="text" name="periode" value="<?= set_value('periode', 'Periode ' . date('d M Y')) ?>" />
                <p class="text-muted form-text">Masukkan nama periode.</p>
            </div>
            <div class="form-group">
                <label>Jumlah data yang disimpan <span class="text-danger">*</span></label>
                <input class="form-control" type="number" name="jumlah" value="<?= set_value('jumlah', count($ALTERNATIF)) ?>" />
            </div>
            <div class="form-group">
                <button class="btn btn-primary"><span class="fa fa-save"></span> Simpan</button>
            </div>
        </form>
    </div>
</div>