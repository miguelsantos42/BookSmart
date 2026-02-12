<?php
$page_title = "Resumo Final";
include_once '../includes/header.php';
?>

<div class="main-content">
    <div class="container" style="max-width: 900px; margin: 0 auto; padding: calc(var(--spacing-unit) * 3) calc(var(--spacing-unit) * 2);">
        <h1 class="text-center" style="margin-bottom: calc(var(--spacing-unit) * 3); color: var(--primary-blue);">
            Resumo da Entrega Final
        </h1>

        <!-- Relatório PDF -->
        <section style="background-color: var(--gray-light); padding: calc(var(--spacing-unit) * 2); border-radius: var(--border-radius); margin-bottom: calc(var(--spacing-unit) * 2); box-shadow: var(--shadow);">
            <h2 style="color: var(--primary-blue); margin-bottom: calc(var(--spacing-unit) * 1);">📄 Relatório de Especificação</h2>
            <p style="margin-bottom: calc(var(--spacing-unit) * 1);">O relatório completo de especificação do projeto, desenvolvido durante as assignments:</p>
            <p>
                <a href="../BookSmart.pdf" download style="display: inline-block; padding: calc(var(--spacing-unit) * 0.75) calc(var(--spacing-unit) * 1.5); background-color: var(--primary-blue); color: white; text-decoration: none; border-radius: var(--border-radius); font-weight: 500; transition: background-color 0.3s;">
                    📥 Descarregar Relatório de Especificação (PDF)
                </a>
            </p>
            <p style="margin-top: calc(var(--spacing-unit) * 1); font-size: 0.9rem; color: var(--gray-dark);">
                Contém: Análise de requisitos, especificação funcional, design da interface, arquitetura do sistema, modelo de dados, casos de uso e diagramas.
            </p>
        </section>

        <!-- Download Código Fonte ZIP -->
        <section style="background-color: var(--gray-light); padding: calc(var(--spacing-unit) * 2); border-radius: var(--border-radius); margin-bottom: calc(var(--spacing-unit) * 2); box-shadow: var(--shadow);">
            <h2 style="color: var(--primary-blue); margin-bottom: calc(var(--spacing-unit) * 1);">📦 Código Fonte Completo</h2>
            <p style="margin-bottom: calc(var(--spacing-unit) * 1);">Download de todos os ficheiros do projeto:</p>
            <p>
                <a href="../BookSmart.zip" download style="display: inline-block; padding: calc(var(--spacing-unit) * 0.75) calc(var(--spacing-unit) * 1.5); background-color: var(--primary-blue); color: white; text-decoration: none; border-radius: var(--border-radius); font-weight: 500; transition: background-color 0.3s;">
                    📦 Descarregar Código Fonte Completo (ZIP)
                </a>
            </p>
            <p style="margin-top: calc(var(--spacing-unit) * 1); font-size: 0.9rem; color: var(--gray-dark);">
                Inclui: Todos os ficheiros PHP, estrutura de pastas, ficheiros de base de dados, configurações, documentação e recursos.
            </p>
        </section>

        <!-- CSS -->
        <section style="background-color: var(--gray-light); padding: calc(var(--spacing-unit) * 2); border-radius: var(--border-radius); margin-bottom: calc(var(--spacing-unit) * 2); box-shadow: var(--shadow);">
            <h2 style="color: var(--primary-blue); margin-bottom: calc(var(--spacing-unit) * 1);">🎨 Ficheiro de Estilos (CSS)</h2>
            <p style="margin-bottom: calc(var(--spacing-unit) * 1);">Download do ficheiro CSS principal da aplicação:</p>
            <p>
                <a href="../css/style.css" download style="display: inline-block; padding: calc(var(--spacing-unit) * 0.75) calc(var(--spacing-unit) * 1.5); background-color: var(--primary-blue); color: white; text-decoration: none; border-radius: var(--border-radius); font-weight: 500; transition: background-color 0.3s;">
                    📥 Descarregar style.css
                </a>
            </p>
            <p style="margin-top: calc(var(--spacing-unit) * 1); font-size: 0.9rem; color: var(--gray-dark);">
                Sistema de design baseado em variáveis CSS, layout responsivo, tipografia Roboto.
            </p>
        </section>

        <!-- Foto e Nome -->
        <section style="background-color: var(--gray-light); padding: calc(var(--spacing-unit) * 2); border-radius: var(--border-radius); margin-bottom: calc(var(--spacing-unit) * 2); box-shadow: var(--shadow); text-align: center;">
            <h2 style="color: var(--primary-blue); margin-bottom: calc(var(--spacing-unit) * 1.5);">👤 Autor do Projeto</h2>
            <img src="../images/202008450.jpg" alt="Foto do Miguel" style="width: 180px; height: 180px; object-fit: cover; border-radius: 50%; border: 4px solid var(--primary-blue); margin-bottom: calc(var(--spacing-unit) * 1.5); box-shadow: var(--shadow);">
            <p style="font-size: 1.3rem; font-weight: 600; color: var(--gray-text); margin-bottom: calc(var(--spacing-unit) * 0.5);">
                <strong>Miguel Santos</strong>
            </p>
            <p style="font-size: 1.3rem; font-weight: 600; color: var(--gray-text); margin-bottom: calc(var(--spacing-unit) * 0.5);">
                <strong>Nº Mecanográfico: 202008450</strong>
            </p>
            <p style="font-size: 1.3rem; font-weight: 600; color: var(--gray-text); margin-bottom: calc(var(--spacing-unit) * 0.5);">
                <strong>Curso: Mestrado em Engenharia de Serviços e Gestão</strong>
            </p>
           
        </section>

        <!-- Credenciais -->
        <section style="background-color: var(--gray-light); padding: calc(var(--spacing-unit) * 2); border-radius: var(--border-radius); margin-bottom: calc(var(--spacing-unit) * 2); box-shadow: var(--shadow);">
            <h2 style="color: var(--primary-blue); margin-bottom: calc(var(--spacing-unit) * 1.5);">🔐 Credenciais para Acesso à Aplicação</h2>
            <div style="background-color: white; padding: calc(var(--spacing-unit) * 1.5); border-radius: var(--border-radius); border-left: 4px solid var(--primary-blue);">
                <table style="width: 100%; border-collapse: collapse;">
                    <tr style="border-bottom: 1px solid var(--gray-medium);">
                        <td style="padding: calc(var(--spacing-unit) * 0.75) 0; font-weight: 600; color: var(--gray-text); width: 120px;">
                            Email:
                        </td>
                        <td style="padding: calc(var(--spacing-unit) * 0.75) 0; color: var(--gray-dark); font-family: monospace; font-size: 1rem;">
                            admin@booksmart.com
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: calc(var(--spacing-unit) * 0.75) 0; font-weight: 600; color: var(--gray-text);">
                            Palavra-passe:
                        </td>
                        <td style="padding: calc(var(--spacing-unit) * 0.75) 0; color: var(--gray-dark); font-family: monospace; font-size: 1rem;">
                            password123
                        </td>
                    </tr>
                </table>
            </div>
        </section>

        <!-- Notas Técnicas -->
        <section style="background-color: var(--gray-light); padding: calc(var(--spacing-unit) * 2); border-radius: var(--border-radius); margin-bottom: calc(var(--spacing-unit) * 2); box-shadow: var(--shadow);">
            <h2 style="color: var(--primary-blue); margin-bottom: calc(var(--spacing-unit) * 1);">ℹ️ Notas Técnicas</h2>
            <ul style="list-style: none; padding: 0;">
                <li style="padding: calc(var(--spacing-unit) * 0.5) 0; color: var(--gray-dark);">
                    ✓ <strong>Browser recomendado:</strong> Chrome ou Safari 
                </li>
                <li style="padding: calc(var(--spacing-unit) * 0.5) 0; color: var(--gray-dark);">
                    ✓ <strong>Resolução mínima:</strong> 1366x768 pixels
                </li>
                <li style="padding: calc(var(--spacing-unit) * 0.5) 0; color: var(--gray-dark);">
                    ✓ <strong>PHP:</strong> Versão 7.4 ou superior
                </li>
                <li style="padding: calc(var(--spacing-unit) * 0.5) 0; color: var(--gray-dark);">
                    ✓ <strong>MySQL:</strong> Versão 5.7+
                </li>
            </ul>
        </section>


    </div>
</div>

<style>
    a[style*="background-color: var(--primary-blue)"]:hover {
        background-color: #2d8bb8 !important;
    }
</style>

<?php include_once '../includes/footer.php'; ?>
