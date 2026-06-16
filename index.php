<?php
// Mecanismo anti-robôs
header('X-Robots-Tag: noindex, nofollow');
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Corrida Serra das Araras - CCR RioSP</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            color: #333;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            padding: 1.5rem;
        }

        .container {
            max-width: 600px;
            width: 100%;
            text-align: center;
        }

        h1 {
            color: #175676;
            margin-bottom: 0.5rem;
        }

        .subtitle {
            color: #555;
            margin-bottom: 2rem;
        }

        .intro {
            margin: 0 0 2rem 0;
            line-height: 1.6;
            text-align: left;
            background: #fff;
            padding: 1.5rem;
            border-radius: 8px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .buttons {
            display: flex;
            gap: 1rem;
            justify-content: center;
            flex-wrap: wrap;
        }

        .btn {
            display: inline-block;
            padding: 0.8rem 1.8rem;
            background-color: #175676;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 1rem;
            font-weight: bold;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s;
        }

        .btn-disabled {
            background-color: #aaa;
            cursor: not-allowed;
            pointer-events: none; /* desabilita o clique */
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Corrida Serra das Araras</h1>
        <p class="subtitle">CCR RioSP</p>

        <div class="intro">
            <h2>Sobre o evento</h2>
            <p>
                Lorem ipsum dolor sit amet, consectetur adipiscing elit. Vivamus lacinia odio vitae vestibulum.
                Donec in efficitur leo. Maecenas pulvinar, quam vel gravida fermentum, justo ligula convallis
                tortor, a tincidunt nisi elit ut purus. Suspendisse potenti. Nulla facilisi. Quisque vel
                fermentum erat. Curabitur non nunc velit. Integer nec arcu ac nisi facilisis tincidunt.
                (Texto introdutório a ser definido.)
            </p>
        </div>

        <div class="buttons">
            <a href="inscricao.php" class="btn">Inscreva-se</a>
            <a href="#" class="btn btn-disabled" aria-disabled="true">Consultar Inscrição</a>
        </div>
    </div>
</body>
</html>