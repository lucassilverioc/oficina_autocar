<?php
require './config.php';

if (!empty($_POST['txt_categoria'])) {
    $nome = $_POST['txt_peca'];
    $nomemarca = $_POST['txt_marca'];
    $categoria = $_POST['txt_categoria'];
    $quantidade = $_POST['txt_quantidade'];
    $foto = $_FILES['file_foto']['name'];
    $foto = str_replace(" ", "", $foto);
    
    $foto_temp  = $_FILES['file_foto']['tmp_name'];
    $destino = "./img/pecas-img/$foto";
    // echo "Cardapio $cardapio <br> Foto $foto";
    }
    
// Cadastrar
if (isset($_GET['acao']) && $_GET['acao'] == 'cadastrar') {
    if (move_uploaded_file($foto_temp, $destino)) {
        $insert = $db->prepare("INSERT INTO pecas (nomepeca, marcapeca, idcategoria, quantidade, fotopeca) VALUES (?, ?, ?, ?, ?)");
        $insert->bindValue(1, $nome);
        $insert->bindValue(2, $nomemarca);
        $insert->bindValue(3, $categoria);
        $insert->bindValue(4, $quantidade);
        $insert->bindValue(5, $foto);
        $insert->execute();

        header("Location: pgpecas.php?msg=cadastrado");
    }
}

// Excluir
if (isset($_GET['acao']) && $_GET['acao'] == 'excluir') {
    // echo 'Cardapio excluido ID: '. $_GET['id'] .'<br>';
    // echo 'Foto excluida: '.$_GET['foto'];


    $nome = $_POST['txt_peca'];
    $id = $_GET['id'];
    $foto = $_GET['foto'];

    $del = $db->prepare('DELETE FROM pecas WHERE idpeca = ?');
    $del->bindValue(1, $id);
    $del->execute();

    unlink("./img/$foto");

    header('Location: pgpecas.php?msg=excluido');
}

// Editar
if (isset($_GET['acao']) && $_GET['acao'] == 'editar') {

    $nome = $_POST['txt_peca'];
    $nomemarca = $_POST['txt_marca'];
    $id = $_GET['id'];
    $fotodb = $_GET['foto'];
    $quantidade = $_POST['txt_quantidade'];
    $categoria = $_POST['txt_categoria'];

    if ($_FILES['file_foto']['size'] == 0) {
        // echo 'Sem foto';
        $edit = $db->prepare('UPDATE pecas SET nomepeca = ?, idcategoria = ?, marcapeca = ?, quantidade = ? WHERE idpeca = ?');
        $edit->bindValue(1, $nome);
        $edit->bindValue(2, $categoria);
        $edit->bindValue(3, $nomemarca);
        $edit->bindValue(4, $quantidade);
        $edit->bindValue(5, $id);
        $edit->execute();

        header('Location: pgpecas.php?msg=sucesso');
    } else {
        // echo 'Tem foto';
        unlink("./img/$fotodb");

        if (move_uploaded_file($foto_temp, $destino)) {
            $edit = $db->prepare("UPDATE pecas SET nomepeca = ?, marcapeca = ?, quantidade = ?, fotopeca = ? WHERE idpeca = ?");
            $edit->bindValue(1, $nome);
            $edit->bindValue(2, $nomemarca);
            $edit->bindValue(3, $quantidade);
            $edit->bindValue(4, $foto);
            $edit->bindValue(5, $id);
            $edit->execute();

            header("Location: pgpecas.php?msg=sucesso");
        }
    }
}