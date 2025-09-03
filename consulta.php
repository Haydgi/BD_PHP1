<!-- Haydgi Oliveira Resende -->

<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Consulta de Produtos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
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
        .table-container {
            margin-top: -50px;
            padding: 40px 20px;
            background: white;
            border-radius: 15px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        .btn {
            font-size: 1.2rem;
            padding: 10px 20px;
            border-radius: 10px;

        }
    </style>


<!-- FIM CSS -->


</head>
<body>
    <header class="header">
        <h1>Consulta de Produtos</h1>
    </header>
    <div class="container table-container">
        <h2 class="mb-4">Produtos Cadastrados</h2>

        <a href="index.php" class="btn btn-secondary mb-3">
            <i class="fas fa-arrow-left"></i> Voltar
        </a>

        <table class="table table-striped table-bordered shadow-sm">

            <thead class="table-dark">
                <tr>

                    <th>ID</th>
                    <th>Setor</th>
                    <th>Produto</th>
                    <th>Data de Validade</th>
                    <th>Qtd</th>
                    <th>Unidade</th>
                    <th>Preço (R$)</th>

                </tr>
            </thead>
            <tbody>
                <?php
                include "conexao.php";

                
                if (isset($_GET['excluir'])) {
                    $idExcluir = intval($_GET['excluir']);
                    try {
                        $pdo->prepare("DELETE FROM produtos WHERE id = ?")->execute([$idExcluir]);
                        echo "<div class='alert alert-success'>Produto excluído com sucesso!</div>";
                    } catch (PDOException $e) {
                        
                        echo "<div class='alert alert-danger'>Erro ao excluir: " . $e->getMessage() . "</div>";
                    }
                }

                try {
                    $stmt = $pdo->query("SELECT * FROM produtos ORDER BY id DESC");
                    $produtos = $stmt->fetchAll(PDO::FETCH_ASSOC);
                } catch (PDOException $e) {
                    $produtos = [];

                    echo "<div class='alert alert-danger'>Erro ao consultar: " . $e->getMessage() . "</div>";
                }


                if ($produtos): ?>

                    <?php foreach ($produtos as $p): ?>
                        <tr>
                            <td><?= $p["id"] ?></td>
                            <td><?= htmlspecialchars($p["codigo"]) ?></td>
                            <td><?= htmlspecialchars($p["produto"]) ?></td>
                            <td><?= htmlspecialchars($p["data_validade"]) ?></td>
                            <td><?= htmlspecialchars($p["qtd"]) ?></td>
                            <td><?= htmlspecialchars($p["unidade"]) ?></td>
                            <td>
                                <?= number_format($p["preco"], 2, ',', '.') ?>
                                <a href="?excluir=<?= $p["id"] ?>" title="Excluir" onclick="return confirm('Tem certeza que deseja excluir este produto?');" style="color:#dc3545; margin-left:10px;">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="7" class="text-center">Nenhum produto encontrado.</td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- extra: icones-->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/js/all.min.js"></script>
</body>
</html>