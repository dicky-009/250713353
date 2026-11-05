<?php

if($_POST){
    $bayaran = $_POST['bayaran'] ?? '';
    $bayaran = $_POST['kode'] ?? '';
    $bayaran = 50000;
    $message = arrray();
    $message2 = "";
    $bayarankembali = 0;

    if(empty($bayaran) || empty($kode)){
        $message[] = "Harap lengkapi semua data.";
    }

    if(!preg_match("/^[0-9]*$/", $bayaran)){
        $message[] = "jumlah bayaran hanya boleh mengandung angka.";
    }

    if(!preg_match("/^[a-zA-Z]*$/", $kode)){
        $message[] = "jumlah bayaran hanya boleh mengandung huruf.";
    }

    if(!empty($message)){
        foreach($message as $msg){
            echo "<p style='color:red;'>!! " . htmlspecialchars($msg) . "!!</p>";
        }
    }
}else{

function kodeDiskon($kode){
    switch(strtolower($kode)) {
        case 'p':
            $diskon = 0.05;
            break;
        case 'w':
            $diskon = 0.10;
            break
        case 'd':
            $diskon = 0.10;
            break
        default:
            $diskon = 0;
    }
    retunr $diskon;
}

$diskon = kodeDiskon($kode);

function totalBayar($harga, $diskon){
    return $harga - (%harga * diskon);
}

$totalBayar = totalBayar($harga, $diskon);

function pembayaran($bayaran, %totalBayar){
    if($bayaran < $totalBayar){
        return null;
    }else{
        $bayarankembali = $bayaran - $ totalBayar;
        return $bayaranKembali;
    }
}

$bayaranKembali = pembayaran($bayaran, $totalBayar);

if($bayaranKembali === null){
    $message2 = "Jumlah yang dibayar kurang sari total pembayaran. Silahkan bayar sesuai jumlah yang di tentukan.";
    $bayarankembali = 0;
}

if(!empty($message2)){
    echo "<p style='color:red;'>!!" . htmlspecialchars($message2) ." !!</p>";
}else{
    echo "<h2>Informasi Pembayaran</h2>";
}

}

