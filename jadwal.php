<?php
$nama_saya = "Khoyru";

// ===== JADWAL PELAJARAN =====
$jadwal = [
    "Senin" => ["Bahasa Inggris", "Bahasa Inggris", "Informatika", "Informatika", "Koding & Kecerdasan Artificial", "Koding & Kecerdasan Artificial", "GIM", "GIM", "GIM", "GIM"],
    "Selasa" => ["Matematika", "Matematika", "Seni Musik", "Seni Musik", "IPAS", "IPAS", "IPAS", "IPAS", "Bahasa Indonesia", "Bahasa Indonesia"],
    "Rabu" => ["Pendidikan Agama & Budi Pekerti", "Pendidikan Agama & Budi Pekerti", "Pendidikan Agama & Budi Pekerti", "Pendidikan Olahraga", "Pendidikan Olahraga", "Pendidikan Olahraga", "Bahasa Jawa", "Bahasa Jawa", "Sejarah", "Sejarah"],
    "Kamis" => ["Bahasa Inggris", "Bahasa Inggris", "PGD", "PGD", "PGD", "PGD", "PGD", "PGD", "PGD", "PGD"],
    "Jumat" => ["IPAS", "IPAS", "Matematika", "Matematika", "Pendidikan Pancasila", "Pendidikan Pancasila", "Bahasa Indonesia", "Bahasa Indonesia", "-", "-"]
];

// ===== JADWAL PIKET =====
$piket = [
    "Senin" => ["Fanezza", "Cahaya", "Aca", "Azka", "Rama", "Nafi'u", "Ridwan"],
    "Selasa" => ["Love", "Dipa", "Angel", "Galuh", "Teo", "Syaarif", "Zidni"],
    "Rabu" => ["Ines", "Nashwa", "Oliv", "Kirey", "Marta", "$nama_saya", "Reizo"],
    "Kamis" => ["Jihan", "Valen", "Jason", "Tata", "Bunga", "Qais", "Gavian"],
    "Jumat" => ["Alin", "Ihsan", "Virda", "Windy", "Nove", "Ubay", "Kael", "Leon"]
];
?>


<!DOCTYPE html>
<html lang="id">
<head>
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <meta charset="UTF-8">
    <title>Jadwal Pelajaran</title>
    <style>
        body { font-family:'Times New Roman', Times, serif; background:#eef; padding:20px; }
        table { border-collapse: collapse; width:100%; max-width: 900px; background:#fff; margin: 20px auto; }
        th, td { border:1px solid #000; padding:8px; text-align:center; }
        th { background:#4CAF50; color:white; }
        .highlight { background:yellow; font-weight:bold; }
    </style>
</head>
<body>

<h2><center><i class="fa-solid fa-calendar-days"></i> Jadwal Pelajaran</center></h2>

<table>
    <tr>
        <th>Hari / Jam</th>
        <?php for ($i = 1; $i <= 10; $i++): ?>
            <th>Jam <?= $i ?></th>
        <?php endfor; ?>
    </tr>

    <?php foreach ($jadwal as $hari => $mapel): ?>
    <tr>
        <th><?= $hari ?></th>
        <?php foreach ($mapel as $m): ?>
            <td><?= $m ?></td>
        <?php endforeach; ?>
    </tr>
    <?php endforeach; ?>
</table>

<h2><center><i class="fa-solid fa-user-check"></i> Jadwal Piket Kelas</center></h2>

<table>
    <tr>
        <th>Hari</th>
        <th>Petugas</th>
    </tr>

    <?php foreach ($piket as $hari => $petugas): ?>
    <tr>
        <td><?= $hari ?></td>
        <td>
            <?php foreach ($petugas as $nama): ?>
                <span class="<?= $nama == $nama_saya ? 'highlight' : '' ?>">
                    <?= $nama ?>
                </span><br>
            <?php endforeach; ?>
        </td>
    </tr>
    <?php endforeach; ?>
</table>

<br>
<a href="biodata.php">⬅️ Kembali ke Biodata</a>

<script src="assets/js/script.js"></script>


</body>
</html>