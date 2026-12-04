let btnOk = document.getElementById("btn-ok");
let modalPix = document.querySelector(".modal-pix");

btnOk.addEventListener("click" , ()=>{
    modalPix.classList.remove("isOpen");

    window.location.href = "detalhes.php";
});