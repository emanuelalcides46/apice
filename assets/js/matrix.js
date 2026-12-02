// Chuva de caracteres estilo Matrix
const canvas = document.getElementById("matrix");
const ctx = canvas.getContext("2d");

function ajustar() {
  canvas.width = window.innerWidth;
  canvas.height = window.innerHeight;
}
ajustar();
window.addEventListener("resize", ajustar);

const letras = "ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789ｱｲｳｴｵｶｷｸｹｺ♻";
const tamanho = 16;
let gotas = [];

function iniciarGotas() {
  gotas = Array(Math.floor(canvas.width / tamanho)).fill(1);
}
iniciarGotas();
window.addEventListener("resize", iniciarGotas);

function desenhar() {
  ctx.fillStyle = "rgba(2, 10, 4, 0.08)";
  ctx.fillRect(0, 0, canvas.width, canvas.height);
  ctx.fillStyle = "#00ff41";
  ctx.font = tamanho + "px monospace";

  for (let i = 0; i < gotas.length; i++) {
    const letra = letras[Math.floor(Math.random() * letras.length)];
    ctx.fillText(letra, i * tamanho, gotas[i] * tamanho);
    if (gotas[i] * tamanho > canvas.height && Math.random() > 0.975) {
      gotas[i] = 0;
    }
    gotas[i]++;
  }
}
setInterval(desenhar, 50);

// Efeito 3D nos cards (inclina conforme o mouse)
document.querySelectorAll(".card").forEach(function (card) {
  card.addEventListener("mousemove", function (e) {
    const r = card.getBoundingClientRect();
    const x = (e.clientX - r.left) / r.width - 0.5;
    const y = (e.clientY - r.top) / r.height - 0.5;
    card.style.transform =
      "rotateY(" + x * 16 + "deg) rotateX(" + -y * 16 + "deg)";
  });
  card.addEventListener("mouseleave", function () {
    card.style.transform = "rotateY(0) rotateX(0)";
  });
});