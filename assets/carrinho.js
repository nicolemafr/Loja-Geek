const BotoesCarrinho = document.querySelectorAll(".BtnCarrinho");

BotoesCarrinho.forEach((botao) => {
    botao.addEventListener("click", () => {
        const idProduto = botao.dataset.id;
        fetch("adicionar-carrinho.php?id=" + idProduto + "&quantidade=1");
        alert("Produto adicionado ao carrinho!");
    });

});