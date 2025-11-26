<?php
    //Recupera o ID do cliente a ser editado
    $id_cliente = $_REQUEST['cliente'];

    //Conexão com o banco de dados
    include('conecta.php');

    //Gerando a pesquisa do cliente no banco de dados
    $sql_consulta   = "SELECT * FROM cliente_vitor WHERE id_cliente = $id_cliente";
    $consulta      = mysqli_query($conecta, $sql_consulta);
    $contador       = mysqli_num_rows($consulta);
?>


<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edição de cliente</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</head>

    <script>
		//Realiza a formatação dos campos de CPF e CEP
		function formatar(mascara, documento) {
			var		i	=	documento.value.length;
			var saida	=	mascara.substring(0,1);
			var texto	=	mascara.substring(i);
			
			if(texto.substring(0,1) != saida) {
				documento.value += texto.substring(0,1);
			}
		}
	</script>

    <body>
        <div class="container">
            <div class="row">
                <h4 style="color: rgb(0, 45, 114)">
                    <svg xmlns="http://www.w3.org/2000/svg" width="31" height="31" fill="currentColor" class="bi bi-person-add" viewBox="0 0 16 16">
                        <path d="M12.5 16a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7m.5-5v1h1a.5.5 0 0 1 0 1h-1v1a.5.5 0 0 1-1 0v-1h-1a.5.5 0 0 1 0-1h1v-1a.5.5 0 0 1 1 0m-2-6a3 3 0 1 1-6 0 3 3 0 0 1 6 0M8 7a2 2 0 1 0 0-4 2 2 0 0 0 0 4"/>
                        <path d="M8.256 14a4.5 4.5 0 0 1-.229-1.004H3c.001-.246.154-.986.832-1.664C4.484 10.68 5.711 10 8 10q.39 0 .74.025c.226-.341.496-.65.804-.918Q8.844 9.002 8 9c-5 0-6 3-6 4s1 1 1 1z"/>
                    </svg> &nbsp;
                    Editar Cliente
                </h4>
            </div>
            <br><br>
            <h5>Dados Pessoais</h5>
            <hr>
            <?php
                if ($contador == 0) 
                {
                    echo '
                        <div class="alert alert-danger" role="alert">
                            Nenhum cliente encontrado!
                            <br>
                            <a href="lista_cliente.php" class="alert-link">
                                <button class="btn btn-secondary btn-sm">
                                    Voltar à lista de clientes
                                </button>
                            </a>
                        </div>
                        ';
                }
                else
                {
                    while($exibe = mysqli_fetch_assoc($consulta))
                    {
            ?>
            <form name="edita_usuario" method="post" action="atualiza_cliente.php">
            <!-- Inicio dos inputs para receber valores -->
            <div class="row">
                <div class="col-sm-2">
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="floatingInput" name="cpf" maxength="14"  value="<?php echo $exibe['cpf']; ?>" onkeypress="formatar('###.###.###-##', this)" oninput="this.value = this.value.replace(/[^0-9.\-]/g, '');" placeholder="CPF">
                        <label for="floatingInput">CPF</label>
                    </div>
                </div>

                <div class="col-sm-6">
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="floatingInput" name="nome" value="<?php echo $exibe['nome']; ?>" placeholder="Nome completo">
                        <label for="floatingInput">Nome Completo</label>
                    </div>
                </div>

                <div class="col-sm-2">
                    <div class="form-floating mb-3">
                        <input type="date" class="form-control" id="floatingInput" name="data_nasc" value="<?php echo $exibe['data_nasc']; ?>" max="<?php echo date('Y-m-d', strtotime('-18 years')); ?>" placeholder="Data Nascimento">
                        <label for="floatingInput">Data Nascimento</label>
                    </div>
                </div>

                <div class="col-sm-2">
                    <div class="form-floating mb-3">
                    <select class="form-control" name="sexo" id="floatingSelect" aria-label="Sexo">
                        <option>Selecione</option>
                        <option value="M" <?php if($exibe['sexo'] == 'M') echo 'selected'; ?>>Masculino</option>
                        <option value="F" <?php if($exibe['sexo'] == 'F') echo 'selected'; ?>>Feminino</option>
                        <option value="O" <?php if($exibe['sexo'] == 'O') echo 'selected'; ?>>Outro</option>
                    </select>
                    <label for="floatingInput">Sexo</label>
                    </div>
                </div>
             </div>



             <div class="row">
                <div class="col-sm-2">
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="floatingInput" name="cep" maxength="9" value="<?php echo $exibe['cep']; ?>" onkeypress="formatar('#####-###', this)" oninput="this.value = this.value.replace(/[^0-9.\-]/g, '');" placeholder="CEP">
                        <label for="floatingInput">CEP</label>
                    </div>
                </div>

                <div class="col-sm-6">
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="floatingInput" name="endereco" value="<?php echo $exibe['endereco']; ?>" placeholder="Endereço">
                        <label for="floatingInput">Endereço</label>
                    </div>
                </div>

                <div class="col-sm-1">
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="floatingInput" name="numero" value="<?php echo $exibe['numero']; ?>" placeholder="Número">
                        <label for="floatingInput">Nº</label>
                    </div>
                </div>

                <div class="col-sm-3">
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="floatingInput" name="complemento" value="<?php echo $exibe['complemento']; ?>" placeholder="Complemento">
                        <label for="floatingInput">Complemento</label>
                    </div>
                </div>   
             </div>
             


             <div class="row">
                <div class="col-sm-4">
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="floatingInput" name="bairro" value="<?php echo $exibe['bairro']; ?>" placeholder="Bairro">
                        <label for="floatingInput">Bairro</label>
                    </div>
                </div>

                <div class="col-sm-4">
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="floatingInput" name="cidade" value="<?php echo $exibe['cidade']; ?>" placeholder="Cidade">
                        <label for="floatingInput">Cidade</label>
                    </div>
                </div>

                 <div class="col-sm-4">
                    <div class="form-floating mb-3">
                        <select class="form-control" name="uf" id="floatingSelect" aria-label="Uf">
                            <option>Selecione</option>
                            <option value="AC" <?php if($exibe['uf'] == 'AC') echo 'selected'; ?>>Acre</option>
                            <option value="AL" <?php if($exibe['uf'] == 'AL') echo 'selected'; ?>>Alagoas</option>
                            <option value="AP" <?php if($exibe['uf'] == 'AP') echo 'selected'; ?>>Amapá</option>
                            <option value="AM" <?php if($exibe['uf'] == 'AM') echo 'selected'; ?>>Amazonas</option>
                            <option value="BA" <?php if($exibe['uf'] == 'BA') echo 'selected'; ?>>Bahia</option>
                            <option value="CE" <?php if($exibe['uf'] == 'CE') echo 'selected'; ?>>Ceará</option>
                            <option value="DF" <?php if($exibe['uf'] == 'DF') echo 'selected'; ?>>Distrito Federal</option>
                            <option value="ES" <?php if($exibe['uf'] == 'ES') echo 'selected'; ?>>Espírito Santo</option>
                            <option value="GO" <?php if($exibe['uf'] == 'GO') echo 'selected'; ?>>Goiás</option>
                            <option value="MA" <?php if($exibe['uf'] == 'MA') echo 'selected'; ?>>Maranhão</option>
                            <option value="MT" <?php if($exibe['uf'] == 'MT') echo 'selected'; ?>>Mato Grosso</option>
                            <option value="MS" <?php if($exibe['uf'] == 'MS') echo 'selected'; ?>>Mato Grosso do Sul</option>
                            <option value="MG" <?php if($exibe['uf'] == 'MG') echo 'selected'; ?>>Minas Gerais</option>
                            <option value="PA" <?php if($exibe['uf'] == 'PA') echo 'selected'; ?>>Pará</option>
                            <option value="PB" <?php if($exibe['uf'] == 'PB') echo 'selected'; ?>>Paraíba</option>
                            <option value="PR" <?php if($exibe['uf'] == 'PR') echo 'selected'; ?>>Paraná</option>
                            <option value="PE" <?php if($exibe['uf'] == 'PE') echo 'selected'; ?>>Pernambuco</option>
                            <option value="PI" <?php if($exibe['uf'] == 'PI') echo 'selected'; ?>>Piauí</option>
                            <option value="RJ" <?php if($exibe['uf'] == 'RJ') echo 'selected'; ?>>Rio de Janeiro</option>
                            <option value="RN" <?php if($exibe['uf'] == 'RN') echo 'selected'; ?>>Rio Grande do Norte</option>
                            <option value="RS" <?php if($exibe['uf'] == 'RS') echo 'selected'; ?>>Rio Grande do Sul</option>
                            <option value="RO" <?php if($exibe['uf'] == 'RO') echo 'selected'; ?>>Rondônia</option>
                            <option value="RR" <?php if($exibe['uf'] == 'RR') echo 'selected'; ?>>Roraima</option>
                            <option value="SC" <?php if($exibe['uf'] == 'SC') echo 'selected'; ?>>Santa Catarina</option>
                            <option value="SP" <?php if($exibe['uf'] == 'SP') echo 'selected'; ?>>São Paulo</option>
                            <option value="SE" <?php if($exibe['uf'] == 'SE') echo 'selected'; ?>>Sergipe</option>
                            <option value="TO" <?php if($exibe['uf'] == 'TO') echo 'selected'; ?>>Tocantins</option>
                        </select>
                        <label for="floatingInput">Estado</label>
                    </div>
                </div>
             </div>


             <h5>Contato</h5>
             <hr>

             <div class="row">
                <div class="col-sm-4">
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="floatingInput" name="email" value="<?php echo $exibe['email']; ?>" placeholder="Email">
                        <label for="floatingInput">Email</label>
                    </div>
                </div>

                <div class="col-sm-4">
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="floatingInput" name="telefone1" value="<?php echo $exibe['telefone1']; ?>" placeholder="Celular">
                        <label for="floatingInput">Celular</label>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="form-floating mb-3">
                        <input type="text" class="form-control" id="floatingInput" name="telefone2" value="<?php echo $exibe['telefone2']; ?>" placeholder="Telefone de Contato">
                        <label for="floatingInput">Telefone de Contato</label>
                    </div>
                </div>
             </div>

             <br>
             <h5>Segurança</h5>
             <hr>

            <div class="row">
                <div class="col-sm-12">
                    <div class="form-check">
                        <label class="form-check-label d-flex align-items-center" for="ativo">
                            <input class="form-check-input me-2" type="radio" name="status" id="ativo" value="1" <?php if($exibe['status'] == 1) echo 'checked'; ?>>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="green" class="bi bi-patch-check-fill" viewBox="0 0 16 16">
                                <path d="M10.067.87a2.89 2.89 0 0 0-4.134 0l-.622.638-.89-.011a2.89 2.89 0 0 0-2.924 2.924l.01.89-.636.622a2.89 2.89 0 0 0 0 4.134l.637.622-.011.89a2.89 2.89 0 0 0 2.924 2.924l.89-.01.622.636a2.89 2.89 0 0 0 4.134 0l.622-.637.89.011a2.89 2.89 0 0 0 2.924-2.924l-.01-.89.636-.622a2.89 2.89 0 0 0 0-4.134l-.637-.622.011-.89a2.89 2.89 0 0 0-2.924-2.924l-.89.01zm.287 5.984-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7 8.793l2.646-2.647a.5.5 0 0 1 .708.708"/>
                            </svg>
                            <h5 class="mb-0 ms-2">Ativo no sistema!</h5>
                        </label>
                    </div>

                    <div class="form-check mt-3">
                        <label class="form-check-label d-flex align-items-center" for="inativo">
                            <input class="form-check-input me-2" type="radio" name="status" id="inativo" value="0" <?php if($exibe['status'] == 0) echo 'checked'; ?>>
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="red" class="bi bi-patch-check-fill" viewBox="0 0 16 16">
                                <path d="M10.067.87a2.89 2.89 0 0 0-4.134 0l-.622.638-.89-.011a2.89 2.89 0 0 0-2.924 2.924l.01.89-.636.622a2.89 2.89 0 0 0 0 4.134l.637.622-.011.89a2.89 2.89 0 0 0 2.924 2.924l.89-.01.622.636a2.89 2.89 0 0 0 4.134 0l.622-.637.89.011a2.89 2.89 0 0 0 2.924-2.924l-.01-.89.636-.622a2.89 2.89 0 0 0 0-4.134l-.637-.622.011-.89a2.89 2.89 0 0 0-2.924-2.924l-.89.01zm.287 5.984-3 3a.5.5 0 0 1-.708 0l-1.5-1.5a.5.5 0 1 1 .708-.708L7 8.793l2.646-2.647a.5.5 0 0 1 .708.708"/>
                            </svg>
                            <h5 class="mb-0 ms-2">Inativo no sistema!</h5>
                        </label>
                    </div>
                </div>
            </div>

            <input type="hidden" name="id_cliente" value="<?php echo $exibe['id_cliente']; ?>">
            <br>
            <div class="row">
                <div class="col-sm-6">
                    <div class="d-grid gap-2">
                        <input type="reset" class="btn btn-outline-danger" value="Limpa">
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="d-grid gap-2">
                       <input type="submit" class="btn btn-outline-success" value="Enviar">
                    </div>
                </div>
            </div>
            </form>
            <?php
                }
                }
            ?>
            <br><br>
        </div>
    </body>
</html>