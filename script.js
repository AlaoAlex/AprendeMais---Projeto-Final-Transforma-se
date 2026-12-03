function mostrarForm(formId){
    document.querySelectorAll(".form-box").forEach(form => form.classList.remove("active"));
    document.getElementById(formId).classList.add("active");
}

function mostrarContent(contentId){
    document.querySelectorAll(".content-box").forEach(content => content.classList.remove("active"));
    document.getElementById(contentId).classList.add("active");
}