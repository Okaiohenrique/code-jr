<?php
if (isset($_POST["nome"]) && isset($_POST["score"])) {
    $nome = strip_tags($_POST["nome"]);
    $score = intval($_POST["score"]);

    $linha = $nome . " - " . $score . " acertos\n";

    file_put_contents("ranking.txt", $linha, FILE_APPEND);
}

header("Location: ranking.php");
exit;
?>