
<!DOCTYPE html>
<html lang="en">
<head>
   <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ojek Online</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>
    <title>Ojek Online</title>
</head>
<body>


<h2 class="form-title">🛵 MAXIM</h2>
<p class="form-subtitle">Pesan perjalanan dengan mudah</p>
<form action="" method="POST">
<input type="text" name="nama" placeholder="Nama">
<input type="text" name="noHP" placeholder="No HP">
<input type="number" name="jarakTempuh" placeholder="Jarak Tempuh">
<input type="text" name="kodeVoucher" placeholder="Kode Voucher">

<select name="jenisLayanan">
<option value="GoRide">GoRide</option>
<option value="GoRide Prioritas">GoRide Prioritas</option>
<option value="GoCar">GoCar</option>
<option value="GoCar XL">GoCar XL</option>
<option value="GoFood">GoFood</option>
</select>

<button type="submit" name="cekTarif">Cek Tarif</button>

</form>


<?php

$nama = isset($_POST['nama']) ? $_POST['nama'] : '';
$noHP = isset($_POST['noHP']) ? $_POST['noHP'] : '';
$jarakTempuh = isset($_POST['jarakTempuh']) ? (int)$_POST['jarakTempuh'] : 0;
$jenisLayanan = isset($_POST['jenisLayanan']) ? $_POST['jenisLayanan'] : '';
$kodeVoucher = isset($_POST['kodeVoucher']) ? $_POST['kodeVoucher'] : '';

class User {
public $nama = "";
protected $noHP = "";

    public function __construct($nama, $noHP) {
        $this->nama = $nama;
        $this->noHP = $noHP;
    }

    public function getNama() {
        return $this->nama;
    }

    public function getNoHP() {
        return $this->noHP;
    }

}

class Pelanggan extends User {

public $point = 0;
 public $transaksi = 0;

public function tambahPoint() {

if ($this->transaksi >= 20000) {
    $this->point += 10;
}
}

public function getStatus() {

    if ($this->point >= 20) {
        return "Member Sultan";
}
    elseif ($this->point >= 7) {
        return "Member Kasep";
}
return "Member Biasa";

}
}

class Layanan {

public $jenisLayanan;
public $jarakTempuh;

public function __construct($jenisLayanan, $jarakTempuh) {
        $this->jenisLayanan = $jenisLayanan;
        $this->jarakTempuh = $jarakTempuh;
}

public function getTarif() {

switch ($this->jenisLayanan) {

    case "GoRide":
        return 2500 * $this->jarakTempuh;

    case "GoRide Prioritas":
        return 3000 * $this->jarakTempuh;

    case "GoCar":
        return 4500 * $this->jarakTempuh;

    case "GoCar XL":
        return 6000 * $this->jarakTempuh;

    case "GoFood":
        return 2000 * $this->jarakTempuh;

    default:
        return 0;

}
    }
}

class Voucher {

public $kodeVoucher;
public $diskonPersen;

public function __construct($kodeVoucher, $diskonPersen) {
        $this->kodeVoucher = $kodeVoucher;
        $this->diskonPersen = $diskonPersen;
}

public function hitungDiskon() {

switch ($this->kodeVoucher) {

case "HEMAT10":
    $this->diskonPersen = 10;
    break;

case "HEMAT20":
    $this->diskonPersen = 20;
    break;

    case "HEMAT30":
    $this->diskonPersen = 30;
    break;

default:
    $this->diskonPersen = 0;

    }
}
}

$error = "";

if (isset($_POST['cekTarif'])) {

if ($nama == "") {
    $error = "Nama tidak boleh kosong";
}

elseif (strlen($noHP) < 10) {
    $error = "Nomor HP minimal 10 digit";
}

elseif ($jarakTempuh <= 0) {
    $error = "Jarak harus lebih dari 0";
}

elseif ($kodeVoucher != "" && $kodeVoucher != "HEMAT10" && $kodeVoucher != "HEMAT20" && $kodeVoucher != "HEMAT30") {
        $error = "Voucher tidak valid";
    }

if ($error == "") {

    $pelanggan = new Pelanggan($nama, $noHP);
    $layanan = new Layanan($jenisLayanan, $jarakTempuh);

 $voucher = new Voucher($kodeVoucher, 0);
$voucher->hitungDiskon();

    $subtotal = $layanan->getTarif();

    $diskonmember = 0;

    if ($subtotal > 50000) {
        $diskonmember = 0.05 * $subtotal;
    }

    $diskonVoucher = ($voucher->diskonPersen / 100) * $subtotal;

    $metodePembayaran = "E-Wallet";
    $biayaadmin =1000;

    $totalBayar = $subtotal - $diskonmember - $diskonVoucher - $biayaadmin;

    $pelanggan->transaksi = $totalBayar;
    $pelanggan->tambahPoint();

}

}

?>











<form action="" method="POST">

<?php if ($error != "") { ?>
    <h3><?= $error; ?></h3>

<?php } ?>

<?php if (isset($totalBayar) && $error == "") { ?>

<h2>Struk Pembayaran</h2>
    <h4>Detail Perjalanan</h4>
<p>Nama : <?= $pelanggan->getNama(); ?></p>
<p>No HP : <?= $pelanggan->getNoHP(); ?></p>
<p>Status : <?= $pelanggan->getStatus(); ?></p>
<p>Metode Pembayaran : <?= $metodePembayaran; ?></p>
<p>Jenis Layanan : <?= $layanan->jenisLayanan; ?></p>
<p>Jarak Tempuh : <?= $layanan->jarakTempuh; ?> KM</p>
   
<h4>Detail Pembayaran</h4>
<p>Subtotal : Rp <?= $subtotal; ?></p>
<p>Diskon Member : Rp <?= $diskonmember; ?></p>
<p>Diskon Voucher : Rp <?= $diskonVoucher; ?></p>
<p>Biaya Admin : Rp <?= $biayaadmin; ?></p>
<p><strong>Total Bayar : Rp <?= $totalBayar; ?></strong></p>
<p>Point : <?= $pelanggan->point; ?></p>

<?php } ?>

<script src ="script.js"></script>

</body>
</html>