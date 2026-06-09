<?php

namespace App\Controllers;

use App\Controllers\BaseController;

use App\Models\UsuarioModel;


class UsuarioController extends BaseController
{

    protected UsuarioModel $model;

    public function __construct()
    {
        $this->model = new UsuarioModel();
    }

    //função para apresnetar o form de cadastro

    public function cadastrar(){
        return view("pages/auth/cadastrar");
    }

    //funcão para receber os dados de cadastro 
    public function salvarUsuario(){
        $data = [
            'email' => $this->request->getPost('email'),
            'senha_hash' => 
            password_hash( 
                $this->request->getPost('senha'),
                PASSWORD_DEFAULT
            )
        ];

        if(!$this->model->insert($data)){
            return redirect()->back()->withInput()->with('erros', 'Erros ao salvar');
        }
        return redirect()->to('/login')->with('sucesso', 'Conta criada. Faça o login');
    }

    //função para apresentar o formulario de login
    public function login(){
        return view("pages/auth/login");
    }

    //função pra receber os dados de login
    public function autenticar(){
        $email = $this->request->getPost('email');
        $senha = $this->request->getPost('senha');

        //procura o resgistro no banco
        $registro = $this->model->where('email', $email)->first();

        if($registro && password_verify($senha, $registro['senha_hash'])){
            session()->set('logado', true); //var de controle

            session()->set('usuario', $registro);

            return redirect()->to('/produtos');
        }
        else{
            return redirect()
            ->to('/login')
            ->with('erro', 'credenciais invalidadas')
            ->withInput();
            
        }
    }

    //função para logout
    public function logout(){
        session()->destroy();
        return redirect()->to(site_url('/login'));
    }

    public function recuperarSenha()
    {
        return view('pages/auth/recuperar_senha');
    }

    public function enviarLinkRecuperacao()
    {
        $email = $this->request->getPost('email');
        $usuario = $this->model->where('email', $email)->first();

        // Resposta genérica para não revelar se o e-mail existe
        $mensagem = 'Se o e-mail existir, você receberá um link em breve.';

        if ($usuario) {
            $token = bin2hex(random_bytes(50));
            $dataExpiracao = date('Y-m-d H:i:s', strtotime('+1 hour'));

            $this->model->update($usuario['id'], [
                'reset_token'      => $token,
                'reset_token_date' => $dataExpiracao,
            ]);

            $link = site_url('redefinir-senha/' . $token);

            $emailService = \Config\Services::email();
            $emailService->setTo($email);
            $emailService->setSubject('Redefinição de senha - GerenciaPro');
            $emailService->setMessage(
                '<p>Você solicitou a redefinição de senha. Clique no link abaixo para continuar. O link expira em 1 hora.</p>' .
                '<p><a href="' . $link . '">' . $link . '</a></p>' .
                '<p>Se não foi você, ignore este e-mail.</p>'
            );
            $emailService->send();
        }

        return redirect()->back()->with('sucesso', $mensagem);
    }

    public function redefinirSenha($token)
    {
        $usuario = $this->model
            ->where('reset_token', $token)
            ->where('reset_token_date >', date('Y-m-d H:i:s'))
            ->first();

        return view('pages/auth/redefinir_senha', [
            'tokenValido' => (bool) $usuario,
            'token'       => $token,
        ]);
    }

    public function salvarNovaSenha()
    {
        $token          = $this->request->getPost('token');
        $senha          = $this->request->getPost('senha');
        $confirmarSenha = $this->request->getPost('confirmar_senha');

        $usuario = $this->model
            ->where('reset_token', $token)
            ->where('reset_token_date >', date('Y-m-d H:i:s'))
            ->first();

        if (!$usuario) {
            return redirect()->to('redefinir-senha/' . $token)->with('erros', 'Token inválido ou expirado.');
        }

        if ($senha !== $confirmarSenha) {
            return redirect()->to('redefinir-senha/' . $token)->with('erros', 'As senhas não coincidem.');
        }

        $this->model->update($usuario['id'], [
            'senha_hash'       => password_hash($senha, PASSWORD_DEFAULT),
            'reset_token'      => null,
            'reset_token_date' => null,
        ]);

        return redirect()->to('/login')->with('sucesso', 'Senha redefinida com sucesso. Faça o login.');
    }


}
