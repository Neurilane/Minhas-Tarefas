<?php
include('conexao.php');
$sql = "SELECT * FROM tarefas ORDER BY data_vencimento ASC";
$resultado = $conexao->query($sql);
?>
<!DOCTYPE html>
<html lang="pt-br">
<head>
  <meta charset="UTF-8">
  <title>🌸 Minhas Tarefas</title>
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
  <div class="container">
    <h1>🌸 Minhas Tarefas</h1>
    <a href="criar.php" class="btn-add">➕ Nova Tarefa</a>

    <table>
      <tr>
        <th>Título</th>
        <th>Descrição</th>
        <th>Vencimento</th>
        <th>Prioridade</th>
        <th>Status</th>
        <th>Ações</th>
      </tr>

      <?php while ($tarefa = $resultado->fetch_assoc()) { ?>
        <tr>
          <td><?= htmlspecialchars($tarefa['titulo']) ?></td>
          <td><?= htmlspecialchars($tarefa['descricao']) ?></td>
          <td><?= date('d/m/Y', strtotime($tarefa['data_vencimento'])) ?></td>
          <td><?= ucfirst($tarefa['prioridade']) ?></td>
          <td><?= ucfirst($tarefa['status']) ?></td>
          <td>
            <a href="editar.php?id=<?= $tarefa['id'] ?>" class="btn-edit" title="Editar">✏️</a>
            <a href="deletar.php?id=<?= $tarefa['id'] ?>" class="btn-delete" onclick="return confirm('Deseja realmente excluir esta tarefa?')" title="Excluir">🗑️</a>
          </td>
        </tr>
      <?php } ?>
    </table>

  </div> <!-- Fim da container -->

  <!-- Rodapé -->
  <footer class="footer">
    <p>© 2025 Minhas Tarefas. Todos os direitos reservados.</p>
  </footer>

</body>
</html>
