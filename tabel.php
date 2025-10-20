<?php
// Array berisi daftar kecamatan
$kecamatan_list = array(
    'Gamping',
    'Godean',
    'Moyudan',
    'Minggir',
    'Seyegan',
    'Mlati',
    'Depok',
    'Berbah',
    'Prambanan',
    'Kalasan',
    'Ngemplak',
    'Nglaglik',
    'Sleman',
    'Tempel',
    'Turi',
    'Pakem',
    'Cangkringan'
);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Daftar Kecamatan</title>
    <style>
        body {
            font-family: Arial, Helvetica, sans-serif;
            background: #f0f6f6;
            padding: 12px;
        }
        table.kec {
            border-collapse: collapse;
            border: 3px solid #333;
            width: 180px;
            background: #eaf6f6;
        }
        table.kec th, table.kec td {
            border: 1px solid #333;
            padding: 6px 8px;
        }
        table.kec th {
            background: #e0f0f0;
            font-weight: bold;
            text-align: center;
        }
        table.kec td.no {
            text-align: center;
            width: 36px;
        }
        table.kec td.name {
            text-align: left;
            padding-left: 8px;
        }
    </style>
</head>
<body>

<table class="kec">
    <tr>
        <th>Nomor</th>
        <th>Kecamatan</th>
    </tr>
    <?php
    $num = 1;
    foreach ($kecamatan_list as $name):
        $safe = htmlspecialchars($name);
    ?>
        <tr>
            <td class="no"><?= $num ?></td>
            <td class="name"><?= $safe ?></td>
        </tr>
    <?php
        $num++;
    endforeach;
    ?>
</table>

</body>
</html>
