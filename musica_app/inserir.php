<?php
require_once 'config.php';

$message = '';
$messageType = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Receber e validar dados do formulário
    $titulo = trim($_POST['titulo'] ?? '');
    $duracao = floatval($_POST['duracao'] ?? 0);
    $compositor = trim($_POST['compositor'] ?? '');
    $album = trim($_POST['album'] ?? '');
    
    // Validações básicas
    if (empty($titulo) || empty($compositor) || empty($album) || $duracao <= 0) {
        $message = 'Todos os campos são obrigatórios e a duração deve ser maior que zero.';
        $messageType = 'error';
    } else {
        try {
            // Preparar e executar a query de inserção
            $sql = "INSERT INTO musica (titulo, duracao, compositor, album) VALUES (:titulo, :duracao, :compositor, :album)";
            $stmt = $pdo->prepare($sql);
            
            $stmt->bindParam(':titulo', $titulo);
            $stmt->bindParam(':duracao', $duracao);
            $stmt->bindParam(':compositor', $compositor);
            $stmt->bindParam(':album', $album);
            
            if ($stmt->execute()) {
                $message = 'Música adicionada com sucesso!';
                $messageType = 'success';
                
                // Limpar variáveis após inserção bem-sucedida
                $titulo = $duracao = $compositor = $album = '';
            } else {
                $message = 'Erro ao adicionar a música.';
                $messageType = 'error';
            }
            
        } catch(PDOException $e) {
            $message = 'Erro no banco de dados: ' . $e->getMessage();
            $messageType = 'error';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Adicionar Música - Banco de Músicas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>🎵 Adicionar Nova Música</h1>
            <p>Preencha os dados da música</p>
        </header>

        <main style="grid-template-columns: 1fr; max-width: 600px; margin: 0 auto;">
            <section class="form-section">
                <?php if ($message): ?>
                    <div class="<?php echo $messageType; ?>-message">
                        <?php echo htmlspecialchars($message); ?>
                    </div>
                <?php endif; ?>

                <form action="inserir.php" method="POST" class="music-form">
                    <div class="form-group">
                        <label for="titulo">Título da Música:</label>
                        <input type="text" id="titulo" name="titulo" required maxlength="100" 
                               value="<?php echo htmlspecialchars($titulo ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label for="duracao">Duração (minutos):</label>
                        <input type="number" id="duracao" name="duracao" step="0.01" min="0" required
                               value="<?php echo htmlspecialchars($duracao ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label for="compositor">Compositor:</label>
                        <input type="text" id="compositor" name="compositor" required maxlength="100"
                               value="<?php echo htmlspecialchars($compositor ?? ''); ?>">
                    </div>

                    <div class="form-group">
                        <label for="album">Álbum:</label>
                        <input type="text" id="album" name="album" required maxlength="100"
                               value="<?php echo htmlspecialchars($album ?? ''); ?>">
                    </div>

                    <button type="submit" class="btn-submit">Adicionar Música</button>
                    <a href="index.php" class="btn-refresh" style="margin-left: 10px;">Voltar</a>
                </form>
            </section>
        </main>
    </div>
</body>
</html>
