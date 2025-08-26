<!DOCTYPE html>
<html lang="pt-BR">
<head>
  <meta charset="UTF-8">
    <title>Minha Primeira Página</title>
    <link rel="stylesheet" href="style.css">
</head>


<body>
   <div id="div1">
    <h1>Bem-vindo ao Meu Site</h1>
    <p>
        Lorem ipsum dolor sit amet consectetur, adipisicing elit. Odit, velit. Magni vero assumenda non ducimus ipsam accusamus! Labore neque voluptates cupiditate earum inventore asperiores, provident culpa ratione similique. Praesentium, laborum?
    </p>
    <a href="https://www.google.com">Visite o Google</a>
    <img src="Uni.webp" alt="uni">

    <p>Países da Europa</p>
    <ul>
        <li class="fran">França</li>
        <li class="ita">Itália</li>
        <li class="ale">Alemanha</li>
    </ul>

    <p>Melhores Frutas:</p>
    <ol>
        <li id="ma">Maçã</li>
        <li id="la">Laranja</li>
        <li id="ba">Banana</li>
    </ol>

    
    


    <form>
        <label for="email">
            Email:
        </label>
        <input type="email" id="email" name="email">
        
        <button type="submit">
            Enviar
        </button>

        <p>Qual a sua fruta favorita?</p>
        <input type="radio" id="maçã" name="fruta" value="maçã">
        <label for="maçã">
            Maçã
        </label>
        <br>

        <input type="radio" id="laranja" name="fruta" value="laranja">
        <label for="laranja">
            Laranja
        </label>
        <br>

        <input type="radio" id="banana" name="fruta" value="banana">
        <label for="banana">
            Banana
        </label>
        
        <p>Quais países da Europa você quer visitar?</p>
        <input type="checkbox" id="frança" name="paises" value="frança" class="fran">
        <label for="frança">
            França
        </label>
        <br>

        <input type="checkbox" id="itália" name="paises" value="itália" class="ita">
        <label for="itália">
            Itália
        </label>
        <br>
        
        <input type="checkbox" id="alemanha" name="paises" value="alemanha" class="ale">
        <label for="alemanha">
            Alemanha
        </label>

        <h2>login para o site</h2>


        <label for="login">
            Login:
        </label>
        <input type="text" id="login" name="login" required>
        <br><br>

        <label for="senha">
            Senha:
        </label>
        <input type="password" id="senha" name="senha">
        <br><br>

        <label for="token">
            Token de acesso:
        </label>
        <input type="text" id="token" name="token">
        <br><br>

        <button type="submit">Entrar</button>
    </form>


    <?php

     $login_correto = "usuario1";
     $senha_correta = "123";
     $token_valido = "ABC123TOKEN";


     $login = $_POST['login'] ?? "";
     $senha = $_POST['senha'] ?? "";
     $token = $_POST['token'] ?? "";

     if ($_SERVER["REQUEST_METHOD"] === "POST") {
        if (($login === $login_correto && $senha === $senha_correta) || $token === $token_valido) {
            echo "<p Acesso permitido! Bem-vindo ao sistema.</p>";
        } else {
            echo "<p Acesso negado! Verifique login/senha ou token.</p>";
        }
     }
    ?>

   </div>
</body>
</html>



