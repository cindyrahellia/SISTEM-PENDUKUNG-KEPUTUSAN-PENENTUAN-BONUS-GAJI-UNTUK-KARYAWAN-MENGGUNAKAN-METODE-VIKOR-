<div class="page-header">
    <h1>Periode</h1>
</div>
<div class="card mb-3">
    <div class="card-header">
        <form class="form-inline">
            <input type="hidden" name="m" value="hasil" />
            <div class="mr-1">
                <select class="form-control" name="periode" onchange="this.form.submit()">
                    <option value="">Pilih Periode</option>
                    <?= get_periode_option(set_value('periode')) ?>
                </select>
            </div>
            <div class="mr-1">
                <input class="form-control" type="text" placeholder="Pencarian. . ." name="q" value="<?= _get('q') ?>" />
            </div>
            <div class="mr-1">
                <button class="btn btn-success"><span class="fa fa-sync"></span> Refresh</button>
            </div>
            <div class="mr-1" <?= is_hidden() ?>>
                <a class="btn btn-secondary" href="cetak.php?m=hasil&periode=<?= _get('periode') ?>" target="_blank"><span class="fa fa-print"></span> Cetak</a>
            </div>
        </form>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-hover table-striped m-0">
            <thead>
                <tr>
                    <th>Rank</th>
                    <th>Kode</th>
                    <th>Nama</th>
                    <th>Total</th>
                </tr>
            </thead>
            <?php
            $q = esc_field(_get('q'));
            $rows = $db->get_results("SELECT * FROM tb_hasil WHERE (kode_alternatif LIKE '%$q%' OR nama_alternatif LIKE '%$q%') AND periode='" . _get('periode') . "' ORDER BY rank");
            $no = 0;
            foreach ($rows as $row) : ?>
                <tr>
                    <td><?= $row->rank ?></td>
                    <td><?= $row->kode_alternatif ?></td>
                    <td><?= $row->nama_alternatif ?></td>
                    <td><?= round($row->total, 4) ?></td>
                </tr>
            <?php endforeach ?>
        </table>
    </div>
</div>