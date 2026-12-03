// En celular cada celda muestra el nombre de su columna
document.querySelectorAll("table").forEach((t) => {
  const titulos = [...t.querySelectorAll("th")].map((th) => th.textContent);
  t.querySelectorAll("tr").forEach((tr) =>
    tr.querySelectorAll("td").forEach((td, i) => (td.dataset.titulo = titulos[i] || "")));
});

// Pide confirmación antes de enviar cualquier formulario que cambie datos
const ventana = document.getElementById("confirmar");
let pendiente = null;
document.addEventListener("submit", (e) => {
  const f = e.target;
  if (f.method !== "post" || f.hasAttribute("data-sin-confirmar")) return;
  if (f.dataset.confirmado) { delete f.dataset.confirmado; return; }
  e.preventDefault();
  const boton = e.submitter;
  pendiente = { f, boton };
  document.getElementById("confirmar-texto").textContent =
    f.dataset.confirmar || "¿Confirmas: " + (boton ? boton.textContent.trim() : "continuar") + "?";
  ventana.showModal();
});
document.getElementById("no").onclick = () => ventana.close();
document.getElementById("si").onclick = () => {
  ventana.close();
  pendiente.f.dataset.confirmado = "1";
  pendiente.f.requestSubmit(pendiente.boton);
};
