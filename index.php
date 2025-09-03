<!-- Haydgi Oliveira Resende -->

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Menu Principal</title>
   
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- extra: icones-->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css" rel="stylesheet">
    
    
    <!-- INICIO CSS -->
    
    
    <style>
        body {
        
        background-color: #2c2c2c;
        font-family: 'Arial', sans-serif;
        margin: 0;
        padding: 0;
    }
        .header {
            background: url('https://images.unsplash.com/photo-1587293852726-70cdb56c2866?q=80&w=1172&auto=format&fit=crop&ixlib=rb-4.1.0&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D') no-repeat center center;
            background-size: cover;
            color: white;
            text-align: center;
            padding: 120px 20px;
        }
        .header h1 {
            font-size: 3rem;
            font-weight: bold;
            text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.7);
        }
        .header p {
            font-size: 1.2rem;
            text-shadow: 1px 1px 3px rgba(0, 0, 0, 0.6);
        }
        .menu-container {
            margin-top: -50px;
            padding: 40px 20px;
            background: white;

            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .menu-container .btn {
            font-size: 1.2rem;
            padding: 15px 30px;
            border-radius: 10px;
        }
        .menu-container .btn i {
            margin-right: 10px;
        }
    </style>


<!-- FIM CSS -->


</head>
<body>
    <header class="header">
        <h1>Sistema de Estoque</h1>
    </header>

    <div class="container menu-container text-center">
        <h2 class="mb-4">Menu Principal</h2>
        <p class="text-muted mb-5">Escolha uma das opções abaixo:</p>
        <div class="d-flex justify-content-center gap-4">
            <a href="cadastro.php" class="btn btn-success btn-lg">
                <i class="fas fa-plus-circle"></i> Cadastrar Produto
            </a>
            <a href="consulta.php" class="btn btn-primary btn-lg">
                <i class="fas fa-search"></i> Consultar Produtos

            </a>

           
        </div>
    </div>

   
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- extra: icones-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/js/all.min.js"></script>
</body>
</html>