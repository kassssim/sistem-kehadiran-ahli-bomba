<?php
# memulakan fungsi session
session_start();

# memanggil fail header, kawalan-admin
include('header.php');
include('kawalan-admin.php');
?>

<!-- Tajuk laman -->
<h2>Muat Naik Data Ahli (*.txt)</h2>

<!-- Borang untuk memuat naik fail -->
<form action='' method='POST' enctype='multipart/form-data'>

    <h2><b> Sila Pilih Fail '.txt' Yang Ingin Diupload </b></h2>
    <input type='file' name='data_ahli'>
    <button type='submit' name='btn-upload'> Muat Naik </button>

</form>
<?php include ('footer.php'); ?>

<!-- Bahagian memproses data yang dimuat naik -->
<?php
# data validation : menyemak kewujudan data dari borang
if (isset($_POST['btn-upload']))
{
    # memanggil fail connection
    include ('connection.php');

    # mengambil nama sementara fail
    $namafailsementara=$_FILES["data_ahli"]["tmp_name"];

    # mengambil nama fail
    $namafail=$_FILES['data_ahli']['name'];

    # mengambil jenis fail
    $jenisfail=pathinfo($namafail,PATHINFO_EXTENSION);

    # menguji jenis fail dan sail fail
    if($_FILES["data_ahli"]["size"]>0 AND $jenisfail=="txt")
    {
        # membuka fail yang diambil
        $fail_data_ahli=fopen($namafailsementara,"r");

        # mendapatkan data dari fail baris demi baris
        while (!feof($fail_data_ahli))
        {
            #mengambil data sebaris sahaja bagi setiap pusingan
            $ambilbarisdata = fgets($fail_data_ahli);

            # memecahkan baris data mengikut tanda pipe
            $pecahkanbaris = explode("|",$ambilbarisdata);

            # selepas pecahan tadi akan diumpukan kepada 5
            list($nokp,$nama,$id_kelas,$katalaluan,$tahap) = $pecahkanbaris;

            # arahan SQL untuk menyimpan data
            $arahan_sql_simpan="Insert Into Ahli
            (nokp,nama,id_kelas,katalaluan,tahap) values
            ('$nokp','$nama','$id_kelas','$katalaluan','$tahap')";

            # memasukkan data kedalam jadual ahli
            $laksana_arahan_simpan=mysqli_query($condb, $arahan_sql_simpan);
            echo"<script>alert('Import Fail Data Selesai');
            window.location.href='senarai-ahli.php';
            </script>";
        }
    # menutup fail txt yang dibuka
    fclose($fail_data_ahli);
    }
    else
    {
        # jika fail yang dimuat naik kosong atau tersalah format.
        echo "<script>alert('Hanya Fail Berformat '.txt' Sahaja Dibenarkan');</script>";
    }
}
?>
