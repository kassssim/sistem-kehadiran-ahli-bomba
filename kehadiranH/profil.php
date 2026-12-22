<?php
# Memulakan fungsi session
session_start();

# Memanggil fail header.php dan fail connection.php
include('header.php');
include('connection.php');

# Menyemak kewujudan nilai pembolehubah session['nokp']
if(empty($_SESSION['nokp'])){

    # jika nilai session nokp tidak wujud/kosong. aturcara akan dihentikan
    die("<script>alert('Sila Login');
    window.location.href='logout.php';</script>");
}
?>

<table width='100%' bgcolor='#afeeee' border='1'>
    <tr>
        <td width='70%' align='center' valign='top'>
            <h3>Rekod Kehadiran</h3>
            <br>

            <!-- Header bagi jadual untuk memaparkan senarai aktiviti -->
            <table align='center' width='100%' border='1' id='saiz' bgcolor='white'>
                <caption>
                    <b><i>Pengesahan Kendiri hanya boleh dilakukan pada tarikh aktiviti dilaksana sahaja</i></b>
                    <br><br>
                </caption>
                <tr align='center' bgcolor='gray'>
                    <td>Nama Aktiviti</td>
                    <td>Tarikh | Masa</td>
                    <td>Kehadiran</td>
                </tr>
                <?php

                # arahan query untuk mencari senarai aktiviti
                $arahan_papar="select* from aktiviti";

                # laksanakan arahan mencari data aktiviti
                $laksana = mysqli_query($condb,$arahan_papar);

                # Mengambil data yang ditemui
                    while($m = mysqli_fetch_array($laksana)){
                        # memaparkan senarai nama dalam jadual
                        echo"<tr>
                        <tr align='center'>
                        <td>".$m['nama_aktiviti']."</td>
                        <td>".$m['tarikh_aktiviti']." | ".$m['masa_mula']." </td>
                        <td align='center'>";
# Arahan mendapatkan data kehadiran ahli bagi setiap aktiviti
$arahan_sql_hadir = "select * from kehadiran where
nokp ='".$_SESSION['nokp']."' and id_aktiviti ='".$m['id_aktiviti']."' ";

# melaksanakan arahan sql mendapatkan data
$laksana_hadir=mysqli_query($condb, $arahan_sql_hadir);

if(mysqli_num_rows($laksana_hadir)==1) {
    echo "&#9989;";
} else {
    echo "&#10060; <br><br>";

    if(date("Y-m-d") == $m['tarikh_aktiviti']){
    # Pengesahan Kehadiran Kendiri
    echo "<a class='na' href='profil-sahkendiri.php?id_aktiviti=".$m['id_aktiviti']."'>
    Pengesahan Kendiri  </a>" ;
    }
}
echo"</td></tr>";
} ?>
</table>

        </td>
        <td align='center' valign='top'>
            <h3>IMBAS CODE UNTUK SAH KEHADIRAN</h3>
             <br>
                <h2> Nama : <?= $_SESSION['nama'] ?> <br> <h2>
                <h2> No. KP : <?= $_SESSION['nokp'] ?> <br> <h2>
            <br>
            <?PHP

            # mengambil data untuk dijadikan QR code atau bar code
            $data = $_SESSION['nokp'];
            $saiz = "200x200";

            # set umpukkan data API untuk memaparkan QR kod
            $qr_api = "https://api.qrserver.com/v1/create-qr-code/?size=$saiz&data=$data";
            echo "<div align='center'> <img width='50%' src='".$qr_api."'></div>";
            ?>
            <br>
        </td>
    </tr>
</table>
<?php include ('footer.php'); ?>
