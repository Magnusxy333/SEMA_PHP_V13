<?php
$questoes = [
    1 => [
        'pergunta' => 'O que fazer caso a panela com óleo pegue fogo?',
        'opcoes' => [
            'A' => 'Jogar água',
            'B' => 'Abafar com um pano ou tampa',
            'C' => 'Sair correndo',
            'D' => 'Esperar esfriar'
        ],
        'correta' => 'B'
    ],
    2 => [
        'pergunta' => 'O que fazer caso sinta cheiro de gás em casa?',
        'opcoes' => [
            'A' => 'Abrir janelas e verificar o botijão',
            'B' => 'Acender um fósforo para verificar o vazamento',
            'C' => 'Ligar o exaustor para ventilar rapidamente',
            'D' => 'Esperar o cheiro passar sozinho'
        ],
        'correta' => 'A'
    ],
    3 => [
        'pergunta' => 'O que fazer se alguém levar um choque elétrico?',
        'opcoes' => [
            'A' => 'Tocar na pessoa para puxá-la imediatamente',
            'B' => 'Desligar a fonte de energia antes de ajudar',
            'C' => 'Jogar um balde de água na pessoa',
            'D' => 'Usar um objeto metálico para afastá-la'
        ],
        'correta' => 'B'
    ],
    4 => [
        'pergunta' => 'O que fazer em caso de incêndio em casa?',
        'opcoes' => [
            'A' => 'Tentar apagar tudo sozinho com baldes de água',
            'B' => 'Sair imediatamente e chamar os bombeiros (193)',
            'C' => 'Pegar todos os objetos de valor antes de sair',
            'D' => 'Abrir todas as janelas para ventilar o fogo'
        ],
        'correta' => 'B'
    ],
    5 => [
        'pergunta' => 'O que fazer se uma pessoa se engasgar e não conseguir respirar?',
        'opcoes' => [
            'A' => 'Dar tapas nas costas e realizar a manobra de Heimlich',
            'B' => 'Oferecer água para tentar desengasgar',
            'C' => 'Levantar os braços da pessoa acima da cabeça',
            'D' => 'Colocar o dedo na garganta para forçar o objeto a sair'
        ],
        'correta' => 'A'
    ],
    6 => [
        'pergunta' => 'O que fazer se houver alagamento na rua?',
        'opcoes' => [
            'A' => 'Entrar na água para atravessar rapidamente',
            'B' => 'Evitar áreas alagadas e buscar abrigo seguro em local alto',
            'C' => 'Seguir outros carros que estão atravessando',
            'D' => 'Parar o carro e esperar a água baixar dentro dele'
        ],
        'correta' => 'B'
    ],
    7 => [
        'pergunta' => 'O que fazer em caso de queimadura leve?',
        'opcoes' => [
            'A' => 'Passar manteiga ou pasta de dente',
            'B' => 'Lavar com água corrente fria e cobrir levemente com gaze estéril',
            'C' => 'Furar as bolhas que aparecerem na pele',
            'D' => 'Cobrir a área imediatamente com algodão'
        ],
        'correta' => 'B'
    ],
    8 => [
        'pergunta' => 'O que fazer durante um terremoto (se estiver em um prédio)?',
        'opcoes' => [
            'A' => 'Correr para a rua imediatamente',
            'B' => 'Se abrigar debaixo de uma mesa resistente ou junto a uma parede interna',
            'C' => 'Ficar perto de janelas e objetos de vidro',
            'D' => 'Usar o elevador para descer rapidamente'
        ],
        'correta' => 'B'
    ],
    9 => [
        'pergunta' => 'O que fazer se uma pessoa desmaiar?',
        'opcoes' => [
            'A' => 'Deitar a pessoa e elevar suas pernas acima do nível do coração',
            'B' => 'Dar tapas no rosto ou chacoalhar para que ela acorde',
            'C' => 'Fazer a pessoa beber café ou água açucarada imediatamente',
            'D' => 'Levantar a pessoa e fazê-la caminhar'
        ],
        'correta' => 'A'
    ],
    10 => [
        'pergunta' => 'O que fazer se encontrar um fio elétrico caído na rua?',
        'opcoes' => [
            'A' => 'Tentar afastar o fio com um pedaço de pau seco',
            'B' => 'Manter distância e avisar imediatamente as autoridades competentes',
            'C' => 'Jogar água para dissipar a eletricidade',
            'D' => 'Avisar as pessoas que passarem perto para pisarem devagar'
        ],
        'correta' => 'B'
    ],
];
 
$resultado = null;
$pontuacao = 0;
 
