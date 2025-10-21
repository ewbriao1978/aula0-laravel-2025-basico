<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Laravel</title>

        <!-- Fonts -->
        <link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;600;700&display=swap" rel="stylesheet">

        <!-- Styles -->
        <style>
            body {
                font-family: 'Nunito', sans-serif;
            }
        </style>
    </head>
    <body class="antialiased">
        <h1>Olá Mundo!</h1>
        <p>Meu primeiro projeto em Laravel</p>

        <form action="/envia_dados" method="post">
            @csrf
            <label for="nome">Nome:</label>

            <input type="text" name="nomeForm" placeholder="Digite seu nome">
            <label for="email">Email:</label>
            <input type="email" name="emailForm" placeholder="Digite seu email">
            <button type="submit"> Enviar</button>
        </form>    

        <a href="{{ url('/prof') }}" class="btn">Go to Briao's page </a>

    </body>
</html>