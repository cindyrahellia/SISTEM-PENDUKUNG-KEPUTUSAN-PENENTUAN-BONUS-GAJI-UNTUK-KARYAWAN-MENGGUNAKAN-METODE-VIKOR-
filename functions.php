<?php
session_start();

include 'config.php';
include 'includes/db.php';
$db = new DB($config['server'], $config['username'], $config['password'], $config['database_name']);

function _post($key, $val = null)
{
    global $_POST;
    if (isset($_POST[$key]))
        return $_POST[$key];
    else
        return $val;
}

function _get($key, $val = null)
{
    global $_GET;
    if (isset($_GET[$key]))
        return $_GET[$key];
    else
        return $val;
}

function _session($key, $val = null)
{
    global $_SESSION;
    if (isset($_SESSION[$key]))
        return $_SESSION[$key];
    else
        return $val;
}

$mod = _get('m');
$act = _get('act');

$db->query("DELETE FROM tb_subkriteria WHERE kode_kriteria NOT IN (SELECT kode_kriteria FROM tb_kriteria)");

$rows = $db->get_results("SELECT kode_alternatif, nama_alternatif FROM tb_alternatif ORDER BY kode_alternatif");
foreach ($rows as $row) {
    $ALTERNATIF[$row->kode_alternatif] = $row->nama_alternatif;
}

$rows = $db->get_results("SELECT * FROM tb_subkriteria ORDER BY id_subkriteria");
$SUBKRITERIA = array();
foreach ($rows as $row) {
    $SUBKRITERIA[$row->id_subkriteria] = $row;
}

$rows = $db->get_results("SELECT * FROM tb_kriteria ORDER BY kode_kriteria");
foreach ($rows as $row) {
    $KRITERIA[$row->kode_kriteria] = $row;
    $target = $row->kode_kriteria;
}

/** ============================== */
DEFINE('ABSPATH', dirname(__FILE__) . '/');

function is_hidden()
{
    return _session('login') ? '' : 'hidden';
}

function get_phone_number($kode_alternatif)
{
    global $db;
    return $db->get_var("SELECT phone_number FROM tb_alternatif WHERE kode_alternatif='$kode_alternatif'");
}

