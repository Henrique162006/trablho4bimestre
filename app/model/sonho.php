
<?php

require_once __DIR__ . '/../config/database.php';

class Sonho {
    private $conn;

    public function __construct() {
        $db = new Database();
        $this->conn = $db->conectar();
    }

    public function listar($usuarioId) {
        $sql = "SELECT * FROM sonhos
                WHERE usuario_id = ?
                ORDER BY id DESC";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("i", $usuarioId);
        $stmt->execute();

        $resultado = $stmt->get_result();
        $sonhos = [];

        while ($row = $resultado->fetch_assoc()) {
            $sonhos[] = $row;
        }

        $stmt->close();

        return $sonhos;
    }

    public function criar($nome, $descricao, $usuarioId) {
        $sql = "INSERT INTO sonhos (nome, descricao, usuario_id)
                VALUES (?, ?, ?)";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssi", $nome, $descricao, $usuarioId);

        $resultado = $stmt->execute();
        $stmt->close();

        return $resultado;
    }

    public function excluir($id, $usuarioId) {
        $sql = "DELETE FROM sonhos
                WHERE id = ? AND usuario_id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ii", $id, $usuarioId);

        $resultado = $stmt->execute();
        $stmt->close();

        return $resultado;
    }

    public function editar($id, $nome, $descricao, $usuarioId) {
        $sql = "UPDATE sonhos
                SET nome = ?, descricao = ?
                WHERE id = ? AND usuario_id = ?";

        $stmt = $this->conn->prepare($sql);
        $stmt->bind_param("ssii", $nome, $descricao, $id, $usuarioId);

        $resultado = $stmt->execute();
        $stmt->close();

        return $resultado;
    }
}

?>
