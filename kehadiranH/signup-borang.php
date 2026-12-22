<?php
# memulakan fungsi SESSION
session_start();

# Memanggil fail header.php & fail connection.php
include('header.php');
include('connection.php');
?>

<!-- Tajuk antaramuka -->
<h3> Pendaftaran Ahli Baru </h3>

<!-- Borang Pendaftaran Ahli Baru -->
<form action = 'signup-proses.php' method = 'POST'>

    Nama Ahli   <input type ='text' name ='nama' placeholder='Kassim Bin Abu Semat'                required> <br>
    No. KP      <input type ='text' name ='nokp' placeholder='070114145123'         maxlength='12' required> <br>
    Tingkatan   <select name='id_kelas' required> <br>
                <option selected disabled value>Sila Pilih Kelas</option>
                <?php
                # Proses memaparkan senarai kelas dalam bentuk drop down list
                $arahan_sql_pilih = "select* from kelas";
                $laksana_arahan_pilih = mysqli_query($condb,$arahan_sql_pilih);
                while($m=mysqli_fetch_array($laksana_arahan_pilih))
                {
                    echo "<option value='".$m['id_kelas']."'>
                    ".$m['ting']." ".$m['nama_kelas']."
                    </option>";
                }
                ?>
                    </select> <br>
    Kata Laluan     <input type ='password' name ='katalaluan' placeholder='123' required> <br>
                    <input type ='submit' value='Daftar'>
</form>
<?php include ('footer.php');?>