function get_relasi()
{
    global $db;
    $data = array();
    $rows = $db->get_results("SELECT * 
        FROM tb_rel_alternatif r INNER JOIN tb_kriteria k ON k.kode_kriteria=r.kode_kriteria
        WHERE k.dicari=0
        ORDER BY kode_alternatif, r.kode_kriteria");
    foreach ($rows as $row) {
        $data[$row->kode_alternatif][$row->kode_kriteria] = $row->nilai;
    }
    return $data;
}

function get_hasil_option($selected)
{
    global $ATRIBUT, $KRITERIA_HIMPUNAN;
    reset($ATRIBUT);
    $dicari = current($ATRIBUT[1]);

    $a = '';
    foreach ($KRITERIA_HIMPUNAN[$dicari->kode_kriteria] as $key => $val) {
        if ($key == $selected)
            $a .= "<option value='$key' selected>$val->nama_subkriteria</option>";
        else
            $a .= "<option value='$key'>$val->nama_subkriteria</option>";
    }
    return $a;
}

function get_kriteria_option($selected)
{
    global $KRITERIA;
    $a = '';
    foreach ($KRITERIA as $key => $val) {
        if ($key == $selected)
            $a .= "<option value='$key' selected>$val->nama_kriteria</option>";
        else
            $a .= "<option value='$key'>$val->nama_kriteria</option>";
    }
    return $a;
}

function get_periode_option($selected)
{
    global $db;
    $a = '';
    foreach ($db->get_results("SELECT periode FROM tb_hasil GROUP BY periode") as $row) {
        if ($row->periode == $selected)
            $a .= "<option value='$row->periode' selected>$row->periode</option>";
        else
            $a .= "<option value='$row->periode'>$row->periode</option>";
    }
    return $a;
}

function get_subkriteria_option($kode_kriteria, $selected = 0)
{
    global $SUBKRITERIA;
    $a = '';
    foreach ($SUBKRITERIA as $key => $val) {
        if ($val->kode_kriteria == $kode_kriteria) {
            if ($val->id_subkriteria == $selected)
                $a .= "<option value='$val->id_subkriteria' selected>$val->nama_subkriteria</option>";
            else
                $a .= "<option value='$val->id_subkriteria'>$val->nama_subkriteria</option>";
        }
    }
    return $a;
}

function get_operator_option($selected)
{
    $arr = array('AND' => 'AND', 'OR' => 'OR');
    $a = '';
    foreach ($arr as $key => $val) {
        if ($key == $selected)
            $a .= "<option value='$key' selected>$val</option>";
        else
            $a .= "<option value='$key'>$val</option>";
    }
    return $a;
}

function get_dicari()
{
    global $KRITERIA;
    end($KRITERIA);
    $dicari = key($KRITERIA);
    reset($KRITERIA);
    return $dicari;
}

function set_value($key = null, $default = null)
{
    global $_POST;
    if (isset($_POST[$key]))
        return $_POST[$key];

    if (isset($_GET[$key]))
        return $_GET[$key];

    return $default;
}

function kode_oto($field, $table, $prefix, $length)
{
    global $db;
    $var = (string)$db->get_var("SELECT $field FROM $table WHERE $field REGEXP '{$prefix}[0-9]{{$length}}' ORDER BY $field DESC");
    if ($var) {
        return $prefix . substr(str_repeat('0', $length) . (substr($var, -$length) + 1), -$length);
    } else {
        return $prefix . str_repeat('0', $length - 1) . 1;
    }
}

function esc_field($str)
{
    return addslashes($str);
}

function redirect_js($url)
{
    echo '<script type="text/javascript">window.location.replace("' . $url . '");</script>';
}

function alert($url)
{
    echo '<script type="text/javascript">alert("' . $url . '");</script>';
}

function set_msg($msg, $type = 'success')
{
    $_SESSION['message'] = ['msg' => $msg, 'type' => $type];
}

function show_msg()
{
    if ($_SESSION['message'])
        print_msg($_SESSION['message']['msg'], $_SESSION['message']['type']);
    unset($_SESSION['message']);
}

function print_msg($msg, $type = 'danger')
{
    echo ('<div class="alert alert-' . $type . ' alert-dismissible" role="alert">
    <button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>' . $msg . '</div>');
}

function delete_phone_number($ID)
{
    global $db;
    $db->query("UPDATE tb_alternatif SET phone_number = NULL WHERE kode_alternatif='$ID'");
}

function get_atribut_option($selected = '')
{
    $atribut = array('benefit' => 'Benefit', 'cost' => 'Cost');
    $a = '';
    foreach ($atribut as $key => $value) {
        if ($selected == $key)
            $a .= "<option value='$key' selected>$value</option>";
        else
            $a .= "<option value='$key'>$value</option>";
    }
    return $a;
}

function get_rel_alternatif()
{
    global $db;
    $rows = $db->get_results("SELECT * FROM tb_rel_alternatif ORDER BY kode_alternatif, kode_kriteria");
    $data = array();
    foreach ($rows as $row) {
        $data[$row->kode_alternatif][$row->kode_kriteria] = $row->id_subkriteria;
    }
    return $data;
}

function dd($arr)
{
    echo '<pre>' . print_r($arr, 1) . '</pre>';
}


function get_data_cb($data)
{
    global $KRITERIA;
    $arr = array();
    foreach ($data as $key => $val) {
        foreach ($val as $k => $v) {
            $arr[$key][$k] = $KRITERIA[$k]->atribut == 'benefit' ? $v : $v * -1;
        }
    }
    return $arr;
}

function get_minmax($data_cb)
{
    $arr = array();
    $arr2 = array();
    foreach ($data_cb as $key => $val) {
        foreach ($val as $k => $v) {
            $arr[$k][$key] = $v;
        }
    }
    foreach ($arr as $key => $val) {
        $arr2['max'][$key] = max($val);
        $arr2['min'][$key] = min($val);
    }
    return $arr2;
}

function get_nij($data, $minmax)
{
    $arr = array();
    foreach ($data as $key => $val) {
        foreach ($val as $k => $v) {
            $arr[$key][$k] = ($minmax['max'][$k] - $v) / ($minmax['max'][$k] - $minmax['min'][$k]);
        }
    }
    return $arr;
}

function get_terbobot($data)
{
    global $KRITERIA;
    $arr = array();
    foreach ($data as $key => $val) {
        foreach ($val as $k => $v) {
            $arr[$key][$k] = $v * $KRITERIA[$k]->bobot;
        }
    }
    return $arr;
}

function get_utilitas_regret($terbobot)
{
    $arr = array();
    foreach ($terbobot as $key => $val) {
        $arr['s'][$key] = array_sum($val);
        $arr['r'][$key] = max($val);
    }
    return $arr;
}

function get_q($sr, $indeks_vikor)
{

    $arr = array();

    $s_plus = max($sr['s']);
    $s_min = min($sr['s']);

    $r_plus = max($sr['r']);
    $r_min = min($sr['r']);


    foreach ($sr['s'] as $key => $val) {
        $si = $sr['s'][$key];
        $ri = $sr['r'][$key];

        $xs = $s_plus == $s_min ? 0 : ($si - $s_min) / ($s_plus - $s_min);
        $xr = $r_plus == $r_min ? 0 : ($ri - $r_min) / ($r_plus - $r_min);
        $arr[$key] = $indeks_vikor * $xs + (1 - $indeks_vikor) * $xr;
    }

    return $arr;
}

function get_rank($array, $type = 'ASC')
{
    $data = $array;
    if ($type == 'ASC')
        asort($data);
    else
        arsort($data);
    $no = 1;
    $new = array();
    foreach ($data as $key => $value) {
        $new[$key] = $no++;
    }
    return $new;
}

function get_rata($rank_q)
{
    $arr = array();
    foreach ($rank_q as $key => $val) {
        $arr[$key] = array_sum($val) / count($val);
    }
    return $arr;
    //echo '<pre>' . print_r($rank_q, 1) .'</pre>';
}
