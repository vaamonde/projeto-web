//funcao para exibir os livro na padina

function exibirlivros(livros) {
    const lista = document.getElementById("Listalivros");
    lista.innerHTML="";

    livros.foreach(Livros => {
        const card = document.creatElement("div");
        card.classNome = livros;

        card.innerHTML = 
        <h3>${livo.titulo}</h3>
        <p>${livro.autor}</p>

        <span class"${livro.disponivel ?'disponivel': 'indisponivel'}>
        ${livro.disponivel ? 'disponivel' : 'indisponivel'}
        </span>
        ;
        lista.appendChild(card);
    });
    
}

function buscarlivros() {

    const pesquisa = document
    .getElementById("Pesquisalivro")
    .valiue.ToLowerCase();
    const filtrados = livrosCadastrados.filter(livros =>
        
    const filtrados = livro.titulo.ToLowerCase().includes(pesquisa) ||
    const filtrados = livro.autor.ToLowerCase().includes(pesquisa) ||
    const filtrados = livros.genero.ToLowerCase().includes(pesquisa) 
    );

    exibirlivros(filtrados);
    
}