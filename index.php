<?php
session_start();
$page_title = "Início";
include_once 'includes/header.php';

// Get success/error messages
$success_msg = '';
$error_msg = '';

if (isset($_GET['success'])) {
    switch ($_GET['success']) {
        case 'logout_success':
            $success_msg = 'Sessão terminada com sucesso.';
            break;
    }
}

if (isset($_GET['error'])) {
    switch ($_GET['error']) {
        case 'login_required':
            $error_msg = 'Por favor, faça login para continuar.';
            break;
    }
}
?>

<div class="main-content">
    <div class="container">
        <!-- Success/Error Messages -->
        <?php if ($success_msg): ?>
            <div class="auto-hide-message" style="padding: calc(var(--spacing-unit) * 1); background-color: #4CAF50; color: white; border-radius: var(--border-radius); margin-bottom: calc(var(--spacing-unit) * 2); text-align: center; max-width: 600px; margin-left: auto; margin-right: auto;">
                <?php echo htmlspecialchars($success_msg); ?>
            </div>
        <?php endif; ?>
        
        <?php if ($error_msg): ?>
            <div class="auto-hide-message" style="padding: calc(var(--spacing-unit) * 1); background-color: #f44336; color: white; border-radius: var(--border-radius); margin-bottom: calc(var(--spacing-unit) * 2); text-align: center; max-width: 600px; margin-left: auto; margin-right: auto;">
                <?php echo htmlspecialchars($error_msg); ?>
            </div>
        <?php endif; ?>
        
        <div style="text-align: center; padding: calc(var(--spacing-unit) * 4) 0;">
            <h1 style="color: var(--primary-blue); margin-bottom: calc(var(--spacing-unit) * 1);">
                Bem-vindo ao BookSmart
            </h1>
            <p style="font-size: 1.2rem; color: var(--gray-dark); margin-bottom: calc(var(--spacing-unit) * 3); max-width: 600px; margin-left: auto; margin-right: auto;">
                A resposta é simplicidade. Agendamento rápido e intuitivo em menos de 1 minuto.
            </p>
            
            <div style="display: flex; gap: calc(var(--spacing-unit) * 2); justify-content: center; flex-wrap: wrap; margin-bottom: calc(var(--spacing-unit) * 4);">
                <a href="pages/page_calendar.php" class="btn btn-primary btn-large">
                    Ver Calendário
                </a>
                <?php if (!isset($_SESSION['user_id'])): ?>
                    <a href="pages/page_login.php" class="btn btn-secondary btn-large">
                        Entrar
                    </a>
                <?php endif; ?>
            </div>
            
            <!-- Features Section -->
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: calc(var(--spacing-unit) * 2); margin-top: calc(var(--spacing-unit) * 4); text-align: left;">
                <div style="padding: calc(var(--spacing-unit) * 2); background-color: var(--gray-light); border-radius: var(--border-radius);">
                    <h3 style="color: var(--primary-blue); margin-bottom: calc(var(--spacing-unit) * 1);">
                        ✓ Marcar em menos de 1 minuto
                    </h3>
                    <p style="color: var(--gray-dark);">
                        Um fluxo focado apenas no que importa.
                    </p>
                </div>
                
                <div style="padding: calc(var(--spacing-unit) * 2); background-color: var(--gray-light); border-radius: var(--border-radius);">
                    <h3 style="color: var(--primary-blue); margin-bottom: calc(var(--spacing-unit) * 1);">
                        ✓ Visibilidade clara do horário
                    </h3>
                    <p style="color: var(--gray-dark);">
                        Todas as opções disponíveis de relance.
                    </p>
                </div>
                
                <div style="padding: calc(var(--spacing-unit) * 2); background-color: var(--gray-light); border-radius: var(--border-radius);">
                    <h3 style="color: var(--primary-blue); margin-bottom: calc(var(--spacing-unit) * 1);">
                        ✓ Gestão autónoma
                    </h3>
                    <p style="color: var(--gray-dark);">
                        Cancelar ou reagendar diretamente na interface, sem chamadas telefónicas.
                    </p>
                </div>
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

<?php include_once 'includes/footer.php'; ?>
