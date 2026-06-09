<?= $this->extend('templates/admin') ?>

<?= $this->section('conteudo') ?>

<h1>Lanches</h1>

<div class="card shadow-sm">
    <div class="card-body">

        <a href='<?= site_url('lanches/novo') ?>'>Cadastrar novo lanche</a>

        <?php if (!empty($lanches)) : ?>

            <!-- filtros -->
            <form method='get' action='<?= site_url('admin/lanches') ?>' class="mb-5">
                <div class="row">
                    <div class="col-md-4">
                        <input type='text' name='busca' value='<?= esc($busca ?? '') ?>' placeholder='Buscar lanche por nome...' class="form-control">
                    </div>
                    <div class="col-md-4">
                        <select name="preco" class="form-select">
                            <option value="">Todos</option>
                            <option value="baixo">Abaixo de R$ 5</option>
                            <option value="medio">Entre R$ 5 e R$ 10</option>
                            <option value="alto">Acima de R$ 10</option>
                        </select>
                    </div>
                    <div class="col-md-2">
                        <button type='submit' class="btn btn-primary">Buscar</button>
                        <?php if ($busca): ?>
                            <a href='<?= site_url('admin/lanches') ?>'>Limpar</a>
                        <?php endif ?>
                    </div>
            </form>

            <!-- tabela -->

            <div class="table-responsive mt-1">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th>Id</th>
                            <th>Nome</th>
                            <th>Preço</th>
                            <th>Foto</th>
                            <th>Acoes</th>

                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($lanches as $lanche) : ?>
                            <tr>
                                <td><?= esc($lanche['id']) ?></td>
                                <td><?= esc($lanche['nome']) ?></td>
                                <td>R$ <?= number_format($lanche['preco'], 2, ',', '.') ?></td>
                                <td>
                                    <?php if (!empty($lanche['foto'])): ?>
                                        <a href="<?= base_url('uploads/lanches/' . esc($lanche['foto'])) ?>" target="_blank">
                                            <img src='<?= base_url('uploads/lanches/' . esc($lanche['foto'])) ?>'
                                            alt='<?= esc($lanche['nome']) ?>'
                                            style='width:60px; height:60px;'>
                                    </a>
                                    <?php else: ?>
                                        <span >Sem foto</span>
                                    <?php endif ?>
                                </td>

                                <td>
                                    <a href='<?= site_url('lanches/editar/' . $lanche['id']) ?>'>Editar</a>
                                    <a href='<?= site_url('lanches/excluir/' . $lanche['id']) ?>'
                                        onclick='return confirm("Excluir?")'>Excluir</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>


            <!-- PAGINAÇÃO -->
            <p>
                Pagina <?= $pager->getCurrentPage() ?> de <?= $pager->getPageCount() ?> - mostrando <?= count($lanches) ?>
                de <?= $pager->getTotal() ?> registros
            </p>

            <?= $pager->links('default', 'template_pager') ?>







        <?php else : ?>

            <div class="alert alert-warning">
                <p>Nenhum lanche cadastrado.</p>
            </div>

        <?php endif; ?>

    </div>
</div>

<?= $this->endSection() ?>