<?php
require_once 'config.php';

try {
    // Buscar todas as músicas do banco de dados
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
    <title>Lista de Músicas - Banco de Músicas</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <header>
            <h1>🎵 Músicas Cadastradas</h1>
            <p>Sua coleção de músicas favoritas</p>
        </header>

        <main style="grid-template-columns: 1fr;">
            <section class="list-section">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h2>Lista de Músicas</h2>
                    <a href="inserir.php" class="btn-submit">Adicionar Nova Música</a>
                </div>

                <?php if (isset($error)): ?>
                    <div class="error-message">
                        <?php echo htmlspecialchars($error); ?>
                    </div>
                <?php elseif (empty($musicas)): ?>
                    <div class="no-music">
                        <p>Nenhuma música cadastrada ainda.</p>
                        <p>Clique em "Adicionar Nova Música" para começar!</p>
                    </div>
                <?php else: ?>
                    <table class="music-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Título</th>
                                <th>Duração (min)</th>
                                <th>Compositor</th>
                                <th>Álbum</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($musicas as $musica): ?>
                                <tr>
                                    <td><?php echo htmlspecialchars($musica['id_musica']); ?></td>
                                    <td><?php echo htmlspecialchars($musica['titulo']); ?></td>
                                    <td><?php echo number_format($musica['duracao'], 2); ?></td>
                                    <td><?php echo htmlspecialchars($musica['compositor']); ?></td>
                                    <td><?php echo htmlspecialchars($musica['album']); ?></td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                    
                    <div style="margin-top: 20px; text-align: center;">
                        <p><strong>Total de músicas:</strong> <?php echo count($musicas); ?></p>
                    </div>
                <?php endif; ?>
            </section>
        </main>
    </div>
</body>
</html>
