<?php
    session_start();
   include 'conecta.php';
   if($_SERVER['REQUEST_METHOD'] === 'POST'){
      $login = trim($_POST['login']?? '');
      $senha = trim($_POST['senha']?? '');
      if($login === ''|| $senha === ''){
        header ('Location: index.php?status=erro&msg=preencha todos os campos');
        exit;
      }
      try {
         $stmt = $pdo->prepare("SELECT * FROM usuarios WHERE login =:login AND senha =:senha LIMIT 1");
         $stmt->bindValue(':login', $login);
         $stmt->bindValue(':senha', $senha);
         $stmt->execute();
         $usuario = $stmt->fetch();
         if (password_verify($senha, $usuario['senha'])){
           $_SESSION['nome'] = $usuario ['nome'];
           $tipo = $usuario['tipo'];
           if($type ==="admin"){
            header('Location:aula_admin.php');
           }
           else {
            header('Location: aula_normal.php.');
           }
           exit;
        }

        else{
            header('Location: index.php?status=erro&msg=Login ou senha incorreots');
        }
        }
      catch(\PDOExcepition $e){
           header('Location: index.php?status=erro&msg=Erro no sistema: ' .$e->getMessage());
           exit;
      }
   }
?>