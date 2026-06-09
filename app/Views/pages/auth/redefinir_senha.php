<?= $this->extend('templates/auth') ?>

<?= $this->section('conteudo') ?>

<h5 class="mb-1 fw-bold">Nova senha</h5>
<p class="text-muted small mb-4">Digite e confirme sua nova senha.</p>

<?php if (session()->getFlashdata('erros')): ?>
    <div class="alert alert-danger py-2"><?= esc(session()->getFlashdata('erros')) ?></div>
<?php endif ?>

<?php if (!$tokenValido): ?>

    <div class="alert alert-danger">
        Token inválido ou expirado. Solicite um novo link de recuperação.
    </div>
    <a href="<?= site_url('recuperar-senha') ?>" class="btn btn-dark w-100">Solicitar novo link</a>

<?php else: ?>

    <form action="<?= site_url('redefinir-senha') ?>" method="POST">
        <?= csrf_field() ?>
        <input type="hidden" name="token" value="<?= esc($token) ?>">
        <div class="mb-3">
            <label class="form-label small fw-semibold">Nova senha</label>
            <input type="password" name="senha" class="form-control" placeholder="••••••••" required>
        </div>
        <div class="mb-4">
            <label class="form-label small fw-semibold">Confirmar senha</label>
            <input type="password" name="confirmar_senha" class="form-control" placeholder="••••••••" required>
        </div>
        <button type="submit" class="btn btn-dark w-100">Redefinir senha</button>
    </form>

<?php endif ?>

<p class="mt-3 mb-0 text-center small text-muted">
    <a href="<?= site_url('login') ?>">Voltar ao login</a>
</p>

<?= $this->endSection() ?>
