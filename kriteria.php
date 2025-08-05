<div class="page-header">
    <h1>Kriteria</h1>
</div>
<div class="card mb-3">
    <div class="card-header">
        <form class="form-inline">
            <input type="hidden" name="m" value="kriteria" />
            <div class="mr-1">
                <input class="form-control" type="text" placeholder="Pencarian. . ." name="q" value="<?= _get('q') ?>" />
            </div>
            <div class="mr-1">
                <button class="btn btn-success"><span class="fa fa-sync"></span> Refresh</a>
            </div>
           <div class="mr-1">
            <a class="btn btn-primary" href="?m=kriteria_tambah"><span class="fa fa-plus"></span> Tambah</a>
            </div>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-hover table-striped m-0">
            <thead>
                <tr class="nw">
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>Atribut</th>
                    <th>Bobot</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <?php
            $q = _get('q');
            $rows = $db->get_results("SELECT * FROM tb_kriteria 
        WHERE kode_kriteria LIKE '%$q%' OR nama_kriteria LIKE '%$q%' 
        ORDER BY kode_kriteria");

foreach ($rows as $row) : ?>
    <tr>

        <td><?= $row->kode_kriteria ?></td>
        <td><?= $row->nama_kriteria ?></td>
        <td><?= $row->atribut ?></td>
        <td><?= $row->bobot ?></td>
        <td class="nw">
            <a class="btn btn-sm btn-warning" href="?m=kriteria_ubah&amp;ID=<?= $row->kode_kriteria ?>"><span class="fa fa-edit"></span></a>
            <a class="btn btn-sm btn-danger" href="aksi.php?act=kriteria_hapus&amp;ID=<?= $row->kode_kriteria ?>" onclick="return confirm('Hapus data?')"><span class="fa fa-trash"></span></a>
        </td>
    </tr>
<?php endforeach;
            ?>
        </table>
    </div>
</div>