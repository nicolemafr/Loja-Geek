const botoesEditar = document.querySelectorAll(".editar");
const modal = document.getElementById("modalEditar");
const fecharModal = document.getElementById("fecharModal");
const idPedido = document.getElementById("idPedido");
const statusPedido = document.getElementById("statusPedido");

botoesEditar.forEach((botao) => {
    botao.addEventListener("click", () => {
        const id = botao.dataset.id;
        const status = botao.dataset.status;

        idPedido.value = id;
        statusPedido.value = status;
        modal.classList.add("isOpen");
    });
});

fecharModal.addEventListener("click", () => {
    modal.classList.remove("isOpen");
});

modal.addEventListener("click", (event) => {
    if (event.target === modal) {
        modal.classList.remove("isOpen");
    }
});

document.addEventListener("keydown", (event) => {
    if (event.key === "Escape") {
        modal.classList.remove("isOpen");
    }
});
