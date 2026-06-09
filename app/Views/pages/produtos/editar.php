<?= $this->extend('templates/admin') ?>

<?= $this->section('conteudo') ?>

<h1>Editar Produto</h1>

<?php $errors = session()->getFlashdata('errors') ?? $errors ?? [] ?>
<?php if (!empty($errors)): ?>
    <ul style='color:red'>
        <?php foreach ($errors as $e): ?>
            <li><?= esc($e) ?></li>
        <?php endforeach ?>
    </ul>
<?php endif ?>

<form method='post' action='<?= site_url('admin/produtos/atualizar/' . $produto['id']) ?>' enctype='multipart/form-data'>
    <?= csrf_field() ?>

    <label>Nome:</label><br>
    <input type='text' name='nome' value='<?= esc(old('nome', $produto['nome'])) ?>' required><br><br>

    <label>Categoria:</label><br>
    <input type='text' name='categoria' value='<?= esc(old('categoria', $produto['categoria'])) ?>' required><br><br>

    <label>Preco (R$):</label><br>
    <input type='number' name='preco' step='0.01' value='<?= esc(old('preco', $produto['preco'])) ?>' required><br><br>

    <?php if (!empty($produto['foto'])): ?>
        <img src='<?= base_url('uploads/produtos/' . esc($produto['foto'])) ?>'
            style='width:80px; height:80px; object-fit:cover;'><br>
        <small>Deixe em branco para manter a foto atual</small><br><br>
    <?php endif ?>

    <label>Nova foto (opcional):</label><br>
    <input type='file' name='foto' accept='image/*'><br><br>

    <button type='submit'>Salvar Alteracoes</button>
    <a href='<?= site_url('produtos') ?>'>Cancelar</a>
</form>

<?= $this->endSection() ?>