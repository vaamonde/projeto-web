// Funções para listar e pesquisar os livros na página

let livrosCadastrados = [];

function criarElemento(tag, texto, classe) {
    const elemento = document.createElement(tag);
    elemento.textContent = texto;
    if (classe) elemento.className = classe;
    return elemento;
}

function exibirLivros(livros) {
    const lista = document.getElementById("listalivros");
    lista.innerHTML = "";

    if (livros.length === 0) {
        lista.appendChild(criarElemento("p", "Nenhum livro encontrado."));
        return;
    }

    livros.forEach(livro => {
        const situacao = livro.disponivel ? "disponivel" : "indisponivel";
        const card = criarElemento("div", "", "livros");
        card.append(
            criarElemento("h3", livro.titulo),
            criarElemento("p", livro.autor),
            criarElemento("p", livro.categoria),
            criarElemento("span", situacao, situacao)
        );
        lista.appendChild(card);
    });
}

function buscarLivros() {
    const pesquisa = document.getElementById("PesquisaLivro").value.toLowerCase();

    exibirLivros(livrosCadastrados.filter(livro =>
        livro.titulo.toLowerCase().includes(pesquisa) ||
        livro.autor.toLowerCase().includes(pesquisa) ||
        livro.categoria.toLowerCase().includes(pesquisa)
    ));
}

async function carregarLivros() {
    try {
        const resposta = await fetch("listar_livros.php");
        if (!resposta.ok) throw new Error("HTTP " + resposta.status);
        livrosCadastrados = await resposta.json();
        exibirLivros(livrosCadastrados);
    } catch (erro) {
        console.error(erro);
        document.getElementById("listalivros").textContent = "Não foi possível carregar os livros.";
    }
}

carregarLivros();
