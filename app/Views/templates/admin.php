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
            background-color: #f0f2f5;
            margin: 0;
        }

        .sidebar {
            width: 230px;
            min-width: 230px;
            min-height: 100vh;
            background: linear-gradient(180deg, #0f0f1a 0%, #1e1e3a 100%);
            display: flex;
            flex-direction: column;
        }

        .sidebar .brand {
            font-size: 1.1rem;
            font-weight: 800;
            color: #fff;
            text-decoration: none;
            padding: 22px 20px 18px;
            border-bottom: 1px solid rgba(255,255,255,0.07);
            display: block;
            letter-spacing: -0.3px;
        }

        .menu-section {
            font-size: 0.68rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            color: rgba(255,255,255,0.3);
            padding: 20px 20px 6px;
        }

        .menu-link {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 9px 14px;
            margin: 2px 10px;
            border-radius: 8px;
            text-decoration: none;
            color: rgba(255,255,255,0.55);
            font-size: 0.88rem;
            transition: all 0.15s;
        }

        .menu-link i {
            font-size: 1rem;
            width: 18px;
        }

        .menu-link:hover {
            background: rgba(255,255,255,0.08);
            color: #fff;
        }

        .menu-link.ativo {
            background: rgba(255,255,255,0.12);
            color: #fff;
            font-weight: 600;
        }

        .topbar {
            background: #fff;
            border-bottom: 1px solid #e9ecef;
            padding: 12px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
        }

        .topbar .user-badge {
            font-size: 0.82rem;
            color: #6c757d;
            background: #f1f3f5;
            padding: 5px 12px;
            border-radius: 20px;
        }

        .main-content {
            padding: 28px;
        }
    </style>
</head>
<body>
<div class="d-flex">

    <!-- Sidebar desktop -->
    <aside class="sidebar d-none d-md-flex flex-column">
        <a href="<?= site_url('/') ?>" class="brand">GerenciaPro</a>

        <span class="menu-section">Menu</span>
        <a href="<?= site_url('produtos') ?>" class="menu-link ativo">
            <i class="bi bi-box-seam"></i> Produtos
        </a>
        <a href="<?= site_url('estoque') ?>" class="menu-link">
            <i class="bi bi-archive"></i> Estoque
        </a>

        <div class="mt-auto mb-3">
            <?php if (session()->get('logado')): ?>
                <a href="<?= site_url('logout') ?>" class="menu-link">
                    <i class="bi bi-box-arrow-right"></i> Sair
                </a>
            <?php endif ?>
        </div>
    </aside>

    <div class="flex-grow-1 d-flex flex-column" style="min-width:0; min-height:100vh;">

        <!-- Topbar -->
        <div class="topbar">
            <button class="btn btn-sm btn-outline-secondary d-md-none" type="button"
                data-bs-toggle="offcanvas" data-bs-target="#menuMobile">
                <i class="bi bi-list"></i>
            </button>
            <span class="d-none d-md-block"></span>

            <?php if (session()->get('logado')): ?>
                <span class="user-badge">
                    <i class="bi bi-person-circle me-1"></i>
                    <?= esc(session()->get('usuario')['email']) ?>
                </span>
            <?php endif ?>
        </div>

        <!-- Conteúdo -->
        <main class="main-content">
            <?= $this->renderSection('conteudo') ?>
        </main>

    </div>
</div>

<!-- Offcanvas mobile -->
<div class="offcanvas offcanvas-start" tabindex="-1" id="menuMobile" style="background: linear-gradient(180deg, #0f0f1a 0%, #1e1e3a 100%); width: 230px;">
    <div class="offcanvas-header border-bottom" style="border-color: rgba(255,255,255,0.07) !important;">
        <span style="font-weight:800; color:#fff; font-size:1rem;">GerenciaPro</span>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas"></button>
    </div>
    <div class="offcanvas-body p-2">
        <a href="<?= site_url('produtos') ?>" class="menu-link ativo">
            <i class="bi bi-box-seam"></i> Produtos
        </a>
        <a href="<?= site_url('estoque') ?>" class="menu-link">
            <i class="bi bi-archive"></i> Estoque
        </a>
        <?php if (session()->get('logado')): ?>
            <a href="<?= site_url('logout') ?>" class="menu-link">
                <i class="bi bi-box-arrow-right"></i> Sair
            </a>
        <?php endif ?>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
