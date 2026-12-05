function mostrarForm(formId){
    document.querySelectorAll(".form-box").forEach(form => form.classList.remove("active"));
    document.getElementById(formId).classList.add("active");
}

function mostrarContent(contentId){
    document.querySelectorAll(".content-box").forEach(content => content.classList.remove("active"));
    document.getElementById(contentId).classList.add("active");
}

const busca = document.querySelector("#campo-busca");
const cards = document.querySelectorAll(".trilha-inferior .box-trilha");

busca.addEventListener("input", buscarCard);

function buscarCard() {
    const buscaData = busca.value.trim().toLowerCase();

    cards.forEach((card) => {
        const textoElement = card.querySelector(".box-texto");
        const cardData = textoElement ? textoElement.textContent.toLowerCase() : "";
        const corresponde = !cardData.includes(buscaData);

        card.classList.toggle("hide", corresponde);
    });
}