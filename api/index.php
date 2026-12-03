<?php
$bisiestos = [];

for ($anio = 2000; $anio <= 2100; $anio++) {
    if (($anio % 4 === 0 && $anio % 100 !== 0) || ($anio % 400 === 0)) {
        $bisiestos[] = $anio;
    }
}
?>
<!doctype html>
<html lang="es">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Años Bisiestos (2000 - 2100)</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
      body {
        background-color: #f4f5f7;
        color: #1c1e21;
      }
      .year-box {
        background-color: #ffffff;
        border: 1px solid #e2e5e9;
        border-top: 3px solid #d90416;
        border-radius: 6px;
        padding: 14px;
        text-align: center;
        font-size: 1.25rem;
        font-weight: 700;
      }
    </style>
  </head>

  <body>
    <header class="bg-dark text-white py-4 mb-4">
      <div class="container text-center">
        <h1 class="h3 mb-1">Años Bisiestos del 2000 al 2100</h1>
        <p class="mb-0 text-light">
          Total encontrados: <strong><?php echo count($bisiestos); ?> años</strong>
        </p>
      </div>
    </header>

    <main class="container">
      <div class="row">
        <?php foreach ($bisiestos as $anio): ?>
          <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-3">
            <div class="year-box shadow-sm"><?php echo $anio; ?></div>
          </div>
        <?php endforeach; ?>
      </div>

      <div class="alert alert-secondary mt-3 text-center">
        <strong>Regla:</strong> El año <strong>2000</strong> sí es bisiesto (divisible entre 400), pero el <strong>2100</strong> no lo es (divisible entre 100, pero no entre 400).
      </div>
    </main>
  </body>
</html>
