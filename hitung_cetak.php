<h1>Alternatif</h1>
<table>
    <thead>
        <tr>
            <th>Rank</th>
            <th>Kode</th>
            <th>Nama</th>
            <th>No_Telepon</th>
            <th>Alamat</th>
        </tr>
    </thead>
    <?php
    $rows = $db->get_results("SELECT * FROM tb_alternatif  ORDER BY rank");
    foreach ($rows as $row) : ?>
        <tr>
            <td><?= $row->rank ?></td>
            <td><?= $row->kode_alternatif ?></td>
            <td><?= $row->nama_alternatif ?></td>
            <td><?= $row->no_telepon ?></td>
            <td><?= $row->alamat ?></td>
        </tr>
    <?php endforeach ?>
</table>