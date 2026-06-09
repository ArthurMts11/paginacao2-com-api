<?=$this->extend('templates/admin'); ?>

<?=$this->section('conteudo'); ?>

<h1>Gestão de Estoques</h1>

<?php if(session()->getFlashdata('alerta_estoque')):?>
    <p><strong>⚠ <?= esc(session()->getFlashdata('alerta_estoque')) ?></strong></p>
<?php endif;?>

<?php if(empty($produtos)):?>
    <p>Nenhum produto cadastrado</p>
    <a href="<?= site_url('admin/produtos/novo');?>">Cadastrar novo produto agora</a>
<?php else:?>
    <?php foreach($produtos as $produto):?>
        <ul>
            <li>
                <?= $produto['nome'];?> - Estoque <?= $produto['estoque'];?> / Mín. <?= $produto['estoque_minimo'] ?? 0 ?>
                <?php if($produto['estoque'] < ($produto['estoque_minimo'] ?? 0)):?>
                    <strong>(Estoque baixo!)</strong>
                <?php endif;?>
                <a href="<?= site_url('estoque/adicionar/' . $produto['id']);?>">Adicionar estoque</a>
                <a href="<?= site_url('estoque/remover/' . $produto['id']);?>">Remover estoque</a>
                <a href="<?= site_url('estoque/historico/' . $produto['id']);?>">Histórico</a>
            </li>
        </ul>
    <?php endforeach;?>
<?php endif;?>

<?= $this->endSection(); ?>
