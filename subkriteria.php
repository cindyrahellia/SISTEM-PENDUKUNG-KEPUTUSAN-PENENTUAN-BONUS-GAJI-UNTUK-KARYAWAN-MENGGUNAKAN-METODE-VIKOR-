<div class="page-header">
    <h1>Nilai Parameter</h1>
</div>
<div class="card mb-3">
    <div class="card-header">
        <form class="form-inline">
            <input type="hidden" name="m" value="subkriteria" />
            <div class="mr-1">
                <input class="form-control" type="text" name="q" value="<?= _get('q') ?>" placeholder="Pencarian...">
            </div>
            <div class="mr-1">
                <button class="btn btn-success"><span class="fa fa-sync"></span> Refresh</button>
            </div>
            <div class="mr-1" <?= is_hidden() ?>>
                <a class="btn btn-primary" href="?m=subkriteria_tambah"><span class="fa fa-plus"></span> Tambah</a>
            </div>
            <div class="mr-1" <?= is_hidden() ?>>
                <a class="btn btn-secondary" target="_blank" href="cetak.php?<?= $_SERVER['QUERY_STRING'] ?>"><span class="fa fa-print"></span> Cetak</a>
            </div>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-hover table-striped m-0">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kriteria</th>
                    <th>Nama</th>
                    <th>Nilai</th>
                    <th <?= is_hidden() ?>>Aksi</th>
                </tr>
            </thead>
            <?php
            $q = esc_field(_get('q'));
            $rows = $db->get_results("SELECT * FROM tb_subkriteria c INNER JOIN tb_kriteria k ON k.kode_kriteria=c.kode_kriteria WHERE k.nama_kriteria LIKE '%$q%' ORDER BY k.kode_kriteria, nilai");
            $no = 1;
            foreach ($rows as $row) : ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= $row->nama_kriteria ?></td>
                    <td><?= $row->nama_subkriteria ?></td>
                    <td><?= $row->nilai ?></td>
                    <td <?= is_hidden() ?>>
                        <a class="btn btn-sm btn-warning" href="?m=subkriteria_ubah&ID=<?= $row->id_subkriteria ?>&kode_kriteria=<?= $row->kode_kriteria ?>"><span class="fa fa-edit"></span></a>
                        <a class="btn btn-sm btn-danger" href="aksi.php?act=subkriteria_hapus&ID=<?= $row->id_subkriteria ?>&kode_kriteria=<?= $row->kode_kriteria ?>" onclick="return confirm('Hapus data?')"><span class="fa fa-trash"></span></a>
                    </td>
                </tr>
            <?php endforeach ?>
        </table>
    </div>
</div>