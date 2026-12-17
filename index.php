<?php
$raiz = $_SERVER['DOCUMENT_ROOT'];
$ficheros = scandir($raiz);
$cont_fich=0;
$cont_dir=0;
$icon="";
$color="";
$tipo="";
$html="";

    foreach ($ficheros as $fich){
        //de
        if ($fich[0]== "."){
            continue;
        } elseif ($fich[0]== ".."){
            continue;
        }

        if (is_dir("$raiz/$fich")) {
            $cont_dir++;
            $icon="📁";
            $color="warning";
            $tipo="Directorio";
        }else{
            $cont_fich++;
            $icon="📄";
            $color="primary";
            $tipo="Fichero";
        }
        $html.=<<<HTML

            <div class="col-4">
                <div class="card h-100 border-$color">
                    <div class="card-body text-center">

                        <div class="display-4">$icon</div>

                        <h5 class="card-title">000_Presentacion</h5>

                        <p class="card-text text-secondary">
                            $tipo
                        </p>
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

  <h1>Explorador de ficheros</h1>

  <p>Directorio: <?=$raiz?></p>
    <div class="row g-3">
        <div class="col-6">
      <div class="card border-warning text-center">
        <div class="card-body">
          <h2><?=$cont_dir?></h2>
          <p>Directorios</p>
        </div>
      </div>
    </div>
        
    <div class="col-6">
      <div class="card border-primary text-center">
        <div class="card-body">
          <h2><?=$cont_fich?></h2>
          <p>Ficheros</p>
        </div>
      </div>
    </div>
    </div>
    
    <hr>

    <div class="row g-3">
        <?=$html?>
    </div>

</div>

</body>
</html>