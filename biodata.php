<?php
// ====== VARIABEL PHP ======
$nama_lengkap = "Alfarizi Dhian Khoyru";
$nama_panggilan = "Khoyru";
$agama = "Islam";
$tempat_lahir = "Teluk Betung";
$tanggal_lahir = 2;
$bulan_lahir = "Juli";
$tahun_lahir = 2009;
$alamat = "Jl. Satria Selatan IV no. H 247 A, RT 003/RW 005, Kel. Plombokan, Kec. Semarang Utara, Kota Semarang, Jawa Tengah";
$gender = "Laki-laki";
$kewarganegaraan = "Indonesia";
$no_wa = "0882006627788";
$email = "irushogeming@gmail.com";
$motto = "Gatau mau nulis apa, pokoknya jalani hidup dengan bahagia dan bermanfaat untuk orang lain.";

$hobi = ["Main Mobile Legends", "Basketan", "Ngoding"];
$makanan_favorit = ["Nasi Goreng", "Masakan Ibu", "Mie Ayam"];
$minuman_favorit = ["Air Putih", "Teh", "Jus Alpukat"];

$skills = [
    "HTML" => 80,
    "CSS" => 70,
    "PHP" => 65
];

$pendidikan = [
    ["tingkat" => "SD", "sekolah" => "SD Negeri Pendrikan Lor 03", "mulai" => 2016, "lulus" => 2021],
    ["tingkat" => "SMP", "sekolah" => "SMP Negeri 7 Semarang", "mulai" => 2022, "lulus" => 2025],
    ["tingkat" => "SMA", "sekolah" => "SMK Negeri 8 Semarang", "mulai" => 2025, "lulus" => 2028]
];

// ====== PERHITUNGAN ======
$tahun_sekarang = date("2025");
$umur = $tahun_sekarang - $tahun_lahir;
$tahun_10_lagi = $tahun_sekarang + 10;
$umur_10_lagi = $umur + 10;

$keinginan_10_tahun = "Hai namaku Khoyru, saat ini tahun $tahun_sekarang, aku adalah seorang pelajar yang berumur $umur tahun.
10 tahun lagi di tahun $tahun_10_lagi, di umur $umur_10_lagi aku adalah seorang profesional aku ingin menjadi seorang yang kuimpikan saat diriku masih berumur $umur tahun.
Rencana yang akan aku tempuh untuk menggapai mimpiku adalah dengan belajar dan berusaha sungguh-sungguh yang sudah kumulai saat diriku masih berumur $umur tahun.";
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <meta charset="UTF-8">
    <title>Biodata <?php echo $nama_panggilan; ?></title>
    <link rel="stylesheet" href="assets/css/style.css">
    <style>
        body { font-family: serif; background:#f4f4f4; padding:20px; }
        .card { background:#fff; padding:20px; border-radius:10px; max-width: 900px; margin: 40px auto; }
        .skill { background:#ddd; border-radius:10px; overflow:hidden; }
        .skill span { display:block; background:#4CAF50; color:#fff; text-align:center; }
        marquee { font-weight:bold; color:#e91e63; }
    </style>
</head>
<body>

    <h1><i class="fa-solid fa-id-card"></i> Biodata Diri</h1>

<div class="card">
    <h1><?php echo $nama_lengkap; ?></h1>
    <img src="assets/img/foto.jpeg" width="150">

    <p><i class="fa-solid fa-user"></i><b> Nama Panggilan:</b> <?= $nama_panggilan ?></p>
    <p><i class="fa-solid fa-birthday-cake"></i><b> Tempat, Tanggal Lahir:</b> <?= "$tempat_lahir, $tanggal_lahir $bulan_lahir $tahun_lahir" ?></p>
    <p><i class="fa-solid fa-calendar-days"></i><b> Umur:</b> <?= $umur ?> tahun</p>
    <p><i class="fa-solid fa-home"></i><b> Alamat:</b> <?= $alamat ?></p>
    <p><i class="fa-solid fa-envelope"></i><b> Email:</b> <?= $email ?></p>
    <p><i class="fa-solid fa-phone"></i><b> No. WhatsApp:</b> <?= $no_wa ?></p>
    <p><i class="fa-solid fa-flag"></i><b> Kewarganegaraan:</b> <?= $kewarganegaraan ?></p>

    <h3><i class="fa-solid fa-gamepad"></i> Hobi</h3>
    <ol>
        <?php foreach ($hobi as $h): ?>
            <li><?= $h ?></li>
        <?php endforeach; ?>
    </ol>

    <h3><i class="fa-solid fa-utensils"></i> Makanan Favorit</h3>
    <ul style="list-style-type:square;">
        <?php foreach ($makanan_favorit as $m): ?>
            <li><?= $m ?></li>
        <?php endforeach; ?>
    </ul>

    <h3><i class="fa-solid fa-glass-water"></i> Minuman Favorit</h3>
    <ol type="A">
        <?php foreach ($minuman_favorit as $d): ?>
            <li><?= $d ?></li>
        <?php endforeach; ?>
    </ol>

    <h3><i class="fa-solid fa-laptop-code"></i>Skills</h3>
    <?php foreach ($skills as $skill => $nilai): ?>
        <p><?= $skill ?></p>
        <div class="skill">
    <p><i class="fa-solid fa-code"></i> <?= $nilai ?>%</p>
    <div class="skill-bar">
        <div class="skill-fill" data-skill="<?= $nilai ?>"></div>
    </div>
</div>
    <?php endforeach; ?>

    <h3><i class="fa-solid fa-graduation-cap"></i> Riwayat Pendidikan</h3>
    <table border="1" cellpadding="5">
        <tr>
            <th>Tingkat</th>
            <th>Nama Sekolah</th>
            <th>Tahun Mulai</th>
            <th>Tahun Lulus</th>
        </tr>
        <?php foreach ($pendidikan as $p): ?>
        <tr>
            <td><?= $p["tingkat"] ?></td>
            <td><?= $p["sekolah"] ?></td>
            <td><?= $p["mulai"] ?></td>
            <td><?= $p["lulus"] ?></td>
        </tr>
        <?php endforeach; ?>
    </table>

    <h3><i class="fa-solid fa-lightbulb"></i> Keinginan 10 Tahun Lagi</h3>
    <p><?= $keinginan_10_tahun ?></p>

    <div class="motto">
        <span><?= $motto ?></span>
    </div>

    <br><br>
    <a href="jadwal.php">➡️ Lihat Jadwal</a>
</div>

<script src="assets/js/script.js"></script>

<script>
document.addEventListener("DOMContentLoaded", () => {
    document.querySelector(".container").style.opacity = 1;
    document.querySelector(".container").style.transform = "translateY(0)";
});
</script>

<script>
document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll(".skill-fill").forEach(bar => {
        const value = bar.getAttribute("data-skill");
        bar.style.width = value + "%";
    });
});
</script>

</body>
</html>