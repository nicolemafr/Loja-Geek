document.addEventListener("DOMContentLoaded", () => {
    const btnDiminuirProduto = document.getElementById("btnDiminuir");
    const btnAumentarProduto = document.getElementById("btnAumentar");
    const quantidadeProduto = document.getElementById("quantidade");
    const quantidadeInput = document.getElementById("quantidadeInput");

    if (quantidadeProduto && btnAumentarProduto && btnDiminuirProduto) {
        const estoque = Number(quantidadeProduto.dataset.estoque);
        let valor = Number(quantidadeProduto.textContent.trim());

        btnAumentarProduto.addEventListener("click", () => {
            if (valor < estoque) {
                valor++;
                quantidadeProduto.textContent = valor;

                if (quantidadeInput) {
                    quantidadeInput.value = valor;
                }
            }
        });

        btnDiminuirProduto.addEventListener("click", () => {
            if (valor > 1) {
                valor--;
                quantidadeProduto.textContent = valor;

                if (quantidadeInput) {
                    quantidadeInput.value = valor;
                }
            }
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
                salvarQuantidade(quantidade);
                atualizarResumo();
            }
        });

        btnDiminuir.addEventListener("click", () => {
            let valor = Number(quantidade.textContent);

            if (valor > 1) {
                valor--;
                quantidade.textContent = valor;
                total.textContent = "R$ " + (preco * valor).toFixed(2).replace(".", ",");
                salvarQuantidade(quantidade);
                atualizarResumo();
            }
        });
    });

    function salvarQuantidade(quantidade) {
        const idProduto = quantidade.dataset.id;
        const valor = Number(quantidade.textContent);

        fetch("atualizar-carrinho.php", {
            method: "POST",

            headers: {
                "Content-Type": "application/x-www-form-urlencoded"
            },

            body: `id_produto=${idProduto}&quantidade=${valor}`
        })
        .then(response => response.json())
        .then(data => {
            if (!data.sucesso) {
                console.error("Erro ao atualizar quantidade.");
            }
        })
        .catch(error => {
            console.error("Erro:", error);
        });
    }

    function atualizarResumo() {
        let subtotal = 0;

        quantidades.forEach((quantidade) => {
            const item = quantidade.closest(".item");
            const preco = Number(item.querySelector(".preco").dataset.preco);
            subtotal += preco * Number(quantidade.textContent);
        });

        const valorEntrega = document.getElementById("valorEntrega");
        const subtotalElemento = document.getElementById("subtotal");
        const totalElemento = document.getElementById("totalCompra");

        if (valorEntrega && subtotalElemento && totalElemento) {
            const entrega = Number(valorEntrega.dataset.entrega);

            subtotalElemento.textContent =
                "R$ " + subtotal.toFixed(2).replace(".", ",");

            totalElemento.textContent =
                "R$ " + (subtotal + entrega).toFixed(2).replace(".", ",");
        }
    }
});
