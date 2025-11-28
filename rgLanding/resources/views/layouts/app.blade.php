<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Limpeza Profissional - {{ $title ?? 'Landing Page' }}</title>
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fredoka:wght@300..700&family=Mona+Sans:ital,wght@0,200..900;1,200..900&family=Nunito&display=swap">

    <script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>

    <style>
        /* IMPORTANTE: TODO O SEU CSS (do ficheiro anterior) DEVE SER COLOCADO AQUI */
        /* ... COLOQUE O BLOCO <style> COMPLETO AQUI ... */
        :root{
            --gap: 1.25rem;
            --accent:#2e2808; 
            --dark: #ffffff; 
            --muted: #c4c4c4; 
            --primary-color: #fad418; 
            --secondary-color: #ffeb6b; 
            --text-dark: #333; 
            --radius: 10px;
        }

        /* RESET e TIPOGRAFIA */
        *{box-sizing:border-box}
        body{
            font-family: "Fredoka", sans-serif;
            font-weight: 400;
            font-style: normal;
            margin:0; 
            color: var(--text-dark);
            line-height:1.6;
        }
        
        /* ... COLOQUE O RESTO DO SEU CSS AQUI ... */
        /* O CÓDIGO CSS TEM 1000+ LINHAS, CERTIFIQUE-SE QUE COPIA O BLOCO INTEIRO */

        /* ... SE O CSS ESTIVER NUM ARQUIVO SEPARADO (e.g. public/css/app.css), REMOVA ESTE BLOCO <style> e use <link rel="stylesheet" href="{{ asset('css/app.css') }}"> */
    </style>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}"> 
</head>
<body>

    @include('components.nav')

    <main>
        @yield('content')
    </main>

    @include('components.footer')


    <script>
        // =========================================================================
        // JS 1: NAVEGAÇÃO MOBILE
        // =========================================================================
        const menuToggle = document.querySelector('.menu-toggle');
        const navLinks = document.querySelector('.nav-links');
        const navRight = document.querySelector('.nav-right');

        // ... COLOQUE O CÓDIGO JS DE NAVEGAÇÃO AQUI ...

        // =========================================================================
        // JS 2: CARROSSEL MISSÃO/VALORES
        // =========================================================================
        document.addEventListener('DOMContentLoaded', () => {
            const carousel = document.getElementById('valuesCarousel');
            if (!carousel) return;
            
            // ... COLOQUE O CÓDIGO JS DO CARROSSEL AQUI ...
        });

        // =========================================================================
        // JS 3: ANIMAÇÕES GSAP
        // =========================================================================
        document.addEventListener('DOMContentLoaded', () => {
            // 1. Animação do HERO
            gsap.from(".hero-content h1", {
                duration: 1.2,
                y: 50,
                opacity: 0,
                ease: "power3.out"
            });

            // ... COLOQUE O RESTO DO CÓDIGO GSAP AQUI ...

            // 2. Animação da Barra de Navegação
            gsap.from(".site-nav", {
                duration: 1,
                y: -100,
                opacity: 0,
                ease: "power2.out"
            });
        });
    </script>
</body>
</html>