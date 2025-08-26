document.addEventListener("DOMContentLoaded", function() {
    const form = document.getElementById("faleconosco-form");
    const msgDiv = document.getElementById("faleconosco-msg");
    const msgAlert = msgDiv.querySelector(".alert");
    const btnSubmit = document.getElementById("faleconosco-submit-btn");
    const carregando = document.getElementById("carregandoFormFaleconosco");

    form.addEventListener("submit", function(e) {
        e.preventDefault(); // evita reload

        // Mostrar carregando
        carregando.style.display = "block";
        btnSubmit.disabled = true;

        const formData = new FormData(form);

        fetch(form.action, {
            method: "POST",
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            carregando.style.display = "none";
            btnSubmit.disabled = false;

            msgDiv.style.display = "block";
            if(data.success) {
                msgAlert.className = "alert alert-success";
                msgAlert.textContent = data.message;
                form.reset();
            } else {
                msgAlert.className = "alert alert-danger";
                msgAlert.textContent = data.message;
            }

            // Esconder mensagem após 5 segundos
            setTimeout(() => {
                msgDiv.style.display = "none";
            }, 5000);
        })
        .catch(error => {
            console.error("Erro:", error);
            carregando.style.display = "none";
            btnSubmit.disabled = false;
            msgDiv.style.display = "block";
            msgAlert.className = "alert alert-danger";
            msgAlert.textContent = "Ocorreu um erro ao enviar a mensagem.";
            setTimeout(() => {
                msgDiv.style.display = "none";
            }, 5000);
        });
    });
});