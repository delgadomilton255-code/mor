<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi YOSE ❤️</title>

    <style>

        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family: Arial, Helvetica, sans-serif;
        }

        body{
            height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            background:linear-gradient(135deg,#ff4b6e,#ff758c,#ff9a9e);
            overflow:hidden;
        }

        .corazones{
            position:absolute;
            width:100%;
            height:100%;
            overflow:hidden;
            top:0;
            left:0;
            z-index:-1;
        }

        .corazones span{
            position:absolute;
            color:white;
            font-size:35px;
            animation:subir 10s linear infinite;
        }

        .corazones span:nth-child(1){
            left:10%;
            animation-delay:0s;
        }

        .corazones span:nth-child(2){
            left:30%;
            animation-delay:2s;
        }

        .corazones span:nth-child(3){
            left:50%;
            animation-delay:4s;
        }

        .corazones span:nth-child(4){
            left:70%;
            animation-delay:1s;
        }

        .corazones span:nth-child(5){
            left:90%;
            animation-delay:3s;
        }

        @keyframes subir{

            0%{
                transform:translateY(100vh) scale(0);
                opacity:0;
            }

            50%{
                opacity:1;
            }

            100%{
                transform:translateY(-10vh) scale(1.5);
                opacity:0;
            }

        }

        .contenedor{
            width:90%;
            max-width:1200px;
            background:rgba(255,255,255,0.12);
            backdrop-filter:blur(10px);
            border-radius:25px;
            padding:40px;
            display:flex;
            align-items:center;
            justify-content:space-between;
            gap:40px;
            box-shadow:0 0 30px rgba(0,0,0,0.3);
        }

        .imagen img{
            width:420px;
            border-radius:25px;
            box-shadow:0 0 25px rgba(255,255,255,0.5);
            animation:flotar 3s ease-in-out infinite;
        }

        @keyframes flotar{

            0%{
                transform:translateY(0px);
            }

            50%{
                transform:translateY(-15px);
            }

            100%{
                transform:translateY(0px);
            }

        }

        .texto{
            color:white;
            max-width:550px;
        }

        .titulo{
            font-size:60px;
            margin-bottom:25px;
            animation:titulo 2s ease;
        }

        .titulo span{
            color:red;
        }

        @keyframes titulo{

            from{
                opacity:0;
                transform:translateY(-40px);
            }

            to{
                opacity:1;
                transform:translateY(0);
            }

        }

        .mensaje{
            font-size:24px;
            line-height:1.8;
            opacity:0;
            animation:mensaje 8s forwards;
            animation-delay:2s;
        }

        @keyframes mensaje{

            from{
                opacity:0;
                transform:translateY(40px);
            }

            to{
                opacity:1;
                transform:translateY(0);
            }

        }

        .final{
            margin-top:30px;
            font-size:40px;
            opacity:0;
            animation:final 3s forwards;
            animation-delay:10s;
        }

        @keyframes final{

            from{
                opacity:0;
                transform:scale(0.5);
            }

            to{
                opacity:1;
                transform:scale(1);
            }

        }

    </style>

</head>

<body>

    <div class="corazones">
        <span>❤️</span>
        <span>❤️</span>
        <span>❤️</span>
        <span>❤️</span>
        <span>❤️</span>
    </div>

    <div class="contenedor">

        <div class="imagen">

            <img src="https://images.unsplash.com/photo-1516589178581-6cd7833ae3b2?q=80&w=1200&auto=format&fit=crop" alt="amor">

        </div>

        <div class="texto">

            <h1 class="titulo">
                Mi YOSE <span>❤️</span>
            </h1>

            <p class="mensaje">

                Mi amor, quiero decirte que te amo muchísimo.
                Desde que llegaste a mi vida,
                me has hecho la persona más feliz del mundo.

                Quiero estar siempre a tu lado.
                Eres una persona increíble y jamás quiero separarme de ti.

                A pesar de la distancia,
                yo creo que vamos a seguir juntos hasta el final.

                Todo esto lo vamos a superar juntos,
                solo es una etapa en nuestras vidas,
                son solo pruebas que nos da el destino
                para ver si de verdad queremos estar juntos.

            </p>

            <h2 class="final">
                Te Amo ❤️
            </h2>

        </div>

    </div>

</body>

</html>