<?php

require_once("dao/ClienteDao.php");
require_once("modelo/ClientePF.php");
require_once("modelo/ClientePJ.php");

//Teste da conexão com o banco
/*
require_once("util/Conexao.php");
$pdo = Conexao::getConexao();
print_r($pdo);
exit;

*/


do {
    echo "\n\n----CADASTRO DE CLIENTES----\n";
    echo "1- Cadastrar Cliente PF\n";
    echo "2- Cadastrar Cliente PJ\n";
    echo "3- Listar Clientes\n";
    echo "4- Buscar Cliente\n";
    echo "5- Excluir Cliente\n";
    echo "0- Sair\n";

    $opcao = readline("Informe a opção: ");
    switch ($opcao) {
        case 1:
            $cliente = new ClientePF();
            $cliente->setNome(readline("Informe o nome do cliente: "));
            $cliente->setNomeSocial(readline("Informe o nome social do cliente: "));
            $cliente->setCpf(readline("Informe o CPF do cliente: "));
            $cliente->setEmail(readline("Informe o email do cliente: "));

            //Persistir o objeto no database

            $dao = new ClienteDao();
            $dao->inserir($cliente);
            print "Cliente PF inserido com sucesso!";

            break;

        case 2:
            $cliente = new ClientePJ();
            $cliente->setNomeSocial(readline("Informe o nome social: "));
            $cliente->setEmail(readline("Informe o email: "));
            $cliente->setRazaoSocial(readline("Informe a razão social: "));
            $cliente->setCnpj(readline("Informe o CNPJ: "));

            $dao = new ClienteDao();
            $dao->inserir($cliente);
            print "Cliente PJ inserido com sucesso!";

            break;

        case 3:
        
            $dao = new ClienteDao();
            $clientes = $dao->listar();

            foreach ($clientes as $c) {
                print $c["id"] . " - " . $c["nome_social"] . "\n";
            }
            break;

        case 4:
            echo "Não implementado!\n";
            break;

        case 5:
            echo "Não implementado!\n";
            break;

        case 0:
            echo "Programa encerrado!\n";
            break;

        default:
            echo "Opção inválida!";
    }
} while($opcao != 0);
