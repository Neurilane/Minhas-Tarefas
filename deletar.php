<?php
include('conexao.php');

if (isset($_GET['id'])) {
    $id = $_GET['id'];

    // Confirma se o ID existe antes de excluir
    $check = $conexao->query("SELECT * FROM tarefas WHERE id = $id");
    if ($check->num_rows == 0) {
        echo "<script>
                alert('Tarefa não encontrada!');
                window.location.href = 'index.php';
              </script>";
        exit;
    }

    // Exclui a tarefa
    $sql = "DELETE FROM tarefas WHERE id=$id";

    if ($conexao->query($sql)) {
        echo "<script>
                alert('Tarefa excluída com sucesso! 💗');
                window.location.href = 'index.php';
              </script>";
        exit;
    } else {
        echo "<script>
                alert('Erro ao excluir a tarefa. 😢');
                window.location.href = 'index.php';
              </script>";
        exit;
    }
} else {
    // Caso alguém acesse deletar.php sem ID
    echo "<script>
            alert('Nenhuma tarefa selecionada.');
            window.location.href = 'index.php';
          </script>";
    exit;
}
?>