// Verifica se o formulário foi enviado
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   
    // LINHA 21 CORRIGIDA: Usa isset() e operador ternário (PHP 5.4 compatível)
    $respostas_usuario = isset($_POST['resposta']) ? $_POST['resposta'] : array();
   
    $total_questoes = count($questoes);
   
    foreach ($questoes as $num => $dados) {
        // LINHA 36 CORRIGIDA: Usa isset() e operador ternário
        $resposta_usuario = isset($respostas_usuario[$num]) ? $respostas_usuario[$num] : null;
 
        if ($resposta_usuario === $dados['correta']) {
            $pontuacao++;
        }
    }
   
    $resultado = "Você acertou ({$pontuacao}) de ({$total_questoes}) questões! (" . round(($pontuacao / $total_questoes) * 100) . "%)";
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quiz de Segurança e Primeiros Socorros</title>
	<link rel="stylesheet" href="styles/mobile.css">
    <link rel="stylesheet" href="../css/challengeForm.css">
	<link rel="icon" href="../images/icon-site.png">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>

    <div class="header">
      <div class="left">
        <a href="../index.php">
          <img class="icon" src="../images/sema.png" alt="icon">
        </a>
      </div>

      <div class="right">
        <a class="areas-text" href="../index.php">                    
          <i class="fas fa-house-user"></i>                   
          HOME                     
        </a>

        <a class="areas-text" href="location.php">
          <i class="fas fa-map-marker-alt"></i>
          LOCALIZAÇÃO
        </a>

        <a class="areas-text" href="orientations.php">
          <i class="fas fa-book-open"></i>
          ORIENTAÇÕES
        </a>

        <a class="areas-text" href="contacts.php">
          <i class="fas fa-phone-alt"></i>
          CONTATOS
        </a>

        <?php if (isset($_SESSION['loggedin']) && $_SESSION['loggedin'] === true): ?>
          <a class="areas-text" href="profile.php">
            <?php if ($profile_photo_url !== null): ?>
              <img 
                src="<?php echo htmlspecialchars($profile_photo_url); ?>" 
                alt="Foto de Perfil" 
                <?php echo $img_style_header; ?>
              >
            <?php else: ?>
              <i class="fas fa-user-circle"></i>
            <?php endif; ?>
            PERFIL
          </a> 
        </div>
        <?php else: ?>
          <a class="areas-text" href="login.php">
            <i class='fas fa-sign-in-alt' id="login-size"></i>
          </a>
        <?php endif; ?>
      </div>
    </div>  
  
    <!---------------------------------->
	<div class="main">
		<div class="container">
        <h1>🚨 Quiz de Segurança e Primeiros Socorros</h1>
        <p>Marque a alternativa correta para cada situação.</p>
 
        <?php if ($resultado): ?>
            <div class="resultado">
                <h2>Resultado:</h2>
                <p><?php echo $resultado; ?></p>
            </div>
            <a href="Questoes.php" class="botao-refazer">Refazer Quiz</a>
            <hr>
        <?php endif; ?>
 
        <form method="POST" action="Questoes.php">
            <?php foreach ($questoes as $num => $dados): ?>
                <div class="questao">
                    <p class="pergunta"><strong><?php echo $num; ?>)</strong> <?php echo $dados['pergunta']; ?></p>
                   
                    <div class="opcoes">
                        <?php foreach ($dados['opcoes'] as $letra => $texto): ?>
                            <label
                                <?php
                                    // Adiciona a classe 'correta' à label para estilização
                                    if ($resultado && $letra === $dados['correta']) {
                                        echo 'class="correta"';
                                    }
                                ?>>
                                <input
                                    type="radio"
                                    name="resposta[<?php echo $num; ?>]"
                                    value="<?php echo $letra; ?>"
                                    required
                                    <?php
                                        // Usa isset() e operador ternário (PHP 5.4 compatível)
                                        $resposta_usuario_q = isset($_POST['resposta'][$num]) ? $_POST['resposta'][$num] : null;
 
                                        // Marca a resposta do usuário para referência visual
                                        if ($resultado && $resposta_usuario_q === $letra) {
                                            echo 'checked';
                                        }
                                        // Desabilita os inputs após a submissão
                                        if ($resultado) {
                                            echo 'disabled';
                                        }
                                    ?>
                                >
                               <?php echo $letra; ?>) <?php echo $texto; ?>
                                <?php
                                    // Feedback de correção (ícones)
                                    if ($resultado) {
                                        $feedback_icon = '';
                                        if ($letra === $dados['correta']) {
                                            $feedback_icon = ' <span class="feedback correta">✅ Correta</span>';
                                        } elseif ($resposta_usuario_q === $letra) {
                                            $feedback_icon = ' <span class="feedback incorreta">❌ Sua Resposta</span>';
                                        }
 
                                        echo $feedback_icon;
                                    }
                                ?>
                            </label>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
 
            <?php if (!$resultado): ?>
                <button type="submit" class="botao-enviar">Verificar Respostas</button>
            <?php endif; ?>
        </form>
    </div>
	</div>
    
</body>
</html>
 