<?php
    $leng = [
        "PHP" => 1995,
        "Java" => 1995,
        "Python" => 1991,
        "JavaScript" => 1995,
        "C" => 1972,
        "Kotlin" => 2015,
        "HTML" => 1990
    ];

    $numleng=count($leng);
    $year_actual = (int)date("Y");

    foreach ($leng as $len => $anio){
        $tmp = $year_actual - $anio;
        $html.=<<<HTML
            <div class="col-4">
                <div class="card h-100">
                    <div class="card-body text-center">
                        <div class="display-6 text-primary">&lt;/&gt;</div>
                            <h3 class="card-title">$len</h3>
                            <p class="card-text text-secondary">Año de aparición</p>
                            <p class="fs-4 fw-bold">$anio</p>
                            <p class="card-text text-secondary">Hace $tmp años</p>
                    </div>
                </div>
            </div>
        HTML;
    }
?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Mi catálogo de lenguajes</title>

  <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

<!-- Presentación de resultados (Output) -->

<div class="container mt-4">

  <h1>Historia de los lenguajes</h1>

  <p>Tenemos <?=$numleng?> lenguajes en nuestro catálogo.</p>

  <hr>

  <div class="row g-3">
      <?=$html?>
  </div>

</div>

</body>
</html>