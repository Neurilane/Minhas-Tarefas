<?php
include('conexao.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $titulo = $_POST['titulo'];
    $descricao = $_POST['descricao'];
    $data_vencimento = $_POST['data_vencimento'];
    $prioridade = $_POST['prioridade'];

    $sql = "INSERT INTO tarefas (titulo, descricao, data_vencimento, prioridade)
            VALUES ('$titulo', '$descricao', '$data_vencimento', '$prioridade')";
    
    if ($conexao->query($sql)) {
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
  <title>Nova Tarefa</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="container">
    <h1>🌷 Nova Tarefa</h1>

    <form method="POST">
      <label>Título</label>
      <input type="text" name="titulo" placeholder="Digite o título da tarefa" required>

      <label>Descrição</label>
      <textarea name="descricao" placeholder="Descreva sua tarefa" required></textarea>

      <label>Data de Vencimento</label>
      <input type="date" name="data_vencimento" required>

      <label>Prioridade</label>
      <select name="prioridade" required>
        <option value="baixa">Baixa</option>
        <option value="média">Média</option>
        <option value="alta">Alta</option>
      </select>

      <button type="submit">💾 Salvar</button>
      <a href="index.php" class="btn-delete">⬅️ Voltar</a>
    </form>
  </div>
</body>
</html>
