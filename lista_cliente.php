,<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Lista de cliente</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
    </head>
    <body>
        <?php
            //Fazendo a conexão com o banco de dados
            include('conecta.php');


            //Recebendo o valor digitado no campo pesquisa
            if(isset($_REQUEST['pesquisa']) && !empty($_REQUEST['pesquisa']))
            {
                $pesquisa   =   $_REQUEST['pesquisa'];
            }
            
            //Verifica se existe algum termo no campo de pesquisa foi definida
            if($pesquisa == "")
            {
                $sql_pesquisa   =   "SELECT * FROM cliente_vitor ORDER BY nome";
                $consulta       =   mysqli_query($conecta, $sql_pesquisa);
                $contador       =   mysqli_num_rows($consulta);
            }
            else
            {
                $sql_pesquisa   =   "SELECT * FROM cliente_vitor WHERE nome LIKE '%$pesquisa%' order BY nome";
                $consulta       =	mysqli_query($conecta, $sql_pesquisa);
                $contador       =   mysqli_num_rows($consulta);
            }


            //Mensagem para apresentação do resultados
            if($contador == 1 && $pesquisa == "")
            {
                $msg    =   "Foi encontrado <b>$contador</b> resultado para a pesquisa!";
            }
            else if($contador > 1 && $pesquisa == "")
            {
                $msg    =   "Foi encontrado <b>$contador</b> resultados para a pesquisa!";
            }
            else if($contador == 1 && $pesquisa != "")
            {
                $msg    =   "Foi encontrado <b>$contador</b> resultado com o termo <b>'$pesquisa'</b>!
                <a href='lista_cliente.php'>
                <button class='btn btn-outline-danger'>
                <svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-trash3-fill' viewBox='0 0 16 16'>
                <path d='M11 1.5v1h3.5a.5.5 0 0 1 0 1h-.538l-.853 10.66A2 2 0 0 1 11.115 16h-6.23a2 2 0 0 1-1.994-1.84L2.038 3.5H1.5a.5.5 0 0 1 0-1H5v-1A1.5 1.5 0 0 1 6.5 0h3A1.5 1.5 0 0 1 11 1.5m-5 0v1h4v-1a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5M4.5 5.029l.5 8.5a.5.5 0 1 0 .998-.06l-.5-8.5a.5.5 0 1 0-.998.06m6.53-.528a.5.5 0 0 0-.528.47l-.5 8.5a.5.5 0 0 0 .998.058l.5-8.5a.5.5 0 0 0-.47-.528M8 4.5a.5.5 0 0 0-.5.5v8.5a.5.5 0 0 0 1 0V5a.5.5 0 0 0-.5-.5'/>
                </svg>
                limpar
                </button>
                </a>
                ";
            }
            else
            {
                $msg    =   "Foi encontrado <b>$contador</b> resultados com o termo <b>'$pesquisa'</b>!
                <a href='lista_cliente.php'>
                <button class='btn btn-outline-danger'>
                <svg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='currentColor' class='bi bi-trash3-fill' viewBox='0 0 16 16'>
                <path d='M11 1.5v1h3.5a.5.5 0 0 1 0 1h-.538l-.853 10.66A2 2 0 0 1 11.115 16h-6.23a2 2 0 0 1-1.994-1.84L2.038 3.5H1.5a.5.5 0 0 1 0-1H5v-1A1.5 1.5 0 0 1 6.5 0h3A1.5 1.5 0 0 1 11 1.5m-5 0v1h4v-1a.5.5 0 0 0-.5-.5h-3a.5.5 0 0 0-.5.5M4.5 5.029l.5 8.5a.5.5 0 1 0 .998-.06l-.5-8.5a.5.5 0 1 0-.998.06m6.53-.528a.5.5 0 0 0-.528.47l-.5 8.5a.5.5 0 0 0 .998.058l.5-8.5a.5.5 0 0 0-.47-.528M8 4.5a.5.5 0 0 0-.5.5v8.5a.5.5 0 0 0 1 0V5a.5.5 0 0 0-.5-.5'/>
                </svg>
                limpar
                </button>
                </a>
                ";
            }


        ?>
        <br>
        <div class="container">
            <div class="row">
                <div class="col-sm-6">
                    <h4 style="color:rgb(0, 45, 114)">
                        <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-person-lines-fill" viewBox="0 0 16 16">
                        <path d="M6 8a3 3 0 1 0 0-6 3 3 0 0 0 0 6m-5 6s-1 0-1-1 1-4 6-4 6 3 6 4-1 1-1 1zM11 3.5a.5.5 0 0 1 .5-.5h4a.5.5 0 0 1 0 1h-4a.5.5 0 0 1-.5-.5m.5 2.5a.5.5 0 0 0 0 1h4a.5.5 0 0 0 0-1zm2 3a.5.5 0 0 0 0 1h2a.5.5 0 0 0 0-1zm0 3a.5.5 0 0 0 0 1h2a.5.5 0 0 0 0-1z"/>
                        </svg>&nbsp;
                        Lista de clientes
                    </h4>
                </div>
                <div class="col-sm-6">
                    <form method="get" class="formPesquisa" action="">
                        <div class="col-md-auto">
                            <div class="input-group">
                                <input class="form-control" type="search" name="pesquisa" placeholder="Pesquisa" aria-label="Search" style="border-right: none;">
                                <div class="input-group-append">
                                    <i class="fas fa-search"></i>
                                </div>
                                <input type="submit" class="btn btn-secondary" value="Pesquisa">
                            </div>
                            <small class="form-text text-muted">
                                Informe o nome, email ou CPF do cliente para localizar.
                            </small>
                        </div>
                    </form>
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-md-4">
                    <a href="cadastro_cliente.php">
                        <button class="btn btn-success">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-fill-add" viewBox="0 0 16 16">
                                <path d="M12.5 16a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7m.5-5v1h1a.5.5 0 0 1 0 1h-1v1a.5.5 0 0 1-1 0v-1h-1a.5.5 0 0 1 0-1h1v-1a.5.5 0 0 1 1 0m-2-6a3 3 0 1 1-6 0 3 3 0 0 1 6 0"/>
                                <path d="M2 13c0 1 1 1 1 1h5.256A4.5 4.5 0 0 1 8 12.5a4.5 4.5 0 0 1 1.544-3.393Q8.844 9.002 8 9c-5 0-6 3-6 4"/>
                            </svg>&nbsp;
                            Novo Cliente
                        </button>
                    </a>
                </div>
                <div class="col-md-8 text-end">
                    <?php echo $msg; ?>
                </div>
            </div>
            <hr>
            <?php 
                if($contador == 0)
                {
                    echo '
                    <div class="alert alert-warning alert-dismissible fade show" role="alert">
                        <strong>Atenção!</strong> Nenhum resultado encontrado!
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                ';
                }
                else
                {
            
                    echo '
                    <div class="row text-center fw-bold" style="background-color: lightblue;">
                    <br>
                        <div class="col-sm-6">
                            Nome
                        </div>
                        <div class="col-sm-2">
                            CPF
                        </div>
                        <div class="col-sm-3">
                            Telefone
                        </div>
                        <div class="col-sm-1">
                            Editar
                        </div>
                        <br>
                    </div>
                    ';
                    
                    while($exibe = mysqli_fetch_assoc($consulta))
					{
						echo '
						<div class="row">
							<div class="col-sm-6">
                                <a href="#" data-bs-toggle="modal" data-bs-target="#exampleModal'.$exibe['id_cliente'].'">
								    '.$exibe['nome'].'
                                </a>
							</div>
							<div class="col-sm-2">
								'.$exibe['cpf'].'
							</div>
							<div class="col-sm-3">
								'.$exibe['telefone1'].'
							</div>
							<div class="col-sm-1">
                            <a href="edita_cliente.php?cliente='.$exibe['id_cliente'].'" title="Edita cliente '.$exibe['nome'].'">
								<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-pencil-square" viewBox="0 0 16 16">
                                    <path d="M15.502 1.94a.5.5 0 0 1 0 .706L14.459 3.69l-2-2L13.502.646a.5.5 0 0 1 .707 0l1.293 1.293zm-1.75 2.456-2-2L4.939 9.21a.5.5 0 0 0-.121.196l-.805 2.414a.25.25 0 0 0 .316.316l2.414-.805a.5.5 0 0 0 .196-.12l6.813-6.814z"/>
                                    <path fill-rule="evenodd" d="M1 13.5A1.5 1.5 0 0 0 2.5 15h11a1.5 1.5 0 0 0 1.5-1.5v-6a.5.5 0 0 0-1 0v6a.5.5 0 0 1-.5.5h-11a.5.5 0 0 1-.5-.5v-11a.5.5 0 0 1 .5-.5H9a.5.5 0 0 0 0-1H2.5A1.5 1.5 0 0 0 1 2.5z"/>
                                </svg>
                            </a>
							</div>
						</div>
                        ';
                        
                        // *** Modal para apresentação dos dados do cliente ***
                        echo '
                        <div class="modal fade" id="exampleModal'.$exibe['id_cliente'].'" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
                        <div class="modal-dialog">
                            <div class="modal-content">
                            <div class="modal-header">
                                <h1 class="modal-title fs-5" id="exampleModalLabel">'.$exibe['nome'].'</h1>
                                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body">
                                <h6><b>CPF:</b> '.$exibe['cpf'].'</h6>
                                <h6><b>Sexo:</b> '.$exibe['sexo'].'</h6>
                                <h6><b>Data de Nascimento:</b> '.$exibe['data_nasc'].'</h6>
                                <hr>
                                <h6><b>Endereço:</b> '.$exibe['endereco'].', Nº '.$exibe['numero'].'</h6>
                                <h6><b>Complemento:</b> '.$exibe['complemento'].'</h6>
                                <h6><b>Bairro:</b> '.$exibe['bairro'].'</h6>
                                <h6><b>Cidade:</b> '.$exibe['cidade'].' - '.$exibe['uf'].'</h6>
                                <h6><b>CEP:</b> '.$exibe['cep'].'</h6>
                                <hr>
                                <h6><b>Email:</b> '.$exibe['email'].'</h6>
                                <h6><b>Telefone(s):</b> '.$exibe['telefone1'].' - '.$exibe['telefone2'].'</h6>
                                <hr>
                                <h6><b>Cadastro realizado em:</b> '.$exibe['data_cadastro'].'</h6>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                                <button type="button" class="btn btn-primary">Save changes</button>
                            </div>
                            </div>
                        </div>
                        </div>
                        ';
					}
                }
            ?>
        </div>
    </body>
</html>