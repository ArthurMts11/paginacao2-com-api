<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GerenciaPro</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background-color: #f8f9fa;
        }

        .navbar-pub {
            background: #fff;
            border-bottom: 1px solid #e9ecef;
            padding: 14px 24px;
        }

        .navbar-pub .brand {
            font-weight: 800;
            font-size: 1.15rem;
            color: #1e1e3a;
            text-decoration: none;
            letter-spacing: -0.3px;
        }
    </style>
</head>
<body>

    <nav class="navbar-pub d-flex align-items-center justify-content-between">
        <a href="<?= site_url('/') ?>" class="brand">GerenciaPro</a>
        <div class="d-flex gap-2">
            <?php if (session()->get('logado')): ?>
                <a href="<?= site_url('produtos') ?>" class="btn btn-sm btn-outline-secondary">
                    <i class="bi bi-box-seam me-1"></i>Produtos
                </a>
                <a href="<?= site_url('logout') ?>" class="btn btn-sm btn-outline-danger">
                    <i class="bi bi-box-arrow-right me-1"></i>Sair
                </a>
            <?php else: ?>
                <a href="<?= site_url('login') ?>" class="btn btn-sm btn-outline-secondary">Entrar</a>
                <a href="<?= site_url('cadastrar') ?>" class="btn btn-sm" style="background:#1e1e3a; color:#fff;">Cadastrar</a>
            <?php endif ?>
        </div>
    </nav>

    <main class="container py-5">
        <?= $this->renderSection('conteudo') ?>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
