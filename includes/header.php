<?php
// Determine base path for CSS and links based on where header is included from
$base_path = (strpos($_SERVER['PHP_SELF'], '/pages/') !== false || strpos($_SERVER['PHP_SELF'], '/actions/') !== false) ? '../' : '';
?>
<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - BookSmart' : 'BookSmart - Agendamento Inteligente'; ?></title>
    <link rel="stylesheet" href="<?php echo $base_path; ?>css/style.css">
</head>
<body>
    <header>
        <div class="container">
            <nav class="navbar">
                <a href="<?php echo $base_path; ?>index.php" class="logo">BookSmart</a>
                <ul class="nav-links">
                    <li><a href="<?php echo $base_path; ?>index.php">Início</a></li>
                    <li><a href="<?php echo $base_path; ?>pages/page_calendar.php">Calendário</a></li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li><a href="<?php echo $base_path; ?>pages/page_profile.php">Perfil</a></li>
                        <li><a href="<?php echo $base_path; ?>actions/action_logout.php">Sair</a></li>
                    <?php else: ?>
                        <li><a href="<?php echo $base_path; ?>pages/page_login.php">Entrar</a></li>
                    <?php endif; ?>
                </ul>
            </nav>
        </div>
    </header>
