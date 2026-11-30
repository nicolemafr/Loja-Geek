const btnDiminuir = document.getElementById("btnDiminuir");
const quantidade = document.getElementById("quantidade");
const btnAumentar = document.getElementById("btnAumentar");

if (quantidade) {
    const estoque = Number(quantidade.dataset.estoque);
    let valor = Number(quantidade.textContent);

    btnAumentar.addEventListener("click", () => {

        if (valor < estoque) {
            valor++
            quantidade.textContent = valor;
        }

    })

    btnDiminuir.addEventListener("click", () => {


        if (valor > 1) {
            valor--;

            quantidade.textContent = valor;
        }
    })


    const btnAdicionarCarrinho = document.getElementById("btnAdicionarCarrinho");

    btnAdicionarCarrinho.addEventListener("click", () => {
        const idProduto = btnAdicionarCarrinho.dataset.id;

        btnAdicionarCarrinho.href = "adicionar-carrinho.php?id=" + idProduto + "&quantidade=" + valor;
    });

}


const quantidades = document.querySelectorAll(".quantidadeProduto");

quantidades.forEach((quantidade) => {

    const btnDiminuir = quantidade.parentElement.querySelector(".btnDiminuir");
    const btnAumentar = quantidade.parentElement.querySelector(".btnAumentar");

    const estoque = Number(quantidade.dataset.estoque);
    const item = quantidade.closest(".item");
    const preco = Number(item.querySelector(".preco").dataset.preco);
    const total = item.querySelector(".total");

    btnAumentar.addEventListener("click", () => {

        let valor = Number(quantidade.textContent);

        if (valor < estoque) {
            valor++;
            quantidade.textContent = valor;

            total.textContent = "R$ " + (preco * valor).toFixed(2).replace(".", ",");

            atualizarResumo();
        }

    });

    btnDiminuir.addEventListener("click", () => {

        let valor = Number(quantidade.textContent);

        if (valor > 1) {
            valor--;
            quantidade.textContent = valor;

            total.textContent = "R$ " + (preco * valor).toFixed(2).replace(".", ",");

             atualizarResumo();
        }


    });

});

function atualizarResumo() {

    let subtotal = 0;

    quantidades.forEach((quantidade) => {

        const item = quantidade.closest(".item");
        const preco = Number(item.querySelector(".preco").dataset.preco);

        subtotal += preco * Number(quantidade.textContent);

    });

    const entrega = Number(document.getElementById("valorEntrega").dataset.entrega);
 
    document.getElementById("subtotal").textContent =
        "R$ " + subtotal.toFixed(2).replace(".", ",");

    document.getElementById("totalCompra").textContent =
        "R$ " + (subtotal + entrega).toFixed(2).replace(".", ",");

}