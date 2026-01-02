<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Ranking dos Programadores 🏆</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
<div class="container">
    <h1>🏆 Ranking dos Programadores</h1>

    <?php
    if (file_exists("ranking.txt")) {
        $linhas = file("ranking.txt", FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
        if (count($linhas) > 0) {
            echo "<ol>";
            foreach ($linhas as $linha) {
                echo "<li>" . htmlspecialchars($linha) . "</li>";
            }
            echo "</ol>";
        } else {
            echo "<p>Ainda não há registros no ranking.</p>";
        }
    } else {
        echo "<p>Ainda não há registros no ranking.</p>";
    }
    ?>

    <button onclick="window.location.href='../jog0/jog0.php'">🔙 Voltar ao Jogo</button>
</div>
</body>
</html>