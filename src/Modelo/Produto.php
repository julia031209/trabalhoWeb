<?php

class Produto
{
    private ?int $id;
    private string $nome;
    private string $descricao;
    private float $preco;
    private ?string $tipo;
    private ?int $categoria_id;

    public function __construct(?int $id, string $nome, string $descricao, float $preco, ?string $tipo = null, ?int $categoria_id = null)
    {
        $this->id = $id;
        $this->nome = $nome;
        $this->descricao = $descricao;
        $this->preco = $preco;
        $this->tipo = $tipo;
        $this->categoria_id = $categoria_id;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNome(): string
    {
        return $this->nome;
    }

    public function getDescricao(): string
    {
        return $this->descricao;
    }

    public function getPreco(): float
    {
        return $this->preco;
    }

    public function getPrecoFormatado(): string
    {
        return "R$ " . number_format($this->preco, 2, ',', '.');
    }

    public function getTipo(): ?string
    {
        return $this->tipo;
    }

    public function getCategoria_id(): ?int
    {
        return $this->categoria_id;
    }

    private ?string $imagem = null;

    public function setImagem(?string $imagem): void
    {
        $this->imagem = $imagem;
    }

    public function getImagem(): ?string
    {
        return $this->imagem;
    }
}
?>
