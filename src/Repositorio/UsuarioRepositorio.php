<?php

class UsuarioRepositorio
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    private function formarObjeto(array $d): Usuario
    {
        return new Usuario(
            isset($d['id_usuario']) ? (int)$d['id_usuario'] : null,
            $d['email_usuario'] ?? '',
            $d['senha_usuario'] ?? '',
            $d['perfil'] ?? 'User'
        );
    }

    public function buscarTodos(): array
    {
        $sql = "SELECT id_usuario, email_usuario, senha_usuario, perfil FROM tbusuario ORDER BY id_usuario";
        $rs = $this->pdo->query($sql)->fetchAll(PDO::FETCH_ASSOC); 
        return array_map(fn($r) => $this->formarObjeto($r), $rs);
    }

    public function buscar(int $id): ?Usuario
    {
        $st = $this->pdo->prepare("SELECT id_usuario, email_usuario, senha_usuario, perfil  FROM tbusuario WHERE id_usuario = ?");
        $st->execute([$id]);
        $d = $st->fetch(PDO::FETCH_ASSOC);
        return $d ? $this->formarObjeto($d) : null;
    }

    public function buscarPorEmail(string $email): ?Usuario
    {
        $st = $this->pdo->prepare("SELECT id_usuario, email_usuario, senha_usuario, perfil FROM tbusuario WHERE email_usuario = ? LIMIT 1");
        $st->execute([$email]);
        $d = $st->fetch(PDO::FETCH_ASSOC);
        return $d ? $this->formarObjeto($d) : null;
    }

    public function salvar(Usuario $usuario): void
    {
        $sql = "INSERT INTO tbusuario (email_usuario, senha_usuario, perfil) VALUES (?, ?, ?)";
        $statement = $this->pdo->prepare($sql);
        $statement->execute([
            $usuario->getEmail(),
            password_hash($usuario->getSenha(), PASSWORD_DEFAULT),
            $usuario->getPerfil()
        ]);
    }

    public function autenticar(string $email, string $senha): bool
    {
        $u = $this->buscarPorEmail($email);
        return $u ? password_verify($senha, $u->getSenha()) : false;
    }

    public function atualizar(Usuario $usuario): void
    {
        $senha = $usuario->getSenha();

        // se nao for hash, então coloca hash
        if (!str_starts_with($senha, '$2y$')) {
            $senha = password_hash($senha, PASSWORD_DEFAULT);
        }

        $sql = "UPDATE tbusuario SET email_usuario = ?, senha_usuario = ?, perfil = ? WHERE id_usuario = ?";
        $st = $this->pdo->prepare($sql);

        $st->execute([
            $usuario->getEmail(),
            $senha,
            $usuario->getPerfil(),
            $usuario->getId()
        ]);
    }

    public function deletar(int $id): bool
    {
        $st = $this->pdo->prepare("DELETE FROM tbusuario WHERE id_usuario = ?");
        return $st->execute([$id]);
    }
}
