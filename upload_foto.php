<?php
function upload_foto($File){
    $hasil = array('status' => false, 'message' => '');

    $FileName = $File['name'];
    $TmpLocation = $File['tmp_name'];
    $FileSize = $File['size'];

    $FileExt = explode('.', $FileName);
    $FileExt = strtolower(end($FileExt));

    $Allowed = array('jpg', 'png', 'gif', 'jpeg');

    // maksimal 500 KB
    if ($File['error'] !== UPLOAD_ERR_OK || $FileSize > 500000) {
        $hasil['message'] = "File gagal diupload atau terlalu besar, maksimal 500KB.";
        return $hasil;
    }

    if (!in_array($FileExt, $Allowed)) {
        $hasil['message'] = "Hanya file JPG, JPEG, PNG, dan GIF yang diizinkan.";
        return $hasil;
    }

    $NewName = date("YmdHis") . '.' . $FileExt;

    // buat folder img kalau belum ada
    if (!is_dir("img")) {
        mkdir("img");
    }

    if (move_uploaded_file($TmpLocation, "img/" . $NewName)) {
        $hasil['status'] = true;
        $hasil['message'] = $NewName;
    } else {
        $hasil['message'] = "Terjadi error saat upload file.";
    }

    return $hasil;
}