const botoesExcluir = document.querySelectorAll(".excluir");

botoesExcluir.forEach((botao) => {

    botao.addEventListener("click", () => {

        const idProduto = botao.dataset.id;

        fetch("excluir-item.php?id=" + idProduto)
            .then(() => {
                location.reload();
            });

    });

});