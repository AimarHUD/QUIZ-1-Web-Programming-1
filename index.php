<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login Google Style</title>
  <style>
    body {
      margin: 0;
      min-height: 100vh;
      font-family: 'Roboto', 'Arial', sans-serif;
      background: #B3E5FC;
      color: #202124;
    }

    body::before {
      content: '';
      position: fixed;
      inset: 0;
      background: radial-gradient(circle at 20% 20%, rgba(66, 133, 244, 0.18), transparent 18%),
                  radial-gradient(circle at 80% 10%, rgba(244, 160, 0, 0.12), transparent 16%);
      pointer-events: none;
    }

    .wrapper {
      min-height: 100vh;
      display: flex;
      align-items: flex-start;
      justify-content: center;
      gap: 24px;
      padding: 24px;
      position: relative;
      z-index: 1;
    }

    .card {
      width: 100%;
      max-width: 420px;
      background: #ffffff;
      border-radius: 24px;
      box-shadow: 0 24px 80px rgba(60, 64, 67, 0.16);
      padding: 36px 32px;
    }

    .result-card {
      width: 100%;
      max-width: 340px;
      background: #ffffff;
      border-radius: 24px;
      box-shadow: 0 20px 60px rgba(60, 64, 67, 0.12);
      padding: 32px;
      min-height: 320px;
    }

    .result-card h2 {
      margin: 0 0 14px;
      font-size: 22px;
      color: #202124;
      font-weight: 500;
    }

    .result-card p {
      margin: 0 0 12px;
      color: #3c4043;
      line-height: 1.6;
    }

    .result-item {
      display: flex;
      justify-content: space-between;
      gap: 16px;
      border-bottom: 1px solid #e8eaed;
      padding: 12px 0;
    }

    .result-item:last-child {
      border-bottom: none;
    }

    .logo {
      display: flex;
      align-items: center;
      gap: 12px;
      margin-bottom: 28px;
    }

    .logo-icon {
      width: 44px;
      height: 44px;
      border-radius: 50%;
      background: #4285f4;
      color: #ffffff;
      display: grid;
      place-items: center;
      font-size: 24px;
      font-weight: 700;
      letter-spacing: -0.05em;
    }

    .logo-text {
      font-size: 18px;
      font-weight: 500;
      letter-spacing: 0.02em;
      color: #202124;
    }

    h1 {
      margin: 0 0 8px;
      font-size: 28px;
      font-weight: 400;
    }

    p.subtitle {
      margin: 0 0 24px;
      color: #5f6368;
      line-height: 1.6;
    }

    .form-group {
      margin-bottom: 18px;
    }

    label {
      display: block;
      margin-bottom: 8px;
      font-size: 14px;
      color: #3c4043;
      font-weight: 500;
    }

    input[type="text"],
    input[type="number"] {
      width: 100%;
      padding: 14px 16px;
      font-size: 16px;
      border: 1px solid #dadce0;
      border-radius: 12px;
      background: #ffffff;
      transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    input[type="text"]:focus,
    input[type="number"]:focus {
      outline: none;
      border-color: #1a73e8;
      box-shadow: 0 1px 2px rgba(26, 115, 232, 0.2);
    }

    .radio-group {
      display: flex;
      gap: 16px;
      flex-wrap: wrap;
      align-items: center;
    }

    .radio-group label {
      display: flex;
      align-items: center;
      gap: 8px;
      margin: 0;
      font-size: 15px;
      color: #202124;
      font-weight: 500;
    }

    input[type="radio"] {
      accent-color: #1a73e8;
    }

    button {
      width: 100%;
      padding: 14px 0;
      border: none;
      border-radius: 12px;
      background: #1a73e8;
      color: #ffffff;
      font-size: 16px;
      font-weight: 500;
      cursor: pointer;
      transition: background 0.2s ease;
    }

    button:hover {
      background: #1669c1;
    }

    .small-text {
      margin: 24px 0 0;
      text-align: center;
      font-size: 13px;
      color: #5f6368;
    }

    @media (max-width: 860px) {
      .wrapper {
        flex-direction: column;
        align-items: center;
      }

      .card,
      .result-card {
        max-width: 100%;
      }
    }

    @media (max-width: 480px) {
      .card {
        padding: 28px 20px;
      }
    }
    .header {
      background: #0288D1;
      color: #ffffff;
      padding: 18px 24px;
      text-align: center;
      font-size: 20px;
      font-weight: 600;
      border-radius: 0 0 18px 18px;
      margin-bottom: 18px;
    }
  </style>
</head>
<body>

<?php
  $nama = $_POST['nama'] ?? '';
  $nim = $_POST['nim'] ?? '';
  $kelas = $_POST['kelas'] ?? '';
  $jk = $_POST['jk'] ?? '';
  $submitted = isset($_POST['submit']);
?>

<div class="header">Form Pengisian Data Mahasiswa</div>
<div class="wrapper">
  <div class="card">
    <h1>Form Pengisian Data Mahasiswa</h1>
    <p class="subtitle">Silakan isi data berikut untuk keperluan administrasi mahasiswa.</p>

    <form method="post" action="">
      <div class="form-group">
        <label for="nama">Nama</label>
        <input id="nama" type="text" name="nama" value="<?php echo htmlspecialchars($nama); ?>" required>
      </div>
      <div class="form-group">
        <label for="nim">NIM</label>
        <input id="nim" type="number" name="nim" value="<?php echo htmlspecialchars($nim); ?>" required>
      </div>
      <div class="form-group">
        <label for="kelas">Kelas</label>
        <input id="kelas" type="text" name="kelas" value="<?php echo htmlspecialchars($kelas); ?>" required>
      </div>
      <div class="form-group">
        <label>Jenis Kelamin</label>
        <div class="radio-group">
          <label><input type="radio" name="jk" value="Laki-laki" <?php echo $jk === 'Laki-laki' ? 'checked' : ''; ?> required> Laki-laki</label>
          <label><input type="radio" name="jk" value="Perempuan" <?php echo $jk === 'Perempuan' ? 'checked' : ''; ?> required> Perempuan</label>
        </div>
      </div>
      <button type="submit" name="submit">Lanjutkan</button>
    </form>

    <p class="small-text">QUIZ 1 Web Programming 1</p>
  </div>

  <div class="result-card">
    <h2>Hasil Input</h2>
    <?php if ($submitted): ?>
      <div class="result-item"><span>Nama</span><strong><?php echo htmlspecialchars($nama); ?></strong></div>
      <div class="result-item"><span>NIM</span><strong><?php echo htmlspecialchars($nim); ?></strong></div>
      <div class="result-item"><span>Kelas</span><strong><?php echo htmlspecialchars($kelas); ?></strong></div>
      <div class="result-item"><span>Jenis Kelamin</span><strong><?php echo htmlspecialchars($jk); ?></strong></div>
    <?php else: ?>
      <p>Masukkan data mahasiswa di form sebelah untuk melihat hasilnya di sini.</p>
    <?php endif; ?>
  </div>
</div>

</body>
</html>