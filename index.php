<?php
$resultado = "";
if (isset($_POST['codigo'])) {
    $codigoInput = $_POST['codigo'];
    // Guardamos la entrada para el motor semántico
    file_put_contents("temp.txt", $codigoInput);
    
    // Ejecutamos el nuevo motor semántico
    // El 2>&1 es vital para capturar errores de tipos o de declaración
    $resultado = shell_exec("semantico.exe < temp.txt 2>&1");
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Analizador Semántico - Midnight</title>
    <style>
        :root {
            --bg-dark: #0f172a;
            --card-bg: #1e293b;
            --accent: #f472b6; /* Un tono rosado/púrpura para diferenciar el Semántico */
            --text: #f1f5f9;
            --text-muted: #94a3b8;
            --success: #4ade80;
            --error: #f87171;
        }

        body {
            background-color: var(--bg-dark);
            color: var(--text);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            margin: 0;
            display: flex;
            flex-direction: column;
            align-items: center;
            min-height: 100vh;
        }

        header {
            text-align: center;
            padding: 40px 20px;
        }

        h1 {
            letter-spacing: 5px;
            text-transform: uppercase;
            color: var(--accent);
            margin: 0;
        }

        .container {
            width: 90%;
            max-width: 1000px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            padding: 20px;
        }

        textarea {
            width: 100%;
            height: 400px;
            background: var(--card-bg);
            color: var(--accent);
            border: 2px solid #334155;
            border-radius: 12px;
            padding: 15px;
            font-family: 'Consolas', monospace;
            font-size: 16px;
            resize: none;
            box-sizing: border-box;
        }

        .output-panel {
            background: var(--card-bg);
            border: 2px solid #334155;
            border-radius: 12px;
            padding: 15px;
            overflow-y: auto;
            height: 400px;
            box-sizing: border-box;
        }

        button {
            grid-column: span 2;
            padding: 15px;
            border-radius: 12px;
            border: none;
            background: var(--accent);
            color: var(--bg-dark);
            font-weight: bold;
            font-size: 18px;
            cursor: pointer;
            transition: 0.3s;
        }

        button:hover {
            filter: brightness(1.2);
            transform: translateY(-2px);
        }

        /* Estilos para la lógica Semántica */
        .success {
            color: var(--success);
            background: rgba(74, 222, 128, 0.1);
            padding: 12px;
            border-left: 4px solid var(--success);
            margin-bottom: 10px;
            border-radius: 4px;
            font-size: 14px;
        }

        .error {
            color: var(--error);
            background: rgba(248, 113, 113, 0.1);
            padding: 12px;
            border-left: 4px solid var(--error);
            margin-bottom: 10px;
            border-radius: 4px;
            font-size: 14px;
        }
    </style>
</head>
<body>

<header>
    <h1>A n a l i z a d o r _ S e m á n t i c o</h1>
    <p style="color: var(--text-muted)">Ingeniería de Software - Fase de Validación Lógica y Tabla de Símbolos</p>
</header>

<form class="container" method="POST">
    <textarea name="codigo" placeholder="Ejemplo Semántico:&#10;int x;&#10;x = 5;&#10;y = 10; // Esto dará error semántico"><?php echo isset($_POST['codigo']) ? htmlspecialchars($_POST['codigo']) : ''; ?></textarea>
    
    <div class="output-panel">
        <h3 style="color: var(--text-muted); margin-top: 0;">Análisis de Tabla de Símbolos:</h3>
        <?php echo $resultado; ?>
    </div>

    <button type="submit">V A L I D A R _ L Ó G I C A</button>
</form>

</body>
</html>