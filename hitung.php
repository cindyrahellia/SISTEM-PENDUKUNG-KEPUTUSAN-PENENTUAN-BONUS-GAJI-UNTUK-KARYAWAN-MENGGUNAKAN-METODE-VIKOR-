<div class="page-header">
    <h1>Perhitungan</h1>
</div>
<div class="card mb-3">
    <div class="card-header">
        <strong>Hasil Analisa</strong>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover m-0">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama</th>
                    <?php
                    $rel_alternatif = get_rel_alternatif();
                    $data = array();
                    foreach ($rel_alternatif as $key => $val) {
                        foreach ($val as $k => $v) {
                            $data[$key][$k] = isset($SUBKRITERIA[$v]) ? $SUBKRITERIA[$v]->nilai : 0;
                        }
                    }
                    foreach ($KRITERIA as $key => $val) : ?>
                        <th><?= $val->nama_kriteria ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <?php foreach ($data as $key => $val) : ?>
                <tr>
                    <td><?= $key ?></td>
                    <td><?= $ALTERNATIF[$key] ?></td>
                    <?php foreach ($val as $k => $v) : ?>
                        <td><?= round($v, 3) ?></td>
                    <?php endforeach; ?>
                </tr>
            <?php endforeach ?>
            <tfoot>
                <tr>
                    <td colspan="2">Cost/Benefit</td>
                    <?php foreach ($KRITERIA as $key => $val) : ?>
                        <td><?= $val->atribut == 'benefit' ? 1 : -1 ?></td>
                    <?php endforeach ?>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
<div class="card mb-3">
    <div class="card-header">
        <strong>Konversi Cost Benefit</strong>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover m-0">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama</th>
                    <?php
                    $data_cb = get_data_cb($data);
                    $minmax = get_minmax($data_cb);
                    foreach ($KRITERIA as $key => $val) : ?>
                        <th><?= $val->nama_kriteria ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <?php foreach ($data_cb as $key => $val) : ?>
                <tr>
                    <td><?= $key ?></td>
                    <td><?= $ALTERNATIF[$key] ?></td>
                    <?php foreach ($val as $k => $v) : ?>
                        <td><?= round($v, 3) ?></td>
                    <?php endforeach ?>
                </tr>
            <?php endforeach ?>
            <tfoot>
                <tr>
                    <td colspan="2">Max</td>
                    <?php foreach ($minmax['max'] as $key => $val) : ?>
                        <td><?= $val ?></td>
                    <?php endforeach ?>
                </tr>
                <tr>
                    <td colspan="2">Min</td>
                    <?php foreach ($minmax['min'] as $key => $val) : ?>
                        <td><?= $val ?></td>
                    <?php endforeach ?>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
<div class="card mb-3">
    <div class="card-header">
        <strong>N<sub>ij</strong>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover m-0">
            <thead>
                <tr>
                    <th>Kode</th>
                    <?php
                    $nij = get_nij($data_cb, $minmax);
                    foreach ($KRITERIA as $key => $val) : ?>
                        <th><?= $key ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <?php foreach ($nij as $key => $val) : ?>
                <tr>
                    <td><?= $key ?></td>
                    <?php foreach ($val as $k => $v) : ?>
                        <td><?= round($v, 3) ?></td>
                    <?php endforeach ?>
                </tr>
            <?php endforeach ?>
        </table>
    </div>
</div>
<div class="card mb-3">
    <div class="card-header">
        <strong>Terbobot</strong>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover m-0">
            <thead>
                <tr>
                    <th>Kode</th>
                    <?php
                    $terbobot = get_terbobot($nij);
                    foreach ($KRITERIA as $key => $val) : ?>
                        <th><?= $key ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <?php foreach ($terbobot as $key => $val) : ?>
                <tr>
                    <td><?= $key ?></td>
                    <?php foreach ($val as $k => $v) : ?>
                        <td><?= round($v, 3) ?></td>
                    <?php endforeach ?>
                </tr>
            <?php endforeach ?>
        </table>
    </div>
</div>
<div class="card mb-3">
    <div class="card-header">
        <strong>Nilai Utilitas (S) dan Ukuran Regret (R)</strong>
    </div>
    <div class="table-responsive">
        <table class="table table-bordered table-striped table-hover m-0">
            <thead>
                <tr>
                    <th>Kode</th>
                    <?php
                    $sr = get_utilitas_regret($terbobot);
                    foreach ($KRITERIA as $key => $value) : ?>
                        <th><?= $key ?></th>
                    <?php endforeach; ?>
                    <th>S</th>
                    <th>R</th>
                </tr>
            </thead>
            <?php foreach ($terbobot as $key => $value) : ?>
                <tr>
                    <td><?= $key ?></td>
                    <?php foreach ($value as $k => $v) : ?>
                        <td><?= round($v, 3) ?></td>
                    <?php endforeach; ?>
                    <td><?= round($sr['s'][$key], 3) ?></td>
                    <td><?= round($sr['r'][$key], 3) ?></td>
                </tr>
            <?php endforeach; ?>
            <tr>
                <td colspan="<?= count($KRITERIA) + 1 ?>" class="text-right">S*</td>
                <td><?= round(max($sr['s']), 3) ?></td>
                <td>&nbsp;</td>
            </tr>
            <tr>
                <td colspan="<?= count($KRITERIA) + 1 ?>" class="text-right">S-</td>
                <td><?= round(min($sr['s']), 3) ?></td>
                <td>&nbsp;</td>
            </tr>
            <tr>
                <td colspan="<?= count($KRITERIA) + 1 ?>" class="text-right">R*</td>
                <td>&nbsp;</td>
                <td><?= round(max($sr['r']), 3) ?></td>
            </tr>
            <tr>
                <td colspan="<?= count($KRITERIA) + 1 ?>" class="text-right">R-</td>
                <td>&nbsp;</td>
                <td><?= round(min($sr['r']), 3) ?></td>
            </tr>
        </table>
    </div>
</div>
<div class="card mb-3">
    <div class="card-header">
        <strong>Indeks Vikor</strong>
    </div>
    <div class="table-responsive">
        <?php
        $indeks = 0.5;
        $q = get_q($sr, $indeks);
        $rank = get_rank($q);
        ?>
        <table class="table table-bordered table-striped table-hover m-0">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Indeks Vikor (Q)</th>
                    <th>Rank</th>
                </tr>
            </thead>
            <?php
            foreach ($rank as $key => $val) :
                $db->query("UPDATE tb_alternatif SET rank='$rank[$key]', total='$q[$key]' WHERE kode_alternatif='$key'");
            ?>
                <tr>
                    <td><?= $key ?></td>
                    <td><?= round($q[$key], 3) ?></td>
                    <td><?= round($rank[$key], 3) ?></td>
                </tr>
            <?php endforeach; ?>
        </table>
    </div>
    <div class="card-body">
        <a class="btn btn-secondary" target="_blank" href="cetak.php?m=hitung"><span class="fa fa-print"></span> Cetak</a>
        <a class="btn btn-primary" href="?m=hitung_simpan"><span class="fa fa-save"></span> Simpan Hasil</a>
    </div>
</div>