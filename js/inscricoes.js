document.addEventListener('DOMContentLoaded', () => {
    const form = document.getElementById('registration-form');
    const cpfInput = document.getElementById('cpf');
    const msgDiv = document.getElementById('registration-msg');
    const msgAlert = msgDiv.querySelector('.alert');
    const submitBtn = document.getElementById('registration-submit-btn');
    const carregando = document.getElementById('carregandoFormInscricao');

    // Máscara de CPF
    cpfInput.addEventListener('input', function() {
        let value = cpfInput.value.replace(/\D/g, '');
        if (value.length > 11) value = value.slice(0, 11);
        value = value.replace(/(\d{3})(\d)/, '$1.$2');
        value = value.replace(/(\d{3})(\d)/, '$1.$2');
        value = value.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
        cpfInput.value = value;
    });

    form.addEventListener('submit', async (e) => {
        e.preventDefault();

        // Remove máscara do CPF antes de enviar
        cpfInput.value = cpfInput.value.replace(/\D/g, '');

        // Reset mensagem
        msgDiv.style.display = 'none';
        msgAlert.className = 'alert';
        msgAlert.textContent = '';
        carregando.style.display = 'inline';
        submitBtn.disabled = true;

        const formData = new FormData(form);

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: formData
            });

            if (!response.ok) throw new Error('Erro na requisição');

            const data = await response.json();

            msgDiv.style.display = 'block';
            msgAlert.textContent = data.message;

            if (data.success) {
                msgAlert.classList.add('alert-success');
                form.reset();
            } else {
                msgAlert.classList.add('alert-danger');
            }

        } catch (error) {
            console.error('Erro:', error);
            msgDiv.style.display = 'block';
            msgAlert.textContent = '❌ Erro de conexão ou no servidor. Tente novamente.';
            msgAlert.className = 'alert alert-danger';
        } finally {
            carregando.style.display = 'none';
            submitBtn.disabled = false;
        }
    });
});
