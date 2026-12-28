<?php
session_start();
if (!isset($_SESSION['username'])) {
    http_response_code(403);
    exit;
}
include "koneksi.php";
?>
<?php
                $cari = "%" . ($_POST['keyword'] ?? '') . "%";
                $pilihan = [
                    'baru' => 'tanggal DESC',
                    'lama' => 'tanggal ASC',
                    'az'   => 'judul ASC',
                    'za'   => 'judul DESC',
                ];
                $urut = $pilihan[$_POST['urut'] ?? 'baru'] ?? $pilihan['baru'];
                $stmt = $conn->prepare("SELECT * FROM article
                    WHERE judul LIKE ? OR isi LIKE ? OR tanggal LIKE ? OR username LIKE ?
                    ORDER BY $urut");
                $stmt->bind_param("ssss", $cari, $cari, $cari, $cari);
                $stmt->execute();
                $hasil = $stmt->get_result();
                $no = 1;
                while ($row = $hasil->fetch_assoc()) {
                    $id = (int) $row['id'];
                    $judul = htmlspecialchars($row['judul'] ?? '');
                    $isi = htmlspecialchars($row['isi'] ?? '');
                    $gambar = htmlspecialchars($row['gambar'] ?? '');
                    $adaGambar = $gambar != '' && file_exists('img/' . $row['gambar']);
                ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td>
                        <strong><?= $judul ?></strong><br>
                        pada: <?= htmlspecialchars($row['tanggal'] ?? '') ?><br>
                        oleh: <?= htmlspecialchars($row['username'] ?? '') ?>
                    </td>
                    <td><?= $isi ?></td>
                    <td>
                        <?php if ($adaGambar) { ?>
                            <img src="img/<?= $gambar ?>" width="100" alt="Gambar Artikel">
                        <?php } ?>
                    </td>
                    <td>
                        <a href="#" title="edit" class="badge rounded-pill text-bg-success" data-bs-toggle="modal" data-bs-target="#modalEdit<?= $id ?>"><i class="bi bi-pencil"></i></a>
                        <a href="#" title="delete" class="badge rounded-pill text-bg-danger" data-bs-toggle="modal" data-bs-target="#modalHapus<?= $id ?>"><i class="bi bi-x-circle"></i></a>

                        <div class="modal fade" id="modalEdit<?= $id ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5">Edit Article</h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form method="post" action="" enctype="multipart/form-data">
                                        <div class="modal-body">
                                            <input type="hidden" name="id" value="<?= $id ?>">
                                            <input type="hidden" name="gambar_lama" value="<?= $gambar ?>">
                                            <div class="mb-3">
                                                <label class="form-label">Judul</label>
                                                <input type="text" class="form-control" name="judul" value="<?= $judul ?>" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Isi</label>
                                                <textarea class="form-control" name="isi" required><?= $isi ?></textarea>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Ganti Gambar</label>
                                                <input type="file" class="form-control" name="gambar">
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Gambar Lama</label>
                                                <?php if ($adaGambar) { ?>
                                                    <br><img src="img/<?= $gambar ?>" class="img-fluid" alt="Gambar Artikel">
                                                <?php } ?>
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

                        <div class="modal fade" id="modalHapus<?= $id ?>" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h1 class="modal-title fs-5">Konfirmasi Hapus Article</h1>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                                    </div>
                                    <form method="post" action="">
                                        <div class="modal-body">
                                            Yakin akan menghapus artikel "<strong><?= $judul ?></strong>"?
                                            <input type="hidden" name="id" value="<?= $id ?>">
                                            <input type="hidden" name="gambar" value="<?= $gambar ?>">
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">batal</button>
                                            <input type="submit" value="hapus" name="hapus" class="btn btn-primary">
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </td>
                </tr>
                <?php } ?>
<?php if ($hasil->num_rows == 0) { ?>
    <tr><td colspan="5" class="text-center">Data tidak ditemukan</td></tr>
<?php } ?>