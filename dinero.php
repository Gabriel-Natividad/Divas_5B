<?php
$resultado = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $url = "https://open.er-api.com/v6/latest/USD";
    
    // Configuración de cURL
    $ch = curl_init();
    curl_setopt($ch, CURLOPT_URL, $url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_TIMEOUT, 10);
    $response = curl_exec($ch);
    curl_close($ch);
    
    $data = json_decode($response, true);
    
    if (isset($data['rates']['MXN'])) {
        $valor = $data['rates']['MXN'];
        $cantidad_usd = floatval($_POST['cantidad']);
        $cantidad_mxn = $cantidad_usd * $valor;

        $resultado = "<div class='result'>
                        <h2>Resultado:</h2>
                        <p><strong>$" . number_format($cantidad_usd, 2) . " USD</strong> equivale a 
                        <span class='highlight'>$" . number_format($cantidad_mxn, 2) . " MXN</span></p>
                      </div>";
    } else {
        $resultado = "<p style='color:red;'>Error al obtener el tipo de cambio.</p>";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conversor de Divisas</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f4f7f6;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            margin: 0;
        }
        .container {
            background: white;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }
        h1 { color: #2c3e50; margin-bottom: 1.5rem; }
        label { display: block; margin-bottom: 10px; color: #7f8c8d; }
        input[type="number"] {
            width: 80%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 6px;
            font-size: 1rem;
            margin-bottom: 1.5rem;
            outline: none;
            transition: border-color 0.3s;
        }
        input[type="number"]:focus { border-color: #3498db; }
        button {
            background-color: #3498db;
            color: white;
            border: none;
            padding: 12px 25px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: bold;
            transition: background 0.3s;
        }
        button:hover { background-color: #2980b9; }
        .result {
            margin-top: 2rem;
            padding-top: 1rem;
            border-top: 1px solid #eee;
        }
        .highlight {
            display: block;
            font-size: 1.5rem;
            color: #27ae60;
            font-weight: bold;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>Conversor USD a MXN</h1>
    <form method="post" action="">
        <label for="cantidad">Ingresa la cantidad en dólares:</label>
        <input type="number" id="cantidad" name="cantidad" step="0.01" placeholder="0.00" required>
        <br>
        <button type="submit">Convertir ahora</button>
    </form>

    <?php echo $resultado; ?>
</div>

</body>
</html>
