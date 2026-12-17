<?php
    $leng = [
    "PHP" => [
        "year" => 1995,
        "descripcion" => "Desarrollo web en el servidor",
        "imagen" => "img/php.svg",
        "web" => "https://www.php.net"
    ],
    "Java" => [
        "year" => 1995,
        "descripcion" => "Aplicaciones multiplataforma",
        "imagen" => "img/java.svg",
        "web" => "https://www.java.com"
    ],
    "Python" => [
        "year" => 1991,
        "descripcion" => "Inteligencia artificial y automatización",
        "imagen" => "img/python.svg",
        "web" => "https://www.python.org"
    ],
    "JavaScript" => [
        "year" => 1995,
        "descripcion" => "Aplicaciones web interactivas",
        "imagen" => "img/javascript.svg",
        "web" => "https://developer.mozilla.org/es/docs/Web/JavaScript"
    ],
    "C" => [
        "year" => 1972,
        "descripcion" => "Programación de sistemas",
        "imagen" => "img/c.svg",
        "web" => "https://www.open-std.org/jtc1/sc22/wg14/"
    ],
    "Kotlin" => [
        "year" => 2011,
        "descripcion" => "Aplicaciones Android y multiplataforma",
        "imagen" => "img/kotlin.svg",
        "web" => "https://kotlinlang.org"
    ],
    "HTML" => [
        "year" => 1990,
        "descripcion" => "Desarrollo web y estructura",
        "imagen" => "img/html.png",
        "web" => "https://html.page"
    ]
];

    $numleng=count($leng);

    foreach ($leng as $lang => $contenido){
        $html.=<<<HTML

            <div class="col-4">
                <div class="card h-100">
                    <img src="{$contenido["imagen"]}"
                        alt="$lang"
                        class="card-img-top w-25 mx-auto mt-3">
                    <div class="card-body text-center d-flex flex-column">
                        <h3 class="card-title">$lang</h3>
                        <p class="card-text text-secondary">
                            Año de aparición: {$contenido["year"]}
                        </p>
                        <p class="card-text">
                            {$contenido["descripcion"]}
                        </p>
                        <a href="{$contenido["web"]}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn btn-primary mt-auto">
                            Página oficial
                        </a>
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

  <h1>Catálogo de lenguajes de programación</h1>

  <p>Tenemos <?=$numleng?> lenguajes en nuestro catálogo.</p>

  <hr>

  <div class="row g-3">
      <?=$html?>
  </div>

</div>

</body>
</html>