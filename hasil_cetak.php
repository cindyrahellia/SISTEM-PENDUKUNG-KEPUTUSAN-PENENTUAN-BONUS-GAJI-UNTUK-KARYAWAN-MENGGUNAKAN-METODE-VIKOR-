<h1>Hasil Perhitungan Periode <?= _get('periode') ?></h1>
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