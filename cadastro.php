<!-- Haydgi Oliveira Resende -->

<?php
// conexão com o banco de dados
include "conexao.php";

$mensagem = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $codigo = $_POST["codigo"];
    $produto = $_POST["produto"];
    $data_validade = $_POST["data_validade"]; 
    $preco = $_POST["preco"];
    $qtd = $_POST["qtd"];
    $unidade = $_POST["unidade"];

    try {
        $sql = "INSERT INTO produtos (codigo, produto, data_validade, preco, qtd, unidade) 
                VALUES (:codigo, :produto, :data_validade, :preco, :qtd, :unidade)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([
            ":codigo" => $codigo,
            ":produto" => $produto,
            ":data_validade" => $data_validade,
            ":preco" => $preco,
            ":qtd" => $qtd,
            ":unidade" => $unidade
        ]);
        $mensagem = "✅ Produto cadastrado com sucesso!";
    } catch (PDOException $e) {
        $mensagem = "❌ Erro ao cadastrar: " . $e->getMessage();
    }
}
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastrar Produto</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- extra: icones -->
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
        .form-container {
            margin-top: -50px;
            padding: 40px 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .form-container .btn {
            font-size: 1.2rem;
            padding: 10px 20px;
            border-radius: 10px;
        }
        .form-container .alert {
            font-size: 1rem;
            font-weight: bold;
        }
    </style>


<!-- FIM CSS -->


</head>
<body>
    <header class="header">
        <h1>Sistema de Estoque</h1>
    </header>
    <div class="container form-container" style="max-width: 600px; margin-top: -30px; padding: 24px 12px;">
        <h2 class="mb-3">Cadastrar Produto</h2>

        <?php if ($mensagem): ?>
            <div class="alert alert-info"><?= $mensagem ?></div>
        <?php endif; ?>

        <form method="POST" class="card p-4 shadow-sm">
            <div class="row">
                <div class="mb-3 col-md-12">
                    <label class="form-label fw-bold">Setor</label>
                    <select name="codigo" class="form-control border-primary" required>
                        <option value="">Selecione</option>
                        <option value="Feira">Feira</option>
                        <option value="Panificadora">Panificadora</option>
                        <option value="Açougue">Açougue</option>
                    </select>
                </div>
                
            </div>

            <div class="row">
                <div class="mb-3 col-md-12">
                    <label class="form-label fw-bold">Produto</label>
                    <input type="text" name="produto" class="form-control border-primary" required>
                </div>
            </div>

            <div class="row align-items-end" style="margin-bottom: 0.5rem;">

                <div class="mb-2 col-4 col-md-4">
                    <label class="form-label fw-bold">Validade</label>
                    <input type="date" name="data_validade" class="form-control border-primary py-1" required style="font-size:0.95rem;">
                </div>

                <div class="mb-2 col-4 col-md-4">
                    <label class="form-label fw-bold">Preço</label>
                    <input type="number" step="0.01" name="preco" class="form-control border-primary py-1" required style="font-size:0.95rem;" placeholder="R$">
                </div>

                <div class="mb-2 col-4 col-md-4">

                    <label class="form-label fw-bold">Qtd</label>
                    <div class="input-group">
                        <input type="number" name="qtd" class="form-control border-primary py-1" required style="font-size:0.95rem;">
                        <select name="unidade" class="form-select border-primary py-1" required style="max-width:70px; font-size:0.95rem;">
                            
                            <option value="g">g</option>
                            <option value="kg">kg</option>
                            <option value="ml">ml</option>
                            <option value="L">L</option>
                            <option value="un">un</option>

                        </select>
                    </div>

                </div>

                <div class="col-12 col-md-6"></div>
            </div>

            <div class="d-flex justify-content-end gap-2 mt-2">
                <button type="submit" class="btn btn-primary btn-sm">
                    <i class="fas fa-save"></i> Salvar
                </button>
                <a href="index.php" class="btn btn-secondary btn-sm">
                    <i class="fas fa-arrow-left"></i> Voltar
                </a>
            </div>

        </form>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- extra: icones -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/js/all.min.js"></script>
</body>
</html>