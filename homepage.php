<html>

<head>
    <style type="text/css">
        body {
            background-image: linear-gradient(blue, green);
        }

        div.identifydiv {
            text-align: center;
            margin-top: 50px;
            margin-left: 20%;
            margin-right: 20%;
            margin-bottom: 40px;
            padding: 20px;
            background-image: linear-gradient(to bottom right, cyan, lime);
            border-radius: 50px;
        }

        .judul {
            color: rgb(125, 0, 0);
            font-weight: bolder;
            font-family: sans-serif;
        }

        p.desc {
            font-size: 18;
            font-weight: bolder;
            font-family: sans-serif;
        }

        a.kks {
            border-radius: 50px;
            margin: 6%;
            padding: 12px;
            color: white;
            text-decoration-line: none;
            font-size: 20;
            font-weight: bolder;
            box-shadow: 0px 1px 3px white;
        }

        a.kks:hover {
            font-size: 19;
            color: white;
            opacity: 0.8;
        }

        a.listfeedback {
            margin: 20px;
            border-radius: 10px;
            border-color: cyan;
            box-shadow: 0px 0px 6px cyan;
            border-style: solid;
            padding: 12px;
            color: white;
            background-color: lime;
            text-decoration-line: none;
            font-family: sans-serif;
            font-size: 15;
            font-weight: bolder;
        }
        a.listfeedback:hover{
            border-color: rgba(0, 255, 255, 0.5);
            box-shadow: 0px 0px 6px rgba(0, 255, 255, 0.5);
            background-color: rgb(0, 220, 0);
            
        }
    </style>
</head>

<body>
    <br>
    <div style="text-align: end; width: 100%;">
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