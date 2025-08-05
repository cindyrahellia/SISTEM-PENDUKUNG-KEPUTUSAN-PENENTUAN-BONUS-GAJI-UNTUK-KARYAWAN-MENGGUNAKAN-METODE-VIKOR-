<?php
require_once 'functions.php';

if ($mod == 'login') {
    $user = esc_field($_POST['user']);
    $pass = esc_field($_POST['pass']);

    $row = $db->get_row("SELECT * FROM tb_admin WHERE user='$user' AND pass='$pass'");
    if ($row) {
        $_SESSION['login'] = $row->user;
        redirect_js("index.php");
    } else {
        print_msg("Salah kombinasi username dan password.");
    }
} else if ($mod == 'password') {
    $pass1 = $_POST['pass1'];
    $pass2 = $_POST['pass2'];
    $pass3 = $_POST['pass3'];

    $row = $db->get_row("SELECT * FROM tb_admin WHERE user='$_SESSION[login]' AND pass='$pass1'");

    if ($pass1 == '' || $pass2 == '' || $pass3 == '')
        print_msg('Field bertanda * harus diisi.');
    elseif (!$row)
        print_msg('Password lama salah.');
    elseif ($pass2 != $pass3)
        print_msg('Password baru dan konfirmasi password baru tidak sama.');
    else {
        $db->query("UPDATE tb_admin SET pass='$pass2' WHERE user='$_SESSION[login]'");
        print_msg('Password berhasil diubah.', 'success');
    }
} elseif ($act == 'logout') {
    unset($_SESSION['login']);
    header("location:index.php?m=login");
}


/** alternatif **/
elseif ($mod == 'alternatif_tambah') {
    $kode_alternatif = $_POST['kode_alternatif'];
    $nama_alternatif = $_POST['nama_alternatif'];
    $no_telepon = $_POST['no_telepon'];
    $alamat = $_POST['alamat'];

    if ($kode_alternatif == '' || $nama_alternatif == '')
        print_msg("Field bertanda * tidak boleh kosong!");
    elseif ($db->get_results("SELECT * FROM tb_alternatif WHERE kode_alternatif='$kode_alternatif'"))
        print_msg("Kode sudah ada!");
    else {
        $db->query("INSERT INTO tb_alternatif(kode_alternatif, nama_alternatif, no_telepon, alamat) VALUES ('$kode_alternatif', '$nama_alternatif', '$no_telepon', '$alamat')");
        $db->query("INSERT INTO tb_rel_alternatif(kode_alternatif, kode_kriteria) SELECT '$kode_alternatif', kode_kriteria FROM tb_kriteria");
        redirect_js("index.php?m=alternatif");
    }
} elseif ($mod == 'alternatif_ubah') {
    $kode_alternatif = $_POST['kode_alternatif'];
    $nama_alternatif = $_POST['nama_alternatif'];
    $no_telepon = $_POST['no_telepon'];
    $alamat = $_POST['alamat'];

    if ($kode_alternatif == '' || $nama_alternatif == '')
        print_msg("Field bertanda * tidak boleh kosong!");
    elseif ($db->get_results("SELECT * FROM tb_alternatif WHERE kode_alternatif='$kode_alternatif' AND kode_alternatif<>'$_GET[ID]'"))
        print_msg("Kode sudah ada!");
    else {
        $db->query("UPDATE tb_alternatif SET kode_alternatif='$kode_alternatif', nama_alternatif='$nama_alternatif', no_telepon='$no_telepon', alamat='$alamat' WHERE kode_alternatif='$_GET[ID]'");
        redirect_js("index.php?m=alternatif");
    }
} elseif ($act == 'alternatif_hapus') {
    $db->query("DELETE FROM tb_alternatif WHERE kode_alternatif='$_GET[ID]'");
    $db->query("DELETE FROM tb_rel_alternatif WHERE kode_alternatif='$_GET[ID]'");
    header("location:index.php?m=alternatif");
}

/** kriteria */
if ($mod == 'kriteria_tambah') {
    $kode = $_POST['kode'];
    $nama = $_POST['nama'];
    $atribut = $_POST['atribut'];
    $bobot = $_POST['bobot'];

    if ($kode == '' || $nama == '' || $atribut == '' || $bobot == '')
        print_msg("Field bertanda * tidak boleh kosong!");

    elseif ($db->get_results("SELECT * FROM tb_kriteria WHERE kode_kriteria='$kode'"))
        print_msg("Kode sudah ada!");
    else {
        $db->query("INSERT INTO tb_kriteria (kode_kriteria, nama_kriteria, atribut, bobot) VALUES ('$kode', '$nama', '$atribut', '$bobot')");
        $db->query("INSERT INTO tb_rel_alternatif(kode_alternatif, kode_kriteria) SELECT kode_alternatif, '$kode'  FROM tb_alternatif");
        redirect_js("index.php?m=kriteria");
    }
} else if ($mod == 'kriteria_ubah') {
    $nama = $_POST['nama'];
    $atribut = $_POST['atribut'];
    $bobot = $_POST['bobot'];

    if ($nama == '' || $atribut == '' || $bobot == '')
        print_msg("Field bertanda * tidak boleh kosong!");
    else {
        $db->query("UPDATE tb_kriteria SET nama_kriteria='$nama', atribut='$atribut', bobot='$bobot' WHERE kode_kriteria='$_GET[ID]'");
        redirect_js("index.php?m=kriteria");
    }
} else if ($act == 'kriteria_hapus') {
    $db->query("DELETE FROM tb_kriteria WHERE kode_kriteria='$_GET[ID]'");
    $db->query("DELETE FROM tb_rel_alternatif WHERE kode_kriteria='$_GET[ID]'");
    header("location:index.php?m=kriteria");
}


