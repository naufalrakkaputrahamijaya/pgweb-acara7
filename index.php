<?php
echo "<h2>Perintah dasar PHP</h2>";
echo "Hallo semuanya!";
$txt = "PHP";
echo "I love $txt!";

echo "<h2>Comment</h2>";
//Ini adalah komentar yg akan diabaikan
/*
Dan ini adalah
satu blok komentar
*/

echo "<h2>Variable</h2>";
$txt = "Ini Tes";
$angka = 88;
echo $angka;

echo "<h2>String</h2>";
$teks = "Hallo semuanya!";
echo $teks;

echo "<h2>Operator penggabungan string</h2>";
$teks = "Hallo semuanya!";
$teks2= "12345/";
echo $teks . " " .$teks2;

echo "<h2>Mengetahui panjang string</h2>";
$teks = "Hallo semuanya!";
echo strlen($teks);

echo "<h2>Mencari karakter di dalam string</h2>";
echo strpos("Hallo semuanya!","semua");

echo "<h2>Array</h2>";
$nama[0] = "Joko";
$nama[1] = "Parto";
$nama[2] = "Jono";
echo $nama[1]." dan ".$nama[2]." adalah tetangga Pak ".$nama[0];

echo "<h2>Array asosiatif</h2>";
$umur['Joko'] = "33";
$umur['Parto'] = "35";
$umur['Jono'] = "29";
echo "Umur Pak Joko adalah ".$umur['Joko']." tahun.";

echo "<h2>Array multidimensi</h2>";
$keluarga = array
(
"Joko"=>array
(
"Jojon",
"Joni",
"Joana"
),
"Parto"=>array
(
"Parmi",
"Partini"
),
"Warto"=>array
(
"Warman",
"Warno",
"Warmin"
)
);
echo "Anak dari Pak Joko yang kedua adalah ".$keluarga['Joko'][1].".";

echo "<h2>Menggunakan if..else</h2>";
$d=date("D");
if ($d=="Sat")
    echo "Selamat berakhir pekan!";
else
    echo "Semoga hari anda menyenangkan!";
$d=date("D");
if ($d=="Sat")
{
    echo "Hallo!<br />";
    echo "Selamat berakhir pekan! ";
    echo "Sampai jumpa di hari Senin!";
}

echo "<h2>Menggunakan elseif</h2>";
$d=date("D");
if ($d=="Sat")
    echo "Selamat berakhir pekan!";
elseif ($d=="Sun")
    echo "Semoga hari Minggu anda menyenangkan!";
else
    echo "Semoga hari anda menyenangkan!";
$x = 2;
switch ($x)
{
    case 1: echo "Angka 1";
        break;
    case 2: echo "Angka 2";
        break;
    case 3: echo "Angka 3";
        break;
    default:echo "Bukan angka antara 1 sampai 3";
}

echo "<h2>Menggunakan while</h2>";
$i=1;
while($i<=5)
{ 
    echo "Angka " . $i . "<br />";
    $i++;
}

echo "<h2>Menggunakan do..while</h2>";
$i=0;
do
{
    $i++;
    echo "Angka " . $i . "<br />";
}
while ($i<5);

echo "<h2>Menggunakan for</h2>";
for ($i=1; $i<=5; $i++)
{
    echo "Hello World!<br />";
}

echo "<h2>Menggunakan foreach</h2>";
$arr=array("satu", "dua", "tiga");
foreach ($arr as $nilai)
{
    echo "Nilai: " . $nilai . "<br />";
}
echo "<h2>Menggunakan built-in function</h2>";
include 'vars.php';
echo "Sebuah $buah $warna"; //Sebuah apel hijau

echo "<h2>Membuat dan menggunakan function</h2>";
function tulisNama()
{
    echo "Merapi";
}
tulisNama();

echo "<h2>Mengirim data melalui URL</h2>";
echo "<a href='vars.php?nama=Merapi&alamat=Sleman'>Gunung Merapi</a>";
echo "<h2>Form</h2>";
?>
<form action="welcome.php" method="post">
    <label for="nama">Nama:</label>
    <input type="text" id="nama" name="nama" /><br /><br />

    <label for="umur">Umur:</label>
    <input type="text" id="umur" name="umur" /><br /><br />

    <input type="submit" value="Kirim" />
</form>
<?php