<div class="page-header">
    <h1>Nilai Bobot Alternatif</h1>
</div>
<div class="card mb-3">
    <div class="card-header">
        <form class="form-inline">
            <input type="hidden" name="m" value="rel_alternatif" />
            <div class="mr-1">
                <input class="form-control" type="text" name="q" value="<?= _get('q') ?>" placeholder="Pencarian..." />
            </div>
            <div class="mr-1">
                <button class="btn btn-success"><span class="fa fa-sync"></span> Refresh</a>
            </div>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-hover table-striped m-0">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Alternatif</th>
                    <?php
                    $rows = $db->get_results("SELECT nama_kriteria FROM tb_kriteria");
                    foreach ($rows as $row) {
                        echo "<th>$row->nama_kriteria</th>";
                    }
                    ?>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php

                $q = esc_field(_get('q'));
                $rows = $db->get_results("SELECT * FROM tb_alternatif 
                WHERE 
                    kode_alternatif LIKE '%$q%'
                    OR nama_alternatif LIKE '%$q%'
                    OR alamat LIKE '%$q%'  
                ORDER BY kode_alternatif");
                $rel_alternatif = get_rel_alternatif();

                foreach ($rows as $row) : ?>
                    <tr class="nw">
                        <td><?= $row->kode_alternatif ?></td>
                        <td><?= $row->nama_alternatif; ?></td>
                        <?php foreach ($rel_alternatif[$row->kode_alternatif] as $k => $v) : ?>
                            <td><?= isset($SUBKRITERIA[$v]) ? $SUBKRITERIA[$v]->nama_subkriteria : '' ?></td>
                        <?php endforeach ?>
                        <td>
                            <a class="btn btn-sm btn-warning" href="?m=rel_alternatif_ubah&ID=<?= $row->kode_alternatif ?>"><span class="fa fa-edit"></span> Ubah</a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>