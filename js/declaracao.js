document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('declaracao-form');
    const cpfInput = document.getElementById('decCpf');
    const alertBox = document.getElementById('decCpfAlert');
    const carregando = document.getElementById('carregandoDeclaracaoInscricao');

    // Função para aplicar máscara de CPF
    cpfInput.addEventListener('input', function (e) {
        let value = cpfInput.value.replace(/\D/g, ''); // remove tudo que não é número
        if (value.length > 11) value = value.slice(0, 11);
        value = value.replace(/(\d{3})(\d)/, '$1.$2');
        value = value.replace(/(\d{3})(\d)/, '$1.$2');
        value = value.replace(/(\d{3})(\d{1,2})$/, '$1-$2');
        cpfInput.value = value;
    });

    form.addEventListener('submit', async function (e) {
        e.preventDefault();

        let cpf = cpfInput.value.trim();
        alertBox.style.display = 'none';

        if (!cpf) {
            alertBox.textContent = 'CPF é obrigatório.';
            alertBox.style.display = 'block';
            return;
        }

        // Remover máscara antes de enviar
        cpf = cpf.replace(/\D/g, '');

        carregando.style.display = 'block';

        try {
            const formData = new FormData();
            formData.append('cpf', cpf); // enviar CPF limpo

            const response = await fetch(form.action, {
                method: 'POST',
                body: formData
            });

            const result = await response.json();

            if (result.success) {
                // Cria Blob do PDF
                const blob = new Blob([Uint8Array.from(atob(result.pdf_base64), c => c.charCodeAt(0))], { type: 'application/pdf' });
                const link = document.createElement('a');
                link.href = URL.createObjectURL(blob);
                link.download = result.filename;
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            } else {
                // Criar link temporário para download
                const link = document.createElement('a');
                link.href = result.pdf;
                link.download = result.pdf.split('/').pop();
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            }
        } catch (err) {
            console.error('Erro:', err);
            alertBox.textContent = 'Ocorreu um erro. Tente novamente.';
            alertBox.style.display = 'block';
            console.error(err);
        } finally {
            carregando.style.display = 'none';
        }
    });
});
