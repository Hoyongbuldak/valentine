<!DOCTYPE html>
<html>
<head>
    <title>For My Favorite Person</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
            background: url('{{ asset('bg.jpg') }}') no-repeat center center fixed;
            background-size: cover;
            overflow-x: hidden;
            color: white;
        }

        body::before {
            content: "";
            position: fixed;
            inset: 0;
            background: rgba(0,0,0,0.5);
            z-index: -1;
        }

        .container {
            text-align: center;
            padding: 80px 20px;
        }

        h1 {
            font-size: 52px;
            letter-spacing: 2px;
        }

        h3 {
            color: black
        }
        .subtitle {
            opacity: 0.8;
            margin-bottom: 60px;
        }

        .memory-section {
            display: flex;
            gap: 30px;
            justify-content: center;
            padding: 80px 20px;
            flex-wrap: wrap;
            }

        .memory-card {
            width: 280px;
            background: rgba(255,255,255,0.85);
            border-radius: 20px;
            padding: 15px;
            backdrop-filter: blur(8px);
            box-shadow: 0 10px 30px rgba(0,0,0,0.15);
            transition: 0.4s ease;
            opacity: 0;
            animation: fadeIn 1.5s ease forwards;
          }

        @keyframes fadeIn {
            to {
                opacity: 1;
            }
        }

        .memory-card:hover {
            transform: translateY(-10px) scale(1.03);
        }

        .memory-card img {
            width: 100%;
            border-radius: 15px;
        }

        .caption {
            margin-top: 10px;
            font-family: 'Playfair Display', serif;
            font-size: 14px;
            color: #3d3d3d;
        }

        .quote {
            margin-top: 80px;
            font-size: 24px;
            font-style: italic;
            max-width: 700px;
            margin-left: auto;
            margin-right: auto;
            opacity: 0.9;
        }

        /* PETAL STYLE */
        .petal {
            position: fixed;
            top: -50px;
            width: 35px;
            pointer-events: none;
            animation: fall linear forwards;
        }

        @keyframes fall {
            0% {
                transform: translateY(-10vh) rotate(0deg);
            }
            100% {
                transform: translateY(110vh) rotate(360deg);
            }
        }
    </style>
</head>

<body>

<div class="cover">
<div class="container">
    <h1>Happyy Valentineee!!!</h1>
    <p class="subtitle">For the girl i enjoy my days with, my whole life, my future wife, and my favorite existence.<br>
        Its a valentine gift for you my love and sorry for the late, i hope you like it and i hope it makes you smile,<br> because you deserve all the happiness in the world. I love you so much and i cant wait to spend the rest of my life with you.
    </p>

    <div class="memory-section">
  
  <div class="memory-card">
    <h3>Notes!!!</h3>
    <img src="https://media.tenor.com/9vlYRaHoo0oAAAAi/collapse-need-hug.gif" alt="Hug">
    <p class="caption">
        Hiiii darlinggg, notes forr youuu!!<br>
        I know you are busy with your work and you have a lot of things to dooo, but i just want to remind youuu that im hereee for youuu andd i willl always be here for youuuu, no matter whattt. I loveeee youuu sooo muchhhh and i cant wait to seeee youuu again and hug you tightttt.
    </p>
  </div>

  <div class="memory-card">
    <img src="https://media1.tenor.com/m/n37CFQmkrzkAAAAC/peach-and-goma-peach.gif"" alt="memory 2">
    <p class="caption">Still my favorite human.</p>
  </div>

</div>

    <div class="quote">
        "{{ $quote }}"
    </div>
</div>
</div>

<script>
function createPetal() {
    const petal = document.createElement("img");
    petal.src = "{{ asset('petal.png') }}";
    petal.classList.add("petal");

    petal.style.left = Math.random() * 100 + "vw";
    petal.style.animationDuration = (6 + Math.random() * 5) + "s";
    petal.style.opacity = Math.random();

    document.body.appendChild(petal);

    setTimeout(() => {
        petal.remove();
    }, 12000);
}

setInterval(createPetal, 500);
</script>

</body>
</html>