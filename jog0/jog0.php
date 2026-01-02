<?php
$score = 0;
$mensagemFinal = "";
$exibirQuiz = true;
$mostrarRanking = false;

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["q1"])) {
    $respostas = [
        "q1" => "echo",
        "q2" => "$",
        "q3" => "server-side"
    ];

    foreach ($respostas as $pergunta => $correta) {
        if (isset($_POST[$pergunta]) && $_POST[$pergunta] == $correta) {
            $score++;
        }
    }

    $exibirQuiz = false;
} elseif ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST["nome"])) {
    // Salvar no banco
    $nome = $_POST["nome"];
    $pontos = intval($_POST["pontos"]);

    require_once("conexao.php");

    $stmt = $conn->prepare("INSERT INTO ranking (nome, pontos) VALUES (?, ?)");
    $stmt->bind_param("si", $nome, $pontos);
    $stmt->execute();
    $stmt->close();
    // $conn->close();

    $score = $pontos;
    $exibirQuiz = false;
    $mostrarRanking = true;
}
?>
<!DOCTYPE html>
<html lang="pt-BR">

<head>
    <meta charset="UTF-8">
    <title>Desafio do Programador 👩‍💻👨‍💻</title>
    <link rel="stylesheet" href="css/jog0.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lilita+One&display=swap" rel="stylesheet">
</head>

<body>

    <header>
        <nav class="navbar">
            <div class="logo"><a href="../index.php">CODE-JR</a></div>
            <button class="hamburger" id="hamburger">
                <span class="bar"></span>
                <span class="bar"></span>
                <span class="bar"></span>
            </button>
            <ul class="nav-links" id="nav-links">
                <li><a href="../area-do-aluno/area-do-aluno.php">Voltar</a></li>
                <li><a href="../logout/logout.php">Sair</a></li>
            </ul>
        </nav>
    </header>

    <div class="container">
        <h1>🚀 Desafio do Programador</h1>
        <p>Mostre que você entende de programação! Responda as perguntas:</p>

        <?php if ($exibirQuiz): ?>
            <form method="post" id="quizForm">
                <div class="pergunta">
                    <h2>Qual comando usamos para exibir algo na tela no PHP?</h2>
                    <button type="button" class="resposta" data-resposta="print">🖨 print</button>
                    <button type="button" class="resposta" data-resposta="echo">💬 echo</button>
                    <button type="button" class="resposta" data-resposta="mostrar">👀 mostrar</button>
                    <input type="hidden" name="q1">
                </div>

                <div class="pergunta">
                    <h2>Qual símbolo usamos para declarar variáveis no PHP?</h2>
                    <button type="button" class="resposta" data-resposta="#">#</button>
                    <button type="button" class="resposta" data-resposta="$">$</button>
                    <button type="button" class="resposta" data-resposta="@">@</button>
                    <input type="hidden" name="q2">
                </div>

                <div class="pergunta">
                    <h2>PHP é uma linguagem:</h2>
                    <button type="button" class="resposta" data-resposta="client-side">🌐 Executada no cliente</button>
                    <button type="button" class="resposta" data-resposta="server-side">🖥 Executada no servidor</button>
                    <button type="button" class="resposta" data-resposta="desktop">🖱 Só para desktop</button>
                    <input type="hidden" name="q3">
                </div>

                <button type="submit" class="enviar">🎯 Enviar Respostas</button>
            </form>
        <?php else: ?>
            <div class="resultado">
                <?php if (!$mostrarRanking): ?>
                    <?php
                    if ($score == 3) {
                        $mensagemFinal = "🎉 Parabéns, você é um programador(a) em ascensão!";
                    } elseif ($score == 2) {
                        $mensagemFinal = "👍 Muito bom! Você já entende o básico.";
                    } else {
                        $mensagemFinal = "💡 Vamos praticar mais e tentar de novo!";
                    }
                    ?>
                    <h2><?= $mensagemFinal ?></h2>
                    <p>Você acertou <?= $score ?> de 3 perguntas.</p>
                    <form method="post">
                        <input type="hidden" name="pontos" value="<?= $score ?>">
                        <label for="nome">Digite seu nome para entrar no ranking:</label><br>
                        <input type="text" name="nome" id="nome" required>
                        <button type="submit">Salvar no Ranking</button>
                    </form>
                <?php else: ?>
                    <h2>🏆 Ranking dos Jogadores</h2>
                    <table border="1" cellpadding="10">
                        <tr>
                            <th>Posição</th>
                            <th>Nome</th>
                            <th>Pontos</th>
                            <th>Data</th>
                        </tr>
                        <?php
                        require_once("conexao.php");
                        $resultado = $conn->query("SELECT nome, pontos, data_jogo FROM ranking ORDER BY pontos DESC, data_jogo ASC LIMIT 10");
                        $pos = 1;
                        while ($row = $resultado->fetch_assoc()):
                        ?>
                            <tr>
                                <td><?= $pos++ ?></td>
                                <td><?= htmlspecialchars($row["nome"]) ?></td>
                                <td><?= $row["pontos"] ?></td>
                                <td><?= date("d/m/Y H:i", strtotime($row["data_jogo"])) ?></td>
                            </tr>
                        <?php endwhile;
                        $conn->close(); ?>
                    </table>
                    <br>
                    <button onclick="window.location.href='jog0.php'">🔁 Jogar Novamente</button>
                <?php endif; ?>
            </div>
        <?php endif; ?>
    </div>

    <script src="../js/script.js"></script>
</body>

</html>