<html>


<head>
    <title>Contar letras </title>
</head>
<body>
    <h1>Contar letras </h1>

    <form method="get" action="">
        <label for="palabra">Ingrese una palabra:</label>
        <input type="text" name="palabra" id="palabra" placeholder="Ej: manzana" required />
        <input type="submit" value="Contar" />
    </form>

    <?php
    if (isset($_GET['palabra'])) {
        $palabra = $_GET['palabra'];
        $contador = substr_count($palabra, "a");

        echo "<h2>Resultado</h2>";
        echo "<p>La palabra <b>$palabra</b> contiene <b>$contador</b> letras 'a'.</p>";
    }
    ?>
</body>
</html>

        