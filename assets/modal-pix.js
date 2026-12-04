let btnOk = document.getElementById("btn-ok");
let modalPix = document.querySelector(".modal-pix");

if(modalPix.classList.contains("isOpen")){
    setTimeout(()=>{
        modalPix.classList.remove("isOpen");

        window.location.href("historico.php")
    }, 10000);
}

btnOk.addEventListener("click", ()=>{
    modalPix.classList.remove("isOpen");

    window.location.href = "historico.php"});