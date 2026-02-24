<?php
/**
 * admin/usuarios.php
 * Gerenciamento de usuários administrativo
 */

require '../config.php';
require '../check_login.php';
require_admin();

$message = '';

// Processar ações
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        if ($_POST['action'] === 'toggle_role') {
            $user_id = (int)$_POST['user_id'];
            $new_role = $_POST['new_role'] ?? 'user';
            
            // Não permitir remover admin do único admin
            if ($new_role === 'user') {
                $result = $mysqli->query("SELECT COUNT(*) as count FROM usuarios WHERE role = 'admin'");
                $count = $result->fetch_assoc()['count'];
                
                if ($count <= 1) {
                    $message = '<div class="alert alert-warning">Não é possível remover o último administrador.</div>';
                } else {
                    $stmt = $mysqli->prepare("UPDATE usuarios SET role = ? WHERE id = ?");
                    $stmt->bind_param('si', $new_role, $user_id);
                    
                    if ($stmt->execute()) {
                        $message = '<div class="alert alert-success">Role do usuário atualizado!</div>';
                    }
                    $stmt->close();
                }
            }
        } elseif ($_POST['action'] === 'delete') {
            $user_id = (int)$_POST['user_id'];
            
            // Não permitir deletar o próprio usuário
            if ($user_id === $_SESSION['usuario_id']) {
                $message = '<div class="alert alert-danger">Você não pode deletar sua própria conta.</div>';
            } else {
                $stmt = $mysqli->prepare("DELETE FROM usuarios WHERE id = ?");
                $stmt->bind_param('i', $user_id);
                
                if ($stmt->execute()) {
                    $message = '<div class="alert alert-success">Usuário deletado!</div>';
                }
                $stmt->close();
            }
        }
    }
}

// Paginação
$page = isset($_GET['page']) ? max(1, (int)$_GET['page']) : 1;
$per_page = 20;
$offset = ($page - 1) * $per_page;

// Contar total
$result = $mysqli->query("SELECT COUNT(*) as total FROM usuarios");
$count = $result->fetch_assoc();
$total = $count['total'];
$total_pages = ceil($total / $per_page);

// Buscar usuários
$stmt = $mysqli->prepare("SELECT id, nome, email, role, criado_em FROM usuarios ORDER BY criado_em DESC LIMIT ? OFFSET ?");
$stmt->bind_param('ii', $per_page, $offset);
$stmt->execute();
$result = $stmt->get_result();
$usuarios = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>
<!DOCTYPE html>
<?php
// determine html lang attribute
$idioma = $_SESSION['idioma'] ?? 'pt';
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
    <title>Gerenciar Usuários - CUMULUS Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../Home.css">
</head>
<body>
    <?php include '../partials/header.php'; ?>
    
    <div class="container-fluid py-4">
        <div class="row">
            <div class="col-md-12">
                <h1 class="mb-4"><i class="fas fa-users"></i> Gerenciar Usuários</h1>
                
                <?php echo $message; ?>
                
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0"><i class="fas fa-list"></i> Usuários Cadastrados</h5>
                    </div>
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Nome</th>
                                        <th>Email</th>
                                        <th>Role</th>
                                        <th>Data de Cadastro</th>
                                        <th>Ações</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($usuarios as $user): ?>
                                        <tr>
                                            <td>
                                                <strong><?php echo htmlspecialchars($user['nome']); ?></strong>
                                            </td>
                                            <td>
                                                <?php echo htmlspecialchars($user['email']); ?>
                                            </td>
                                            <td>
                                                <?php 
                                                if ($user['role'] === 'admin') {
                                                    echo '<span class="badge bg-danger">Administrador</span>';
                                                } else {
                                                    echo '<span class="badge bg-success">Usuário</span>';
                                                }
                                                ?>
                                            </td>
                                            <td>
                                                <small><?php echo date('d/m/Y H:i', strtotime($user['criado_em'])); ?></small>
                                            </td>
                                            <td>
                                                <form method="POST" action="" style="display:inline;">
                                                    <input type="hidden" name="action" value="toggle_role">
                                                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                    <input type="hidden" name="new_role" value="<?php echo $user['role'] === 'admin' ? 'user' : 'admin'; ?>">
                                                    <button type="submit" class="btn btn-sm btn-warning">
                                                        <i class="fas fa-exchange-alt"></i> 
                                                        <?php echo $user['role'] === 'admin' ? 'Remover Admin' : 'Tornar Admin'; ?>
                                                    </button>
                                                </form>
                                                
                                                <?php if ($user['id'] !== $_SESSION['usuario_id']): ?>
                                                    <form method="POST" action="" style="display:inline;">
                                                        <input type="hidden" name="action" value="delete">
                                                        <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                                                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Tem certeza?')">
                                                            <i class="fas fa-trash"></i> Deletar
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <!-- Paginação -->
                        <?php if ($total_pages > 1): ?>
                            <nav aria-label="Paginação" class="mt-3">
                                <ul class="pagination justify-content-center">
                                    <?php if ($page > 1): ?>
                                        <li class="page-item">
                                            <a class="page-link" href="?page=1">Primeira</a>
                                        </li>
                                        <li class="page-item">
                                            <a class="page-link" href="?page=<?php echo $page - 1; ?>">Anterior</a>
                                        </li>
                                    <?php endif; ?>
                                    
                                    <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                                        <li class="page-item <?php echo $i === $page ? 'active' : ''; ?>">
                                            <a class="page-link" href="?page=<?php echo $i; ?>"><?php echo $i; ?></a>
                                        </li>
                                    <?php endfor; ?>
                                    
                                    <?php if ($page < $total_pages): ?>
                                        <li class="page-item">
                                            <a class="page-link" href="?page=<?php echo $page + 1; ?>">Próxima</a>
                                        </li>
                                        <li class="page-item">
                                            <a class="page-link" href="?page=<?php echo $total_pages; ?>">Última</a>
                                        </li>
                                    <?php endif; ?>
                                </ul>
                            </nav>
                        <?php endif; ?>
                        
                        <p class="text-muted text-center mt-3">
                            Total: <?php echo $total; ?> usuário(s)
                        </p>
                    </div>
                </div>
                
                <!-- Voltar -->
                <div class="mt-3">
                    <a href="dashboard.php" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Voltar ao Dashboard
                    </a>
                </div>
            </div>
        </div>
    </div>
    
    <?php include '../partials/footer.php'; ?>
