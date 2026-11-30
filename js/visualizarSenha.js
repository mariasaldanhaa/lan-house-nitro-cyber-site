function visualizarSenha(idCampo, botao) {
    const campo = document.getElementById(idCampo);
    const icone = botao.querySelector("i");

    if (!campo || !icone) {
        console.error("Campo de senha ou ícone não encontrado.");
        return;
    }

    if (campo.type === "password") {
        campo.type = "text";
        icone.classList.replace("bi-eye", "bi-eye-slash");
        botao.setAttribute("aria-label", "Ocultar senha");
    } else {
        campo.type = "password";
        icone.classList.replace("bi-eye-slash", "bi-eye");
        botao.setAttribute("aria-label", "Mostrar senha");
    }
}