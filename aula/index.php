<!DOCTYPE html>
<html lang="pt-br">
    <head>
        <meta charset= "utf-8">
        <meta http-equiv="content-liguage" content="pt-br">
        <meta name="viewport" content= "width=device-width, initial-scale=1">
        <link rel="icon" href ="imagens/teachings.png" type="image/png">
        <title>Aula - PHP</title>
        
           <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous"> 
                 <style>
                   body{
                       background-color: #C0C0C0;
                   }
                </style> 
        </head>

<body>
        <div class="container-fluid">
         <img src="imagens/banner.png" width="50%" heigth="50%">
        </div>
        <hr/>
        <br/>
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>
    <div class="row justify-content-center row-cols-1 row-cols-md-3 mb-3 text-start">
        <div class="card mb-4 rounded-3 shadow-sm">
            <div class ="card-reader py-3">
               <b> LOGIN </b>
            </div>
                <div class="card-body">
                 <form name="login" action="login.php" method="POST">
                  <label class="form-label"><b>LOGIN</b></label>
                  <input class= "form-control" name="login" type="text" required/>    
                  <br/>
                  <label class="form-label"><b>SENHA</b></label>
                  <input class= "form-control" name="senha" type="password" required/>  
                  <br/>
                  <input type="submit" class="btn btn-secondary" value="LOGAR"/>
                 </form>
                </div>
        </div>
    </div>
</body>
</html>