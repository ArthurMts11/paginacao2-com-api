<?php

namespace App\Controllers;

use App\Controllers\BaseController;

use App\Models\LancheModel;


class LancheController extends BaseController
{

    protected LancheModel $model;

    public function __construct()
    {
        $this->model = new LancheModel();
    }

    //Listar todos os lanches
    public function index(): string
    {
        //verificar sesao e redireciona
        //$this->verificarLogin();

        //ANTES
        //$lanches = $this->model->findAll();

        //COM BUSCA
        $busca = $this->request->getGet('busca');
        $preco = $this->request->getGet('preco');

        if ($busca) {
            $this->model->like('nome', $busca);
        }

        if (!empty($preco)) {
            if ($preco == 'baixo') {
                $this->model->where('preco <', 5);
            } elseif ($preco == 'medio') {
                $this->model->where('preco >=', 5)->where('preco <=', 10);
            } elseif ($preco == 'alto') {
                $this->model->where('preco >', 10);
            }
        }

        //AGORA
        $lanches =  $this->model->paginate(1);

        return view(
            'pages/lanches/index',
            [
                'titulo' => 'Lista de lanches',
                'lanches' => $lanches,
                'pager'   =>  $this->model->pager,
                'busca'   => $busca,
                'preco' => $preco

            ]
        );
    }


    public function novo(): string
    {
        return view('pages/lanches/cadastro', [
            'titulo' => 'Novo Lanche',
            'lanche' => null,
        ]);
    }

    //salva um novo lanche
    public function salvar()
    {


        $dados = [
            'nome'  => $this->request->getPost('nome'),
            'preco' => $this->request->getPost('preco')
        ];

        $regrasFoto = [
            'foto'  => 'is_image[foto]'
                . '|mime_in[foto,image/jpeg,image/png,image/gif]'
                . '|ext_in[foto,jpg,jpeg,png,webp]'
                . '|max_size[foto,2048]'
        ];

        $erros = [];

        if (!$this->model->validate($dados)) {
            $erros = array_merge($erros, $this->model->errors());
        }

        if (! $this->validate($regrasFoto)) {
            $erros = array_merge($erros, $this->validator->getErrors());
        }

        if (! empty($erros)) {
            return redirect()->back()
                ->withInput()
                ->with('errors', $erros);
        }


        $foto = $this->request->getFile('foto');

        if ($foto && $foto->isValid()) {

            $nomeFotoRandomico = $foto->getRandomName();

            $foto->move(FCPATH . 'uploads/lanches', $nomeFotoRandomico);

            $dados = [
                'nome'  => $this->request->getPost('nome'),
                'preco' => $this->request->getPost('preco'),
                'foto' => $nomeFotoRandomico
            ];
        }

        if (! $this->model->insert($dados)) {
            if (! empty($nomeFotoRandomico)) {
                unlink(FCPATH . 'uploads/lanches/' . $nomeFotoRandomico);
            }
            return redirect()->back()->withInput()
                ->with('errors', $this->model->errors());
        }

        return redirect()->to(site_url('lanches'));
    }




    //abre a página de edição
    public function editar(int $id): string
    {

        $lanche = $this->model->find($id);

        return view('pages/lanches/editar', [
            'titulo' => 'Editar Lanche',
            'lanche' => $lanche
        ]);
    }


    //atualiza um lanche
    public function atualizar(int $id)
    {
        $dados = [
            'nome'  => $this->request->getPost('nome'),
            'preco' => $this->request->getPost('preco'),
        ];

        if (! $this->model->update($id, $dados)) {
            return view('pages/lanches/editar', [
                'titulo' => 'Editar Lanche',
                'lanche' => $this->model->find($id),
                'errors' => $this->model->errors(),
            ]);
            // return redirect()->back()->withInput()
            // ->with('errors', $this->model->errors());
        }
        return redirect()->to(site_url('lanches'));
    }


    public function excluir(int $id): \CodeIgniter\HTTP\RedirectResponse
    { 
        $lanche = $this->model->find($id);
        
        if (! empty($lanche['foto'])) {
            $caminho = FCPATH . 'uploads/lanches/' . $lanche['foto'];
            if (file_exists($caminho)) {
                unlink($caminho);
            }
        }

        $this->model->delete($id);
        return redirect()->to(site_url('lanches'));
    }
}
