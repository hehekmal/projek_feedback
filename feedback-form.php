<!DOCTYPE html>
<html lang="id">
<?php
$jenis = $_GET['jenis'];
?>

<head>
  <meta charset="UTF-8">
  <link rel="stylesheet" type="text/css" href="form-style.css">
  <title><?php echo $jenis ?></title>
</head>

<body class="<?php echo $jenis ?>">
  <main class="container">
    <h1><?php echo $jenis ?></h1>

    <form action="add-action.php" method="post">
      <div class="field">
        <label for="nama">Nama:</label>
        <input type="text" id="nama" name="nama" autocomplete="name">
      </div>

      <div class="field">
        <label for="kelas">Kelas:</label>
        <input type="text" id="kelas" name="kelas">
      </div>

      <div class="field">
        <label for="tujuan">Tujuan:</label>
        <input type="text" id="tujuan" name="tujuan">
      </div>

      <div class="field">
        <label for="umpan_balik">Umpan Balik:</label>
        <textarea id="umpan_balik" name="umpan_balik"></textarea>
      </div>
      <input type="submit" name="submit">

    </form>
  </main>
</body>

</html>