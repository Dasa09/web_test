<div class="container">
    <div class="d-flex justify-content-between flex-wrap gap-2 mb-2">
        <button type="button" class="btn btn-secondary" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-lg"></i> Tambah Article
        </button>
        <div class="input-group w-auto">
            <select id="urut" class="form-select">
                <option value="baru">Terbaru</option>
                <option value="lama">Terlama</option>
                <option value="az">Judul A-Z</option>
                <option value="za">Judul Z-A</option>
            </select>
            <input type="text" id="search" class="form-control" placeholder="Cari artikel...">
            <button type="button" id="tombol-cari" class="btn btn-outline-secondary" title="Cari">
                <i class="bi bi-search"></i>
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Judul</th>
                    <th>Isi</th>
                    <th>Gambar</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="hasil"></tbody>
        </table>
    </div>

    <!-- Modal Tambah Article -->
    <div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h1 class="modal-title fs-5" id="modalTambahLabel">Tambah Article</h1>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="post" action="" enctype="multipart/form-data">
                    <div class="modal-body">
                        <div class="mb-3">
                            <label class="form-label">Judul</label>
                            <input type="text" class="form-control" name="judul" placeholder="Tuliskan Judul Artikel" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Isi</label>
                            <textarea class="form-control" name="isi" placeholder="Tuliskan Isi Artikel" required></textarea>
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Gambar</label>
                            <input type="file" class="form-control" name="gambar">
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <input type="submit" value="simpan" name="simpan" class="btn btn-primary">
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    function muatData(keyword) {
        $.ajax({
            url: "article_search.php",
            type: "POST",
            data: { keyword: keyword, urut: $("#urut").val() },
            success: function (data) {
                $("#hasil").html(data);
            },
            error: function (xhr) {
                $("#hasil").html('<tr><td colspan="5">Gagal memuat data (' + xhr.status + ')</td></tr>');
            },
        });
    }

    muatData("");

    $("#search").on("keyup", function () {
        muatData($(this).val());
    });

    $("#urut").on("change", function () {
        muatData($("#search").val());
    });

    $("#tombol-cari").on("click", function () {
        muatData($("#search").val());
    });
</script>

<?php
include "upload_foto.php";

// simpan (tambah / edit)
if (isset($_POST['simpan'])) {
    $judul = $_POST['judul'];
    $isi = $_POST['isi'];
    $tanggal = date("Y-m-d H:i:s");
    $username = $_SESSION['username'];
    $gambar = '';
    $nama_gambar = $_FILES['gambar']['name'];

    if ($nama_gambar != '') {
        $cek_upload = upload_foto($_FILES["gambar"]);

        if ($cek_upload['status']) {
            $gambar = $cek_upload['message'];
        } else {
            echo "<script>
                alert('" . $cek_upload['message'] . "');
                document.location='admin.php?page=article';
            </script>";
            die;
        }
    }

    if (isset($_POST['id'])) {
        $id = (int) $_POST['id'];
        $lama = basename($_POST['gambar_lama']);

        if ($nama_gambar == '') {
            $gambar = $lama;
        } elseif ($lama != '' && file_exists("img/" . $lama)) {
            unlink("img/" . $lama);
        }

        $stmt = $conn->prepare("UPDATE article SET judul=?, isi=?, gambar=?, tanggal=?, username=? WHERE id=?");
        $stmt->bind_param("sssssi", $judul, $isi, $gambar, $tanggal, $username, $id);
    } else {
        $stmt = $conn->prepare("INSERT INTO article (judul,isi,gambar,tanggal,username) VALUES (?,?,?,?,?)");
        $stmt->bind_param("sssss", $judul, $isi, $gambar, $tanggal, $username);
    }

    $pesan = $stmt->execute() ? 'Simpan data sukses' : 'Simpan data gagal';
    echo "<script>
        alert('$pesan');
        document.location='admin.php?page=article';
    </script>";
    $stmt->close();
}

// hapus
if (isset($_POST['hapus'])) {
    $id = (int) $_POST['id'];
    $gambar = basename($_POST['gambar']);

    if ($gambar != '' && file_exists("img/" . $gambar)) {
        unlink("img/" . $gambar);
    }

    $stmt = $conn->prepare("DELETE FROM article WHERE id=?");
    $stmt->bind_param("i", $id);

    $pesan = $stmt->execute() ? 'Hapus data sukses' : 'Hapus data gagal';
    echo "<script>
        alert('$pesan');
        document.location='admin.php?page=article';
    </script>";
    $stmt->close();
}
?>