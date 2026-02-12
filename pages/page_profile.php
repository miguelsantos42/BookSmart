<?php
session_start();
require_once __DIR__ . '/../database/user_queries.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: page_login.php?error=login_required');
    exit;
}

$page_title = "Perfil";
include_once '../includes/header.php';

// Get user data
$user = getUserById($_SESSION['user_id']);

if (!$user) {
    header('Location: page_calendar.php?error=user_not_found');
    exit;
}

// Get success/error messages
$success_msg = '';
$error_msg = '';

if (isset($_GET['success'])) {
    switch ($_GET['success']) {
        case 'profile_updated':
            $success_msg = 'Perfil atualizado com sucesso!';
            break;
        case 'password_updated':
            $success_msg = 'Palavra-passe alterada com sucesso!';
            break;
    }
}

if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'email_exists':
            $error_msg = 'Este email já está em uso por outro utilizador.';
            break;
        case 'invalid_password':
            $error_msg = 'Palavra-passe atual incorreta.';
            break;
        case 'password_mismatch':
            $error_msg = 'As novas palavras-passe não coincidem.';
            break;
        case 'update_failed':
            $error_msg = 'Erro ao atualizar o perfil. Tente novamente.';
            break;
    }
}
?>

<div class="main-content">
    <div class="container">
        <div style="max-width: 800px; margin: 0 auto;">
            <h1 style="margin-bottom: calc(var(--spacing-unit) * 2);">Meu Perfil</h1>
            
            <!-- Success/Error Messages -->
            <?php if ($success_msg): ?>
                <div style="padding: calc(var(--spacing-unit) * 1); background-color: #4CAF50; color: white; border-radius: var(--border-radius); margin-bottom: calc(var(--spacing-unit) * 2); text-align: center;">
                    <?php echo htmlspecialchars($success_msg); ?>
                </div>
            <?php endif; ?>
            
            <?php if ($error_msg): ?>
                <div style="padding: calc(var(--spacing-unit) * 1); background-color: #f44336; color: white; border-radius: var(--border-radius); margin-bottom: calc(var(--spacing-unit) * 2); text-align: center;">
                    <?php echo htmlspecialchars($error_msg); ?>
                </div>
            <?php endif; ?>
            
            <!-- Profile Information Form -->
            <div class="form-container" style="margin-bottom: calc(var(--spacing-unit) * 3);">
                <h2 style="margin-bottom: calc(var(--spacing-unit) * 2);">Informações Pessoais</h2>
                
                <form action="../actions/action_update_profile.php" method="POST">
                    <div class="form-group">
                        <label for="name">Nome Completo *</label>
                        <input type="text" id="name" name="name" required 
                               value="<?php echo htmlspecialchars($user['name'] ?? ''); ?>" 
                               placeholder="Seu nome completo">
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required 
                               value="<?php echo htmlspecialchars($user['email'] ?? ''); ?>" 
                               placeholder="seu@email.com">
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Telefone</label>
                        <input type="tel" id="phone" name="phone" 
                               value="<?php echo htmlspecialchars($user['phone'] ?? ''); ?>" 
                               placeholder="+351 912 345 678">
                    </div>
                    
                    <div class="form-group">
                        <label for="address">Morada</label>
                        <textarea id="address" name="address" rows="3" 
                                  placeholder="Sua morada completa..." 
                                  style="width: 100%; padding: calc(var(--spacing-unit) * 0.75); border: 2px solid var(--gray-medium); border-radius: var(--border-radius); font-family: 'Roboto', sans-serif; font-size: 1rem; resize: vertical;"><?php echo htmlspecialchars($user['address'] ?? ''); ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="notes">Notas Pessoais</label>
                        <textarea id="notes" name="notes" rows="4" 
                                  placeholder="Informações adicionais sobre si..." 
                                  style="width: 100%; padding: calc(var(--spacing-unit) * 0.75); border: 2px solid var(--gray-medium); border-radius: var(--border-radius); font-family: 'Roboto', sans-serif; font-size: 1rem; resize: vertical;"><?php echo htmlspecialchars($user['notes'] ?? ''); ?></textarea>
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-large" style="width: 100%;">
                        Guardar Alterações
                    </button>
                </form>
            </div>
            
            <!-- Change Password Form -->
            <div class="form-container">
                <h2 style="margin-bottom: calc(var(--spacing-unit) * 2);">Alterar Palavra-passe</h2>
                
                <form action="../actions/action_update_password.php" method="POST">
                    <div class="form-group">
                        <label for="current_password">Palavra-passe Atual *</label>
                        <input type="password" id="current_password" name="current_password" required 
                               placeholder="••••••••">
                    </div>
                    
                    <div class="form-group">
                        <label for="new_password">Nova Palavra-passe *</label>
                        <input type="password" id="new_password" name="new_password" required 
                               placeholder="••••••••" minlength="6">
                        <small style="color: var(--gray-dark); font-size: 0.85rem;">Mínimo de 6 caracteres</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password">Confirmar Nova Palavra-passe *</label>
                        <input type="password" id="confirm_password" name="confirm_password" required 
                               placeholder="••••••••" minlength="6">
                    </div>
                    
                    <button type="submit" class="btn btn-secondary btn-large" style="width: 100%;">
                        Alterar Palavra-passe
                    </button>
                </form>
            </div>
            
            <!-- Account Info -->
            <div style="margin-top: calc(var(--spacing-unit) * 3); padding: calc(var(--spacing-unit) * 2); background-color: var(--gray-light); border-radius: var(--border-radius);">
                <h3 style="margin-bottom: calc(var(--spacing-unit) * 1);">Informações da Conta</h3>
                <p style="color: var(--gray-dark); margin-bottom: calc(var(--spacing-unit) * 0.5);">
                    <strong>ID:</strong> <?php echo htmlspecialchars($user['id']); ?>
                </p>
                <p style="color: var(--gray-dark); margin-bottom: calc(var(--spacing-unit) * 0.5);">
                    <strong>Membro desde:</strong> <?php echo date('d/m/Y', strtotime($user['created_at'])); ?>
                </p>
            </div>
        </div>
    </div>
</div>

<?php include_once '../includes/footer.php'; ?>
