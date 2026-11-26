<?php

/*
//Testar a conexão com o banco de dados
require_once("util/Conexao.php");

$conexao = Conexao::getConexao();
print_r($conexao);
exit;
*/

require_once("modelo/ClientePF.php");
require_once("dao/ClienteDAO.php");

$clienteDAO = new ClienteDAO();

do {
    echo "\n\n---CADASTRO DE CLIENTES----\n";
    echo "1- Inserir Cliente PF\n";
    echo "2- Inserir Cliente PJ\n";
    echo "3- Listar\n";
    echo "4- Buscar\n";
    echo "5- Excluir\n";
    echo "0- Sair\n";

    $opcao = readline("Informe a opção: ");

    switch($opcao) {
        case 1:
            //Inserir
            $clientePF = new ClientePF();
            $clientePF->setNomeCompleto(readline("Informe o nome completo: "));
            $clientePF->setNomeSocial(readline("Informe o nome social: "));
            $clientePF->setCpf(readline("Informe o CPF: "));
            $clientePF->setEmail(readline("Informe o e-mail: "));

            $clienteDAO->inserir($clientePF);            
            break;

        case 2:
            $clientePJ = new ClientePJ();
            $clientePJ->setRazaoSocial(readline("Informe a razão social: "));
            $clientePJ->setNomeSocial(readline("Informe o nome social: "));
            $clientePJ->setCnpj(readline("Informe o CNPJ: "));
            $clientePJ->setEmail(readline("Informe o e-mail: "));

            $clienteDAO->inserir($clientePJ);
            break;

        case 3:
            //Listar
            $clientes = $clienteDAO->listar();
            foreach($clientes as $c) {
                echo $c . "\n";
            }
            
            break;

        case 4:
            //Buscar
            //1- Ler o ID do cliente a ser buscado
            $id = readline("Informe o ID do cliente: ");

            //2- Buscar o cliente no banco de dados pelo ID (DAO)
            $cliente = $clienteDAO->buscarPorId($id);

            if($cliente != null)
                //3- Exibir os dados do cliente
                echo $cliente . "\n";
            else
                //3.1- OU mensagem que nenhum cliente foi encontrado
                echo "Cliente não econtrado!\n"; 

            break;

        case 5:
            //1- Ler o ID do cliente a ser excluido
            $id = readline("Informe o ID do cliente: ");

            //2- Validar se o cliente existe (chamar o buscar do DAO)
            //2.1-  Encerrar caso o cliente não exista
            $cliente = $clienteDAO->buscarPorId($id);
            if($cliente != null) {
                //3- Excluir o cliente do banco de dados (chamar o DAO)
                $clienteDAO->excluir($id);

                //4- Mensagem que o cliente foi excluido com sucesso
                echo "Cliente excluído com sucesso!\n";
            
            } else
                echo "Cliente não econtrado!\n"; 

            break;

        case 0:
            echo "Programa encerrado!\n";
            break;

        default:
            echo "Opção inválida!\n";

    }


} while($opcao != 0);