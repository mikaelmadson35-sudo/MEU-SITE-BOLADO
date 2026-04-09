<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Dia da Semana</title>
</head>
<body>

<h2>Digite um número de 1 a 7:</h2>

<form method="post">
    <input type="number" name="diaSemana" min="1" max="7" required>
    <button type="submit">Verificar</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $diaSemana = $_POST["diaSemana"];

    switch ($diaSemana) {
        case 1:
            echo "Hoje é segunda-feira.";
            break;
        case 2:
            echo "Hoje é terça-feira.";
            break;
        case 3:
            echo "Hoje é quarta-feira.";
            break;
        case 4:
            echo "Hoje é quinta-feira.";
            break;
        case 5:
            echo "Hoje é sexta-feira.";
            break;
        case 6:
            echo "Hoje é sábado.";
            break;
        case 7:
            echo "Hoje é domingo.";
            break;
        default:
            echo "Valor do dia da semana inválido.";
    }
}
?>

</body>
</html>