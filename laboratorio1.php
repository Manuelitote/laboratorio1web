<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Laboratorio 1 - PHP</title>
    <style>
        /* ======== ESTILOS GENERALES ======== */
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        h1, h2 {
            text-align: center;
            color: #333;
        }
        .container {
            max-width: 500px;
            background: #fff;
            padding: 20px;
            margin: 20px auto;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        label {
            font-weight: bold;
        }
        input[type="number"], input[type="submit"] {
            width: 100%;
            padding: 10px;
            margin-top: 5px;
            margin-bottom: 15px;
            border: 1px solid #ccc;
            border-radius: 5px;
            font-size: 16px;
        }
        input[type="submit"] {
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
        }
        input[type="submit"]:hover {
            background-color: #0056b3;
        }
        .resultado {
            background: #e8f5e9;
            padding: 10px;
            border: 1px solid #4caf50;
            border-radius: 5px;
            margin-top: 10px;
            font-size: 18px;
            color: #2e7d32;
            text-align: center;
        }
    </style>
</head>
<body>

    <h1>Laboratorio 1 - Manuel Campos</h1>

    <!-- ======== PROBLEMA 1: Pulgadas a Centímetros ======== -->
    <div class="container">
        <h2>Conversor de Pulgadas a Centímetros</h2>
        <form method="post">
            <label for="pulgadas">Ingrese la cantidad en pulgadas:</label>
            <input type="number" step="0.01" name="pulgadas" id="pulgadas" required>
            <input type="submit" name="convertir" value="Convertir">
        </form>

        <?php
        if (isset($_POST['convertir'])) {
            $pulgadas = $_POST['pulgadas'];
            $centimetros = $pulgadas * 2.54;

            echo "<div class='resultado'>
                    $pulgadas pulgadas equivalen a <strong>$centimetros</strong> centímetros.
                  </div>";
        }
        ?>
    </div>

    <!-- ======== PROBLEMA 2: Área y Perímetro de un Círculo ======== -->
    <div class="container">
        <h2>Área y Perímetro de un Círculo</h2>
        <form method="post">
            <label for="radio">Ingrese el radio del círculo:</label>
            <input type="number" step="0.01" name="radio" id="radio" required>
            <input type="submit" name="calcular" value="Calcular">
        </form>

        <?php
        if (isset($_POST['calcular'])) {
            $radio = $_POST['radio'];
            $pi = 3.14;

            $area = $pi * pow($radio, 2);
            $perimetro = 2 * $pi * $radio;

            echo "<div class='resultado'>
                    <p>Radio ingresado: <strong>$radio</strong></p>
                    <p>Área del círculo: <strong>$area</strong></p>
                    <p>Perímetro del círculo: <strong>$perimetro</strong></p>
                  </div>";
        }
        ?>
    </div>

</body>
</html>
