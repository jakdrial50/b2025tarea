<html>


<head>
    <title>Ejercicio 4 - Mayor numero</title>
</head>
<body>
    <h1>Encontrar el mayor numero</h1>

    <form method="get" action="">
        <label for="nums">Ingrese números separados por coma:</label>
        <input type="text" name="nums" id="nums" placeholder="Ej: 1,2,4,56,3,6" required />
        <input type="submit" value="Calcular" />
    </form>

    <?php
    if (isset($_GET['nums'])) {

        $nums = explode(",", $_GET['nums']);
        $i = 0;
        $mayor = (int)$nums[0]; 

        do {
            $num = (int)$nums[$i];
            if ($num > $mayor) {
                $mayor = $num;
            }
            $i++;
        } while ($i < count($nums));

        echo "<h2>Resultado</h2>";
        echo "<p>El mayor número de la lista es <b>$mayor</b>.</p>";
    }
    ?>
</body>
</html>
