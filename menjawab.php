<html>
<?php
include("connect.php");
$FBid = $_GET['id'];
$pesan = "";
if (isset($_POST['jawab'])) {
    $jawab = $_POST['jawab'];
    if ($jawab == '') {
        $pesan = "jawaban tidak boleh kosong!";
    } else {
        mysqli_query($connect, "update datafeedback set jawab='$jawab' where id='$FBid'");
        header("location: daftar-feedback.php");
    }
}
?>

<head>
    <link rel="stylesheet" href="styles/menjawab.css" type="text/css">
</head>

<body>
    <form action="menjawab.php?id=<?php echo $FBid ?>" method="post">
        <h1>Jawab</h1>
        <p>Jawab feedback</p>
        <div class="field">
            <input type="text" name="jawab" class="inp">
        </div>
        <span style="color: red; font-size: small;"><?php echo $pesan; ?></span>
        <!-- <p>Penjawab</p>
    <div class="field">
    <input type="text" name="" class="inp"> -->
        <input type="submit" name="submit" class="submit">
        </div>
        <br>
        <a href="daftar-feedback.php" class="back">Kembali</a>
    </form>
</body>

</html>