<!DOCTYPE html>
<html lang="uz">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Foydalanuvchi oqimini hisoblash</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

<div class="container mt-5">
  <div class="card shadow-lg border-0 rounded-4">
    <div class="card-header bg-primary text-white text-center">
      <h3>Foydalanuvchi oqimi va xizmat intensivligi hisoblagichi</h3>
    </div>
    <div class="card-body">
      <form method="post" class="row g-3">
        <div class="col-md-4">
          <label class="form-label">Vaqt (daqiqa):</label>
          <input type="number" name="vaqt" class="form-control" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Kirgan foydalanuvchilar soni:</label>
          <input type="number" name="kirgan" class="form-control" required>
        </div>
        <div class="col-md-4">
          <label class="form-label">Xizmat ko‘rsatilgan foydalanuvchilar soni:</label>
          <input type="number" name="xizmat" class="form-control" required>
        </div>
        <div class="text-center mt-3">
          <button type="submit" name="hisobla" class="btn btn-success px-4">Hisoblash</button>
        </div>
      </form>

      <?php
      if (isset($_POST['hisobla'])) {
          $vaqt = $_POST['vaqt'];
          $kirgan = $_POST['kirgan'];
          $xizmat = $_POST['xizmat'];

          $lambda = $kirgan / $vaqt;
          $miu = $xizmat / $vaqt;
          $ro = $lambda / $miu;

          if ($ro < 1) {
              $holat = "✅ Tizim barqaror (ρ < 1)";
              $rang = "text-success";
          } else {
              $holat = "⚠️ Tizim ortiqcha yuklangan (ρ ≥ 1)";
              $rang = "text-danger";
          }

          echo "
          <div class='mt-4'>
            <h5>🔍 Hisob natijalari:</h5>
            <table class='table table-bordered text-center'>
              <thead class='table-primary'>
                <tr>
                  <th>λ (oqim)</th>
                  <th>μ (intensivlik)</th>
                  <th>ρ (yuklanish)</th>
                  <th>Holat</th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>" . round($lambda, 2) . "</td>
                  <td>" . round($miu, 2) . "</td>
                  <td>" . round($ro, 2) . "</td>
                  <td class='$rang fw-bold'>$holat</td>
                </tr>
              </tbody>
            </table>
          </div>";
      }
      ?>
    </div>
  </div>
</div>

</body>
</html>
