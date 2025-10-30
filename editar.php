<?php
include('conexao.php');
$id = $_GET['id'];
$sql = "SELECT * FROM tarefas WHERE id=$id";
$resultado = $conexao->query($sql);
$tarefa = $resultado->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = $_POST['titulo'];
    $descricao = $_POST['descricao'];
    $data_vencimento = $_POST['data_vencimento'];
    $prioridade = $_POST['prioridade'];
    $status = $_POST['status'];

    $sql_update = "UPDATE tarefas SET 
                   titulo='$titulo',
                   descricao='$descricao',
                   data_vencimento='$data_vencimento',
                   prioridade='$prioridade',
                   status='$status'
                   WHERE id=$id";

    if ($conexao->query($sql_update)) {
        header("Location: index.php");
        exit;
    } else {
        echo "Erro: " . $conexao->error;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>Editar Tarefa</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="container">
    <h1>💗 Editar Tarefa</h1>

    <form method="POST">
      <label>Título</label>
      <input type="text" name="titulo" value="<?= htmlspecialchars($tarefa['titulo']) ?>" required>

      <label>Descrição</label>
      <textarea name="descricao" required><?= htmlspecialchars($tarefa['descricao']) ?></textarea>

      <label>Data de Vencimento</label>
      <input type="date" name="data_vencimento" value="<?= $tarefa['data_vencimento'] ?>" required>

      <label>Prioridade</label>
      <select name="prioridade">
        <option <?= $tarefa['prioridade']=='baixa'?'selected':'' ?> value="baixa">Baixa</option>
        <option <?= $tarefa['prioridade']=='média'?'selected':'' ?> value="média">Média</option>
        <option <?= $tarefa['prioridade']=='alta'?'selected':'' ?> value="alta">Alta</option>
      </select>

      <label>Status</label>
      <select name="status">
        <option <?= $tarefa['status']=='pendente'?'selected':'' ?> value="pendente">Pendente</option>
        <option <?= $tarefa['status']=='em andamento'?'selected':'' ?> value="em andamento">Em andamento</option>
        <option <?= $tarefa['status']=='concluída'?'selected':'' ?> value="concluída">Concluída</option>
      </select>

      <button type="submit">💾 Salvar Alterações</button>
      <a href="index.php" class="btn-delete">⬅️ Voltar</a>
    </form>
  </div>
</body>
</html>
