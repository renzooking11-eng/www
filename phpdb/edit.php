<?php
include_once("config.php");

$no = $_GET['no'];
$no = $_GET['no'];
$result = mysqli_query($mysqli, "SELECT * FROM mahasiswa_ti WHERE no='$no'");
$data = mysqli_fetch_assoc($result);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Edit Data</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        body.dark { background:#1e1e1e; color:white; }
        .card.dark { background:#2a2a2a; color:white; }
        .toggle-btn { position: fixed; right: 20px; top: 20px; }
    </style>
</head>

<body>

<button class="btn btn-dark toggle-btn" onclick="toggleDarkMode()">
    <i class="fa-solid fa-moon"></i>
</button>

<div class="container mt-5">
    <div class="card shadow p-4" id="card">

        <h3 class="text-center">
            <i class="fa fa-pen"></i> Edit Mahasiswa
        </h3>

        <form method="POST">

            <label>NIM</label>
            <input type="text" name="nim" class="form-control mb-3" value="<?= $data['nim'] ?>">

            <label>nama</label>
            <input type="text" name="nama" class="form-control mb-3" value="<?= $data['nama'] ?>">

            <label>Umur</label>
            <input type="number" name="umur" class="form-control mb-3" value="<?= $data['umur'] ?>">

            <label>Jenis Kelamin</label>
            <select name="jeniskelamin" class="form-select mb-3">
                <option value="laki-laki" <?= $data['jeniskelamin']=="laki-laki"?"selected":"" ?>>Laki-laki</option>
                <option value="perempuan" <?= $data['jeniskelamin']=="perempuan"?"selected":"" ?>>Perempuan</option>
            </select>

            <label>Sekolah Asal</label>
            <input type="text" name="asalsekolah" class="form-control mb-3" value="<?= $data['asalsekolah'] ?>">

            <button name="update" class="btn btn-primary w-100">
                <i class="fa fa-check"></i> Simpan
            </button>

        </form>

        <a href="index.php" class="btn btn-secondary mt-3">
            <i class="fa fa-arrow-left"></i> Kembali
        </a>

    </div>
</div>

<script>
function toggleDarkMode() {
    document.body.classList.toggle("dark");
    document.getElementById("card").classList.toggle("dark");
    localStorage.setItem("darkmode", document.body.classList.contains("dark"));
}

if (localStorage.getItem("darkmode") === "true") {
    document.body.classList.add("dark");
    document.getElementById("card").classList.add("dark");
}
</script>

<?php
if (isset($_POST['update'])) {
    mysqli_query($mysqli, "UPDATE mahasiswa_ti SET 
        nim='$_POST[nim]',
        nama='$_POST[nama]',
        umur='$_POST[umur]',
        jeniskelamin='$_POST[jeniskelamin]',
        asalsekolah='$_POST[asalsekolah]'
        WHERE no='$no'");
    echo "<script>alert('Data berhasil diupdate!'); window.location='index.php';</script>";
}

?>
</body>
</html>