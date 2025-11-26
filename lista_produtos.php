,<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Lista de Produtos</title>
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
                $sql_pesquisa   =   "SELECT * FROM produto ORDER BY nome";
                $consulta       =   mysqli_query($conecta, $sql_pesquisa);
                $contador       =   mysqli_num_rows($consulta);
            }
            else
            {
                $sql_pesquisa   =   "SELECT * FROM produto WHERE nome LIKE '%$pesquisa%' OR descricao LIKE '%$pesquisa%' OR cod_barras LIKE '%$pesquisa%' ORDER BY nome";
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
                <a href='lista_produtos.php'>
                <button class='btn btn-danger'>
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
                <a href='lista_produtos.php'>
                <button class='btn btn-danger'>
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
                        <svg xmlns="http://www.w3.org/2000/svg" width="25" height="25" fill="currentColor" class="bi bi-archive-fill" viewBox="0 0 16 16">
                        <path d="M12.643 15C13.979 15 15 13.845 15 12.5V5H1v7.5C1 13.845 2.021 15 3.357 15zM5.5 7h5a.5.5 0 0 1 0 1h-5a.5.5 0 0 1 0-1M.8 1a.8.8 0 0 0-.8.8V3a.8.8 0 0 0 .8.8h14.4A.8.8 0 0 0 16 3V1.8a.8.8 0 0 0-.8-.8z"/>
                        </svg>&nbsp;
                        Lista de Produtos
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
                                Informe o nome, descrição ou código de barras do produto.
                            </small>
                        </div>
                    </form>
                </div>
            </div>
            <hr>
            <div class="row">
                <div class="col-md-4">
                    <a href="cadastro_produto.php">
                        <button class="btn btn-success">
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-person-fill-add" viewBox="0 0 16 16">
                                <path d="M12.5 16a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7m.5-5v1h1a.5.5 0 0 1 0 1h-1v1a.5.5 0 0 1-1 0v-1h-1a.5.5 0 0 1 0-1h1v-1a.5.5 0 0 1 1 0m-2-6a3 3 0 1 1-6 0 3 3 0 0 1 6 0"/>
                                <path d="M2 13c0 1 1 1 1 1h5.256A4.5 4.5 0 0 1 8 12.5a4.5 4.5 0 0 1 1.544-3.393Q8.844 9.002 8 9c-5 0-6 3-6 4"/>
                            </svg>&nbsp;
                            Novo Produto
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
                    $quant = 0;
                    echo '<div class="row">';

                    while($exibe = mysqli_fetch_assoc($consulta))
					{
						echo '
                            <div class="col-sm-3">
                            <div class="card" style="width: 16rem; height: 26rem; margin-bottom: 20px;">
                                <img src="http://191.30.24.21/senac/projeto/img/'.$exibe['foto'].'" class="card-img-top" alt="...">
                                    <div class="card-body">
                                        <h5 class="card-title">'.$exibe['nome'].'</h5>
                                        <p class="card-text">R$ '.$exibe['valor'].'</p>
                                        <a href="#" class="btn btn-secondary">Ver Mais</a>
                                    </div>
                                </div>
                            </div>
                            ';

                        $quant++;

                        if($quant % 4 == 0)
                        {

                            echo ' 
                            </div>
                            <div class="row">
                            ';
                        }
					}
                }
            ?>
        </div>
    </body>
</html>