/* =========================
   PREVIEW DE FOTO
========================= */
function previewFoto(event) {
    const preview = document.getElementById("preview");

    if (!event.target.files || !event.target.files[0]) return;

    preview.src = URL.createObjectURL(event.target.files[0]);
    preview.style.display = "block";
}

/* =========================
   INICIALIZAÇÃO
========================= */
document.addEventListener("DOMContentLoaded", () => {

    const telefone = document.getElementById("telefone");
    const cpf = document.getElementById("cpf");

    const erroTelefone = document.getElementById("erroTelefone");
    const erroCpf = document.getElementById("erroCpf");

    /* =========================
       TELEFONE (MÁSCARA BR)
    ========================= */
    if (telefone) {

        telefone.setAttribute("maxlength", "15");

        telefone.addEventListener("input", function () {

            let v = this.value.replace(/\D/g, "");
            v = v.substring(0, 11);

            // (99) 99999-9999
            v = v.replace(/^(\d{2})(\d)/g, "($1) $2");
            v = v.replace(/(\d{5})(\d)/, "$1-$2");

            this.value = v;

            const numeros = v.replace(/\D/g, "");

            if (numeros.length === 11) {
                this.style.border = "2px solid green";
                if (erroTelefone) erroTelefone.textContent = "";
            } else {
                this.style.border = "2px solid red";
                if (erroTelefone) erroTelefone.textContent = "Telefone inválido";
            }
        });
    }

    /* =========================
       CPF (MÁSCARA + VALIDAÇÃO)
    ========================= */
    if (cpf) {

        cpf.setAttribute("maxlength", "14"); // com máscara

        cpf.addEventListener("input", function () {

            let v = this.value.replace(/\D/g, "");
            v = v.substring(0, 11);

            // máscara CPF
            v = v.replace(/(\d{3})(\d)/, "$1.$2");
            v = v.replace(/(\d{3})(\d)/, "$1.$2");
            v = v.replace(/(\d{3})(\d{1,2})$/, "$1-$2");

            this.value = v;

            const numeros = v.replace(/\D/g, "");

            if (numeros.length === 11 && validarCPF(numeros)) {
                this.style.border = "2px solid green";
                if (erroCpf) erroCpf.textContent = "";
            } else {
                this.style.border = "2px solid red";
                if (erroCpf) erroCpf.textContent = "CPF inválido";
            }
        });
    }

});

/* =========================
   VALIDAÇÃO REAL DE CPF
========================= */
function validarCPF(cpf) {

    if (!cpf) return false;

    cpf = cpf.replace(/\D/g, "");

    if (cpf.length !== 11) return false;
    if (/^(\d)\1+$/.test(cpf)) return false;

    let soma = 0;
    let resto;

    /* 1º dígito */
    for (let i = 1; i <= 9; i++) {
        soma += parseInt(cpf.substring(i - 1, i)) * (11 - i);
    }

    resto = (soma * 10) % 11;
    if (resto === 10 || resto === 11) resto = 0;
    if (resto !== parseInt(cpf.substring(9, 10))) return false;

    /* 2º dígito */
    soma = 0;

    for (let i = 1; i <= 10; i++) {
        soma += parseInt(cpf.substring(i - 1, i)) * (12 - i);
    }

    resto = (soma * 10) % 11;
    if (resto === 10 || resto === 11) resto = 0;
    if (resto !== parseInt(cpf.substring(10, 11))) return false;

    return true;
}
 /* =========================
       ESPECIALIDADE X CONSELHO
    ========================= */
    const especialidade = document.getElementById("especialidade");
    const conselho = document.getElementById("tipo_conselho");

    if (especialidade && conselho) {

        especialidade.addEventListener("change", function () {

            const mapaConselhos = {
                "Medico": "CRM",
                "Enfermeiro": "COREN",
                "Tecnico de Enfermagem": "COREN",
                "Dentista": "CRO",
                "Farmaceutico": "CRF",
                "Fisioterapeuta": "CREFITO",
                "Nutricionista": "CRN",
                "Psicologo": "CRP",
                "Estudante": "RA",
                "Agente de Saúde": "Carteira de identificação oficial"
            };

            if (mapaConselhos[this.value]) {

                conselho.value = mapaConselhos[this.value];
                conselho.disabled = true;

            } else {

                conselho.value = "";
                conselho.disabled = false;

            }

        });

    }
    /* =========================
   VALIDAÇÃO DE HORÁRIO
========================= */
const horario = document.querySelector('input[name="hora_agendamento"]');

if (horario) {

    horario.addEventListener("change", function () {

        if (this.value < "08:00" || this.value > "16:00") {

            alert("Os agendamentos são permitidos apenas entre 08:00 e 16:00.");

            this.value = "";

        }

    });

}