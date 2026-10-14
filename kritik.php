<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Kritik</title>
  <style>
    * {
      box-sizing: border-box;
      margin: 0;
      padding: 0;
    }

    html {
      min-height: 100%;
    }

    body {
      min-height: 100vh;
      font-family: "Inter", "Segoe UI", Arial, sans-serif;
      background: linear-gradient(to bottom, #6b2a2d 0%, #7a2f31 35%, #a94244 70%, #d05559 100%);
      background-attachment: fixed;
      padding: 48px 20px 64px;
    }

    .container {
      width: 100%;
      max-width: 740px;
      margin: 0 auto;
    }

    h1 {
      text-align: center;
      font-size: 28px;
      font-weight: 700;
      color: #000;
      margin-bottom: 48px;
    }

    .field {
      margin-bottom: 14px;
    }

    label {
      display: block;
      font-size: 13px;
      font-weight: 700;
      color: #fff;
      margin: 0 0 2px 4px;
    }

    input,
    textarea {
      display: block;
      width: 100%;
      font-family: inherit;
      font-size: 16px;
      color: #222;
      background: #d9d9d9;
      border: none;
      border-top-left-radius: 0px;
      border-top-right-radius: 16px;
      border-bottom-left-radius: 16px;
      border-bottom-right-radius: 16px;
      padding: 14px 18px;
      box-shadow: 0 3px 4px rgba(0, 0, 0, 0.45);
    }

    input {
      height: 68px;
    }

    textarea {
      height: 180px;
      resize: vertical;
    }

    input:focus,
    textarea:focus {
      outline: 3px solid rgba(255, 255, 255, 0.7);
      outline-offset: 2px;
    }

    @media (max-width: 480px) {
      body {
        padding-top: 32px;
      }

      h1 {
        margin-bottom: 32px;
      }

      input {
        height: 56px;
      }

      textarea {
        height: 150px;
      }
    }
  </style>
</head>
<body>
  <main class="container">
    <h1>Kritik</h1>

    <form action="#" method="post">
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