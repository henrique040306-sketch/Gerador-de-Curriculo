<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nome = htmlspecialchars($_POST['nome']);
    $dataNascimento = $_POST['data_nascimento'];
    $telefone = htmlspecialchars($_POST['telefone']);
    $email = htmlspecialchars($_POST['email']);
    $endereco = htmlspecialchars($_POST['endereco']);
    $objetivo = htmlspecialchars($_POST['objetivo']);
    $habilidades = htmlspecialchars($_POST['habilidades']);

    $educacao = $_POST['educacao'] ?? [];
    $experiencia = $_POST['experiencia'] ?? [];
    $referencia = $_POST['referencia'] ?? [];

    $idade = '';
    if (!empty($dataNascimento)) {
        $dob = new DateTime($dataNascimento);
        $today = new DateTime();
        $idade = $today->diff($dob)->y;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Currículo Gerado</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container py-4">
    <div class="d-flex justify-content-between mb-3">
        <h1>Currículo de <?php echo $nome; ?></h1>
        <button class="btn btn-primary" onclick="window.print()">Imprimir / Salvar PDF</button>
    </div>
    <p><strong>Idade:</strong> <?php echo $idade; ?> anos</p>
    <p><strong>Telefone:</strong> <?php echo $telefone; ?></p>
    <p><strong>Email:</strong> <?php echo $email; ?></p>
    <p><strong>Endereço:</strong> <?php echo $endereco; ?></p>
    <hr>
    <h4>Objetivo</h4>
    <p><?php echo nl2br($objetivo); ?></p>
    <h4>Formação Acadêmica</h4>
    <?php foreach ($educacao as $e): ?>
        <p><?php echo $e['curso'] . ' - ' . $e['instituicao'] . ' (' . $e['inicio'] . ' - ' . $e['fim'] . ')'; ?></p>
    <?php endforeach; ?>
    <h4>Experiência Profissional</h4>
    <?php foreach ($experiencia as $exp): ?>
        <p><strong><?php echo $exp['cargo']; ?></strong> - <?php echo $exp['empresa']; ?> (<?php echo $exp['inicio']; ?> - <?php echo $exp['fim']; ?>)</p>
        <p><?php echo nl2br($exp['descricao']); ?></p>
    <?php endforeach; ?>
    <h4>Habilidades</h4>
    <p><?php echo $habilidades; ?></p>
    <h4>Referências</h4>
    <?php foreach ($referencia as $ref): ?>
        <p><?php echo $ref['nome'] . ' - ' . $ref['empresa'] . ' - ' . $ref['contato']; ?></p>
    <?php endforeach; ?>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
