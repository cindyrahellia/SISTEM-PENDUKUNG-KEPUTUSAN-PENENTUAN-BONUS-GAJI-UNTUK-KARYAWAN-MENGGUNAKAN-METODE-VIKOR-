<?php
$row = $db->get_row("SELECT * FROM tb_kriteria WHERE kode_kriteria='$_GET[ID]'");
?>
<div class="page-header">
    <h1>Himpunan kriteria</h1>
</div>
<div class="row">
    <div class="col-sm-12">
        <table class="table w-auto">
            <tr>
                <td>Kode</td>
                <td>: <?= $row->kode_kriteria ?></td>
            </tr>
            <tr>
                <td>Nama</td>
                <td>: <?= $row->nama_kriteria ?></td>
            </tr>
            <tr>
                <td>Batas</td>
                <td>: <?= $row->batas_bawah ?>-<?= $row->batas_atas ?></td>
            </tr>
        </table>
        <?php if ($_POST) include 'aksi.php' ?>
        <div class="card mb-3">
            <div class="card-header">
                <form method="post" class="form-inline">
                    <div class="mr-1">
                        <input class="form-control input-sm aw" type="text" name="id_subkriteria" value="<?= kode_oto('id_subkriteria', 'tb_subkriteria', $_GET['ID'] . '-', 2) ?>" placeholder="Kode" size="5" />
                    </div>
                    <div class="mr-1">
                        <input class="form-control input-sm aw" type="text" name="nama_subkriteria" value="<?= set_value('nama_subkriteria') ?>" placeholder="Nama subkriteria" />
                    </div>
                    <div class="mr-1">
                        <input class="form-control input-sm aw" type="text" name="n1" value="<?= set_value('n1') ?>" placeholder="Batas 1" size="6" />
                    </div>
                    <div class="mr-1">
                        <input class="form-control input-sm aw" type="text" name="n2" value="<?= set_value('n2') ?>" placeholder="Batas 2" size="6" />
                    </div>
                    <div class="mr-1">
                        <input class="form-control input-sm aw" type="text" name="n3" value="<?= set_value('n3') ?>" placeholder="Batas 3" size="6" />
                    </div>
                    <div class="mr-1">
                        <input class="form-control input-sm aw" type="text" name="n4" value="<?= set_value('n4') ?>" placeholder="Batas 4" size="6" />
                    </div>
                    <div class="mr-1">
                        <button class="btn btn-sm btn-primary" name="tambah_subkriteria" value="1"><span class="fa fa-plus"></span> Tambah</button>
                    </div>
                </form>
            </div>
            <form class="table-responsive" method="post">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama</th>
                            <th>Batas1</th>
                            <th>Batas2</th>
                            <th>Batas3</th>
                            <th>Batas4</th>
                            <th>Batas5</th>
                            <th>#</th>
                        </tr>
                    </thead>
                    <?php
                    $rows = $db->get_results("SELECT * FROM tb_subkriteria WHERE kode_kriteria='$_GET[ID]' ORDER BY n1, n2, n3, n4");
                    foreach ($rows as $row) : ?>
                        <tr>
                            <td><?= $row->id_subkriteria ?></td>
                            <td><input class="form-control input-sm aw" name="data[<?= $row->id_subkriteria ?>][nama_subkriteria]" value="<?= $row->nama_subkriteria ?>" /></td>
                            <td><input class="form-control input-sm aw" name="data[<?= $row->id_subkriteria ?>][n1]" value="<?= $row->n1 ?>" size="4" /></td>
                            <td><input class="form-control input-sm aw" name="data[<?= $row->id_subkriteria ?>][n2]" value="<?= $row->n2 ?>" size="4" /></td>
                            <td><input class="form-control input-sm aw" name="data[<?= $row->id_subkriteria ?>][n3]" value="<?= $row->n3 ?>" size="4" /></td>
                            <td><input class="form-control input-sm aw" name="data[<?= $row->id_subkriteria ?>][n4]" value="<?= $row->n4 ?>" size="4" /></td>
                            <td>
                                <a class="btn btn-sm btn-danger" href="aksi.php?m=subkriteria_hapus&ID=<?= $row->id_subkriteria ?>&kode_kriteria=<?= $row->kode_kriteria ?>" onclick="return confirm('Hapus data?')"><span class="fa fa-trash"></span></a>
                            </td>
                        </tr>
                    <?php endforeach ?>
                    <tfoot>
                        <tr>
                            <td colspan="7">
                                <button class="btn btn-sm btn-primary pull-right" name="simpan_subkriteria" value="1"><span class="fa fa-save"></span> Simpan Nilai</button>
                            </td>
                        </tr>
                    </tfoot>
                </table>
            </form>
            <div class="card-body">
                <img src="image.php?kode_kriteria=<?= $_GET['ID'] ?>" class="img-responsive" />
            </div>
        </div>
        <div class="mr-1">
            <a class="btn btn-danger" href="?m=kriteria"><span class="fa fa-arrow-left"></span> Kembali</a>
        </div>
    </div>
</div>