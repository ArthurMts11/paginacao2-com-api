<?= $this->extend('templates/auth') ?>

<?= $this->section('conteudo') ?>

<h5 class="mb-4 fw-bold">Criar conta</h5>

<form action="<?= site_url('salvar_usuario') ?>" method="POST">
    <?= csrf_field() ?>
    <div class="mb-3">
        <label class="form-label small fw-semibold">E-mail</label>
        <input type="email" name="email" class="form-control" placeholder="seu@email.com" required>
    </div>
    <div class="mb-4">
        <label class="form-label small fw-semibold">Senha</label>
        <input type="password" name="senha" class="form-control" placeholder="••••••••" required>
    </div>
    <button type="submit" class="btn btn-dark w-100">Cadastrar</button>
</form>

<p class="mt-3 mb-0 text-center small text-muted">
    Já tem conta? <a href="<?= site_url('login') ?>">Entrar</a>
</p>

<?= $this->endSection() ?>
