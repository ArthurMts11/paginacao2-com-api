<?= $this->extend('templates/auth') ?>

<?= $this->section('conteudo') ?>

<h5 class="mb-1 fw-bold">Recuperar senha</h5>
<p class="text-muted small mb-4">Informe seu e-mail para receber o link de redefinição.</p>

<?php if (session()->getFlashdata('erros')): ?>
    <div class="alert alert-danger py-2"><?= esc(session()->getFlashdata('erros')) ?></div>
<?php endif ?>

<?php if (session()->getFlashdata('sucesso')): ?>
    <div class="alert alert-success py-2"><?= esc(session()->getFlashdata('sucesso')) ?></div>
<?php endif ?>

<form action="<?= site_url('recuperar-senha') ?>" method="POST">
    <?= csrf_field() ?>
    <div class="mb-3">
        <label class="form-label small fw-semibold">E-mail</label>
        <input type="email" name="email" class="form-control" value="<?= old('email') ?>" placeholder="seu@email.com" required>
    </div>
    <button type="submit" class="btn btn-dark w-100">Enviar link</button>
</form>

<p class="mt-3 mb-0 text-center small text-muted">
    <a href="<?= site_url('login') ?>">Voltar ao login</a>
</p>

<?= $this->endSection() ?>
