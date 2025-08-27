<?php
$email = isset($_GET['email']) ? htmlspecialchars($_GET['email']) : 'E-mail não informado';
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Inscrição Confirmada</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <style>
        body {
            font-family: "Segoe UI", sans-serif;
            background: #f4f4f4;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }
        .container {
            background: #fff;
            padding: 30px;
            max-width: 500px;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            text-align: center;
        }
        h1 {
            color: #2e8b57;
            margin-bottom: 10px;
        }
        .email {
            font-size: 1.1em;
            color: #333;
            margin-bottom: 20px;
        }
        ul {
            text-align: left;
            padding-left: 20px;
        }
        li {
            margin-bottom: 10px;
        }
        .benefits-title {
            font-weight: bold;
            margin-bottom: 10px;
            font-size: 1.2em;
            color: #555;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>🎉 Inscrição realizada com sucesso!</h1>
        <div class="email">
            Seu e-mail: <strong><?php echo $email; ?></strong>
        </div>

        <div class="benefits-title">Você acaba de ganhar acesso a:</div>
        <ul>
            <li>✅ Conteúdos exclusivos por e-mail</li>
            <li>✅ Novidades e lançamentos antecipados</li>
            <li>✅ Ofertas e promoções especiais</li>
            <li>✅ Participação em sorteios mensais</li>
        </ul>
    </div>
</body>
</html>
