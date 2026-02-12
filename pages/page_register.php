<?php
session_start();

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: page_calendar.php');
    exit;
}

$page_title = "Registo";
include_once '../includes/header.php';

// Get error/success messages
$error_msg = '';
$success_msg = '';

if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'missing_fields':
            $error_msg = 'Por favor, preencha todos os campos obrigatórios.';
            break;
        case 'email_exists':
            $error_msg = 'Este email já está registado. Tente fazer login.';
            break;
        case 'password_mismatch':
            $error_msg = 'As palavras-passe não coincidem.';
            break;
        case 'password_too_short':
            $error_msg = 'A palavra-passe deve ter pelo menos 6 caracteres.';
            break;
        case 'invalid_email':
            $error_msg = 'Email inválido.';
            break;
        case 'registration_failed':
            $error_msg = 'Erro ao criar conta. Tente novamente.';
            break;
    }
}

if (isset($_GET['success'])) {
    switch ($_GET['success']) {
        case 'account_created':
            $success_msg = 'Conta criada com sucesso! Pode fazer login agora.';
            break;
    }
}
?>

<div class="login-page">
    <div class="container">
        <div class="login-container">
            <div class="login-header">
                <h1>BookSmart</h1>
                <p>Criar nova conta</p>
            </div>
            
            <div class="form-container">
                <h2 class="text-center mb-3">Registo</h2>
                
                <?php if ($error_msg): ?>
                    <div style="padding: calc(var(--spacing-unit) * 1); background-color: #f44336; color: white; border-radius: var(--border-radius); margin-bottom: calc(var(--spacing-unit) * 1.5); text-align: center; font-size: 0.9rem;">
                        <?php echo htmlspecialchars($error_msg); ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($success_msg): ?>
                    <div style="padding: calc(var(--spacing-unit) * 1); background-color: #4CAF50; color: white; border-radius: var(--border-radius); margin-bottom: calc(var(--spacing-unit) * 1.5); text-align: center; font-size: 0.9rem;">
                        <?php echo htmlspecialchars($success_msg); ?>
                    </div>
                <?php endif; ?>
                
                <form action="../actions/action_register.php" method="POST" id="registerForm">
                    <div class="form-group">
                        <label for="name">Nome Completo *</label>
                        <input type="text" id="name" name="name" required 
                               placeholder="Seu nome completo" 
                               value="<?php echo isset($_GET['name']) ? htmlspecialchars($_GET['name']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="email">Email *</label>
                        <input type="email" id="email" name="email" required 
                               placeholder="seu@email.com"
                               value="<?php echo isset($_GET['email']) ? htmlspecialchars($_GET['email']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="phone">Telefone</label>
                        <input type="tel" id="phone" name="phone" 
                               placeholder="+351 912 345 678"
                               value="<?php echo isset($_GET['phone']) ? htmlspecialchars($_GET['phone']) : ''; ?>">
                    </div>
                    
                    <div class="form-group">
                        <label for="address">Morada</label>
                        <textarea id="address" name="address" rows="2" 
                                  placeholder="Sua morada completa..."
                                  style="width: 100%; padding: calc(var(--spacing-unit) * 0.75); border: 2px solid var(--gray-medium); border-radius: var(--border-radius); font-family: 'Roboto', sans-serif; font-size: 1rem; resize: vertical;"><?php echo isset($_GET['address']) ? htmlspecialchars($_GET['address']) : ''; ?></textarea>
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Palavra-passe *</label>
                        <input type="password" id="password" name="password" required 
                               placeholder="••••••••" minlength="6">
                        <small style="color: var(--gray-dark); font-size: 0.85rem; display: block; margin-top: 4px;">Mínimo de 6 caracteres</small>
                    </div>
                    
                    <div class="form-group">
                        <label for="confirm_password">Confirmar Palavra-passe *</label>
                        <input type="password" id="confirm_password" name="confirm_password" required 
                               placeholder="••••••••" minlength="6">
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-large" style="width: 100%;">
                        Criar Conta
                    </button>
                </form>
                
                <p class="text-center mt-2" style="color: var(--gray-dark); font-size: 0.9rem;">
                    Já tem conta? <a href="page_login.php" style="color: var(--primary-blue);">Faça login</a>
                </p>
            </div>
        </div>
    </div>
</div>

<script>
// Client-side password validation
document.getElementById('registerForm').addEventListener('submit', function(e) {
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirm_password').value;
    
    if (password !== confirmPassword) {
        e.preventDefault();
        alert('As palavras-passe não coincidem!');
        return false;
    }
    
    if (password.length < 6) {
        e.preventDefault();
        alert('A palavra-passe deve ter pelo menos 6 caracteres!');
        return false;
    }
});
</script>

<?php include_once '../includes/footer.php'; ?>
