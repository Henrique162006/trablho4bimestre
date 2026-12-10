
<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Lista de Sonhos</title>
    <style>
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
        }

        .modal-conteudo {
            background-color: white;
            width: 400px;
            margin: 150px auto;
            padding: 20px;
            border-radius: 10px;
        }
    </style>
</head>
<body>

    <h1>Lista de Sonhos</h1>

    <p>
        <a href="index.php?action=painel">Voltar ao painel</a>
    </p>

    <form action="index.php?action=criar" method="POST">
        <p>
            <input type="text" name="nome" placeholder="Nome do sonho" required>
        </p>

        <p>
            <textarea name="descricao" placeholder="O que é necessário para realizar esse sonho?" required></textarea>
        </p>

        <button type="submit">Adicionar</button>
    </form>

    <h2>Seus sonhos</h2>

    <?php if (!empty($sonhos)): ?>
        <ul>
            <?php foreach ($sonhos as $sonho): ?>
                <li>
                    <strong><?php echo htmlspecialchars($sonho['nome']); ?></strong>

                    <p><?php echo htmlspecialchars($sonho['descricao']); ?></p>

                    <a href="index.php?action=excluir&id=<?php echo $sonho['id']; ?>">
                        Excluir
                    </a>

                    <button
                        type="button"
                        onclick='abrirModal(<?php echo (int) $sonho["id"]; ?>, <?php echo json_encode($sonho["nome"]); ?>, <?php echo json_encode($sonho["descricao"]); ?>)'>
                        Editar
                    </button>
                </li>
            <?php endforeach; ?>
        </ul>
    <?php else: ?>
        <p>Não há sonhos ainda!</p>
    <?php endif; ?>

    <?php include __DIR__ . '/modalEditar.php'; ?>

    <script>
        function abrirModal(id, nome, descricao) {
            document.getElementById("modalEditar").style.display = "block";
            document.getElementById("valorId").value = id;
            document.getElementById("editarNome").value = nome;
            document.getElementById("editarDescricao").value = descricao;
        }

        function fecharModal() {
            document.getElementById("modalEditar").style.display = "none";
        }
    </script>

</body>
</html>
