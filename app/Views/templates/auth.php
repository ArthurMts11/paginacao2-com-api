<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GerenciaPro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body { margin: 0; padding: 0; }

        .panel-left {
            background: linear-gradient(160deg, #0f0f1a 0%, #1e1e3a 60%, #2a1a3a 100%);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            padding: 60px 50px;
            color: #fff;
        }

        .panel-left .logo {
            font-size: 2.4rem;
            font-weight: 800;
            letter-spacing: -1px;
            margin-bottom: 12px;
        }

        .panel-left p {
            color: rgba(255,255,255,0.55);
            font-size: 1rem;
            line-height: 1.6;
            max-width: 280px;
        }

        .panel-left .detalhe {
            margin-top: 60px;
            display: flex;
            flex-direction: column;
            gap: 18px;
        }

        .panel-left .item {
            display: flex;
            align-items: center;
            gap: 12px;
            color: rgba(255,255,255,0.7);
            font-size: 0.9rem;
        }

        .panel-left .item i {
            font-size: 1.1rem;
            color: rgba(255,255,255,0.4);
        }

        .panel-right {
            min-height: 100vh;
            background: #f8f9fa;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px 24px;
        }

        .form-box {
            width: 100%;
            max-width: 400px;
        }

        .form-box .form-control {
            border-radius: 8px;
            padding: 10px 14px;
            border-color: #dee2e6;
        }

        .form-box .form-control:focus {
            border-color: #1e1e3a;
            box-shadow: 0 0 0 3px rgba(30,30,58,0.1);
        }

        .form-box .btn-dark {
            background: #1e1e3a;
            border: none;
            border-radius: 8px;
            padding: 10px;
            font-weight: 600;
            letter-spacing: 0.02em;
        }

        .form-box .btn-dark:hover {
            background: #2e2e55;
        }
    </style>
</head>
<body>
<div class="row g-0" style="min-height:100vh;">

    <!-- Painel esquerdo - apenas desktop -->
    <div class="col-md-5 d-none d-md-flex panel-left">
        <div>
            <div class="logo">GerenciaPro</div>
            <p>Gerencie seus produtos, categorias e muito mais em um só lugar.</p>

            <div class="detalhe">
                <div class="item"><i class="bi bi-box-seam"></i> Controle de produtos</div>
                <div class="item"><i class="bi bi-person-check"></i> Acesso por perfil</div>
                <div class="item"><i class="bi bi-search"></i> Busca e filtros rápidos</div>
            </div>
        </div>
    </div>

    <!-- Painel direito - formulário -->
    <div class="col-12 col-md-7 panel-right">
        <div class="form-box">
            <div class="d-md-none text-center mb-4">
                <span style="font-size:1.6rem; font-weight:800;">GerenciaPro</span>
            </div>
            <?= $this->renderSection('conteudo') ?>
        </div>
    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
