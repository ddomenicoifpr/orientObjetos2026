<?php

require_once("modelo/Cliente.php");
require_once("modelo/ClientePF.php");
require_once("modelo/ClientePJ.php");
require_once("util/Conexao.php");

class ClienteDAO {

    public function inserir(Cliente $cliente) {
        //Persistir o objeto $cliente no banco de dados
        $sql = "INSERT INTO clientes 
                    (tipo, nome_social, email, 
                    nome_completo, cpf, razao_social, cnpj)
                VALUES (?, ?, ?, ?, ?, ?, ?)";
        
        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        if($cliente instanceof ClientePF) {
            $stm->execute(array(
                $cliente->getTipo(),
                $cliente->getNomeSocial(),
                $cliente->getEmail(),
                $cliente->getNomeCompleto(),
                $cliente->getCpf(),
                null,
                null
            ));
        
        } else if($cliente instanceof ClientePJ) {
            $stm->execute(array(
                $cliente->getTipo(),
                $cliente->getNomeSocial(),
                $cliente->getEmail(),
                null,
                null,
                $cliente->getRazaoSocial(),
                $cliente->getCnpj()
            ));
        }
            
    }

    public function listar() {
        $sql = "SELECT * FROM clientes";
        
        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute();
        $dados = $stm->fetchAll();

        $clientes = $this->mapear($dados);
        return $clientes;
    }

    public function buscarPorId($idCliente) {
        $sql = "SELECT * FROM clientes WHERE id = " . $idCliente;

        $conexao = Conexao::getConexao();
        $stm = $conexao->prepare($sql);
        $stm->execute();
        $dados = $stm->fetchAll();

        //NULL (caso não encontre um cliente)
        if(count($dados) == 0)
            return null;

        //Objeto do cliente encontrado
        $clientes = $this->mapear($dados);
        return $clientes[0];
    }

    public function excluir($id) {
        $sql = "DELETE FROM clientes WHERE id = " . $id;
        $conn = Conexao::getConexao();

        $stm = $conn->prepare($sql);
        $stm->execute();
    }

    private function mapear(array $dados): array {
        $clientes = array();
    
        foreach($dados as $d) {
            $tipo = $d['tipo'];
            
            $cliente = null;
            if($tipo == "F") {
                $cliente = new ClientePF();
                $cliente->setNomeCompleto($d["nome_completo"]);
                $cliente->setCpf($d["cpf"]);
            } else if($tipo == "J") {
                $cliente = new ClientePJ();
                $cliente->setRazaoSocial($d["razao_social"]);
                $cliente->setCnpj($d["cnpj"]);
            } else
                continue;

            $cliente->setId($d["id"]);
            $cliente->setNomeSocial($d["nome_social"]);
            $cliente->setEmail($d["email"]);

            array_push($clientes, $cliente);
        }

        return $clientes;        
    }

}