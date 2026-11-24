<!DOCTYPE html>
<html lang="id">
<?php
$jenis = $_GET['jenis'];
?>

<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" type="text/css" href="styles/form-style.css">
  <title><?php echo $jenis ?></title>
</head>

<body class="<?php echo $jenis ?>">
  <main class="container">
    <h1><?php echo $jenis ?></h1>
    <button onclick="history.back()" class="back">Kembali</button>
    <form action="add-action.php" method="post">
      <input type="hidden" name="jenis" value="<?php echo $jenis ?>">
      <div class="field">
        <label for="nama">Nama:</label>
        <input type="text" id="nama" name="nama" autocomplete="name" class="inp">
      </div>

      <div class="field">
        <label for="kelas">Kelas:</label>
        <input type="text" id="kelas" name="kelas" class="inp">
      </div>

      <div class="field">
        <label for="tujuan">Tujuan:</label>
        <input type="text" id="tujuan" name="tujuan" class="inp">
      </div>

      <div class="field">
        <label for="umpan_balik">Umpan Balik:</label>
        <textarea id="umpanBalik" name="umpanBalik"></textarea>
      </div>
      <input type="submit" name="submit" class="submit">

    </form>
  </main>
</body>

</html>