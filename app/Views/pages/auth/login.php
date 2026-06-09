<?= $this->extend('templates/auth') ?>

<?= $this->section('conteudo') ?>

<h5 class="mb-4 fw-bold">Entrar</h5>

<?php if (session()->getFlashdata('erros')): ?>
    <div class="alert alert-danger py-2"><?= esc(session()->getFlashdata('erros')) ?></div>
<?php endif ?>

<?php if (session()->getFlashdata('sucesso')): ?>
    <div class="alert alert-success py-2"><?= esc(session()->getFlashdata('sucesso')) ?></div>
<?php endif ?>

<form action="<?= site_url('login') ?>" method="POST">
    <?= csrf_field() ?>
    <div class="mb-3">
        <label class="form-label small fw-semibold">E-mail</label>
        <input type="email" name="email" class="form-control" value="<?= old('email') ?>" placeholder="seu@email.com" required>
    </div>
    <div class="mb-4">
        <label class="form-label small fw-semibold">Senha</label>
        <input type="password" name="senha" class="form-control" placeholder="••••••••" required>
    </div>
    <button type="submit" class="btn btn-dark w-100">Entrar</button>
</form>

<p class="mt-3 mb-0 text-center small text-muted">
    Não tem conta? <a href="<?= site_url('cadastrar') ?>">Cadastrar-se</a>
</p>
<p class="mt-2 mb-0 text-center small text-muted">
    <a href="<?= site_url('recuperar-senha') ?>">Recuperar senha</a>
</p>

<?= $this->endSection() ?>
