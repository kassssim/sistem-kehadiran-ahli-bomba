<?php
# memulakan fungsi session
session_start();

# memanggil fail header.php, connection.php dan kawalan-admin.php
include('header.php');
include('connection.php');
include('kawalan-admin.php');

?>
<!-- Header bagi jadual untuk memaparkan senarai ahli -->
   <h1 align='center'> Senarai Ahli </h1>

<table align='center' width='100%' border='1' id='saiz'>
    <tr bgcolor='gray'>
        <td colspan='3' align='center'>
            <form action='' method='POST' style="margin:0; padding:0;">
                <input type='text' name='nama' placeholder='Carian Nama Ahli'>
                <input type='submit' value='Cari'>
                <i class="fa fa-search"> </i> </a>
            </form>
        </td>
        <td colspan='3' align='center'>
            | <a href='upload.php'> 
                <i class="fa fa-upload"></i>
            </a>
            <?php include('butang-saiz.php'); ?>
        </td>
    </tr>
    <tr bgcolor='gray' align='center'>
        <td width='35%'>Nama Ahli</td>
        <td width='15%'>No. KP</td>
        <td width='10%'>Kelas</td>
        <td width='10%'>Kata Laluan</td>
        <td width='10%'>Tahap</td>
        <td width='20%'>Tindakan</td>
    </tr>

<?php

# syarat tambahan yang akan dimasukkan dalam arahan(query) senarai ahli
$tambahan="";
if(!empty($_POST['nama']))
{
    $tambahan= " and ahli.nama like '%".$_POST['nama']."%'";
}
# arahan query untuk mencari senarai nama ahli
$arahan_papar="select* from ahli, kelas
where ahli.id_kelas = kelas.id_kelas
$tambahan ";

# laksanakan arahan mencari data ahli
$laksana = mysqli_query($condb,$arahan_papar);

# Mengambil data yang ditemui
    while($m = mysqli_fetch_array($laksana))
    {
        # umpukkan data kepada tatasusunan bagi tujuan kemaskini ahli
        $data_get=array(
            'nama'        => $m['nama'],
            'nokp'        => $m['nokp'],
            'katalaluan'  => $m['katalaluan'],
            'tahap'       => $m['tahap'],
            'id_kelas'    => $m['id_kelas'],
            'ting'        => $m['ting'],
            'nama_kelas'  => $m['nama_kelas']

        );

        # memaparkan senarai nama dalam jadual
        echo"<tr>
        <tr align='center'>
        <td>".$m['nama']."</td>
        <td>".$m['nokp']."</td>
        <td>".$m['ting']." ".$m['nama_kelas']."</td>
        <td>".$m['katalaluan']."</td>
        <td>".$m['tahap']."</td> ";

        # memaparkan navigasi untuk kemaskini dan hapus data ahli
        echo"<td>
        <a class='w3-button w3-round-medium w3-blue' href='ahli-kemaskini-borang.php?".http_build_query($data_get)."'>
        <i class=\"fa fa-wrench w3-xlarge\"></i></a>

        <a class='w3-button w3-round-medium w3-red' href='ahli-padam-proses.php?nokp=".$m['nokp']."'
        onClick=\"return confirm('Anda pasti anda ingin memadam data ini?')\">
        <i class=\"fa fa-trash w3-xlarge\"></i></a>

        </td>
        </tr>";
    }
?>
</table>
<?php include ('footer.php'); ?>
