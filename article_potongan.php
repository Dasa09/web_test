<!-- Potongan untuk article.php: ganti bagian pencarian dan tabel.
     Tombol "Tambah Article" dan modal tambahnya biarkan seperti semula. -->
<div class="row justify-content-end mb-3">
    <div class="col-md-6">
        <div class="input-group">
            <input type="text" id="search" class="form-control" placeholder="Cari artikel...">
            <button type="button" id="tombol-cari" class="btn btn-outline-secondary">
                <i class="bi bi-search"></i>
            </button>
        </div>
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

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script>
    function muatData(keyword) {
        $.ajax({
            url: "article_search.php",
            type: "POST",
            data: { keyword: keyword },
            success: function (data) {
                $("#hasil").html(data);
            },
        });
    }

    muatData("");

    $("#search").on("keyup", function () {
        muatData($(this).val());
    });

    $("#tombol-cari").on("click", function () {
        muatData($("#search").val());
    });
</script>
