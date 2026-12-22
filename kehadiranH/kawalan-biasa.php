<?php
# Menyemak nilai pembolehubah session['tahap']
if(!empty($_SESSION['tahap'])){
    if($_SESSION['tahap'] != "AHLI BIASA")
    {
        # jika nilainya tidak sama dengan AHLI BIASA. aturcara akan dihentikan
        die("<script>alert('Sila Login');
        window.location.href='logout.php';</script>");
    }
} else{
    # jika nilai session empty.
    die("<script>alert('Sila Login');
    window.location.href='logout.php';</script>");
}
?>
