
<div id="modalEditar" class="modal">

    <div class="modal-conteudo">

        <h2>Editar sonho</h2>

        <form action="index.php?action=editar" method="POST">

            <input type="hidden" name="id" id="valorId">

            <p>
                <input type="text" name="nome" id="editarNome" placeholder="Nome do sonho" required>
            </p>

            <p>
                <textarea name="descricao" id="editarDescricao" placeholder="O que é necessário para realizar esse sonho?" required></textarea>
            </p>

            <button type="submit">Salvar</button>

            <button type="button" onclick="fecharModal()">Cancelar</button>

        </form>

    </div>

</div>
