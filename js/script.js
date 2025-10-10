const hamburger = document.getElementById("hamburger");
const navLinks = document.getElementById("nav-links");

hamburger.addEventListener("click", () => {
  hamburger.classList.toggle("active");
  navLinks.classList.toggle("active");
});

document.addEventListener("DOMContentLoaded", function() {
  const perguntas = document.querySelectorAll(".pergunta");

  perguntas.forEach(function (pergunta) {
    const botoes = pergunta.querySelectorAll(".resposta");
    const input = pergunta.querySelector("input[type='hidden']");

    botoes.forEach(function (botao) {
      botao.addEventListener("click", function () {
        input.value = botao.getAttribute("data-resposta");

        // Remove destaque de todos os outros
        botoes.forEach(function (btn) {
          btn.classList.remove("selecionado");
        });

        // Destaca o clicado
        botao.classList.add("selecionado");
      });
    });
  });

  document.getElementById("quizForm").addEventListener("submit", function (e) {
    let incompleto = false;
    document.querySelectorAll(".pergunta input[type='hidden']").forEach(function (input) {
      if (input.value.trim() === "") {
        incompleto = true;
      }
    });

    if (incompleto) {
      e.preventDefault();
      alert("⚠️ Responda todas as perguntas antes de enviar.");
    }
  });
  document.querySelectorAll('.pergunta').forEach((perguntaDiv) => {
    const botoes = perguntaDiv.querySelectorAll('.resposta');
    const input = perguntaDiv.querySelector('input[type="hidden"]');

    botoes.forEach((botao) => {
      botao.addEventListener('click', () => {
        // Preenche o input hidden com a resposta clicada
        input.value = botao.getAttribute('data-resposta');

        // Destaca visualmente a opção selecionada
        botoes.forEach(btn => btn.classList.remove('selecionado'));
        botao.classList.add('selecionado');
      });
    });
  });
});