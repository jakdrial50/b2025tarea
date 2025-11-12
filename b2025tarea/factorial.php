<html>


<head>
    <title>Factorial </title>
</head>
<body>
    <h1>Calcular factorial</h1>

    <form method="get" action="">
        <label for="n">Ingrese un número:</label>
        <input type="number" name="n" id="n" min="0" required />
        <input type="submit" value="Calcular" />
    </form>

    <?php
    if (isset($_GET['n'])) {
        $n = (int)$_GET['n'];
        $factorial = 1;

        if ($n == 0) {
            $factorial = 1;
        } else {
            $i = 1;
            do {
                $factorial *= $i;
                $i++;
            } while ($i <= $n);
        }

        echo "<h2>Resultado</h2>";
        echo "<p>El factorial de <b>$n</b> es <b>$factorial</b>.</p>";
    }
    ?>
</body>
</html>
