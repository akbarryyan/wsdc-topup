<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Laporan Baru</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #f4f4f4;
      margin: 0;
      padding: 0;
    }
    .container {
      background-color: #ffffff;
      max-width: 600px;
      margin: 40px auto;
      padding: 20px;
      border-radius: 8px;
      border: 1px solid #ddd;
    }
    h2 {
      color: #333333;
      border-bottom: 1px solid #eee;
      padding-bottom: 10px;
    }
    p {
      margin: 8px 0;
      color: #555555;
    }
    .label {
      font-weight: bold;
      color: #333333;
    }
    .footer {
      margin-top: 30px;
      font-size: 12px;
      color: #999999;
      text-align: center;
    }
  </style>
</head>
<body>
  <div class="container">
    <h2>Laporan Baru dari Website</h2>
    <p><span class="label">Pelapor:</span> <?= esc($pelapor) ?></p>
    <p><span class="label">Tipe:</span> <?= esc($tipe) ?></p>
    <p><span class="label">Nama:</span> <?= esc($nama) ?></p>
    <p><span class="label">WhatsApp:</span> <?= esc($whatsapp) ?></p>
    <p><span class="label">Deskripsi:</span><br><?= $deskripsi ?></p>
    <?= $invoiceBlock ?>
    <div class="footer">
      Email ini dikirim otomatis dari sistem. Jangan membalas ke alamat ini.
    </div>
  </div>
</body>
</html>
