
<?php

require_once __DIR__ . '/../model/sonho.php';

class sonhoController {
    private $sonhoModel;

    public function __construct() {
        $this->sonhoModel = new Sonho();
    }

    public function listarSonhos() {
        if (!isset($_SESSION['id'])) {
            header("Location: index.php");
            exit;
        }

        $sonhos = $this->sonhoModel->listar($_SESSION['id']);
        include __DIR__ . '/../view/listar.php';
    }

    public function criar() {
        if (!isset($_SESSION['id'])) {
            header("Location: index.php");
            exit;
        }

        if (isset($_POST['nome'], $_POST['descricao']) &&
            !empty(trim($_POST['nome'])) &&
            !empty(trim($_POST['descricao']))) {

            $this->sonhoModel->criar(
                trim($_POST['nome']),
                trim($_POST['descricao']),
                $_SESSION['id']
            );
        }

        header("Location: index.php?action=sonhos");
        exit;
    }

    public function excluir() {
        if (!isset($_SESSION['id'])) {
            header("Location: index.php");
            exit;
        }

        if (isset($_GET['id'])) {
            $this->sonhoModel->excluir(
                (int) $_GET['id'],
                $_SESSION['id']
            );
        }

        header("Location: index.php?action=sonhos");
        exit;
    }

    public function editar() {
        if (!isset($_SESSION['id'])) {
            header("Location: index.php");
            exit;
        }

        if (isset($_POST['id'], $_POST['nome'], $_POST['descricao']) &&
            !empty(trim($_POST['nome'])) &&
            !empty(trim($_POST['descricao']))) {

            $this->sonhoModel->editar(
                (int) $_POST['id'],
                trim($_POST['nome']),
                trim($_POST['descricao']),
                $_SESSION['id']
            );
        }

        header("Location: index.php?action=sonhos");
        exit;
    }
}

?>
