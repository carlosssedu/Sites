<?php
require_once 'config.php';

// Buscar músicas para exibir na lista
try {
    $sql = "SELECT * FROM musica ORDER BY id_musica DESC";
    $stmt = $pdo->query($sql);
    $musicas = $stmt->fetchAll();
} catch(PDOException $e) {
    $error = "Erro ao buscar músicas: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Banco de Músicas Preferidas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>🎵 Banco de Músicas Preferidas</h1>
            <p>Gerencie sua coleção de músicas favoritas</p>
        </header>

        <main>
            <section class="form-section">
                <h2>Adicionar Nova Música</h2>
                <form action="inserir.php" method="POST" class="music-form">
                    <div class="form-group">
                        <label for="titulo">Título da Música:</label>
                        <input type="text" id="titulo" name="titulo" required maxlength="100">
                    </div>

                    <div class="form-group">
                        <label for="duracao">Duração (minutos):</label>
                        <input type="number" id="duracao" name="duracao" step="0.01" min="0" required>
                    </div>

                    <div class="form-group">
                        <label for="compositor">Compositor:</label>
                        <input type="text" id="compositor" name="compositor" required maxlength="100">
                    </div>

                    <div class="form-group">
                        <label for="album">Álbum:</label>
                        <input type="text" id="album" name="album" required maxlength="100">
                    </div>

                    <button type="submit" class="btn-submit">Adicionar Música</button>
                </form>
            </section>

            <section class="list-section">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h2>Músicas Cadastradas</h2>
                    <a href="listar.php" class="btn-refresh">Ver Lista Completa</a>
                </div>

                <?php if (isset($error)): ?>
                    <div class="error-message">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php elseif (empty($musicas)): ?>
                    <div class="no-music">
                        <p>Nenhuma música cadastrada ainda.</p>
                        <p>Use o formulário ao lado para adicionar sua primeira música!</p>
                    </div>
                <?php else: ?>
                    <table class="music-table">
                        <thead>
                            <tr>
                                <th>Título</th>
                                <th>Duração</th>
                                <th>Compositor</th>
                                <th>Álbum</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php 
                            // Mostrar apenas as 5 músicas mais recentes na página principal
                            $musicasRecentes = array_slice($musicas, 0, 5);
                            foreach ($musicasRecentes as $musica): 
                            ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($musica['titulo']); ?></td>
                                    <td><?php echo number_format($musica['duracao'], 2); ?> min</td>
                                    <td><?php echo htmlspecialchars($musica['compositor']); ?></td>
                                    <td><?php echo htmlspecialchars($musica['album']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    
                    <?php if (count($musicas) > 5): ?>
                        <div style="margin-top: 15px; text-align: center;">
                            <p>Mostrando 5 de <?php echo count($musicas); ?> músicas. 
                            <a href="listar.php" style="color: #667eea;">Ver todas</a></p>
                        </div>
                    <?php else: ?>
                        <div style="margin-top: 15px; text-align: center;">
                            <p><strong>Total:</strong> <?php echo count($musicas); ?> música(s)</p>
                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </section>
        </main>
    </div>
</body>
</html>
