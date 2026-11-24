<html>

<head>
    <link rel="stylesheet" href="styles/data-style.css" type="text/css">
    <style type="text/css">
    </style>
</head>
<?php
session_start();
include "connect.php";
$dataAll = mysqli_query($connect, "select * from datafeedback order by id desc");
$dataKritik = mysqli_query($connect, "select * from datafeedback where jenisUmpanBalik='Kritik' order by id desc");
$dataKesan = mysqli_query($connect, "select * from datafeedback where jenisUmpanBalik='Kesan' order by id desc");
$dataSaran = mysqli_query($connect, "select * from datafeedback where jenisUmpanBalik='Saran' order by id desc");
if (isset($_POST['jenis'])) {
    $jenis = $_POST['jenis'];
} else {
    $jenis = 'Semua';
}
?>

<body>
    <h1>DATA FEEDBACK</h1>
    <a href="homepage.php" class="home">Beranda</a>
    <form style="margin-left: 20px; margin-top: 20px;" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>"
        method="POST">
        <div style="display: flex;  width: 90%;">
            <div style="flex: 50%;">
                <select name="jenis" class="typeFilter">
                    <option value="<?php echo $jenis ?>" hidden="true">
                        <?php echo $jenis ?>
                    </option>
                    <option value="Semua">Semua</option>
                    <option value="Kritik">Kritik</option>
                    <option value="Kesan">Kesan</option>
                    <option value="Saran">Saran</option>
                </select>
                <input type="submit" name="submit" value="Terapkan" class="applyFilter">
            </div>
            <div style="flex: 50%; text-align: end;">
                <?php if (isset($_SESSION["id"])) { ?>
                    <b style="text-align: end;">Halo, <?php echo $_SESSION['username'] ?></b>
                <?php } ?>
            </div>
        </div>

    </form>

    <?php
    $data = $dataAll;
    switch ($jenis) {
        case "Semua":
            $data = $dataAll;
            break;
        case "Kritik":
            $data = $dataKritik;
            break;
        case "Kesan":
            $data = $dataKesan;
            break;
        case "Saran":
            $data = $dataSaran;
            break;
    }
    while ($dfb = mysqli_fetch_array($data)) {
    ?>
        <div class="daftar">
            <div class="fromNtype">
                <div class="from">
                    <b>Dari
                        <?php echo $dfb['nama'] ?> Kelas
                        <?php echo $dfb['kelas'] ?>
                    </b>
                    <p class="FBmessage">
                        <?php echo $dfb['umpanBalik'] ?>
                    </p>
                    <b style="color: black; font-size: 15px;">Jawab</b>
                    <p class="FBanswer" style="color: <?php if ($dfb['jawab'] == '') {
                                                            echo "red";
                                                        } else {
                                                            echo "black";
                                                        }
                                                        ?>;">
                        <?php if ($dfb['jawab'] == '') {
                            echo "Belum ada jawaban";
                        } else {
                            echo $dfb['jawab'];
                        }
                        ?>
                    </p>
                </div>
                <div class="typeFB">
                    <div>
                        <b class="typeFB<?php echo $dfb['jenisUmpanBalik'] ?>">
                            <?php echo $dfb['jenisUmpanBalik'] ?>
                        </b>
                        <p class="purpose">Tujuan:
                            <?php echo $dfb['tujuan'] ?>
                        </p>
                        <!-- <?php if ($dfb['jawab'] == '') {
                                    echo "Belum ada jawaban";
                                } else {
                                    echo $dfb['jawab'];
                                }
                                ?> -->
                    </div>
                    <?php if (isset($_SESSION["id"])) { ?>
                        <div>
                            <a href="menjawab.php?id=<?php echo $dfb['id'] ?>" class="answerButton"><?php if ($dfb['jawab'] == "") {
                                                                                                        echo "Jawab";
                                                                                                    }else{
                                                                                                        echo "Edit";
                                                                                                    } ?></a>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>
    <?php } ?>
</body>

</html>