<?php
/**
 * admin/dashboard.php
 * Dashboard administrativo
 */

require '../config.php';
require '../check_login.php';
require_admin();

// determine language from session if available
$idioma = $_SESSION['idioma'] ?? 'pt';


// Estatísticas gerais
$result = $mysqli->query("SELECT COUNT(*) as total FROM usuarios");
$users_count = $result->fetch_assoc()['total'];

$result = $mysqli->query("SELECT COUNT(*) as total FROM usuarios WHERE role = 'admin'");
$admins_count = $result->fetch_assoc()['total'];

$result = $mysqli->query("SELECT COUNT(*) as total FROM historico_pesquisas");
$searches_count = $result->fetch_assoc()['total'];

$result = $mysqli->query("SELECT COUNT(*) as total FROM historico_pesquisas WHERE sucesso = 1");
$successful_searches = $result->fetch_assoc()['total'];

$result = $mysqli->query("SELECT AVG(duracao_ms) as avg_duration FROM historico_pesquisas");
$avg_duration = $result->fetch_assoc()['avg_duration'] ?? 0;

// Usuários recentes
$stmt = $mysqli->prepare("SELECT id, nome, email, role, criado_em FROM usuarios ORDER BY criado_em DESC LIMIT 10");
$stmt->execute();
$result = $stmt->get_result();
$recent_users = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// Pesquisas recentes
$stmt = $mysqli->prepare("SELECT hp.*, u.nome FROM historico_pesquisas hp LEFT JOIN usuarios u ON hp.usuario_id = u.id ORDER BY hp.criado_em DESC LIMIT 10");
$stmt->execute();
$result = $stmt->get_result();
$recent_searches = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<?php
// determine html lang attribute
$htmlLang = 'pt-BR';
if (!empty($idioma)) {
    if ($idioma === 'pt') {
        $htmlLang = 'pt-BR';
    } elseif ($idioma === 'en') {
        $htmlLang = 'en';
    } elseif ($idioma === 'es') {
        $htmlLang = 'es';
    }
}
?>
<html lang="<?php echo htmlspecialchars($htmlLang); ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - CUMULUS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../Home.css">
</head>
<body>
    <?php include '../partials/header.php'; ?>
    
    <div class="container-fluid py-4">
        <div class="row mb-4">
            <div class="col-md-12">
                <h1 class="mb-4"><i class="fas fa-tachometer-alt"></i> Dashboard Administrativo</h1>
            </div>
        </div>
        
        <!-- Estatísticas -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card text-white bg-primary shadow-sm">
                    <div class="card-body">
                        <h3><?php echo $users_count; ?></h3>
                        <p class="mb-0"><i class="fas fa-users"></i> Usuários Totais</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-danger shadow-sm">
                    <div class="card-body">
                        <h3><?php echo $admins_count; ?></h3>
                        <p class="mb-0"><i class="fas fa-shield-alt"></i> Administradores</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-info shadow-sm">
                    <div class="card-body">
                        <h3><?php echo $searches_count; ?></h3>
                        <p class="mb-0"><i class="fas fa-search"></i> Pesquisas Totais</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-white bg-success shadow-sm">
                    <div class="card-body">
                        <h3><?php echo round(($successful_searches / max($searches_count, 1)) * 100, 1); ?>%</h3>
                        <p class="mb-0"><i class="fas fa-check"></i> Taxa de Sucesso</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Performance -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-warning text-dark">
                        <h5 class="mb-0"><i class="fas fa-tachometer-alt"></i> Performance</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Duração Média de Pesquisa:</strong> <?php echo round($avg_duration, 2); ?> ms</p>
                        <p><strong>Pesquisas Bem-sucedidas:</strong> <?php echo $successful_searches; ?> / <?php echo $searches_count; ?></p>
                        <p><strong>Taxa de Erro:</strong> <?php echo round(((($searches_count - $successful_searches) / max($searches_count, 1)) * 100), 1); ?>%</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-info-circle"></i> Informações do Sistema</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Versão:</strong> CUMULUS 1.0</p>
                        <p><strong>Servidor:</strong> <?php echo $_SERVER['SERVER_SOFTWARE']; ?></p>
                        <p><strong>PHP:</strong> <?php echo phpversion(); ?></p>
                        <p><strong>Banco de Dados:</strong> MySQL</p>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Usuários Recentes -->
        <div class="row mb-4">
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-user-plus"></i> Usuários Recentes</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Nome</th>
                                        <th>Email</th>
                                        <th>Tipo</th>
                                        <th>Data</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_users as $user): ?>
                                        <tr>
                                            <td><?php echo htmlspecialchars($user['nome']); ?></td>
                                            <td><small><?php echo htmlspecialchars($user['email']); ?></small></td>
                                            <td>
                                                <?php echo $user['role'] === 'admin' ? '<span class="badge bg-danger">Admin</span>' : '<span class="badge bg-success">User</span>'; ?>
                                            </td>
                                            <td><small><?php echo date('d/m/Y', strtotime($user['criado_em'])); ?></small></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Pesquisas Recentes -->
            <div class="col-md-6">
                <div class="card shadow-sm">
                    <div class="card-header bg-info text-white">
                        <h5 class="mb-0"><i class="fas fa-history"></i> Pesquisas Recentes</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-sm table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Usuário</th>
                                        <th>Termo</th>
                                        <th>Status</th>
                                        <th>Duração</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_searches as $search): ?>
                                        <tr>
                                            <td><small><?php echo htmlspecialchars($search['nome'] ?? 'Anônimo'); ?></small></td>
                                            <td><small><?php echo htmlspecialchars(substr($search['termo'], 0, 20)); ?></small></td>
                                            <td>
                                                <?php echo $search['sucesso'] ? '<span class="badge bg-success">OK</span>' : '<span class="badge bg-danger">Erro</span>'; ?>
                                            </td>
                                            <td><small><?php echo $search['duracao_ms']; ?>ms</small></td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Ações Administrativas -->
        <div class="row">
            <div class="col-md-12">
                <div class="card shadow-sm">
                    <div class="card-header bg-secondary text-white">
                        <h5 class="mb-0"><i class="fas fa-cogs"></i> Ações Administrativas</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2 d-md-flex">
                            <a href="usuarios.php" class="btn btn-primary">
                                <i class="fas fa-users"></i> Gerenciar Usuários
                            </a>
                            <a href="relatorios.php" class="btn btn-info">
                                <i class="fas fa-chart-bar"></i> Relatórios
                            </a>
                            <a href="logs.php" class="btn btn-warning">
                                <i class="fas fa-file-alt"></i> Logs do Sistema
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php include '../partials/footer.php'; ?>
