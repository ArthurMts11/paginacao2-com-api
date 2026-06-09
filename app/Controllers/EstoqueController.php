<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\EstoqueModel;
use App\Models\ProdutoModel;

class EstoqueController extends BaseController
{
    protected ProdutoModel $produto_model;
    protected EstoqueModel $estoque_model;

    public function __construct()
    {
        $this->produto_model = new ProdutoModel();
        $this->estoque_model = new EstoqueModel();
    }

    public function index()
    {
        $produtos = $this->produto_model->findAll();
        return view('pages/estoques/index', ['produtos' => $produtos]);
    }

    public function adicionar($id)
    {
        $produto = $this->produto_model->find($id);
        if (empty($produto)) {
            return redirect()->to(site_url('estoque'));
        }
        return view('pages/estoques/adicionar', ['produto' => $produto]);
    }

    public function remover($id)
    {
        $produto = $this->produto_model->find($id);
        if (empty($produto)) {
            return redirect()->to(site_url('estoque'));
        }
        return view('pages/estoques/remover', ['produto' => $produto]);
    }

    public function salvar()
    {
        $dados = [
            'id_produto' => $this->request->getPost('id_produto'),
            'quantidade' => $this->request->getPost('quantidade'),
            'fornecedor' => $this->request->getPost('fornecedor'),
            'observacao' => $this->request->getPost('observacao'),
            'tipo'       => $this->request->getPost('tipo'),
        ];

        $this->estoque_model->insert($dados);

        $produto = $this->produto_model->find($dados['id_produto']);

        if ($dados['tipo'] == 'entrada') {
            $produto['estoque'] += $dados['quantidade'];
        } else {
            $produto['estoque'] -= $dados['quantidade'];
        }

        $this->produto_model->update($produto['id'], $produto);

        $minimo = $produto['estoque_minimo'] ?? 0;
        if ($produto['estoque'] < $minimo) {
            session()->setFlashdata('alerta_estoque', 'Estoque de "' . $produto['nome'] . '" abaixo do mínimo (' . $produto['estoque'] . ' / mín. ' . $minimo . ').');
        }

        return redirect()->to(site_url('estoque'));
    }

    public function historico($id)
    {
        $produto = $this->produto_model->find($id);
        if (empty($produto)) {
            return redirect()->to(site_url('estoque'));
        }

        $tipo        = $this->request->getGet('tipo');
        $data_inicio = $this->request->getGet('data_inicio');
        $data_fim    = $this->request->getGet('data_fim');

        $query = $this->estoque_model->where('id_produto', $id);

        if (!empty($tipo)) {
            $query->where('tipo', $tipo);
        }
        if (!empty($data_inicio)) {
            $query->where('created_at >=', "$data_inicio 00:00:00");
        }
        if (!empty($data_fim)) {
            $query->where('created_at <=', "$data_fim 23:59:59");
        }

        $movimentacoes = $query->orderBy('created_at', 'DESC')->findAll();

        return view('pages/estoques/historico', [
            'produto'            => $produto,
            'movimentacoes'      => $movimentacoes,
            'filtro_tipo'        => $tipo,
            'filtro_data_inicio' => $data_inicio,
            'filtro_data_fim'    => $data_fim,
        ]);
    }
}
