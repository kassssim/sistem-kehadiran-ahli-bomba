<?php
# Memulakan fungsi session
session_start();

# Memanggil fail header.php
include('header.php');
?>

<!-- Tajuk antaramuka log masuk -->
<h1>Login Ahli</h1>

<!-- borang daftar masuk (log in/sign in) -->
<form action='login-proses.php' method='POST'>

    No. KP      <input type='text'     name='nokp'       placeholder='070114145123' maxlength='12' required> <br>
    Kata Laluan <input type='password' name='katalaluan' placeholder='123' required> <br>
                <input type='submit'   value='Log In'>
</form>
<?php include ('footer.php'); ?>