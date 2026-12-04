document.addEventListener("DOMContentLoaded", () => {
    const btnOk = document.getElementById("btn-ok");
    const modalPix = document.querySelector(".modal-pix");

    if (!btnOk || !modalPix) {
        return;
    }

    if (modalPix.classList.contains("isOpen")) {
        btnOk.addEventListener("click", () => {
            modalPix.classList.remove("isOpen");
            window.location.href = "./historico.php";
        });
    }
});