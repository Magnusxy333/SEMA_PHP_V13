<?php
session_start();
// O arquivo está em /html/sub_links/, então precisa subir dois níveis para a raiz do projeto.
include '../../server.php'; 

// 1. VERIFICAR AUTENTICAÇÃO E PERMISSÃO DE ADM
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true || $_SESSION['username'] !== 'soyADM') {
    header('Location: ../../index.php?error=access_denied');
    exit;
}

// 2. OBTER OS DADOS PARA CONFIRMAÇÃO
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header('Location: ../listagemAdm.php?error=no_id');
    exit;
}

$id_usuario_edicao = (int) $_GET['id']; 
$page_redirect = isset($_GET['page']) ? (int) $_GET['page'] : 1; 

// 3. CONSULTAR OS DADOS DO USUÁRIO NO BANCO
$query = "SELECT username FROM tb_register WHERE id = '$id_usuario_edicao'";
$resultado = mysql_query($query);

if (!$resultado || mysql_num_rows($resultado) == 0) {
    header('Location: ../listagemAdm.php?error=user_not_found');
    exit;
}

$linha = mysql_fetch_assoc($resultado); 
$username_a_excluir = htmlspecialchars($linha['username']);

// 4. IMPEDIR QUE O ADM EXCLUA A PRÓPRIA CONTA
if ($_SESSION['username'] === $username_a_excluir) {
    $error_message = urlencode("Você não pode excluir a sua própria conta de ADM!");
    header("Location: ../listagemAdm.php?error={$error_message}&page={$page_redirect}");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Confirmar Exclusão</title>
    <link rel="icon" href="../../images/icon-site.png">
    <link rel="stylesheet" href="../../css/deleteUserConfirm.css">  
</head>
<body>
  <div class="main">

    <div class="main-content">
      <h2>ATENÇÃO: CONFIRMAR EXCLUSÃO</h2>
      <p>Você tem certeza que deseja **EXCLUIR** permanentemente a conta de usuário:</p>
      <h3><?php echo $username_a_excluir; ?> (ID: <?php echo $id_usuario_edicao; ?>)</h3>
      <p>Esta ação é irreversível.</p>
      
      <div class="delete-container-buttons">

        <a href="../listagemAdm.php?page=1">
    <button class="back-button" type="button">
        Não, Voltar para a Listagem
    </button>
</a>

        <a class="yes-button" href="deleteUser.php?id=<?php echo $id_usuario_edicao; ?>&page=<?php echo $page_redirect; ?>" >
          <button class="confirm-button">
            Sim, Excluir Definitivamente
          </button>             
        </a>
        
      </div>
    </div>
  </div>

  <script>
    function voltarParaListagem(pagina) {
        // Monta o caminho de volta para a listagem (Um nível acima)
        var url = "../listagemAdm.php?page=" + pagina;
        
        // Redireciona o navegador para a URL
        window.location.href = url;
    }
  </script>
    
</body>
</html>