<!DOCTYPE html>
<html lang="es" class="light">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>400 – Solicitud incorrecta | Yira Inversiones</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/png" href="{{ asset('img/ICON_ROJO.png') }}">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Material Symbols -->
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:wght,FILL@100..700,0..1&display=swap" rel="stylesheet">
    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com?plugins=forms"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: { sans: ['Manrope', 'sans-serif'] },
                    colors: {
                        primary: '#B71C1C',
                        'primary-container': '#FDECEA',
                        'on-surface': '#1C1B1F',
                        'on-surface-variant': '#49454F',
                        surface: '#FCF9F8',
                        outline: '#79747E',
                    }
                }
            }
        }
    </script>
</head>
<body class="bg-surface font-sans min-h-screen flex flex-col items-center justify-center px-6 py-16">

    <!-- Barra decorativa superior -->
    <div class="fixed top-0 left-0 right-0 h-1 bg-primary"></div>

    <div class="max-w-lg w-full text-center">

        <!-- Icono -->
        <div class="inline-flex items-center justify-center w-24 h-24 rounded-full bg-primary-container mb-8">
            <span class="material-symbols-outlined text-primary text-5xl"
                  style="font-variation-settings:'FILL' 0,'wght' 300">warning</span>
        </div>

        <!-- Código de error -->
        <p class="text-7xl font-extrabold text-primary tracking-tight leading-none mb-4">400</p>

        <!-- Título -->
        <h1 class="text-2xl font-bold text-on-surface mb-3">Solicitud incorrecta</h1>

        <!-- Descripción -->
        <p class="text-base text-on-surface-variant leading-relaxed mb-10">
            El servidor no pudo procesar tu solicitud porque contiene parámetros
            inválidos o malformados.<br>Verifica la URL e intenta nuevamente.
        </p>

        <!-- Acciones -->
        <div class="flex flex-col sm:flex-row gap-3 justify-center">
            <a href="{{ url('/') }}"
               class="inline-flex items-center justify-center gap-2 px-6 py-3 bg-primary text-white rounded-lg font-semibold text-sm hover:bg-red-800 transition-colors">
                <span class="material-symbols-outlined text-[18px]"
                      style="font-variation-settings:'FILL' 0,'wght' 400">home</span>
                Ir al inicio
            </a>
            <a href="{{ url('/tienda') }}"
               class="inline-flex items-center justify-center gap-2 px-6 py-3 border border-outline/30 text-on-surface rounded-lg font-semibold text-sm hover:bg-black/5 transition-colors">
                <span class="material-symbols-outlined text-[18px]"
                      style="font-variation-settings:'FILL' 0,'wght' 400">storefront</span>
                Ver tienda
            </a>
        </div>

    </div>

    <!-- Footer -->
    <p class="absolute bottom-6 text-xs text-on-surface-variant/60">
        © {{ date('Y') }} Yira Inversiones — Lima, Perú
    </p>

</body>
</html>
