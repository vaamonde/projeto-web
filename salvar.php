<?php
// 1. Conecta no seu banco exato
$conexao = new mysqli("localhost", "biblioteca_social", "biblioteca_social", "biblioteca_social");

if ($conexao->connect_error) {
    die("Erro de conexão: " . $conexao->connect_error);
}

// 2. Recebe os dados do formulário
$nome     = $_POST['nome'];
$email    = $_POST['email'];
$telefone = $_POST['Telefone'];
$id_livro = $_POST['livro'];

// 3. Verifica se o e-mail já existe na tabela usuarios
$busca = $conexao->prepare("SELECT id_usuarios FROM usuarios WHERE email = ?");
$busca->bind_param("s", $email);
$busca->execute();
$resultado = $busca->get_result();

if ($resultado->num_rows > 0) {
    // Se o usuário já existe, pega o ID dele
    $linha = $resultado->fetch_assoc();
    $id_usuario = $linha['id_usuarios'];
} else {
    // Se não existe, cadastra na tabela usuarios (com uma senha padrão '123456')
    $senha_padrao = "123456";
    $insere_user = $conexao->prepare("INSERT INTO usuarios (nome, email, senha, telefone) VALUES (?, ?, ?, ?)");
    $insere_user->bind_param("ssss", $nome, $email, $senha_padrao, $telefone);
    $insere_user->execute();
    $id_usuario = $conexao->insert_id;
}

// 4. Salva na tabela fila_espera usando o id_usuarios e o id_livros
$insere_fila = $conexao->prepare("INSERT INTO fila_espera (id_usuarios, id_livros) VALUES (?, ?)");
$insere_fila->bind_param("ii", $id_usuario, $id_livro);

if ($insere_fila->execute()) {
    echo "<h1>Sucesso!</h1><p>Você entrou na fila de espera.</p><a href='pagina4.html'>Voltar</a>";
} else {
    echo "Erro ao salvar na fila: " . $conexao->error;
}

$conexao->close();
?>
