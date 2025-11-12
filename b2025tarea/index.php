<html>


<head>
    <title> Enfermedad </title>
</head>

<body>
    <form id = "form" method="get" action="index.php">
        <label for="enfermedad">Ingrese enfermedad:</label>
        <input type="text" name="enfermedad" id="enfermedad" required />
        <input type="submit" value="Buscar" />
    </form>
        
<?php
    $enfermedades = [
        ["gripe", "Evitar el frío directo", 2],
        ["dolor de barriga", "Evitar lácteos y comida que produzca gases", 1],
        ["irritación de la piel", "Evitar cremas y químicos con pH alto que afecten la piel", 3],
        ["fiebre", "Descanso", 4]
    ];

    if (isset($_GET['enfermedad'])) {
        $buscar = strtolower(trim($_GET['enfermedad']));
        $encontrado = false;

        foreach ($enfermedades as $item) {
            if ($buscar == strtolower($item[0])) {
                echo "<h2>Resultado</h2>";
                echo "<p><b>Enfermedad:</b> {$item[0]}</p>";
                echo "<p><b>Recomendación:</b> {$item[1]}</p>";
                echo "<p><b>Días de descanso:</b> {$item[2]}</p>";
                $encontrado = true;
                break;
            }
        }

        if (!$encontrado) {
            echo "<h2>Resultado</h2>";
            echo "<p>La enfermedad ingresada no está registrada.</p>";
        }
    }
    ?>

</body>

</html>
