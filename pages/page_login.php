<?php
session_start();

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: page_calendar.php');
    exit;
}

$page_title = "Login";
include_once '../includes/header.php';

// Get error/success messages
$error_msg = '';
$success_msg = '';

if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'missing_fields':
            $error_msg = 'Por favor, preencha todos os campos.';
            break;
        case 'invalid_credentials':
            $error_msg = 'Email ou palavra-passe incorretos.';
            break;
        case 'invalid_request':
            $error_msg = 'Pedido inválido.';
            break;
        case 'login_required':
            $error_msg = 'Por favor, faça login para continuar.';
            break;
    }
}

if (isset($_GET['success'])) {
    switch ($_GET['success']) {
        case 'logout_success':
            $success_msg = 'Sessão terminada com sucesso.';
            break;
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
                <p>A resposta é simplicidade.</p>
            </div>
            
            <div class="form-container">
                <h2 class="text-center mb-3">Entrar</h2>
                
                <?php if ($error_msg): ?>
                    <div class="auto-hide-message" style="padding: calc(var(--spacing-unit) * 1); background-color: #f44336; color: white; border-radius: var(--border-radius); margin-bottom: calc(var(--spacing-unit) * 1.5); text-align: center; font-size: 0.9rem;">
                        <?php echo htmlspecialchars($error_msg); ?>
                    </div>
                <?php endif; ?>
                
                <?php if ($success_msg): ?>
                    <div class="auto-hide-message" style="padding: calc(var(--spacing-unit) * 1); background-color: #4CAF50; color: white; border-radius: var(--border-radius); margin-bottom: calc(var(--spacing-unit) * 1.5); text-align: center; font-size: 0.9rem;">
                        <?php echo htmlspecialchars($success_msg); ?>
                    </div>
                <?php endif; ?>
                
                <form action="../actions/action_login.php" method="POST">
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required placeholder="seu@email.com">
                    </div>
                    
                    <div class="form-group">
                        <label for="password">Palavra-passe</label>
                        <input type="password" id="password" name="password" required placeholder="••••••••">
                    </div>
                    
                    <button type="submit" class="btn btn-primary btn-large" style="width: 100%;">
                        Entrar
                    </button>
                </form>
                
                <p class="text-center mt-2" style="color: var(--gray-dark); font-size: 0.9rem;">
                    Ainda não tem conta? <a href="page_register.php" style="color: var(--primary-blue);">Registe-se</a>
                </p>
            </div>
        </div>
    </div>
</div>

<script>
// Auto-hide messages after 6 seconds
document.addEventListener('DOMContentLoaded', function() {
    const messages = document.querySelectorAll('.auto-hide-message');
    messages.forEach(function(message) {
        setTimeout(function() {
            message.style.transition = 'opacity 0.5s ease-out';
            message.style.opacity = '0';
            setTimeout(function() {
                message.style.display = 'none';
            }, 500);
        }, 6000); // 6 seconds
    });
});
</script>

<?php include_once '../includes/footer.php'; ?>
