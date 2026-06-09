<?=$this->extend('templates/admin'); ?>

<?=$this->section('conteudo'); ?>

<h1>Histórico - <?= esc($produto['nome']) ?></h1>

<a href="<?= site_url('estoque') ?>">Voltar</a>

<br/><br/>

<form method="get" action="">
    Tipo:
    <select name="tipo">
        <option value="">Todos</option>
        <option value="entrada" <?= $filtro_tipo == 'entrada' ? 'selected' : '' ?>>Entrada</option>
        <option value="saida"   <?= $filtro_tipo == 'saida'   ? 'selected' : '' ?>>Saída</option>
    </select>

    De:
    <input type="date" name="data_inicio" value="<?= esc($filtro_data_inicio) ?>">

    Até:
    <input type="date" name="data_fim" value="<?= esc($filtro_data_fim) ?>">

    <button type="submit">Filtrar</button>
    <a href="<?= site_url('estoque/historico/' . $produto['id']) ?>">Limpar</a>
</form>

<br/>

<?php if(empty($movimentacoes)):?>
    <p>Nenhuma movimentação encontrada.</p>
<?php else:?>
    <table border="1" cellpadding="5">
        <thead>
            <tr>
                <th>Data</th>
                <th>Tipo</th>
                <th>Quantidade</th>
                <th>Fornecedor</th>
                <th>Observação</th>
            </tr>
        </thead>
        <tbody>
        <?php foreach($movimentacoes as $mov):?>
            <tr>
                <td><?= date('d/m/Y H:i', strtotime($mov['created_at'])) ?></td>
                <td><?= esc($mov['tipo']) ?></td>
                <td><?= esc($mov['quantidade']) ?></td>
                <td><?= esc($mov['fornecedor']) ?></td>
                <td><?= esc($mov['observacao']) ?></td>
            </tr>
        <?php endforeach;?>
        </tbody>
    </table>
<?php endif;?>

<?= $this->endSection(); ?>
