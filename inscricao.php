<?php
// ============================================================
// Configurações do banco de dados (do .env)
// ============================================================
$dbHost = 'localhost';
$dbPort = '3306';
$dbUser = 'root';
$dbPass = '';
$dbName = 'meexes18_chipvale';

// ============================================================
// Mecanismo anti-robôs (não indexar no Google)
// ============================================================
header('X-Robots-Tag: noindex, nofollow');

// ============================================================
// Funções de validação
// ============================================================

/**
 * Valida um CPF (Cadastro de Pessoas Físicas)
 */
function validarCpf(string $cpf): bool
{
    $cpf = preg_replace('/[^0-9]/', '', $cpf);
    if (strlen($cpf) != 11) return false;
    if (preg_match('/(\d)\1{10}/', $cpf)) return false;

    for ($t = 9; $t < 11; $t++) {
        $d = 0;
        for ($c = 0; $c < $t; $c++) {
            $d += $cpf[$c] * (($t + 1) - $c);
        }
        $d = ((10 * $d) % 11) % 10;
        if ($cpf[$c] != $d) return false;
    }
    return true;
}

/**
 * Calcula a idade com base na data de nascimento
 */
function calcularIdade(string $dataNascimento): int
{
    $nasc = new DateTime($dataNascimento);
    $hoje = new DateTime();
    return $hoje->diff($nasc)->y;
}

// ============================================================
// Inicialização das variáveis
// ============================================================
$erros = [];
$nome = '';
$cpf = '';
$nasc = '';
$setor = '';
$checkbox = false;

// ============================================================
// Processamento do formulário (POST)
// ============================================================
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    $nome       = trim($_POST['nome'] ?? '');
    $cpf        = trim($_POST['cpf'] ?? '');
    $nasc       = trim($_POST['nasc'] ?? '');
    $setor      = trim($_POST['setor'] ?? '');
    $checkbox   = isset($_POST['apto']);

    if (empty($nome)) {
        $erros[] = 'O campo Nome é obrigatório.';
    }

    if (empty($cpf)) {
        $erros[] = 'O campo CPF é obrigatório.';
    } elseif (!validarCpf($cpf)) {
        $erros[] = 'O CPF informado não é válido.';
    }

    if (empty($nasc)) {
        $erros[] = 'A data de nascimento é obrigatória.';
    } else {
        $date = DateTime::createFromFormat('Y-m-d', $nasc);
        if (!$date || $date->format('Y-m-d') !== $nasc) {
            $erros[] = 'A data de nascimento é inválida.';
        } else {
            $idade = calcularIdade($nasc);
            if ($idade < 18) {
                $erros[] = 'É necessário ter pelo menos 18 anos para se inscrever.';
            }
        }
    }

    if (!$checkbox) {
        $erros[] = 'Você precisa afirmar que está apto para correr.';
    }

    if (empty($erros)) {
        try {
            $dsn = "mysql:host={$dbHost};port={$dbPort};dbname={$dbName};charset=utf8mb4";
            $pdo = new PDO($dsn, $dbUser, $dbPass, [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false,
            ]);

            $cpfNumerico = preg_replace('/[^0-9]/', '', $cpf);
            $cpfInt = (int) $cpfNumerico;

            $stmt = $pdo->prepare(
                "INSERT INTO bd_inscricao (nome, cpf, nasc, setor) VALUES (:nome, :cpf, :nasc, :setor)"
            );
            $stmt->execute([
                ':nome'  => $nome,
                ':cpf'   => $cpfInt,
                ':nasc'  => $nasc,
                ':setor' => $setor,
            ]);

            header('Location: index.php');
            exit;
        } catch (PDOException $e) {
            $erros[] = 'Erro ao salvar no banco de dados: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Inscrição Chipvale</title>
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
            max-width: 500px;
            width: 100%;
        }

        h1 {
            color: #175676;
            margin-bottom: 1.5rem;
            text-align: center;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        label {
            display: block;
            font-weight: bold;
            margin-bottom: .3rem;
        }

        input[type="text"],
        input[type="date"] {
            width: 100%;
            padding: .5rem;
            box-sizing: border-box;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        .checkbox-group {
            display: flex;
            align-items: center;
            gap: .5rem;
        }

        .checkbox-group label {
            margin-bottom: 0;
            font-weight: normal;
        }

        button {
            padding: .7rem 1.5rem;
            background-color: #175676;
            color: white;
            border: none;
            font-size: 1rem;
            cursor: pointer;
            border-radius: 5px;
            width: 100%;
        }

        .alert {
            padding: .8rem;
            margin-bottom: 1rem;
            border-radius: 4px;
        }

        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        .alert ul {
            margin: 0;
            padding-left: 1.2rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Formulário de inscrição da corrida Serra das Araras da CCR RioSP</h1>

        <?php if (!empty($erros)): ?>
            <div class="alert alert-error">
                <strong>Erros encontrados:</strong>
                <ul>
                    <?php foreach ($erros as $erro): ?>
                        <li><?= htmlspecialchars($erro) ?></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        <?php endif; ?>

        <form method="POST" novalidate>
            <div class="form-group">
                <label for="nome">Nome completo:</label>
                <input type="text" id="nome" name="nome" value="<?= htmlspecialchars($nome) ?>" maxlength="200" required>
            </div>

            <div class="form-group">
                <label for="cpf">CPF:</label>
                <input type="text" id="cpf" name="cpf" value="<?= htmlspecialchars($cpf) ?>" placeholder="000.000.000-00" maxlength="14" required>
            </div>

            <div class="form-group">
                <label for="nasc">Data de nascimento:</label>
                <input type="date" id="nasc" name="nasc" value="<?= htmlspecialchars($nasc) ?>" required>
            </div>

            <div class="form-group">
                <label for="setor">Setor (opcional):</label>
                <input type="text" id="setor" name="setor" value="<?= htmlspecialchars($setor) ?>" maxlength="200">
            </div>

            <div class="form-group checkbox-group">
                <input type="checkbox" id="apto" name="apto" <?= $checkbox ? 'checked' : '' ?>>
                <label for="apto">Afirmo que estou apto para correr</label>
            </div>

            <button type="submit">Enviar inscrição</button>
        </form>
    </div>
</body>
</html>