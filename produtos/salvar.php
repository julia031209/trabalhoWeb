<?php
require __DIR__ . "/../src/conexao-bd.php";
require __DIR__ . "/../src/Modelo/Produto.php";
require __DIR__ . "/../src/Repositorio/ProdutoRepositorio.php";

$produtoRepositorio = new ProdutoRepositorio($pdo);

if ($_SERVER["REQUEST_METHOD"] === "POST") {
   
    $id = !empty($_POST['id']) ? (int) $_POST['id'] : null;
    $categoria_id = $_POST['categoria_id'] ?? null;
    $categoria_id = $categoria_id === '' ? null : (int)$categoria_id;

    $nome = trim($_POST['nome'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    // garante que preco seja float; aceita vírgula (pt-BR)
    $precoRaw = str_replace(',', '.', str_replace(['R$', ' '], '', ($_POST['preco'] ?? '0')));
    $preco = (float) $precoRaw;

    $tipo = trim($_POST['tipo'] ?? null);

    $produto = new Produto(
        $id,
        $nome,       
        $descricao,
        $preco,
        $tipo,
        $categoria_id
    );

    $uploadsDir = __DIR__ . '/../uploads/';
    if (!is_dir($uploadsDir)) {
        mkdir($uploadsDir, 0755, true);
    }

    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] === UPLOAD_ERR_OK) {
        $tmpPath = $_FILES['imagem']['tmp_name'];

        $imgInfo = @getimagesize($tmpPath);
        if ($imgInfo !== false) {
            $mime = $imgInfo['mime'];
            $ext = '';
            switch ($mime) {
                case 'image/jpeg':
                    $ext = '.jpg';
                    break;
                case 'image/png':
                    $ext = '.png';
                    break;
                case 'image/gif':
                    $ext = '.gif';
                    break;
                default:
                    $ext = image_type_to_extension($imgInfo[2]) ?: '';
            }

            $filename = uniqid('img_', true) . $ext;
            $destination = $uploadsDir . $filename;

            if (move_uploaded_file($tmpPath, $destination)) {
                $produto->setImagem($filename);
            } else {
                $produto->setImagem('mar.png');
            }
        } else {
            $produto->setImagem('mar.png');
        }
    } elseif (!empty($_POST['imagem_existente'])) {
        $produto->setImagem($_POST['imagem_existente']);
    } else {
        $produto->setImagem('logo-granato.png');
    }

    if ($produto->getId()) {
        $produtoRepositorio->atualizar($produto);
    } else {
        $produtoRepositorio->salvar($produto);
    }

    header("Location: listar.php");
    exit(); 
}
