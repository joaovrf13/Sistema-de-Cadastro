<?php 

    $NomeProduto = $_POST['nomeProduto'];
    $Descricao = $_POST['descricaoProduto'];
    $Quantidade = intval($_POST['quantidade']);

    require 'conexaobanco.php';
   
      $InserirProduto = $conexao->prepare("INSERT INTO produtos (nome, descricao, quantidade) VALUES (?, ?, ?)"); $InserirProduto->bind_param("ssi", $NomeProduto, $Descricao, $Quantidade);

    if ($InserirProduto->execute()){ 
    echo "Produto inserido com sucesso!";
     } 
    else {
     echo "Erro ao inserir produto: " . $InserirProduto->error; 
     } 
    
    $InserirProduto->close(); 
    $conexao->close();

    ?>