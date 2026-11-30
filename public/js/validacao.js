// =====================================================
// Validação dos formulários (loja e painel)
// Usa atributos nos campos:
//   data-obrigatorio, data-min="6", data-igual="idDoOutroCampo"
//   data-tipo="email | telefone | positivo | inteiro | imagem"
//   data-mascara="telefone"
// O PHP valida de novo no servidor, isso aqui é só pra ajudar o usuário.
// =====================================================

function validarCampo(campo) {
    const valor = campo.value.trim();

    if (campo.hasAttribute('data-obrigatorio') && valor === '') {
        return 'Campo obrigatório.';
    }
    if (valor === '' && campo.type !== 'file') return '';

    const min = parseInt(campo.dataset.min || 0);
    if (min && valor.length < min) {
        return `Mínimo de ${min} caracteres.`;
    }

    switch (campo.dataset.tipo) {
        case 'email':
            if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(valor)) return 'E-mail inválido.';
            break;
        case 'telefone':
            if (valor.replace(/\D/g, '').length < 10) return 'Telefone incompleto (coloque o DDD).';
            break;
        case 'positivo':
            if (!(parseFloat(valor) > 0)) return 'Informe um valor maior que zero.';
            break;
        case 'inteiro':
            if (!/^\d+$/.test(valor)) return 'Informe um número inteiro (0 ou mais).';
            break;
        case 'imagem':
            if (campo.files && campo.files[0]) {
                const arq = campo.files[0];
                if (!/\.(jpe?g|png|webp)$/i.test(arq.name)) return 'Use JPG, PNG ou WEBP.';
                if (arq.size > 2 * 1024 * 1024) return 'A imagem passa de 2MB.';
            }
            break;
    }

    if (campo.dataset.igual) {
        const outro = document.getElementById(campo.dataset.igual);
        if (outro && outro.value !== campo.value) return 'As senhas não conferem.';
    }
    return '';
}

function mostrarErro(campo, msg) {
    let span = campo.parentElement.querySelector('.erro-campo');
    if (!span) {
        span = document.createElement('span');
        span.className = 'erro-campo';
        campo.insertAdjacentElement('afterend', span);
    }
    span.textContent = msg;
    campo.classList.toggle('campo-invalido', msg !== '');
}

document.addEventListener('DOMContentLoaded', () => {

    document.querySelectorAll('form[data-validar]').forEach(form => {
        const campos = form.querySelectorAll('input, select, textarea');

        // valida quando sai do campo
        campos.forEach(c => c.addEventListener('blur', () => {
            if (c.type !== 'hidden') mostrarErro(c, validarCampo(c));
        }));

        form.addEventListener('submit', ev => {
            let primeiro = null;
            campos.forEach(c => {
                if (c.type === 'hidden') return;
                const msg = validarCampo(c);
                mostrarErro(c, msg);
                if (msg && !primeiro) primeiro = c;
            });
            if (primeiro) {
                ev.preventDefault();
                primeiro.focus();
            }
        });
    });

    // máscara de telefone: (31) 99999-9999
    document.querySelectorAll('[data-mascara="telefone"]').forEach(campo => {
        campo.addEventListener('input', () => {
            const n = campo.value.replace(/\D/g, '').slice(0, 11);
            let r = n;
            if (n.length > 10)     r = `(${n.slice(0, 2)}) ${n.slice(2, 7)}-${n.slice(7)}`;
            else if (n.length > 6) r = `(${n.slice(0, 2)}) ${n.slice(2, 6)}-${n.slice(6)}`;
            else if (n.length > 2) r = `(${n.slice(0, 2)}) ${n.slice(2)}`;
            campo.value = r;
        });
    });

    // alertas de sucesso somem depois de 4s
    document.querySelectorAll('.alert[data-autohide]').forEach(alerta => {
        setTimeout(() => {
            alerta.style.transition = 'opacity 0.5s';
            alerta.style.opacity = '0';
            setTimeout(() => alerta.remove(), 500);
        }, 4000);
    });
});

function formatarReal(valor) {
    return valor.toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
}
