<?php

class ProdutoRepositorio
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    private function colunaExiste(string $coluna): bool
    {
        $sql = "SHOW COLUMNS FROM tbproduto LIKE :col";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':col', $coluna);
        $stmt->execute();
        return (bool)$stmt->fetch();
    }

    private function formarObjeto(array $dados): Produto
    {
        $id = (int)($dados['id_produto'] ?? $dados['id'] ?? 0);
        $nome = $dados['nome_produto'] ?? $dados['nome'] ?? '';
        $descricao = $dados['descricao_produto'] ?? $dados['descricao'] ?? '';
        $valor = $dados['valor_produto'] ?? $dados['valor'] ?? $dados['preco'] ?? 0;

        return new Produto($id, $nome, $descricao, $valor);
    }

    public function buscarPorId(int $id): ?Produto
    {
        $sql = "SELECT * FROM tbproduto WHERE id_produto = ?";
        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(1, $id, PDO::PARAM_INT);
        $stmt->execute();

        $dados = $stmt->fetch(PDO::FETCH_ASSOC);
        return $dados ? $this->formarObjeto($dados) : null;
    }

    public function autenticar(int $id): bool
    {
        $produto = $this->buscarPorId($id);
        return $produto ? $id == $produto->getId() : false;
    }

    public function salvar(Produto $produto): void
    {
        $sql = "INSERT INTO tbproduto (nome_produto, descricao_produto, valor_produto)
                VALUES (?, ?, ?)";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(1, $produto->getNome());
        $stmt->bindValue(2, $produto->getDescricao());
        $stmt->bindValue(3, $produto->getPreco());
        $stmt->execute();
    }

    public function atualizar(Produto $produto): bool
    {
        $sql = "UPDATE tbproduto
                SET nome_produto = ?, descricao_produto = ?, valor_produto = ?
                WHERE id_produto = ?";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            $produto->getNome(),
            $produto->getDescricao(),
            $produto->getValor(),
            $produto->getId()
        ]);
    }

    public function deletar(int $id): bool
    {
        $sql = "DELETE FROM tbproduto WHERE id_produto = ?";
        $stmt = $this->pdo->prepare($sql);
        return $stmt->execute([$id]);
    }

    public function contarTotal(): int
    {
        $sql = "SELECT COUNT(*) AS total FROM tbproduto";
        $stmt = $this->pdo->query($sql);
        $resultado = $stmt->fetch(PDO::FETCH_ASSOC);

        return (int)($resultado['total'] ?? 0);
    }

    public function buscarPaginado(int $limite, int $offset, ?string $ordem, string $direcao): array
    {
        $direcao = strtoupper($direcao) === 'DESC' ? 'DESC' : 'ASC';

        if ($ordem && $this->colunaExiste($ordem)) {
            $orderBy = $ordem . ' ' . $direcao;
        } else {
            $orderBy = "id_produto ASC";
        }

        $sql = "SELECT * FROM tbproduto 
                ORDER BY $orderBy 
                LIMIT :limite OFFSET :offset";

        $stmt = $this->pdo->prepare($sql);
        $stmt->bindValue(':limite', $limite, PDO::PARAM_INT);
        $stmt->bindValue(':offset', $offset, PDO::PARAM_INT);
        $stmt->execute();

        $produtos = [];

        while ($linha = $stmt->fetch(PDO::FETCH_ASSOC)) {
            $produtos[] = $this->formarObjeto($linha);
        }

        return $produtos;
    }
}

?>
