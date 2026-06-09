<?= $this->extend('templates/admin') ?>

<?= $this->section('conteudo') ?>

<h1>Editar Lanche</h1>

<!-- Caso a controller for com return 
view e passando os erros como parâmetro -->
<?php // $errors = $erros ?? [] 
?>

<?php $errors = session()->getFlashdata('errors') ?? [] ?>

<?php if (!empty($errors)): ?>
    <ul style='color:red'>
        <?php foreach ($errors as $e): ?>
            <li><?=esc($e);?></li>
        <?php endforeach ?>
    </ul>
<?php endif ?>


<form method='post' action='<?= site_url('lanches/atualizar/' . $lanche['id']) ?>'>
    <?= csrf_field() ?>
    <label>Nome:</label><br>
    <input type='text' name='nome'
        value='<?= esc(old('nome', $lanche['nome'])); ?>' required><br><br>

    <label>Preco (R$):</label><br>
    <input type='number' name='preco' step='0.01'
        value='<?= esc(old('preco', $lanche['preco'])) ?>'
        required><br><br>

    <!-- exibe a foto atual se existir -->
    <?php if (!empty($lanche['foto'])): ?>
        <img src='<?= base_url('uploads/lanches/' . esc($lanche['foto'])) ?>'
            style='width:80px; height:80px; object-fit:cover;'><br>
        <small>Deixe em branco para manter a foto atual</small><br><br>
    <?php endif ?>

    <label>Nova foto (opcional):</label><br>
    <input type='file' name='foto' accept='image/*'><br><br>


    <button type='submit'>Salvar Alteracoes</button>
    <a href='<?= site_url('lanches') ?>'>Cancelar</a>
</form>
<?= $this->endSection() ?>