<?php

    //Incluindo conexão com o banco de dados
    include('conecta.php');

    $cpf            =   $_POST['cpf'];
    $nome           =   mb_strtoupper($_POST ["nome"], 'UTF-8');
    $sexo           =   $_POST['sexo'];
    $data_nasc      =   $_POST['data_nasc'];
    $cep            =   $_POST['cep'];
    $endereco       =   $_POST['endereco'];
    $numero         =   $_POST['numero'];
    $complemento    =   $_POST['complemento'];
    $bairro         =   $_POST['bairro'];
    $cidade         =   $_POST['cidade'];
    $uf             =   $_POST['uf'];
    $email          =   $_POST['email'];
    $telefone1      =   $_POST['telefone1'];
    $telefone2      =   $_POST['telefone2'];
    $senha          =   $_POST['senha'];
    $status         =   1;


    //Prepara os dados para serem inseridos no banco de dados
    if($cpf !=  ""  &&  $nome   !=  ""  &&  $senha  !=  "")
    {
        //Insere valores no banco de dados
        mysqli_query($conecta, $sql_insert)
        or die ("Não foi possivel gravar os dados do(a) cliente!");

        //Encaminha a navegação para a tela de listagem de clientes
        echo "<script> window.location='lista_cliente.php'</script>";
    }
    else {
        echo "<script> window.alert('Nenhum registro foi recebido e gravado!\n 
        Retornando para a tela anterior!'); 
        window.history.back{};
        </script>";
    }
?>