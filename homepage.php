<html>
<?php
session_start();
?>

<head>
    <link rel="stylesheet" href="styles/home-style.css" type="text/css">
</head>

<body>
    <br>
    <div style="text-align: center; width: 100%; display: flex; justify-content: space-between;">
        <?php if (isset($_SESSION["id"])) { ?>
            <b style="text-align: end;">Halo, <?php echo $_SESSION['username'] ?></b>
        <?php } else { ?>
            <a href="login.php" class="listfeedback">Login</a>
        <?php } ?>
        <a href="daftar-feedback.php" class="listfeedback">Feedback</a>
    </div>
    <div class="identifydiv">
        <h2 class="judul">SMKN 11 MALANG</h2>
        <h2 class="judul">FEEDBACK</h2>
        <p class="desc">Berikan umpan balik anda mengenai sekolah ini</p>
        <p class="desc">Kritik, Kesan, Saran</p>
        <p class="desc">Kelebihan atau Kekurangan</p>
        <p class="desc">Akan kami jawab umpan balik kalian</p>
    </div>
    <div style="text-align: center;">
        <tr>
            <a href="feedback-form.php?jenis=Kritik" class="kks" style="background-color: red;">Kritik</a>
            <a href="feedback-form.php?jenis=Kesan" class="kks" style="background-color: rgb(255, 183, 0);">Kesan</a>
            <a href="feedback-form.php?jenis=Saran" class="kks" style="background-color: rgb(0, 180, 0);">Saran</a>
        </tr>
    </div>

</body>

</html>