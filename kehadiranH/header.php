<!-- Tajuk sistem. Akan dipaparkan disebelah atas -->

<nav>
<!DOCTYPE html>
<html>
    <head>
        <title> Sistem Kehadiran Ahli Bomba </title>
        <style>
            @import url('https://fonts.googleapis.com/css?family=Audiowide');

            *{
            margin: 0;
            padding: 0;
            }
            
            body{
                background-color: white;
            }

            header{
                background-color: black;
                color: white;
                font-family: "Times New Roman", Times, serif;
                text-align: center;
            }

            footer{
                background-color: black;
                color: white;
                text-align: center;
                padding: 40px;
                align-content: flex-end;
            }

            article{
                padding: 5px;
                text-align: center;
            }

            h3{
                color: black;
                background-color: gray;
                border: 2px solid black;
                padding: 10px;
                border-radius: 2em / 5em;
                
                
            }

            table{
                background-color: white;
                width: 100%;
                border-collapse: collapse;
                border: 3px solid black;
            }

            td{
                padding: 15px;
                font-weight: bold;
            }

            tr:hover{
                background-color: red;
                color: white;
            }

            nav{
                background-color: white;
                padding: 10px;
                text-align: center;
            }

            a{
                background-color: black;
                color: white;
                padding: 10px 25px;
                text-decoration: none;
                display: inline-block;
                border-radius: 16px;

                
            }

            a:hover{
                background-color: red;
            }

            input,
            select,
            button{
                padding: 6px;
                margin-top: 8px;
                border-radius: 8px;
            }

            input[type=submit]{
                background-color: red;
                color: white;
            }

            input[type=submit]:hover{
                background-color: white;
                color: black;
            }

            .respon{
                width: 940px;
                height: 90px;
            }

            .muz{
                font-family: 'Audiowide', sans-serif;
                font-size: 55px;
            }

            .harith{
                background-color: black;
                font-size: 25px;
                font-family: georgia;
                font-style: italic;
                font-weight: bold;
                color: white;
                text-shadow: 2px 2px 8px white;
            }

            caption:hover{
                color: white;
            }

            .na{
                background-color: green;
                color: white;
            }

        </style>
    <head>
<body>

<!-- Tajuk sistem. Akan dipaparkan disebelah atas -->
<br>
<h1 class='muz'>Sistem Kehadiran Ahli Bomba</h1>
<br>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<?PHP if(!empty($_SESSION['tahap']) and $_SESSION['tahap'] == "ADMIN") { ?>
    <!-- Menu admin : dipaparkan sekiranya admin telah login -->
     <a href='index.php'                >Laman Utama</a>
     <a href='profil.php'               >Profil</a>
     <a href='kehadiran-rekod.php'      >Kaunter Kehadiran</a>
     <a href='senarai-ahli.php'         >Senarai Ahli</a>
     <a href='senarai-aktiviti.php'     >Senarai Aktiviti</a>
     <a href='kehadiran-laporan.php'    >Laporan Kehadiran</a>
     <a href='logout.php'               >Log Out</a>
<?php } else if(!empty($_SESSION['tahap']) and $_SESSION['tahap'] == "AHLI BIASA"){ ?>
    <!-- Menu ahli biasa : dipaparkan sekiranya ahli telah login -->
     <a href='index.php'                >Laman Utama</a>
     <a href='profil.php'               >Profil</a>
     <a href='logout.php'               >Log Out</a>
<?php } else { ?>
    <!-- menu Laman Utama : dipaparkan sekiranya admin atau ahli tidak login -->
     <a href='index.php'                >Laman Utama</a>
     <a href='login-borang.php'         >Log In</a>
<?php } ?>

</nav>
<article>
