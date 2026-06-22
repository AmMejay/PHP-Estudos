document.addEventListener("DOMContentLoaded", () => {
  const URL_API =
    "http://localhost:8080/API_PESSOAS/Controllers/pessoaController.php";

  const btnListar = document.getElementById("listarPessoas");
  const lista = document.querySelector(".lista");

  const btnFiltrar = document.getElementById("filtrar");
  const filtro = document.querySelector(".filtro");

  function createData() {
    lista.innerHTML = "";

    fetch(URL_API)
      .then((res) => res.json())
      .then((data) => {
        data.forEach((pessoa) => {
          const item = document.createElement("li");
          item.textContent = `${pessoa.id} - ${pessoa.nome}`;
          lista.appendChild(item);
        });
      })
      .catch((error) => console.error("Erro no GET:", error));
  }

  function filtroData() {
    const id = document.getElementById("id").value;

    filtro.innerHTML = "";

    fetch(URL_API)
      .then((res) => res.json())
      .then((data) => {
        data.forEach((pessoa) => {
          if (pessoa.id == id) {
            const item = document.createElement("li");
            item.textContent = `${pessoa.id} - ${pessoa.nome}`;
            filtro.appendChild(item);
          }
        });
      })
      .catch((error) => console.error("Erro no GET:", error));
  }

  btnListar.addEventListener("click", (e) => {
    e.preventDefault();
    createData();
  });

  btnFiltrar.addEventListener("click", (e) => {
    e.preventDefault();
    filtroData();
  });
});