/** RELASI ALTERNATIF */
else if ($act == 'rel_alternatif_ubah') {
    foreach ($_POST['id_subkriteria'] as $key => $val) {
        $db->query("UPDATE tb_rel_alternatif SET id_subkriteria='$val' WHERE ID='$key'");
    }
    header("location:index.php?m=rel_alternatif");
} else if ($mod == 'kriteria_subkriteria') {
    if (_post('tambah_subkriteria')) {
        $id_subkriteria = $_POST['id_subkriteria'];
        $nama_subkriteria = $_POST['nama_subkriteria'];
        $n1 = $_POST['n1'];
        $n2 = $_POST['n2'];
        $n3 = $_POST['n3'];
        $n4 = $_POST['n4'];

        if ($id_subkriteria == '' || $nama_subkriteria == '' || $n1 == '' || $n2 == '' || $n3 == '' || $n4 == '') {
            print_msg("Semua Field harus diisi!");
        } else {
            $db->query("INSERT INTO tb_subkriteria (id_subkriteria, kode_kriteria, nama_subkriteria, n1, n2, n3, n4)
                VALUES ('$id_subkriteria', '$_GET[ID]', '$nama_subkriteria', '$n1', '$n2', '$n3', '$n4' )");
            print_msg('Himpunan berhasil ditambah!', 'success');
        }
    } else if (_post('simpan_subkriteria')) {
        $data = $_POST['data'];
        foreach ($data as $key => $val) {
            $db->query("UPDATE tb_subkriteria SET nama_subkriteria='$val[nama_subkriteria]', n1='$val[n1]', n2='$val[n2]', n3='$val[n3]', n4='$val[n4]' WHERE id_subkriteria='$key'");
        }
        print_msg('Himpunan berhasil disimpan!', 'success');
    }
} else if ($mod == 'subkriteria_hapus') {
    $db->query("DELETE FROM tb_subkriteria WHERE id_subkriteria='$_GET[ID]'");
    header("location:index.php?m=kriteria_subkriteria&ID=$_GET[kode_kriteria]");
}
/** subkriteria */
elseif ($mod == 'subkriteria_tambah') {
    $kode_kriteria = $_POST['kode_kriteria'];
    $nama_subkriteria = $_POST['nama_subkriteria'];
    $nilai = $_POST['nilai'];

    if ($kode_kriteria == '' || $nama_subkriteria == '' || $nilai == '')
        print_msg("Field bertanda * tidak boleh kosong!");
    elseif ($db->get_row("SELECT * FROM tb_subkriteria WHERE nama_subkriteria='$nama_subkriteria' AND kode_kriteria='$kode_kriteria'"))
        print_msg("Subkriteria sudah ada untuk kriteria ini!");
    else {
        $db->query("INSERT INTO tb_subkriteria (kode_kriteria, nama_subkriteria, nilai) VALUES ('$kode_kriteria', '$nama_subkriteria', '$nilai')");
        redirect_js("index.php?m=subkriteria");
    }
} else if ($mod == 'subkriteria_ubah') {
    $kode_kriteria = $_POST['kode_kriteria'];
    $nama_subkriteria = $_POST['nama_subkriteria'];
    $nilai = $_POST['nilai'];

    if ($kode_kriteria == '' || $nama_subkriteria == '' || $nilai == '')
        print_msg("Field bertanda * tidak boleh kosong!");
    elseif ($db->get_row("SELECT * FROM tb_subkriteria WHERE nama_subkriteria='$nama_subkriteria' AND kode_kriteria='$kode_kriteria' AND id_subkriteria<>'$_GET[ID]'"))
        print_msg("Subkriteria sudah ada untuk kriteria ini!");
    else {
        $db->query("UPDATE tb_subkriteria SET kode_kriteria='$kode_kriteria', nama_subkriteria='$nama_subkriteria', nilai='$nilai' WHERE id_subkriteria='$_GET[ID]'");
        redirect_js("index.php?m=subkriteria");
    }
} else if ($act == 'subkriteria_hapus') {
    $db->query("DELETE FROM tb_subkriteria WHERE id_subkriteria='$_GET[ID]'");
    header("location:index.php?m=subkriteria");
}

/** hitung simpan */
elseif ($mod == 'hitung_simpan') {
    $periode = $_POST['periode'];
    $jumlah = $_POST['jumlah'] * 1;

    if ($periode == '' || $jumlah == '')
        print_msg("Field bertanda * tidak boleh kosong!");
    elseif ($db->get_row("SELECT * FROM tb_hasil WHERE periode='$periode'"))
        print_msg("Periode sudah ada, silakan gunakan nama lain!");
    else {
        $db->query("INSERT INTO tb_hasil (periode, kode_alternatif, nama_alternatif, total, rank) SELECT '$periode', kode_alternatif, nama_alternatif, total, rank FROM tb_alternatif ORDER BY rank LIMIT $jumlah");
        redirect_js("index.php?m=hasil&periode=$periode");
    }
}
?>
