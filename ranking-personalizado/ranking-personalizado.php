<?php
require_once("includes/conexao.php");

// Ranking do curso específico
$curso_id = 2; // ID do curso "Back-End Intermediário"
$queryCurso = "
    SELECT u.nome, r.pontos, r.data_jogo
    FROM ranking r
    JOIN usuarios u ON r.usuario_id = u.id
    WHERE u.curso_id = ?
    ORDER BY r.pontos DESC, r.data_jogo ASC
    LIMIT 10
";
$stmtCurso = $conn->prepare($queryCurso);
$stmtCurso->bind_param("i", $curso_id);
$stmtCurso->execute();
$resultCurso = $stmtCurso->get_result();

// Ranking da semana
$querySemana = "
    SELECT u.nome, r.pontos, r.data_jogo
    FROM ranking r
    JOIN usuarios u ON r.usuario_id = u.id
    WHERE YEARWEEK(r.data_jogo, 1) = YEARWEEK(NOW(), 1)
    ORDER BY r.pontos DESC
    LIMIT 10
";
$resultSemana = $conn->query($querySemana);

// Ranking do mês
$queryMes = "
    SELECT u.nome, r.pontos, r.data_jogo
    FROM ranking r
    JOIN usuarios u ON r.usuario_id = u.id
    WHERE MONTH(r.data_jogo) = MONTH(NOW()) AND YEAR(r.data_jogo) = YEAR(NOW())
    ORDER BY r.pontos DESC
    LIMIT 10
";
$resultMes = $conn->query($queryMes);
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Ranking Personalizado</title>
    <link rel="stylesheet" href="../css/jog0.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Lilita+One&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <h1>🏆 Rankings Personalizados</h1>

        <h2>🎓 Ranking - Back-End Intermediário</h2>
        <table border="1">
            <tr><th>#</th><th>Nome</th><th>Pontos</th><th>Data</th></tr>
            <?php $pos = 1; while ($row = $resultCurso->fetch_assoc()): ?>
                <tr>
                    <td><?= $pos++ ?></td>
                    <td><?= htmlspecialchars($row['nome']) ?></td>
                    <td><?= $row['pontos'] ?></td>
                    <td><?= date("d/m/Y", strtotime($row['data_jogo'])) ?></td>
                </tr>
            <?php endwhile; ?>
        </table>

        <h2>📅 Ranking da Semana</h2>
        <table border="1">
            <tr><th>#</th><th>Nome</th><th>Pontos</th><th>Data</th></tr>
            <?php $pos = 1; while ($row = $resultSemana->fetch_assoc()): ?>
                <tr>
                    <td><?= $pos++ ?></td>
                    <td><?= htmlspecialchars($row['nome']) ?></td>
                    <td><?= $row['pontos'] ?></td>
                    <td><?= date("d/m/Y", strtotime($row['data_jogo'])) ?></td>
                </tr>
            <?php endwhile; ?>
        </table>

        <h2>📆 Ranking do Mês</h2>
        <table border="1">
            <tr><th>#</th><th>Nome</th><th>Pontos</th><th>Data</th></tr>
            <?php $pos = 1; while ($row = $resultMes->fetch_assoc()): ?>
                <tr>
                    <td><?= $pos++ ?></td>
                    <td><?= htmlspecialchars($row['nome']) ?></td>
                    <td><?= $row['pontos'] ?></td>
                    <td><?= date("d/m/Y", strtotime($row['data_jogo'])) ?></td>
                </tr>
            <?php endwhile; ?>
        </table>

        <br><button onclick="window.location.href='../jog0/jog0.php'">Voltar ao Jogo</button>
    </div>
</body>
</html>
