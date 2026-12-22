<?php
# Memulakan fungsi session
session_start();


# Memanggil fail header.php
include('header.php'); 
?>

<marquee class='harith' behavior="alternate" scrollamount="15">
    SELAMAT DATANG KE SISTEM KEHADIRAN AHLI BOMBA 
</marquee>
<br><br>

<table width='100%'>
    <tr>
        <td width='20%' bgcolor='white'>
            <!-- ubah nama fail banner.jpg mengikut nama gambar anda -->
            <?php include('slideshow.php'); ?>
        </td>
        <td align='center' bgcolor='gray' width='10%'>
        <i>
            <h1>Daftar Sebagai Ahli Bomba</h1> 
            <h1>Klik Pautan Dibawah Untuk Mendaftar</h1>
        </i>
        <br>
            <a href='signup-borang.php'>Sign Up</a>
        </td>    
    </tr>
</table>
<?php include ('footer.php'); ?>
