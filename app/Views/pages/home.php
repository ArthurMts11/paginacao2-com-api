<?= $this->extend('templates/publico') ?>

<?= $this->section('conteudo') ?>

<div class="text-center py-5">
    <h1 class="fw-bold mb-3">Bem-vindo à admProdutos!</h1>
    <p class="text-muted mb-4">Confira nossos produtos disponíveis.</p>
    <a href="<?= site_url('login') ?>" class="btn btn-dark">Entrar</a>
    <a href="<?= site_url('cadastrar') ?>" class="btn btn-outline-dark ms-2">Cadastrar</a>
</div>

<?= $this->endSection() ?>
