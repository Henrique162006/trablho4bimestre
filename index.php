
<?php
session_start();

require_once __DIR__ . '/app/controller/usuarioController.php';
require_once __DIR__ . '/app/controller/sonhoController.php';

$usuarioController = new UsuarioController();
$sonhoController = new SonhoController();

$action = $_GET['action'] ?? 'index';

switch ($action) {
    case 'autenticar':
        $usuarioController->autenticar();
        break;

    case 'painel':
        $usuarioController->painel();
        break;

    case 'logout':
        $usuarioController->logout();
        break;

    case 'sonhos':
        if (!isset($_SESSION['id'])) {
            header("Location: index.php");
            exit;
        }
        $sonhoController->listarSonhos();
        break;

    case 'criar':
        if (!isset($_SESSION['id'])) {
            header("Location: index.php");
            exit;
        }
        $sonhoController->criar();
        break;

    case 'excluir':
        if (!isset($_SESSION['id'])) {
            header("Location: index.php");
            exit;
        }
        $sonhoController->excluir();
        break;

    case 'editar':
        if (!isset($_SESSION['id'])) {
            header("Location: index.php");
            exit;
        }
        $sonhoController->editar();
        break;

    default:
        $usuarioController->index();
        break;
}
?>
