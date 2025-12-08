<?php
    $mensajeResultado = "";

    // Verificamos de boton
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        
        // Datos del problema 
        $M = 175;           // Masa esfera grande (kg)
        $m = 0.75;          // Masa esfera pequeña (kg)
        $L = 1.82;          // Longitud varilla (m)
        $k = 0.0034;        // Módulo de torsión (Nm)
        $d = 0.20;          // Distancia (m)
        $theta = 0.000117;  // Ángulo (radianes)

        // Cálculo
        // Fórmula: G = (k * theta * d^2) / (M * m * L)
        
        // Numerador: k * theta * d^2
        // pow(base, exp) se usa para potencias
        $numerador = $k * $theta * pow($d, 2);
        
        // Denominador: M * m * L
        $denominador = $M * $m * $L;
        
        // Resultado final
        $G = $numerador / $denominador;

        // Notación científica
        $G_formateado = sprintf("%.3e", $G);
        
        $mensajeResultado = "G = " . $G_formateado . " Nm²/kg²";
    }
?>

<!DOCTYPE html>
<html lang="es-mx">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Experimento Cavendish PHP</title>
    <link rel="stylesheet" href="estilos/estilos.css"/>
    <link href="https://fonts.googleapis.com/css?family=Comfortaa|Rambla" rel="stylesheet">
</head>
<body>
  <section class="wrapper">
    <header>
      <h1 class="logo">TEU5P1 - Física (PHP)</h1>
    </header>
    
    <section id="contenedor">
      
      <section class="problema">
        <h2>Problema: La balanza de torsión de Cavendish</h2>
        <p><strong>Descripción:</strong></p>
        <p>
            En la experiencia de Cavendish, dos esferas de <strong>175 kg</strong> atraían a dos esferas de <strong>0.75 kg</strong>, 
            unidas por una varilla de <strong>1.82 m</strong> suspendida de un hilo de <strong>0.0034 Nm</strong> de módulo de torsión.
        </p>
        <p>
            Si en cada par esfera grande/esfera chica sus centros están separados <strong>0.20 m</strong> 
            y el ángulo que giró la varilla es <strong>0,000117 radianes</strong>.
            <br><br>
            <strong>¿Qué valor obtuvo de G?</strong>
        </p>
      </section>

      <section class="esquemaProblema">
        <h2>Esquema</h2>
        <div class="centrar-imagen">
            <img class="imgProblema" src="images/cavendish_esquema.png" alt="Esquema Balanza Cavendish"/> 
        </div>
      </section>

      <section class="datos">
        <h2>Datos:</h2>
        <ul>
            <li><strong>M</strong> = 175 kg (Esfera grande)</li>
            <li><strong>m</strong> = 0.75 kg (Esfera chica)</li>
            <li><strong>L</strong> = 1.82 m (Varilla)</li>
            <li><strong>k</strong> = 0.0034 Nm (Torsión)</li>
            <li><strong>d</strong> = 0.20 m (Distancia)</li>
            <li><strong>&theta;</strong> = 0.000117 rad (Ángulo)</li>
        </ul>
      </section>

      <section class="formulas">
        <h2>Fórmulas</h2>
        <p class="formula-grande">
            G = (k &middot; &theta; &middot; d²) / (M &middot; m &middot; L)
        </p>
      </section>

      <section class="calculos">
        <h2>Solución</h2>
        <p>Sustituyendo los valores:</p>
        <p>
            G = (3.4x10⁻³ &middot; 1.17x10⁻⁴ &middot; 0.04) / (175 &middot; 0.75 &middot; 1.82)
        </p>
        
        <form method="POST" action="">
            <button type="submit" name="btn_calcular">Calcular G (PHP)</button>
        </form>
      </section>

      <section class="resultado">
        <h2>Resultado:</h2>
        <div class="texto-resultado">
            <?php 
                // variable que calculada arriba
                echo $mensajeResultado; 
            ?>
        </div>
      </section>
    </section>

    <footer class="pie">
      Suárez Trujillo Tlaloc 23091051
    </footer>
  </section>
</body>
</html>
