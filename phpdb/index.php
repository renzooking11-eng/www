<?php
include_once("config.php");

// SEARCH
$keyword = "";
if (isset($_GET['search'])) {
    $keyword = $_GET['search'];
}

$query = "SELECT * FROM mahasiswa_ti 
          WHERE nim LIKE '%$keyword%' 
          OR nama LIKE '%$keyword%'
          OR jeniskelamin LIKE '%$keyword%'
          OR asalsekolah LIKE '%$keyword%'
          ORDER BY no ASC";

$result = mysqli_query($mysqli, $query);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Data Mahasiswa</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        body.dark { background-color: #1e1e1e; color: white; }
        .card.dark { background-color: #2a2a2a; color: white; }
        .toggle-btn {
            position: fixed;
            right: 20px;
            top: 20px;
            z-index: 999;
        }
        .modal-content {
    background-color: white !important;
    color: black !important;
}

.icon-rotate {
    transition: transform 0.4s ease;
    transform: rotate(180deg);
}


    </style>
</head>

<body>

<!-- DARK MODE -->
<button class="btn btn-dark toggle-btn" onclick="toggleDarkMode()">
    <i id="icon-dark" class="fa-solid fa-moon"></i>
</button>

<div class="container mt-5">

    <h2 class="text-center mb-4">📘 Data Mahasigma</h2>

    <!-- SEARCH -->
    <form class="d-flex mb-3">
        <input type="text" name="search" class="form-control me-2" placeholder="Cari data mahasiswa..." value="<?= $keyword ?>">
        <button class="btn btn-primary">
            <i class="fa fa-search"></i> Cari
        </button>
    </form>

    <!-- ADD -->
    <a href="add.php" class="btn btn-success mb-3">
        <i class="fa fa-plus"></i> Tambah Mahasiswa
    </a>

    <div class="card p-3 shadow-sm" id="card">
        <table class="table table-bordered table-striped table-hover">
            <thead class="table-primary">
                <tr>
                    <th>No</th>
                    <th>NIM</th>
                    <th>Nama</th>
                    <th>Umur</th>
                    <th>Jenis Kelamin</th>
                    <th>Sekolah Asal</th>
                    <th>Manage</th>
                </tr>
            </thead>

            <tbody>
<?php 
$no = 1;
$modalList = "";

while ($data = mysqli_fetch_array($result)) { 
    $idModal = "detail_" . $data['no']; // ID modal unik berdasarkan nomor di DB
?>
<tr>
    <td><?= $no; ?></td>
    <td><?= $data['nim']; ?></td>
    <td><?= $data['nama']; ?></td>
    <td><?= $data['umur']; ?></td>
    <td><?= $data['jeniskelamin']; ?></td>
    <td><?= $data['asalsekolah']; ?></td>
    <td>
        <button class="btn btn-info btn-sm" 
                data-bs-toggle="modal" 
                data-bs-target="#<?= $idModal ?>">
            <i class="fa fa-eye"></i>
        </button>

        <a href="edit.php?no=<?= $data['no']; ?>" class="btn btn-warning btn-sm">
            <i class="fa fa-pen"></i>
        </a>

        <a href="delete.php?no=<?= $data['no']; ?>" 
           class="btn btn-danger btn-sm"
           onclick="return confirm('Hapus data?');">
            <i class="fa fa-trash"></i>
        </a>
    </td>
</tr>
<?php

// BUAT MODAL
$modalList .= '
<div class="modal fade" id="'.$idModal.'" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">Detail Mahasiswa</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <p><strong>NIM:</strong> '.$data['nim'].'</p>
                <p><strong>Nama:</strong> '.$data['nama'].'</p>
                <p><strong>Umur:</strong> '.$data['umur'].'</p>
                <p><strong>Jenis Kelamin:</strong> '.$data['jeniskelamin'].'</p>
                <p><strong>Sekolah Asal:</strong> '.$data['asalsekolah'].'</p>
            </div>

            <div class="modal-footer">
                <button class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>

        </div>
    </div>
</div>
';

$no++;
}
?>
</tbody>
</table>
<?= $modalList ?>   <!-- INI SUDAH BENAR, biarkan di sini -->

    </div>
</div>

<script>
function toggleDarkMode() {
    const body = document.body;
    const card = document.getElementById("card");
    const icon = document.getElementById("icon-dark");

    body.classList.toggle("dark");
    card.classList.toggle("dark");

    const isDark = body.classList.contains("dark");
    localStorage.setItem("darkmode", isDark);

    // Tambahkan animasi rotate
    icon.classList.add("icon-rotate");

    // Ubah ikon setelah 150ms agar sinkron dengan rotasi
    setTimeout(() => {
        icon.className = isDark ? "fa-solid fa-sun" : "fa-solid fa-moon";
        icon.classList.remove("icon-rotate");
    }, 200);
}

// LOAD MODE SAAT HALAMAN DIBUKA
window.onload = function () {
    const isDark = localStorage.getItem("darkmode") === "true";
    const icon = document.getElementById("icon-dark");

    if (isDark) {
        document.body.classList.add("dark");
        document.getElementById("card").classList.add("dark");
        icon.className = "fa-solid fa-sun";
    } else {
        icon.className = "fa-solid fa-moon";
    }
};
</script>


</body>
</html>

