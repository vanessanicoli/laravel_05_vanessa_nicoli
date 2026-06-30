<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>

    <style>
        body{
            margin: 0px;
            padding: 0px;
            font-size: 20px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: rgb(33, 37, 41);
        }

        .header{
            width: 100%;
            height: 20vh;
            background-color: red;
            display: flex;
            justify-content: center;
            align-items: center;
            background-color: rgb(33, 37, 41);
            color: rgb(255, 149, 0);
        }

        .title{
            font-size: 50px;
            font-weight: bolder;
        }

        .wrapper{
            width: 80%;
            display: flex;
            flex-direction: column;
            justify-content: center;
            /* background-color: red; */
        }

        .info-container{
            display: flex;
            justify-content: center;
            align-items: center;
        }

        .box{
            width: 80%;
            padding: 20px;
            border: 5px solid rgb(255, 149, 0);
            display: flex;
            flex-direction: column;
            justify-content: center;
        }
    </style>
</head>
<body>

    <header class="header">
        <h1 class="title">MusicVerse</h1>
    </header>

    <section class="wrapper">
        <div class="text-container">
            <h2 style="color: rgb(255, 149, 0)">Ciao {{ $contactMail['username'] }}!</h2>
            <p>Grazie per averci contattato. Abbiamo preso in carico la tua richiesta e presto riceverai notizie.</p>
            <p>Di seguito riportiamo i dati che ci hai inviato:</p>
        </div>

        <div class="info-container">
            <div class="box">
                <p> <strong> Nome: </strong> {{ $contactMail['username'] }} </p>
                <p> <strong> Email: </strong> {{ $contactMail['useremail'] }} </p>
                <p> <strong> Messaggio: </strong> {{ $contactMail['usermessage'] }} </p>
            </div>
        </div>

        <div class="text-container">
            <h2 style="color: rgb(255, 149, 0); text-align: center;">Speriamo di vederti presto!</h2>
        </div>
    </section>
</body>
</html>