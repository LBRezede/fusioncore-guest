<?php
function guest_supported_locales(): array {
    return [
        'pt_BR' => ['html' => 'pt-BR'],
        'en_US' => ['html' => 'en'],
        'es_ES' => ['html' => 'es'],
    ];
}

function guest_normalize_locale(?string $locale): string {
    $value = strtolower(trim((string)$locale));
    $map = [
        'pt' => 'pt_BR',
        'pt-br' => 'pt_BR',
        'pt_br' => 'pt_BR',
        'en' => 'en_US',
        'en-us' => 'en_US',
        'en_us' => 'en_US',
        'es' => 'es_ES',
        'es-es' => 'es_ES',
        'es_es' => 'es_ES',
    ];
    return $map[$value] ?? 'pt_BR';
}

function guest_cookie_domain(): string {
    $host = strtolower((string)($_SERVER['HTTP_HOST'] ?? ''));
    return ($host !== '' && str_ends_with($host, '.fusioncore.com.br')) ? '.fusioncore.com.br' : '';
}

function guest_set_locale_cookie(string $locale): void {
    $params = [
        'expires' => time() + (86400 * 365),
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => false,
        'samesite' => 'Lax',
    ];
    $domain = guest_cookie_domain();
    if ($domain !== '') {
        $params['domain'] = $domain;
    }
    setcookie('fusioncore_locale', guest_normalize_locale($locale), $params);
    $_COOKIE['fusioncore_locale'] = guest_normalize_locale($locale);
}

function guest_get_locale(): string {
    $query = guest_normalize_locale($_GET['lang'] ?? $_GET['locale'] ?? null);
    $cookie = guest_normalize_locale($_COOKIE['fusioncore_locale'] ?? null);
    $accept = strtolower((string)($_SERVER['HTTP_ACCEPT_LANGUAGE'] ?? ''));

    if (isset($_GET['lang']) || isset($_GET['locale'])) {
        return $query;
    }
    if (($cookie ?? '') !== 'pt_BR' || (isset($_COOKIE['fusioncore_locale']) && $_COOKIE['fusioncore_locale'] !== '')) {
        return $cookie;
    }
    if (str_contains($accept, 'en')) return 'en_US';
    if (str_contains($accept, 'es')) return 'es_ES';
    return 'pt_BR';
}

function guest_locale_html(string $locale): string {
    return guest_supported_locales()[guest_normalize_locale($locale)]['html'] ?? 'pt-BR';
}

function guest_translation_map(string $locale): array {
    $maps = [
        'en_US' => [
            'lang="pt-BR"' => 'lang="en"',
            "'pt-BR'" => "'en-US'",
            '"pt-BR"' => '"en-US"',
            "'pt-br'" => "'en-US'",
            '"pt-br"' => '"en-US"',
            'Guest App' => 'Guest App',
            'Carregando experiência...' => 'Loading experience...',
            'Bem-vindo' => 'Welcome',
            'Sua experiência digital começa aqui.' => 'Your digital experience starts here.',
            'ID da Reserva' => 'Reservation ID',
            'Sobrenome' => 'Last name',
            'Ex: 12345' => 'Ex: 12345',
            'Ex: Silva' => 'Ex: Smith',
            'Acessar Minha Estadia' => 'Access My Stay',
            'Olá,' => 'Hello,',
            'Carregando...' => 'Loading...',
            'Sua experiência premium.' => 'Your premium experience.',
            'Peça refeições e itens' => 'Order meals and items',
            'Experiências' => 'Experiences',
            'Passeios incríveis' => 'Amazing tours',
            'Clube' => 'Club',
            'Descontos exclusivos' => 'Exclusive discounts',
            'Chamar Táxi' => 'Call Taxi',
            'Transporte rápido' => 'Quick transport',
            'Saldo da Estadia' => 'Stay Balance',
            'Suas Solicitações' => 'Your Requests',
            'Cancelar' => 'Cancel',
            'Confirmar Pedido' => 'Confirm Order',
            'Hóspede' => 'Guest',
            'Voltar' => 'Back',
            'Pedido de Lavanderia' => 'Laundry Order',
            'Pedidos Especiais' => 'Special Requests',
            'Pedido Especial' => 'Special Request',
            'Pedido registrado' => 'Request registered',
            'Vamos verificar e responder em breve.' => 'We will review it and reply shortly.',
            'Pedido enviado' => 'Order sent',
            'Nossa equipe já recebeu a solicitação.' => 'Our team has already received your request.',
            'Total do Pedido' => 'Order Total',
            'Confirmar Solicitação' => 'Confirm Request',
            'Confirmar Agendamento' => 'Confirm Booking',
            'Solicitação Enviada!' => 'Request Sent!',
            'Sessão expirada. Faça login novamente.' => 'Session expired. Please log in again.',
            'Não foi possível carregar as informações do hotel.' => 'Could not load hotel information.',
            'Selecione os itens' => 'Select the items',
            'Selecione os itens que deseja lavar. O prazo de devolução é de até 24h.' => 'Select the items you want to wash. The return time is up to 24 hours.',
            'Solicite itens extras para seu conforto. Entregaremos em breve.' => 'Request extra items for your comfort. We will deliver them shortly.',
            'Não foi possível carregar os itens da lavanderia.' => 'Could not load laundry items.',
            'Não foi possível carregar os itens.' => 'Could not load the items.',
            'Não foi possível carregar os itens. Tente novamente.' => 'Could not load the items. Please try again.',
            'Não foi possível conectar ao servidor.' => 'Could not connect to the server.',
            'Erro de conexão. Tente novamente.' => 'Connection error. Please try again.',
            'Não foi possível carregar as solicitações.' => 'Could not load the requests.',
            'Não foi possível carregar os dados da conta.' => 'Could not load account data.',
            'Não foi possível enviar a mensagem.' => 'Could not send the message.',
            'Não foi possível verificar disponibilidade.' => 'Could not check availability.',
            'Erro de conexão ao carregar o cardápio.' => 'Connection error while loading the menu.',
            'Erro de conexão ao enviar pedido.' => 'Connection error while sending the order.',
            'Solicitação de Amenities' => 'Amenities Request',
            'Erro ao enviar solicitação.' => 'Error sending request.',
            'Bar da Piscina' => 'Pool Bar',
            'Bebidas' => 'Drinks',
            'Selecione uma data e clique em "Verificar disponibilidade".' => 'Select a date and click "Check availability".',
            'Verificar disponibilidade' => 'Check availability',
            'Adicione pelo menos um item ao pedido.' => 'Add at least one item to the order.',
            'Solicitar Coleta' => 'Request Pickup',
            'Itens' => 'Items',
            'itens' => 'items',
            'Pedido enviado para confirmação' => 'Order sent for confirmation',
            'Pedido Restaurante Principal (Test)' => 'Main Restaurant Order (Test)',
            'Pedido Spa Principal (Test)' => 'Main Spa Order (Test)',
            'A Confirmar' => 'Pending confirmation',
            'Geral' => 'General',
        ],
        'es_ES' => [
            'lang="pt-BR"' => 'lang="es"',
            "'pt-BR'" => "'es-ES'",
            '"pt-BR"' => '"es-ES"',
            "'pt-br'" => "'es-ES'",
            '"pt-br"' => '"es-ES"',
            'Guest App' => 'App del huésped',
            'Carregando experiência...' => 'Cargando experiencia...',
            'Bem-vindo' => 'Bienvenido',
            'Sua experiência digital começa aqui.' => 'Su experiencia digital comienza aquí.',
            'ID da Reserva' => 'ID de reserva',
            'Sobrenome' => 'Apellido',
            'Ex: Silva' => 'Ej: García',
            'Acessar Minha Estadia' => 'Acceder a mi estadía',
            'Olá,' => 'Hola,',
            'Carregando...' => 'Cargando...',
            'Sua experiência premium.' => 'Su experiencia premium.',
            'Peça refeições e itens' => 'Pida comidas y artículos',
            'Experiências' => 'Experiencias',
            'Passeios incríveis' => 'Recorridos increíbles',
            'Clube' => 'Club',
            'Descontos exclusivos' => 'Descuentos exclusivos',
            'Chamar Táxi' => 'Pedir taxi',
            'Transporte rápido' => 'Transporte rápido',
            'Saldo da Estadia' => 'Saldo de la estadía',
            'Suas Solicitações' => 'Sus solicitudes',
            'Cancelar' => 'Cancelar',
            'Confirmar Pedido' => 'Confirmar pedido',
            'Hóspede' => 'Huésped',
            'Voltar' => 'Volver',
            'Pedido de Lavanderia' => 'Pedido de lavandería',
            'Pedidos Especiais' => 'Pedidos especiales',
            'Pedido Especial' => 'Pedido especial',
            'Pedido registrado' => 'Pedido registrado',
            'Vamos verificar e responder em breve.' => 'Lo revisaremos y responderemos pronto.',
            'Pedido enviado' => 'Pedido enviado',
            'Nossa equipe já recebeu a solicitação.' => 'Nuestro equipo ya recibió la solicitud.',
            'Total do Pedido' => 'Total del pedido',
            'Confirmar Solicitação' => 'Confirmar solicitud',
            'Confirmar Agendamento' => 'Confirmar cita',
            'Solicitação Enviada!' => '¡Solicitud enviada!',
            'Sessão expirada. Faça login novamente.' => 'Sesión expirada. Inicie sesión nuevamente.',
            'Não foi possível carregar as informações do hotel.' => 'No se pudo cargar la información del hotel.',
            'Selecione os itens' => 'Seleccione los ítems',
            'Selecione os itens que deseja lavar. O prazo de devolução é de até 24h.' => 'Seleccione los ítems que desea lavar. El plazo de devolución es de hasta 24 horas.',
            'Solicite itens extras para seu conforto. Entregaremos em breve.' => 'Solicite ítems extra para su comodidad. Los entregaremos pronto.',
            'Não foi possível carregar os itens da lavanderia.' => 'No se pudieron cargar los ítems de lavandería.',
            'Não foi possível carregar os itens.' => 'No se pudieron cargar los ítems.',
            'Não foi possível carregar os itens. Tente novamente.' => 'No se pudieron cargar los ítems. Inténtelo nuevamente.',
            'Não foi possível conectar ao servidor.' => 'No se pudo conectar con el servidor.',
            'Erro de conexão. Tente novamente.' => 'Error de conexión. Inténtelo nuevamente.',
            'Não foi possível carregar as solicitações.' => 'No se pudieron cargar las solicitudes.',
            'Não foi possível carregar os dados da conta.' => 'No se pudieron cargar los datos de la cuenta.',
            'Não foi possível enviar a mensagem.' => 'No se pudo enviar el mensaje.',
            'Não foi possível verificar disponibilidade.' => 'No se pudo verificar la disponibilidad.',
            'Erro de conexão ao carregar o cardápio.' => 'Error de conexión al cargar el menú.',
            'Erro de conexão ao enviar pedido.' => 'Error de conexión al enviar el pedido.',
            'Solicitação de Amenities' => 'Solicitud de amenities',
            'Erro ao enviar solicitação.' => 'Error al enviar la solicitud.',
            'Bar da Piscina' => 'Bar de la piscina',
            'Bebidas' => 'Bebidas',
            'Selecione uma data e clique em "Verificar disponibilidade".' => 'Seleccione una fecha y haga clic en "Verificar disponibilidad".',
            'Verificar disponibilidade' => 'Verificar disponibilidad',
            'Adicione pelo menos um item ao pedido.' => 'Agregue al menos un ítem al pedido.',
            'Solicitar Coleta' => 'Solicitar recolección',
            'Itens' => 'Ítems',
            'itens' => 'ítems',
            'Pedido enviado para confirmação' => 'Pedido enviado para confirmación',
            'Pedido Restaurante Principal (Test)' => 'Pedido del restaurante principal (Prueba)',
            'Pedido Spa Principal (Test)' => 'Pedido principal del spa (Prueba)',
            'A Confirmar' => 'Por confirmar',
            'Geral' => 'General',
        ],
    ];

    return $maps[$locale] ?? [];
}

$guestLocale = guest_get_locale();
guest_set_locale_cookie($guestLocale);
$guestConsentCopy = [
    'pt_BR' => [
        'title' => 'Cookies e Privacidade',
        'text' => 'Usamos cookies necessários para sessão, segurança e idioma. Com seu consentimento, também podemos manter preferências adicionais de navegação no app do hóspede, em conformidade com a LGPD.',
        'details' => 'Os cookies necessários mantêm seu acesso e o idioma selecionado entre páginas e subdomínios FusionCore.',
        'essential' => 'Somente necessários',
        'all' => 'Aceitar todos',
    ],
    'en_US' => [
        'title' => 'Cookies and Privacy',
        'text' => 'We use necessary cookies for session, security and language. With your consent, we may also keep additional navigation preferences in the guest app, in compliance with privacy regulations.',
        'details' => 'Necessary cookies keep your access and selected language working across pages and FusionCore subdomains.',
        'essential' => 'Necessary only',
        'all' => 'Accept all',
    ],
    'es_ES' => [
        'title' => 'Cookies y Privacidad',
        'text' => 'Usamos cookies necesarias para sesión, seguridad e idioma. Con su consentimiento, también podemos mantener preferencias adicionales de navegación en la app del huésped, en cumplimiento de la normativa de privacidad.',
        'details' => 'Las cookies necesarias mantienen su acceso y el idioma seleccionado entre páginas y subdominios FusionCore.',
        'essential' => 'Solo necesarias',
        'all' => 'Aceptar todas',
    ],
];
$guestConsent = $guestConsentCopy[$guestLocale] ?? $guestConsentCopy['pt_BR'];

ob_start(function ($buffer) use ($guestLocale) {
    if ($guestLocale === 'pt_BR') {
        return $buffer;
    }
    return strtr($buffer, guest_translation_map($guestLocale));
});
?>
<!DOCTYPE html>
<html lang="<?= htmlspecialchars(guest_locale_html($guestLocale), ENT_QUOTES, 'UTF-8') ?>">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <title>Guest App</title>
    <link href="/styles.css?v=<?php echo time(); ?>" rel="stylesheet">
    <link href="https://fonts.googleapis.com/icon?family=Material+Icons+Round" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&family=Playfair+Display:ital,wght@0,400;0,600;0,700;1,400&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary: #1e293b;
            --accent: #ca8a04;
        }
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            -webkit-tap-highlight-color: transparent; 
            background-color: #f8fafc;
        }
        h1, h2, h3, .serif { font-family: 'Playfair Display', serif; }
        
        .hide-scrollbar::-webkit-scrollbar { display: none; }
        .hide-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        
        .glass-panel { 
            background: rgba(255, 255, 255, 0.85); 
            backdrop-filter: blur(12px); 
            -webkit-backdrop-filter: blur(12px); 
            border: 1px solid rgba(255, 255, 255, 0.5);
        }
        
        .chat-bubble-me { 
            background: linear-gradient(135deg, #1e293b 0%, #334155 100%); 
            color: white; 
            border-radius: 16px 4px 16px 16px; 
            box-shadow: 0 2px 8px rgba(30, 41, 59, 0.15);
        }
        .chat-bubble-other { 
            background: white; 
            color: #1e293b; 
            border-radius: 4px 16px 16px 16px; 
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            border: 1px solid #f1f5f9;
        }
        
        .animate-enter { animation: enter 0.4s cubic-bezier(0.16, 1, 0.3, 1) forwards; opacity: 0; transform: translateY(20px); }
        @keyframes enter { to { opacity: 1; transform: translateY(0); } }
        
        .animate-fade-in { animation: fadeIn 0.3s ease-out forwards; }
        @keyframes fadeIn { from { opacity: 0; } to { opacity: 1; } }
        
        .animate-scale-up { animation: scaleUp 0.3s cubic-bezier(0.16, 1, 0.3, 1) forwards; }
        @keyframes scaleUp { from { transform: scale(0.9); opacity: 0; } to { transform: scale(1); opacity: 1; } }
        
        .safe-bottom { padding-bottom: max(20px, env(safe-area-inset-bottom)); }
        .safe-top { padding-top: max(20px, env(safe-area-inset-top)); }

        /* Loader */
        .loader-ring {
            display: inline-block;
            position: relative;
            width: 64px;
            height: 64px;
        }
        .loader-ring div {
            box-sizing: border-box;
            display: block;
            position: absolute;
            width: 50px;
            height: 50px;
            margin: 8px;
            border: 3px solid #ca8a04;
            border-radius: 50%;
            animation: loader-ring 1.2s cubic-bezier(0.5, 0, 0.5, 1) infinite;
            border-color: #ca8a04 transparent transparent transparent;
        }
        .loader-ring div:nth-child(1) { animation-delay: -0.45s; }
        .loader-ring div:nth-child(2) { animation-delay: -0.3s; }
        .loader-ring div:nth-child(3) { animation-delay: -0.15s; }
        @keyframes loader-ring {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        .app-toast {
            position: fixed;
            bottom: 1.5rem;
            left: 50%;
            transform: translateX(-50%);
            min-width: 260px;
            max-width: 90vw;
            padding: 0.85rem 1.2rem;
            border-radius: 999px;
            display: flex;
            gap: 0.75rem;
            align-items: center;
            color: white;
            font-size: 0.85rem;
            z-index: 90;
            box-shadow: 0 14px 30px rgba(15, 23, 42, 0.25);
            backdrop-filter: blur(8px);
        }
        .app-toast-success {
            background: linear-gradient(90deg, #10b981, #34d399);
        }
        .app-toast-error {
            background: linear-gradient(90deg, #ef4444, #f97316);
        }
        .app-toast strong {
            font-size: 0.9rem;
            font-weight: 700;
        }
        .app-toast span {
            display: block;
            font-size: 0.72rem;
            color: rgba(255, 255, 255, 0.9);
            line-height: 1.2;
        }
    </style>
</head>
<body class="font-sans text-slate-800 antialiased selection:bg-yellow-100 selection:text-yellow-900">

    <!-- LOADER -->
    <div id="loader" class="fixed inset-0 bg-white z-[100] flex flex-col items-center justify-center transition-opacity duration-500">
        <div class="loader-ring"><div></div><div></div><div></div><div></div></div>
        <p class="mt-4 text-sm font-medium text-slate-400 tracking-widest uppercase">Carregando experiência...</p>
    </div>

    <div id="guestCookieConsent" class="fixed left-4 right-4 bottom-4 z-[120] hidden">
        <div class="max-w-3xl mx-auto rounded-[24px] bg-slate-900/95 text-white shadow-2xl border border-white/10 p-5 backdrop-blur-md">
            <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
                <div class="space-y-2">
                    <strong class="block text-base"><?= htmlspecialchars($guestConsent['title'], ENT_QUOTES, 'UTF-8') ?></strong>
                    <p class="text-sm text-white/85 leading-relaxed"><?= htmlspecialchars($guestConsent['text'], ENT_QUOTES, 'UTF-8') ?></p>
                    <small class="block text-xs text-white/65 leading-relaxed"><?= htmlspecialchars($guestConsent['details'], ENT_QUOTES, 'UTF-8') ?></small>
                </div>
                <div class="flex flex-col md:flex-row gap-2 md:min-w-[220px]">
                    <button type="button" data-guest-cookie="essential" class="px-4 py-3 rounded-2xl border border-white/20 text-sm font-semibold text-white/90 bg-white/5"><?= htmlspecialchars($guestConsent['essential'], ENT_QUOTES, 'UTF-8') ?></button>
                    <button type="button" data-guest-cookie="all" class="px-4 py-3 rounded-2xl bg-yellow-500 text-slate-900 text-sm font-bold shadow-lg shadow-yellow-500/20"><?= htmlspecialchars($guestConsent['all'], ENT_QUOTES, 'UTF-8') ?></button>
                </div>
            </div>
        </div>
    </div>

    <!-- BACKGROUND FOR LOGIN -->
    <div id="bg-layer" class="fixed inset-0 z-0 hidden transition-all duration-1000">
        <img id="hotel-bg" src="" class="w-full h-full object-cover">
        <div class="absolute inset-0 bg-black/40 backdrop-blur-[2px]"></div>
    </div>

    <!-- LOGIN SCREEN -->
    <div id="login-screen" class="relative z-10 min-h-screen flex flex-col items-center justify-end pb-12 px-6 hidden animate-enter">
        <div class="w-full max-w-sm glass-panel p-8 rounded-3xl shadow-2xl">
            <div class="text-center mb-8">
                <div class="w-16 h-16 bg-white rounded-2xl mx-auto flex items-center justify-center shadow-lg mb-4">
                    <img id="hotel-logo-login" src="" class="w-10 h-10 object-contain opacity-80">
                </div>
                <h1 class="text-2xl font-bold text-slate-900 mb-1" id="hotel-name-login">Bem-vindo</h1>
                <p class="text-slate-500 text-sm">Sua experiência digital começa aqui.</p>
            </div>
            
            <form id="login-form" class="space-y-4">
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider ml-2">ID da Reserva</label>
                    <input type="number" id="res-id" class="block w-full rounded-2xl border-0 bg-slate-50/80 p-4 font-semibold text-slate-900 focus:ring-2 focus:ring-yellow-500/50 transition-all outline-none shadow-inner placeholder:text-slate-300" placeholder="Ex: 12345" required>
                </div>
                <div class="space-y-1">
                    <label class="text-[10px] font-bold text-slate-400 uppercase tracking-wider ml-2">Sobrenome</label>
                    <input type="text" id="surname" class="block w-full rounded-2xl border-0 bg-slate-50/80 p-4 font-semibold text-slate-900 focus:ring-2 focus:ring-yellow-500/50 transition-all outline-none shadow-inner placeholder:text-slate-300" placeholder="Ex: Silva" required>
                </div>
                <button type="submit" class="w-full bg-slate-900 text-white p-4 rounded-2xl font-bold text-base shadow-lg shadow-slate-900/20 active:scale-[0.98] transition-all flex items-center justify-center gap-2 mt-4">
                    <span>Acessar Minha Estadia</span>
                    <span class="material-icons-round text-lg">arrow_forward</span>
                </button>
            </form>
            <p id="login-error" class="mt-4 text-center text-red-500 text-xs font-medium bg-red-50 p-2 rounded-lg hidden"></p>
        </div>
        <p class="text-white/60 text-xs mt-6 font-medium">Powered by FusionCore</p>
    </div>

    <!-- APP CONTAINER -->
    <div id="app-container" class="hidden h-screen flex flex-col bg-[#f8fafc] relative z-10">
        
        <!-- HEADER -->
        <header class="bg-white/80 backdrop-blur-md sticky top-0 z-30 px-6 pt-safe pb-2 border-b border-slate-100/50 transition-all duration-300" id="main-header">
            <div class="flex justify-between items-center h-14">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 bg-slate-100 rounded-full flex items-center justify-center border border-slate-200 shadow-sm overflow-hidden">
                        <span class="font-serif font-bold text-slate-700" id="header-avatar">G</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">Olá,</span>
                        <h2 class="text-sm font-bold text-slate-900 leading-none" id="header-guest-name">...</h2>
                    </div>
                </div>
                <button onclick="logout()" class="w-9 h-9 rounded-full bg-white border border-slate-100 flex items-center justify-center text-slate-400 hover:text-red-500 hover:bg-red-50 transition shadow-sm">
                    <span class="material-icons-round text-lg">logout</span>
                </button>
            </div>
        </header>

        <!-- MAIN CONTENT AREA -->
        <main class="flex-1 overflow-y-auto overflow-x-hidden pb-32 hide-scrollbar w-full">
            
            <!-- VIEW: HOME -->
            <div id="view-home" class="animate-enter pb-10">
                <!-- Hero Card -->
                <div class="relative w-full h-64 bg-slate-900 mb-6">
                    <img id="home-hero-bg" src="" class="w-full h-full object-cover opacity-60">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-900/90 via-transparent to-transparent"></div>
                    <div class="absolute bottom-0 left-0 p-6 w-full">
                        <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md border border-white/20 px-3 py-1 rounded-full mb-3">
                            <span class="material-icons-round text-yellow-400 text-sm">king_bed</span>
                            <span class="text-xs font-medium text-white" id="home-room-type">Carregando...</span>
                        </div>
                        <h1 class="text-3xl text-white leading-tight mb-1" id="home-hotel-name">Fusion Resort</h1>
                        <p class="text-slate-300 text-sm">Sua experiência premium.</p>
                    </div>
                </div>

                <div class="px-6 -mt-6 relative z-10 space-y-8">
                    
                    <!-- Quick Actions Grid -->
                    <div class="grid grid-cols-2 gap-3">
                        <button onclick="navTo('services')" class="bg-white p-4 rounded-2xl shadow-sm border border-slate-100 flex flex-col items-start gap-3 active:scale-[0.98] transition-transform">
                            <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                                <span class="material-icons-round">room_service</span>
                            </div>
                            <div class="text-left">
                                <h3 class="font-bold text-slate-800 text-sm">Room Service</h3>
                                <p class="text-[10px] text-slate-400 leading-tight mt-0.5">Peça refeições e itens</p>
                            </div>
                        </button>
                        
                        <button onclick="navTo('tours')" class="bg-white p-4 rounded-2xl shadow-sm border border-slate-100 flex flex-col items-start gap-3 active:scale-[0.98] transition-transform">
                            <div class="w-10 h-10 rounded-xl bg-orange-50 text-orange-600 flex items-center justify-center">
                                <span class="material-icons-round">explore</span>
                            </div>
                            <div class="text-left">
                                <h3 class="font-bold text-slate-800 text-sm">Experiências</h3>
                                <p class="text-[10px] text-slate-400 leading-tight mt-0.5">Passeios incríveis</p>
                            </div>
                        </button>

                        <button onclick="navTo('club')" class="bg-white p-4 rounded-2xl shadow-sm border border-slate-100 flex flex-col items-start gap-3 active:scale-[0.98] transition-transform">
                            <div class="w-10 h-10 rounded-xl bg-pink-50 text-pink-600 flex items-center justify-center">
                                <span class="material-icons-round">card_giftcard</span>
                            </div>
                            <div class="text-left">
                                <h3 class="font-bold text-slate-800 text-sm">Clube</h3>
                                <p class="text-[10px] text-slate-400 leading-tight mt-0.5">Descontos exclusivos</p>
                            </div>
                        </button>

                        <button onclick="requestTaxi()" class="bg-white p-4 rounded-2xl shadow-sm border border-slate-100 flex flex-col items-start gap-3 active:scale-[0.98] transition-transform">
                            <div class="w-10 h-10 rounded-xl bg-yellow-50 text-yellow-600 flex items-center justify-center">
                                <span class="material-icons-round">local_taxi</span>
                            </div>
                            <div class="text-left">
                                <h3 class="font-bold text-slate-800 text-sm">Chamar Táxi</h3>
                                <p class="text-[10px] text-slate-400 leading-tight mt-0.5">Transporte rápido</p>
                            </div>
                        </button>
                    </div>

                    <!-- Financial Summary -->
                    <div class="bg-slate-900 rounded-3xl p-6 text-white relative overflow-hidden shadow-xl shadow-slate-900/10">
                        <div class="absolute top-0 right-0 p-6 opacity-10">
                            <span class="material-icons-round text-8xl -mr-4 -mt-4">receipt_long</span>
                        </div>
                        <p class="text-slate-400 text-xs font-bold uppercase tracking-wider mb-1">Saldo da Estadia</p>
                        <h2 class="text-3xl font-serif mb-4" id="home-balance">R$ 0,00</h2>
                        
                        <div class="flex gap-3">
                            <div class="flex-1 bg-white/10 rounded-xl p-3 backdrop-blur-sm border border-white/5">
                                <p class="text-[10px] text-slate-300 uppercase">Check-out</p>
                                <p class="font-bold text-sm" id="home-checkout">--/--</p>
                            </div>
                            <button onclick="navTo('account')" class="flex-1 bg-white text-slate-900 rounded-xl p-3 font-bold text-sm shadow-lg flex items-center justify-center gap-1 active:scale-95 transition-transform">
                                <span>Ver Conta</span>
                                <span class="material-icons-round text-sm">arrow_forward</span>
                            </button>
                        </div>
                    </div>
                    
                    <!-- Active Requests -->
                    <div id="requests-section" class="hidden">
                        <h3 class="font-serif text-lg text-slate-900 mb-3">Suas Solicitações</h3>
                        <div id="requests-list-home" class="space-y-3"></div>
                    </div>

                    <!-- Branches Teaser -->
                    <div class="bg-indigo-50 rounded-3xl p-6 border border-indigo-100 text-center">
                        <span class="material-icons-round text-indigo-500 text-3xl mb-2">apartment</span>
                        <h3 class="font-serif text-lg text-indigo-900 mb-1">Nossa Rede</h3>
                        <p class="text-sm text-indigo-600 mb-4 leading-relaxed">Conheça outros destinos paradisíacos da nossa rede.</p>
                        <button onclick="navTo('branches')" class="text-indigo-700 font-bold text-sm underline decoration-2 underline-offset-4 hover:text-indigo-900">Explorar Destinos</button>
                    </div>
                </div>
            </div>

            <!-- VIEW: SERVICES -->
            <div id="view-services" class="hidden animate-enter px-6 pt-4">
                <h2 class="text-2xl font-serif text-slate-900 mb-2">Serviços</h2>
                <p class="text-slate-500 text-sm mb-6">O que podemos fazer por você hoje?</p>
                <div id="services-grid" class="space-y-3"></div>
            </div>

            <!-- VIEW: ACCOUNT -->
            <div id="view-account" class="hidden animate-enter px-6 pt-4">
                <h2 class="text-2xl font-serif text-slate-900 mb-6">Extrato da Conta</h2>
                
                <div class="bg-white rounded-3xl p-6 shadow-sm border border-slate-100 mb-8">
                    <div class="space-y-4">
                        <div class="flex justify-between items-center pb-4 border-b border-slate-50">
                            <span class="text-slate-500 text-sm">Total Geral</span>
                            <span class="text-lg font-bold text-slate-900" id="acc-total">R$ 0,00</span>
                        </div>
                        <div class="flex justify-between items-center pb-4 border-b border-slate-50">
                            <span class="text-slate-500 text-sm">Pagamentos</span>
                            <span class="text-lg font-bold text-green-600" id="acc-paid">R$ 0,00</span>
                        </div>
                        <div class="flex justify-between items-center pt-2">
                            <span class="text-slate-900 font-bold">Saldo Devedor</span>
                            <span class="text-2xl font-serif text-slate-900" id="acc-balance">R$ 0,00</span>
                        </div>
                    </div>
                    <button onclick="requestCheckout()" class="w-full mt-6 bg-slate-900 text-white py-3.5 rounded-xl font-bold shadow-lg shadow-slate-200 active:scale-[0.98] transition-transform">
                        Solicitar Fechamento
                    </button>
                </div>

                <h3 class="font-bold text-slate-800 text-sm uppercase tracking-wider mb-4">Lançamentos</h3>
                <div id="account-items" class="space-y-3 pb-8"></div>
            </div>

            <!-- VIEW: CHAT -->
            <div id="view-chat" class="hidden h-full flex flex-col relative bg-[#eef2f6]">
                <div id="chat-messages" class="flex-1 overflow-y-auto p-4 space-y-3 pb-24"></div>
                <div class="absolute bottom-0 left-0 right-0 bg-white p-3 pb-safe border-t border-slate-100 flex gap-2 shadow-lg z-20">
                    <input id="chat-input" class="flex-1 border-none bg-slate-100 rounded-full px-5 py-3.5 focus:outline-none focus:ring-2 focus:ring-slate-200 text-slate-800 placeholder-slate-400 font-medium" placeholder="Digite sua mensagem...">
                    <button onclick="sendMessage()" class="bg-slate-900 text-white rounded-full w-12 h-12 flex items-center justify-center hover:bg-slate-800 active:scale-90 transition-transform shadow-lg">
                        <span class="material-icons-round text-xl">send</span>
                    </button>
                </div>
            </div>

            <!-- VIEW: TOURS -->
            <div id="view-tours" class="hidden animate-enter px-6 pt-4">
                <h2 class="text-2xl font-serif text-slate-900 mb-6">Passeios & Experiências</h2>
                <div id="tours-list" class="space-y-6 pb-8"></div>
            </div>

            <!-- VIEW: CLUB -->
            <div id="view-club" class="hidden animate-enter px-6 pt-4">
                <h2 class="text-2xl font-serif text-slate-900 mb-6">Clube de Benefícios</h2>
                <div id="partners-list" class="space-y-4 pb-8"></div>
            </div>

            <!-- VIEW: BRANCHES -->
            <div id="view-branches" class="hidden animate-enter px-6 pt-4">
                <h2 class="text-2xl font-serif text-slate-900 mb-6">Nossa Rede</h2>
                <div id="hotels-list" class="space-y-6 pb-8"></div>
            </div>

        </main>

        <!-- BOTTOM NAV -->
        <nav class="fixed bottom-0 left-0 right-0 bg-white/90 backdrop-blur-lg border-t border-slate-100 flex justify-around items-end py-2 pb-safe z-40 shadow-[0_-5px_20px_rgba(0,0,0,0.02)]" id="bottom-nav">
            <button onclick="navTo('home')" class="nav-item active group flex flex-col items-center w-16 gap-1" id="nav-home">
                <div class="icon-container p-1 rounded-xl transition-all duration-300 bg-slate-100 text-slate-900">
                    <span class="material-icons-round text-2xl">home</span>
                </div>
                <span class="text-[10px] font-bold text-slate-900 transition-colors">Início</span>
            </button>
            
            <button onclick="navTo('services')" class="nav-item group flex flex-col items-center w-16 gap-1" id="nav-services">
                <div class="icon-container p-1 rounded-xl transition-all duration-300 text-slate-400 group-hover:bg-slate-50">
                    <span class="material-icons-round text-2xl">room_service</span>
                </div>
                <span class="text-[10px] font-medium text-slate-400 transition-colors">Serviços</span>
            </button>

            <button onclick="navTo('chat')" class="nav-item group flex flex-col items-center w-16 gap-1" id="nav-chat">
                <div class="icon-container p-1 rounded-xl transition-all duration-300 text-slate-400 group-hover:bg-slate-50 relative">
                    <span class="material-icons-round text-2xl">chat_bubble</span>
                    <span class="absolute top-0 right-0 w-2.5 h-2.5 bg-red-500 rounded-full border-2 border-white hidden"></span>
                </div>
                <span class="text-[10px] font-medium text-slate-400 transition-colors">Chat</span>
            </button>

            <button onclick="navTo('account')" class="nav-item group flex flex-col items-center w-16 gap-1" id="nav-account">
                <div class="icon-container p-1 rounded-xl transition-all duration-300 text-slate-400 group-hover:bg-slate-50">
                    <span class="material-icons-round text-2xl">receipt_long</span>
                </div>
                <span class="text-[10px] font-medium text-slate-400 transition-colors">Conta</span>
            </button>
        </nav>
    </div>

    <!-- MODAL: GENERIC -->
    <div id="modal" class="fixed inset-0 z-[60] hidden">
        <div class="absolute inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" onclick="closeModal()"></div>
        <div class="absolute bottom-0 left-0 right-0 bg-white rounded-t-[32px] p-6 animate-slide-up shadow-2xl max-w-lg mx-auto" style="max-height: 90vh; overflow-y: auto;">
            <div class="w-12 h-1.5 bg-slate-200 rounded-full mx-auto mb-8"></div>
            
            <div class="flex items-start gap-4 mb-6">
                <div class="w-12 h-12 rounded-2xl bg-slate-50 flex items-center justify-center text-slate-900">
                    <span class="material-icons-round text-2xl" id="modal-icon">room_service</span>
                </div>
                <div>
                    <h3 id="modal-title" class="text-xl font-bold text-slate-900">Solicitar Serviço</h3>
                    <p class="text-sm text-slate-500">Adicione detalhes para a equipe.</p>
                </div>
            </div>
            
            <textarea id="modal-input" class="w-full border-none bg-slate-50 rounded-2xl p-4 mb-6 focus:ring-2 focus:ring-slate-200 outline-none text-slate-800 placeholder-slate-400 resize-none h-32 font-medium" placeholder="Ex: Sem cebola, toalhas extras..."></textarea>
            
            <div class="flex gap-3 pb-safe">
                <button onclick="closeModal()" class="flex-1 py-4 text-slate-600 font-bold bg-slate-50 rounded-2xl hover:bg-slate-100 transition">Cancelar</button>
                <button onclick="confirmRequest()" class="flex-1 py-4 bg-slate-900 text-white rounded-2xl font-bold shadow-lg shadow-slate-900/20 active:scale-[0.98] transition-transform">Confirmar Pedido</button>
            </div>
        </div>
    </div>

    <!-- MODAL: CHAT (Facebook Style) -->
    <div id="chat-modal" class="fixed bottom-0 right-0 z-[70] hidden flex flex-col w-full sm:w-[380px] h-[100dvh] sm:h-[600px] sm:m-4 bg-white sm:rounded-2xl shadow-2xl overflow-hidden transition-all duration-300 origin-bottom-right">
        <!-- Header -->
        <div class="bg-slate-900 text-white p-4 flex justify-between items-center shrink-0">
            <div class="flex items-center gap-3">
                <div class="relative">
                    <div class="w-10 h-10 bg-white/10 rounded-full flex items-center justify-center font-bold text-sm border border-white/20">
                        <span id="chat-header-avatar">G</span>
                    </div>
                    <div class="absolute bottom-0 right-0 w-3 h-3 bg-green-500 border-2 border-slate-900 rounded-full"></div>
                </div>
                <div>
                    <h3 class="font-bold text-sm leading-tight" id="chat-header-name">Hóspede</h3>
                    <p class="text-[10px] text-slate-400 font-medium tracking-wide uppercase" id="chat-header-room">UH --</p>
                </div>
            </div>
            <button onclick="closeChat()" class="w-8 h-8 rounded-full bg-white/10 flex items-center justify-center hover:bg-white/20 transition">
                <span class="material-icons-round text-sm">close</span>
            </button>
        </div>

        <!-- Messages -->
        <div id="chat-messages-modal" class="flex-1 overflow-y-auto p-4 space-y-3 bg-slate-50">
            <!-- Messages injected here -->
        </div>

        <!-- Input -->
        <div class="p-3 bg-white border-t border-slate-100 shrink-0 pb-safe">
            <form onsubmit="event.preventDefault(); sendMessage();" class="flex gap-2">
                <input id="chat-input-modal" class="flex-1 bg-slate-100 border-none rounded-full px-4 py-3 text-sm font-medium focus:ring-2 focus:ring-slate-200 outline-none placeholder:text-slate-400" placeholder="Digite sua mensagem...">
                <button type="submit" class="w-11 h-11 bg-slate-900 text-white rounded-full flex items-center justify-center hover:bg-slate-800 active:scale-95 transition shadow-sm">
                    <span class="material-icons-round text-lg">send</span>
                </button>
            </form>
        </div>
    </div>

    <!-- MODAL: AMENITIES (Dynamic only) -->
    <!-- Removed static modal to avoid ID collision -->

    <!-- MODAL: LAUNDRY (Dynamic only) -->
    <!-- Removed static modal to avoid ID collision -->

    <script>
        const API_URL = '/api.php';
        let currentToken = localStorage.getItem('guest_token');
        let currentServiceId = null;
        let chatInterval = null;
        let hotelData = null;
        let reservationData = null;

        const TOAST_DURATION = 3600;
        let toastTimer = null;

        function showToast(type, title, message) {
            const existing = document.querySelector('.app-toast');
            if (existing) existing.remove();

            const toast = document.createElement('div');
            toast.className = `app-toast app-toast-${type}`;
            toast.innerHTML = `<strong>${title}</strong><span>${message}</span>`;

            document.body.appendChild(toast);

            clearTimeout(toastTimer);
            toastTimer = setTimeout(() => {
                toast.remove();
            }, TOAST_DURATION);
        }

        function showSuccessToast(title, message) {
            showToast('success', title, message);
        }

        function showErrorToast(message, title = 'Erro') {
            showToast('error', title, message);
        }

        function buildApiUrl(action, query = {}) {
            const url = new URL(API_URL, window.location.origin);
            url.searchParams.set('action', action);
            Object.entries(query).forEach(([key, value]) => {
                if (value === undefined || value === null || value === '') return;
                url.searchParams.set(key, value);
            });
            return url.toString();
        }

        async function callApi(action, { method = 'GET', body = null, query = {}, showError = true } = {}) {
            const url = buildApiUrl(action, query);
            const headers = { 'Accept': 'application/json' };
            if (currentToken) headers['Authorization'] = `Bearer ${currentToken}`;

            const options = { method, headers };
            if (body !== null) {
                headers['Content-Type'] = 'application/json';
                // Inject reservation_id if available and not present
                if (typeof reservationData !== 'undefined' && reservationData && reservationData.id && !body.reservation_id) {
                    body.reservation_id = reservationData.id;
                }
                options.body = JSON.stringify(body);
            }

            let response;
            try {
                response = await fetch(url, options);
            } catch (error) {
                if (showError) showErrorToast('Não foi possível conectar ao servidor.');
                throw error;
            }

            const text = await response.text();
            let payload = {};
            if (text.trim()) {
                try {
                    payload = JSON.parse(text);
                } catch (error) {
                    if (showError) showErrorToast('Resposta inválida do servidor.');
                    throw error;
                }
            }

            if (!response.ok) {
                const message = payload.message || payload.error || `Erro ${response.status}`;
                if (showError) showErrorToast(message);
                const err = new Error(message);
                err.response = response;
                err.payload = payload;
                throw err;
            }

            return payload;
        }

        // --- INIT ---
        window.addEventListener('load', async () => {
            await loadHotelInfo();
            if (currentToken) {
                checkAuth();
            } else {
                showLogin();
            }
            setTimeout(() => document.getElementById('loader').classList.add('opacity-0', 'pointer-events-none'), 800);
        });

        async function loadHotelInfo() {
            try {
                const data = await callApi('hotel_info', { showError: false });
                if(data.success) {
                    hotelData = data.data;
                    document.getElementById('hotel-name-login').textContent = hotelData.name;
                    document.getElementById('home-hotel-name').textContent = hotelData.name;
                    document.getElementById('hotel-bg').src = hotelData.background;
                    document.getElementById('home-hero-bg').src = hotelData.background;
                    document.getElementById('hotel-logo-login').src = hotelData.logo;
                } else {
                    showErrorToast('Não foi possível carregar as informações do hotel.');
                }
            } catch(e) {
                console.error('loadHotelInfo', e);
                showErrorToast('Não foi possível carregar as informações do hotel.');
            }
        }

        function showLogin() {
            document.getElementById('login-screen').classList.remove('hidden');
            document.getElementById('app-container').classList.add('hidden');
            document.getElementById('bg-layer').classList.remove('hidden');
        }

        function showApp() {
            document.getElementById('login-screen').classList.add('hidden');
            document.getElementById('app-container').classList.remove('hidden');
            document.getElementById('bg-layer').classList.add('hidden');
        }

        // --- AUTH ---
        async function checkAuth() {
            try {
                const data = await callApi('reservation');
                if (data.success) {
                    initApp(data.data);
                } else {
                    logout();
                }
            } catch (e) {
                console.error('checkAuth', e);
                logout();
            }
        }

        document.getElementById('login-form').addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = e.target.querySelector('button');
            const originalText = btn.innerHTML;
            btn.innerHTML = '<span class="loader-ring w-5 h-5 border-2"></span>';
            btn.disabled = true;

            const resId = document.getElementById('res-id').value;
            const surname = document.getElementById('surname').value;
            
            try {
                const data = await callApi('login', {
                    method: 'POST',
                    body: { reservation_id: resId, surname: surname },
                    showError: false
                });
                
                if (data.success) {
                    localStorage.setItem('guest_token', data.token);
                    currentToken = data.token;
                    logEvent('guest_login');
                    checkAuth();
                } else {
                    const err = document.getElementById('login-error');
                    err.textContent = data.error || data.message || 'Dados incorretos.';
                    err.classList.remove('hidden');
                    btn.innerHTML = originalText;
                    btn.disabled = false;
                    showErrorToast(err.textContent, 'Login');
                }
            } catch (e) {
                showErrorToast('Erro de conexão. Tente novamente.', 'Login');
                btn.innerHTML = originalText;
                btn.disabled = false;
            }
        });

        function logout() {
            localStorage.removeItem('guest_token');
            currentToken = null;
            if (chatInterval) clearInterval(chatInterval);
            showLogin();
        }

        // --- APP LOGIC ---
        function initApp(data) {
            reservationData = data;
            showApp();
            logEvent('guest_app_open');
            
            // Populate Header
            const firstName = data.guest_name.split(' ')[0];
            document.getElementById('header-guest-name').textContent = firstName;
            document.getElementById('header-avatar').textContent = firstName.charAt(0).toUpperCase();
            document.getElementById('home-room-type').textContent = `${data.room_type || 'Quarto'} • ${data.room_number || ''}`;
            
            // Apply Room Image if available
            if (data.room_image) {
                document.getElementById('home-hero-bg').src = data.room_image;
            } else if (data.hotel_details && data.hotel_details.background) {
                document.getElementById('home-hero-bg').src = data.hotel_details.background;
            }

            // Apply Hotel Details (Branding)
            if (data.hotel_details) {
                document.getElementById('home-hotel-name').textContent = data.hotel_details.name;
                // document.getElementById('hotel-logo-login').src = data.hotel_details.logo; // Login screen is already past
            }

            // Financials (Instant)
            if (data.financials) {
                const fmt = (v) => parseFloat(v).toLocaleString('pt-BR', {style: 'currency', currency: 'BRL'});
                document.getElementById('home-balance').textContent = fmt(data.financials.balance);
            }

            // Dates (Fix Timezone Issue)
            if (data.check_out) {
                const parts = data.check_out.split('-'); // YYYY-MM-DD
                const checkoutDate = `${parts[2]}/${parts[1]}`;
                document.getElementById('home-checkout').textContent = checkoutDate;
            }

            loadAccount();
            loadServices();
            loadRequests();
            loadNewData();
        }

        // --- NAVIGATION ---
        function navTo(viewId) {
            logEvent('screen_view', {screen: viewId});
            window.scrollTo(0, 0); // Reset scroll
            
            // Define all views and nav items
            const views = ['home', 'account', 'services', 'chat', 'tours', 'club', 'branches'];
            
            // 1. Hide ALL views and deactivate ALL navs
            views.forEach(v => {
                const viewEl = document.getElementById(`view-${v}`);
                const navEl = document.getElementById(`nav-${v}`);
                
                if (viewEl) viewEl.classList.add('hidden');
                
                if (navEl) {
                    navEl.classList.remove('active');
                    // Reset styling for inactive state
                    const iconContainer = navEl.querySelector('.icon-container');
                    const label = navEl.querySelector('span:last-child');
                    
                    if (iconContainer) {
                        iconContainer.classList.remove('bg-slate-100', 'text-slate-900');
                        iconContainer.classList.add('text-slate-400');
                    }
                    if (label) {
                        label.classList.remove('text-slate-900', 'font-bold');
                        label.classList.add('text-slate-400', 'font-medium');
                    }
                }
            });
            
            // 2. Show TARGET view and activate TARGET nav
            const targetView = document.getElementById(`view-${viewId}`);
            const targetNav = document.getElementById(`nav-${viewId}`);
            
            if (targetView) targetView.classList.remove('hidden');
            
            if (targetNav) {
                targetNav.classList.add('active');
                // Apply styling for active state
                const iconContainer = targetNav.querySelector('.icon-container');
                const label = targetNav.querySelector('span:last-child');
                
                if (iconContainer) {
                    iconContainer.classList.add('bg-slate-100', 'text-slate-900');
                    iconContainer.classList.remove('text-slate-400');
                }
                if (label) {
                    label.classList.add('text-slate-900', 'font-bold');
                    label.classList.remove('text-slate-400', 'font-medium');
                }
            }

            // 3. Specific Actions
            if (chatInterval) clearInterval(chatInterval);
            if(viewId === 'account') loadAccount();
            if(viewId === 'home') loadRequests();
            if(viewId === 'chat') {
                loadChat();
                chatInterval = setInterval(loadChat, 5000);
            }
        }

        // --- SERVICES & REQUESTS ---
        async function loadServices() {
            try {
                const data = await callApi('services');
                if (data.success) {
                    const grid = document.getElementById('services-grid');
                    grid.innerHTML = '';
                    data.data.forEach(srv => {
                        const div = document.createElement('button');
                        div.className = 'w-full bg-white p-4 rounded-2xl shadow-sm border border-slate-100 flex items-center gap-4 active:scale-[0.98] transition-transform';
                        div.onclick = () => {
                            if (srv.id === 'room_service') {
                                openRoomService();
                            } else if (srv.id === 'spa') {
                                openSpaService();
                            } else if (srv.id === 'beauty_salon') {
                                openBeautySalonService();
                            } else if (srv.id === 'nautica') {
                                openNauticaService();
                            } else if (srv.id === 'equipments' || srv.id === 'equipment') {
                                openEquipmentService();
                            } else if (srv.id === 'pool_bar') {
                                openPoolBarService();
                            } else if (srv.id === 'bar') {
                                openBarService();
                            } else if (srv.id === 'cafe' || srv.id === 'coffee') {
                                openCafeService();
                            } else if (srv.id === 'amenities') {
                                openAmenitiesModal();
                            } else if (srv.id === 'laundry') {
                                openLaundryModal();
                            } else if (srv.id === 'special_request') {
                                openSpecialRequest();
                            } else {
                                openModal(srv);
                            }
                        };
                        div.innerHTML = `
                            <div class="w-12 h-12 rounded-xl bg-slate-50 text-slate-900 flex items-center justify-center">
                                <span class="material-icons-round text-2xl">${srv.icon}</span>
                            </div>
                            <div class="text-left flex-1">
                                <h3 class="font-bold text-slate-800 text-sm">${srv.name}</h3>
                                <p class="text-[10px] text-slate-400 mt-0.5">Toque para solicitar</p>
                            </div>
                            <span class="material-icons-round text-slate-300">chevron_right</span>
                        `;
                        grid.appendChild(div);
                    });
                }
            } catch (error) {
                console.error('loadServices', error);
            }
        }

        // --- MODAL LOGIC ---


        let currentLaundryCart = {};

        function updateLaundryCart(id, name, price, change) {
            if (!currentLaundryCart[id]) {
                currentLaundryCart[id] = { id: id, name: name, price: price, quantity: 0 };
            }
            currentLaundryCart[id].quantity += change;
            if (currentLaundryCart[id].quantity < 0) currentLaundryCart[id].quantity = 0;
            
            // Update UI
            const qtyEl = document.getElementById(`laundry-qty-${id}`);
            if (qtyEl) qtyEl.textContent = currentLaundryCart[id].quantity;
            
            updateLaundryTotal();
        }

        function updateLaundryTotal() {
            let total = 0;
            let count = 0;
            for (const id in currentLaundryCart) {
                const item = currentLaundryCart[id];
                total += item.price * item.quantity;
                count += item.quantity;
            }
            
            const btn = document.getElementById('laundry-confirm-btn');
            if (btn) {
                if (count > 0) {
                    btn.textContent = `Solicitar Coleta (${count} itens) - R$ ${total.toLocaleString('pt-BR', {minimumFractionDigits: 2})}`;
                    btn.disabled = false;
                    btn.classList.remove('opacity-50', 'cursor-not-allowed');
                } else {
                    btn.textContent = 'Selecione os itens';
                    btn.disabled = true;
                    btn.classList.add('opacity-50', 'cursor-not-allowed');
                }
            }
        }

        async function openLaundryModal() {
            currentLaundryCart = {};
            // Fetch Laundry Prices
            let laundryData = {};
            try {
                const data = await callApi('get_laundry_menu', { showError: false });
                if(data.success) {
                    const grouped = {};
                    data.data.forEach(item => {
                        const cat = item.category || 'Geral';
                        if(!grouped[cat]) grouped[cat] = [];
                        grouped[cat].push(item);
                    });
                    laundryData = grouped;
                } else {
                    showErrorToast('Não foi possível carregar os itens da lavanderia.');
                }
            } catch(e) {
                console.error('openLaundryModal', e);
                showErrorToast('Erro ao carregar a lavanderia.');
            }

            const modal = document.createElement('div');
            modal.id = 'laundry-modal';
            modal.className = 'fixed inset-0 bg-white z-[60] flex flex-col animate-fade-in';
            
            let contentHtml = '';
            for (const [category, items] of Object.entries(laundryData)) {
                contentHtml += `
                    <div class="mb-6 last:mb-0">
                        <h4 class="font-bold text-slate-900 text-sm mb-3 uppercase tracking-wide border-b border-slate-100 pb-2">${category}</h4>
                        <div class="space-y-3">
                            ${items.map(item => {
                                const safeName = item.name ? item.name.replace(/'/g, "\\'") : '';
                                return `
                                <div class="flex justify-between items-center text-sm p-3 rounded-xl bg-white border border-slate-100 shadow-sm">
                                    <div class="flex-1 pr-4 min-w-0">
                                        <span class="font-bold text-slate-900 block break-words leading-tight">${item.name}</span>
                                        <span class="text-xs text-slate-500 block break-words mt-1 leading-normal">${item.description || ''}</span>
                                        <div class="font-bold text-slate-900 mt-2">R$ ${parseFloat(item.price).toLocaleString('pt-BR', {minimumFractionDigits: 2})}</div>
                                    </div>
                                    <div class="flex items-center gap-3 bg-slate-50 rounded-lg p-1.5 border border-slate-200">
                                        <button onclick="updateLaundryCart(${item.id}, '${safeName}', ${item.price}, -1)" class="w-8 h-8 flex items-center justify-center rounded-md bg-white text-slate-600 shadow-sm active:scale-95 transition-transform">
                                            <span class="material-icons-round text-base">remove</span>
                                        </button>
                                        <span id="laundry-qty-${item.id}" class="w-6 text-center font-bold text-slate-900 text-sm">0</span>
                                        <button onclick="updateLaundryCart(${item.id}, '${safeName}', ${item.price}, 1)" class="w-8 h-8 flex items-center justify-center rounded-md bg-slate-900 text-white shadow-sm active:scale-95 transition-transform">
                                            <span class="material-icons-round text-base">add</span>
                                        </button>
                                    </div>
                                </div>
                            `; }).join('')}
                        </div>
                    </div>
                `;
            }

            modal.innerHTML = `
                <!-- Header -->
                <div class="px-6 py-4 flex justify-between items-center border-b border-slate-100 shrink-0 bg-white sticky top-0 z-20 shadow-sm">
                    <button onclick="closeLaundryModal()" class="flex items-center gap-2 text-slate-500 hover:text-slate-900 transition-colors p-2 -ml-2">
                        <span class="material-icons-round">arrow_back</span>
                        <span class="font-medium text-sm">Voltar</span>
                    </button>
                    <h3 class="text-lg font-serif text-slate-900">Lavanderia</h3>
                    <div class="w-16"></div>
                </div>
                
                <!-- Scrollable Content -->
                <div class="flex-1 overflow-y-auto p-6 bg-slate-50 overscroll-contain">
                    <div class="mb-6 bg-blue-50 p-4 rounded-xl flex gap-3 items-start border border-blue-100">
                        <span class="material-icons-round text-blue-500 mt-0.5">info</span>
                        <p class="text-xs text-blue-700 leading-relaxed">
                            Selecione os itens que deseja lavar. O prazo de devolução é de até 24h.
                        </p>
                    </div>

                    <div class="pb-24">
                        ${contentHtml}
                    </div>
                </div>
                
                <!-- Footer -->
                <div class="p-6 border-t border-slate-100 shrink-0 bg-white pb-safe shadow-[0_-4px_20px_-5px_rgba(0,0,0,0.1)] z-20">
                     <button id="laundry-confirm-btn" onclick="confirmLaundryRequest()" disabled class="w-full bg-slate-900 text-white py-4 rounded-xl font-bold shadow-lg shadow-slate-900/20 opacity-50 cursor-not-allowed transition-all active:scale-[0.98]">
                        Selecione os itens
                    </button>
                </div>
            `;
            document.body.appendChild(modal);
        }

        function openNauticaService() {
            currentServiceType = 'nautica';
            const modal = document.createElement('div');
            modal.id = 'pdv-modal';
            modal.className = 'fixed inset-0 bg-black/50 z-[60] flex items-center justify-center animate-fade-in';
            modal.onclick = (e) => { if(e.target === modal) closePdvModal(); };
            
            modal.innerHTML = `
                <div class="bg-white w-full sm:w-[420px] max-w-[520px] rounded-3xl p-6 animate-scale-up shadow-2xl max-h-[90vh] overflow-y-auto">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-serif text-slate-900">Náutica</h3>
                        <button onclick="closePdvModal()" class="p-2 bg-slate-100 rounded-full text-slate-500">
                            <span class="material-icons-round text-lg">close</span>
                        </button>
                    </div>
                    
                    <div class="space-y-4">
                        <div onclick="selectPdv('Náutica')" class="p-4 border border-slate-200 rounded-2xl flex items-center gap-4 active:bg-slate-50 cursor-pointer">
                            <div class="w-12 h-12 bg-cyan-100 text-cyan-600 rounded-xl flex items-center justify-center">
                                <span class="material-icons-round text-2xl">sailing</span>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900">Náutica</h4>
                                <p class="text-xs text-slate-500">Agendamento de Passeios</p>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            document.body.appendChild(modal);
        }

        function openEquipmentService() {
            currentServiceType = 'equipments';
            const modal = document.createElement('div');
            modal.id = 'pdv-modal';
            modal.className = 'fixed inset-0 bg-black/50 z-[60] flex items-center justify-center animate-fade-in';
            modal.onclick = (e) => { if(e.target === modal) closePdvModal(); };
            
            modal.innerHTML = `
                <div class="bg-white w-full sm:w-[420px] max-w-[520px] rounded-3xl p-6 animate-scale-up shadow-2xl max-h-[90vh] overflow-y-auto">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-serif text-slate-900">Equipamentos</h3>
                        <button onclick="closePdvModal()" class="p-2 bg-slate-100 rounded-full text-slate-500">
                            <span class="material-icons-round text-lg">close</span>
                        </button>
                    </div>
                    
                    <div class="space-y-4">
                        <div onclick="selectPdv('Equipamentos')" class="p-4 border border-slate-200 rounded-2xl flex items-center gap-4 active:bg-slate-50 cursor-pointer">
                            <div class="w-12 h-12 bg-indigo-100 text-indigo-600 rounded-xl flex items-center justify-center">
                                <span class="material-icons-round text-2xl">kayaking</span>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900">Equipamentos</h4>
                                <p class="text-xs text-slate-500">Reserva de Itens</p>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            document.body.appendChild(modal);
        }

        function openPoolBarService() {
            currentServiceType = 'pool_bar';
            const modal = document.createElement('div');
            modal.id = 'pdv-modal';
            modal.className = 'fixed inset-0 bg-black/50 z-[60] flex items-center justify-center animate-fade-in';
            modal.onclick = (e) => { if(e.target === modal) closePdvModal(); };
            
            modal.innerHTML = `
                <div class="bg-white w-full sm:w-[420px] max-w-[520px] rounded-3xl p-6 animate-scale-up shadow-2xl max-h-[90vh] overflow-y-auto">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-serif text-slate-900">Bar da Piscina</h3>
                        <button onclick="closePdvModal()" class="p-2 bg-slate-100 rounded-full text-slate-500">
                            <span class="material-icons-round text-lg">close</span>
                        </button>
                    </div>
                    
                    <div class="space-y-4">
                        <div onclick="selectPdv('Bar da Piscina')" class="p-4 border border-slate-200 rounded-2xl flex items-center gap-4 active:bg-slate-50 cursor-pointer">
                            <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center">
                                <span class="material-icons-round text-2xl">local_bar</span>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900">Bar da Piscina</h4>
                                <p class="text-xs text-slate-500">Drinks e Petiscos</p>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            document.body.appendChild(modal);
        }

        function openBarService() {
            currentServiceType = 'bar';
            const modal = document.createElement('div');
            modal.id = 'pdv-modal';
            modal.className = 'fixed inset-0 bg-black/50 z-[60] flex items-center justify-center animate-fade-in';
            modal.onclick = (e) => { if(e.target === modal) closePdvModal(); };
            
            modal.innerHTML = `
                <div class="bg-white w-full sm:w-[420px] max-w-[520px] rounded-3xl p-6 animate-scale-up shadow-2xl max-h-[90vh] overflow-y-auto">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-serif text-slate-900">Bar</h3>
                        <button onclick="closePdvModal()" class="p-2 bg-slate-100 rounded-full text-slate-500">
                            <span class="material-icons-round text-lg">close</span>
                        </button>
                    </div>
                    
                    <div class="space-y-4">
                        <div onclick="selectPdv('Bar')" class="p-4 border border-slate-200 rounded-2xl flex items-center gap-4 active:bg-slate-50 cursor-pointer">
                            <div class="w-12 h-12 bg-amber-100 text-amber-600 rounded-xl flex items-center justify-center">
                                <span class="material-icons-round text-2xl">sports_bar</span>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900">Bar</h4>
                                <p class="text-xs text-slate-500">Bebidas e Coquetéis</p>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            document.body.appendChild(modal);
        }

        function openCafeService() {
            currentServiceType = 'cafe';
            const modal = document.createElement('div');
            modal.id = 'pdv-modal';
            modal.className = 'fixed inset-0 bg-black/50 z-[60] flex items-center justify-center animate-fade-in';
            modal.onclick = (e) => { if(e.target === modal) closePdvModal(); };
            
            modal.innerHTML = `
                <div class="bg-white w-full sm:w-[420px] max-w-[520px] rounded-3xl p-6 animate-scale-up shadow-2xl max-h-[90vh] overflow-y-auto">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-serif text-slate-900">Café</h3>
                        <button onclick="closePdvModal()" class="p-2 bg-slate-100 rounded-full text-slate-500">
                            <span class="material-icons-round text-lg">close</span>
                        </button>
                    </div>
                    
                    <div class="space-y-4">
                        <div onclick="selectPdv('Café')" class="p-4 border border-slate-200 rounded-2xl flex items-center gap-4 active:bg-slate-50 cursor-pointer">
                            <div class="w-12 h-12 bg-orange-100 text-orange-600 rounded-xl flex items-center justify-center">
                                <span class="material-icons-round text-2xl">coffee</span>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900">Café</h4>
                                <p class="text-xs text-slate-500">Cafés e Salgados</p>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            document.body.appendChild(modal);
        }

        function closeLaundryModal() {
            const el = document.getElementById('laundry-modal');
            if(el) el.remove();
        }

        function openSuccessModal(title, message) {
            const modal = document.createElement('div');
            modal.className = 'fixed inset-0 z-[70] flex items-center justify-center px-4 animate-fade-in';
            modal.innerHTML = `
                <div class="absolute inset-0 bg-black/60 backdrop-blur-sm" onclick="this.parentElement.remove()"></div>
                <div class="bg-white w-full max-w-sm rounded-3xl p-8 text-center relative z-10 shadow-2xl animate-scale-up">
                    <div class="w-20 h-20 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-6">
                        <span class="material-icons-round text-4xl">check_circle</span>
                    </div>
                    <h3 class="text-xl font-serif font-bold text-slate-900 mb-2">${title}</h3>
                    <p class="text-slate-500 text-sm mb-8 leading-relaxed">${message}</p>
                    <button onclick="this.closest('.fixed').remove()" class="w-full bg-slate-900 text-white py-3.5 rounded-xl font-bold shadow-lg shadow-slate-900/20 active:scale-[0.98] transition-transform">
                        Entendido
                    </button>
                </div>
            `;
            document.body.appendChild(modal);
        }

        async function confirmLaundryRequest() {
            const items = [];
            let total = 0;
            for (const id in currentLaundryCart) {
                if (currentLaundryCart[id].quantity > 0) {
                    items.push(currentLaundryCart[id]);
                    total += currentLaundryCart[id].price * currentLaundryCart[id].quantity;
                }
            }

            if (items.length === 0) return;

             try {
                const descriptionItems = items.map(i => `${i.quantity}x ${i.name}`).join(', ');
                
                const data = await callApi('create_request', {
                    method: 'POST',
                    body: { 
                        type: 'laundry', 
                        title: 'Pedido de Lavanderia',
                        description: `Coleta solicitada: ${descriptionItems}`,
                        metadata: {
                            items: items,
                            total_estimated: total
                        }
                    }
                });
                if (data.success) {
                    closeLaundryModal();
                    openSuccessModal('Solicitação Enviada!', 'Recebemos seu pedido de lavanderia. Nossa equipe fará a coleta em breve.');
                    showSuccessToast('Lavanderia', 'Seu pedido de coleta foi recebido.');
                    loadRequests();
                    logEvent('service_request', {service: 'laundry', items_count: items.length});
                } else {
                    showErrorToast(data.message || 'Erro ao solicitar lavanderia.');
                }
            } catch(e) {
                console.error('confirmLaundryRequest', e);
            }
        }

        async function requestCheckout() {
        if (!confirm('Deseja solicitar o fechamento da conta e checkout? A governança será notificada para conferência.')) return;
        
        const btn = document.querySelector('button[onclick="requestCheckout()"]');
        let originalText = '';
        if (btn) {
            originalText = btn.innerHTML;
            btn.disabled = true;
            btn.innerHTML = '<span class="material-icons-round animate-spin">refresh</span> Solicitando...';
        }

        try {
            const res = await callApi('create_request', {
                method: 'POST',
                body: { type: 'checkout' }
            });
            
            if (res.success) {
                alert('Solicitação de fechamento enviada com sucesso! A recepção e a governança foram notificadas. Aguarde a conferência no quarto.');
                navTo('home');
            } else {
                throw new Error(res.error || 'Erro ao solicitar fechamento');
            }
        } catch (error) {
            console.error(error);
            alert('Erro: ' + error.message);
        } finally {
            if (btn) {
                btn.disabled = false;
                btn.innerHTML = originalText;
            }
        }
    }

    // --- AMENITIES ---
        let currentAmenitiesCart = {};

        function updateAmenitiesCart(id, name, change) {
            if (!currentAmenitiesCart[id]) {
                currentAmenitiesCart[id] = { id: id, name: name, quantity: 0 };
            }
            currentAmenitiesCart[id].quantity += change;
            if (currentAmenitiesCart[id].quantity < 0) currentAmenitiesCart[id].quantity = 0;
            
            // Update UI
            const qtyEl = document.getElementById(`amenities-qty-${id}`);
            if (qtyEl) qtyEl.textContent = currentAmenitiesCart[id].quantity;
            
            updateAmenitiesButton();
        }

        function updateAmenitiesButton() {
            let count = 0;
            for (const id in currentAmenitiesCart) {
                count += currentAmenitiesCart[id].quantity;
            }
            
            const btn = document.getElementById('amenities-confirm-btn');
            if (btn) {
                if (count > 0) {
                    btn.textContent = `Solicitar Itens (${count})`;
                    btn.disabled = false;
                    btn.classList.remove('opacity-50', 'cursor-not-allowed');
                } else {
                    btn.textContent = 'Selecione os itens';
                    btn.disabled = true;
                    btn.classList.add('opacity-50', 'cursor-not-allowed');
                }
            }
        }

        async function openAmenitiesModal() {
            currentAmenitiesCart = {};
            let amenitiesData = {};
            try {
                const data = await callApi('amenities', { showError: false });
                if(data.success) {
                    const grouped = {};
                    data.data.forEach(item => {
                        const cat = item.category || 'Geral';
                        if(!grouped[cat]) grouped[cat] = [];
                        grouped[cat].push(item);
                    });
                    amenitiesData = grouped;
                } else {
                    showErrorToast('Não foi possível carregar os itens.');
                }
            } catch(e) {
                console.error('openAmenitiesModal', e);
                showErrorToast('Erro ao carregar amenities.');
            }

            const modal = document.createElement('div');
            modal.id = 'amenities-modal';
            modal.className = 'fixed inset-0 bg-white z-[60] flex flex-col animate-fade-in';
            
            let contentHtml = '';
            for (const [category, items] of Object.entries(amenitiesData)) {
                contentHtml += `
                    <div class="mb-6 last:mb-0">
                        <h4 class="font-bold text-slate-900 text-sm mb-3 uppercase tracking-wide border-b border-slate-100 pb-2">${category}</h4>
                        <div class="space-y-3">
                            ${items.map(item => {
                                const safeName = item.name ? item.name.replace(/'/g, "\\'") : '';
                                return `
                                <div class="flex justify-between items-center text-sm p-3 rounded-xl bg-white border border-slate-100 shadow-sm">
                                    <div class="flex-1 pr-4 min-w-0">
                                        <span class="font-bold text-slate-900 block break-words leading-tight">${item.name}</span>
                                        <span class="text-xs text-slate-500 block break-words mt-1 leading-normal">${item.description || ''}</span>
                                    </div>
                                    <div class="flex items-center gap-3 bg-slate-50 rounded-lg p-1.5 border border-slate-200">
                                        <button onclick="updateAmenitiesCart('${item.id}', '${safeName}', -1)" class="w-8 h-8 flex items-center justify-center rounded-md bg-white text-slate-600 shadow-sm active:scale-95 transition-transform">
                                            <span class="material-icons-round text-base">remove</span>
                                        </button>
                                        <span id="amenities-qty-${item.id}" class="w-6 text-center font-bold text-slate-900 text-sm">0</span>
                                        <button onclick="updateAmenitiesCart('${item.id}', '${safeName}', 1)" class="w-8 h-8 flex items-center justify-center rounded-md bg-slate-900 text-white shadow-sm active:scale-95 transition-transform">
                                            <span class="material-icons-round text-base">add</span>
                                        </button>
                                    </div>
                                </div>
                            `; }).join('')}
                        </div>
                    </div>
                `;
            }

            modal.innerHTML = `
                <!-- Header -->
                <div class="px-6 py-4 flex justify-between items-center border-b border-slate-100 shrink-0 bg-white sticky top-0 z-20 shadow-sm">
                    <button onclick="closeAmenitiesModal()" class="flex items-center gap-2 text-slate-500 hover:text-slate-900 transition-colors p-2 -ml-2">
                        <span class="material-icons-round">arrow_back</span>
                        <span class="font-medium text-sm">Voltar</span>
                    </button>
                    <h3 class="text-lg font-serif text-slate-900">Amenities</h3>
                    <div class="w-16"></div>
                </div>
                
                <!-- Scrollable Content -->
                <div class="flex-1 overflow-y-auto p-6 bg-slate-50 overscroll-contain">
                    <div class="mb-6 bg-blue-50 p-4 rounded-xl flex gap-3 items-start border border-blue-100">
                        <span class="material-icons-round text-blue-500 mt-0.5">info</span>
                        <p class="text-xs text-blue-700 leading-relaxed">
                            Solicite itens extras para seu conforto. Entregaremos em breve.
                        </p>
                    </div>

                    <div class="pb-24">
                        ${contentHtml}
                    </div>
                </div>
                
                <!-- Footer -->
                <div class="p-6 border-t border-slate-100 shrink-0 bg-white pb-safe shadow-[0_-4px_20px_-5px_rgba(0,0,0,0.1)] z-20">
                     <button id="amenities-confirm-btn" onclick="confirmAmenitiesRequest()" disabled class="w-full bg-slate-900 text-white py-4 rounded-xl font-bold shadow-lg shadow-slate-900/20 opacity-50 cursor-not-allowed transition-all active:scale-[0.98]">
                        Selecione os itens
                    </button>
                </div>
            `;
            document.body.appendChild(modal);
        }

        function closeAmenitiesModal() {
            const el = document.getElementById('amenities-modal');
            if(el) el.remove();
        }

        async function confirmAmenitiesRequest() {
            const items = [];
            for (const id in currentAmenitiesCart) {
                if (currentAmenitiesCart[id].quantity > 0) {
                    items.push(currentAmenitiesCart[id]);
                }
            }

            if (items.length === 0) return;

             try {
                const descriptionItems = items.map(i => `${i.quantity}x ${i.name}`).join(', ');
                
                const data = await callApi('create_request', {
                    method: 'POST',
                    body: { 
                        type: 'amenities', 
                        title: 'Solicitação de Amenities',
                        description: `Itens solicitados: ${descriptionItems}`,
                        metadata: {
                            items: items
                        }
                    }
                });
                if (data.success) {
                    closeAmenitiesModal();
                    openSuccessModal('Solicitação Enviada!', 'Recebemos seu pedido de amenities. A governança levará até você.');
                    showSuccessToast('Amenities', 'Seu pedido foi recebido.');
                    loadRequests();
                    logEvent('service_request', {service: 'amenities', items_count: items.length});
                } else {
                    showErrorToast(data.message || 'Erro ao solicitar amenities.');
                }
            } catch(e) {
                console.error('confirmAmenitiesRequest', e);
            }
        }


        // --- SPECIAL REQUESTS ---
        function openSpecialRequest() {
            const modal = document.createElement('div');
            modal.id = 'special-request-modal';
            modal.className = 'fixed inset-0 bg-black/50 z-[60] flex items-center justify-center animate-fade-in';
            modal.onclick = (e) => { if(e.target === modal) closeSpecialRequest(); };
            
            modal.innerHTML = `
                <div class="bg-white w-full sm:w-[400px] rounded-t-3xl sm:rounded-3xl p-6 animate-slide-up">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-serif text-slate-900">Pedidos Especiais</h3>
                        <button onclick="closeSpecialRequest()" class="p-2 bg-slate-100 rounded-full text-slate-500">
                            <span class="material-icons-round text-lg">close</span>
                        </button>
                    </div>
                    
                    <p class="text-sm text-slate-500 mb-4">
                        Use este espaço para informar restrições alimentares (glúten, lactose, alergias) 
                        ou fazer solicitações extraordinárias. Faremos o possível para atender.
                    </p>

                    <textarea id="special-request-text" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-4 text-sm focus:ring-2 focus:ring-slate-900 outline-none resize-none mb-4" rows="4" placeholder="Descreva seu pedido ou restrição..."></textarea>
                    
                    <button onclick="submitSpecialRequest()" class="w-full bg-slate-900 text-white py-4 rounded-2xl font-bold shadow-lg shadow-slate-900/20">
                        Enviar Solicitação
                    </button>
                </div>
            `;
            document.body.appendChild(modal);
        }

        function closeSpecialRequest() {
            const el = document.getElementById('special-request-modal');
            if(el) el.remove();
        }

        async function submitSpecialRequest() {
            const text = document.getElementById('special-request-text').value.trim();
            if(!text) {
                alert('Por favor, descreva sua solicitação.');
                return;
            }

            try {
                const data = await callApi('create_request', {
                    method: 'POST',
                    body: { 
                        type: 'special_request', 
                        title: 'Pedido Especial',
                        description: text
                    }
                });
                if (data.success) {
                    closeSpecialRequest();
                    openSuccessModal('Solicitação Enviada!', 'Acompanhe o status pelo app.');
                    showSuccessToast('Pedido registrado', 'Vamos verificar e responder em breve.');
                    loadRequests();
                    logEvent('service_request', {service: 'special_request'});
                } else {
                    showErrorToast(data.message || 'Erro ao solicitar.');
                }
            } catch(e) {
                console.error('submitSpecialRequest', e);
            }
        }

        // --- CHAT LOGIC ---
        function openChat() {
            const modal = document.getElementById('chat-modal');
            modal.classList.remove('hidden');
            
            // Header Info
            if (reservationData) {
                 document.getElementById('chat-header-name').textContent = reservationData.guest_name || 'Hóspede';
                 document.getElementById('chat-header-room').textContent = `UH ${reservationData.room_number || '--'}`;
                 document.getElementById('chat-header-avatar').textContent = (reservationData.guest_name || 'G').charAt(0).toUpperCase();
            }
            
            loadChat();
            if (chatInterval) clearInterval(chatInterval);
            chatInterval = setInterval(loadChat, 5000);
        }

        function closeChat() {
            document.getElementById('chat-modal').classList.add('hidden');
            if (chatInterval) clearInterval(chatInterval);
        }

        function openModal(service) {
            currentServiceId = service.id;
            document.getElementById('modal-title').textContent = service.name;
            document.getElementById('modal-icon').textContent = service.icon;
            document.getElementById('modal').classList.remove('hidden');
        }

        function closeModal() {
            document.getElementById('modal').classList.add('hidden');
            document.getElementById('modal-input').value = '';
            currentServiceId = null;
        }

        async function confirmRequest() {
            if (!currentServiceId) {
                showErrorToast('Selecione um serviço antes de confirmar.');
                return;
            }

            const desc = document.getElementById('modal-input').value.trim();
            try {
                const data = await callApi('place_request', {
                    method: 'POST',
                    body: { type: currentServiceId, description: desc }
                });

                if (data.success) {
                    closeModal();
                    openSuccessModal('Solicitação Enviada!', 'Acompanhe pelo app.');
                    showSuccessToast('Pedido enviado', 'Nossa equipe já recebeu a solicitação.');
                    loadRequests();
                    logEvent('service_request', { service: currentServiceId });
                } else {
                    showErrorToast(data.message || 'Erro ao enviar solicitação.');
                }
            } catch (error) {
                console.error('confirmRequest', error);
            }
        }

        async function loadRequests() {
            try {
                const data = await callApi('requests');
                if(data.success) {
                    const list = document.getElementById('requests-list-home');
                    const section = document.getElementById('requests-section');
                    list.innerHTML = '';
                    
                    if(data.data.length > 0) {
                        section.classList.remove('hidden');
                        data.data.forEach(req => {
                            const div = document.createElement('div');
                            div.className = 'bg-white p-4 rounded-2xl shadow-sm border border-slate-100 flex justify-between items-center';
                            div.innerHTML = `
                                <div class="flex items-center gap-3">
                                    <div class="w-2 h-2 rounded-full ${req.status === 'pending' ? 'bg-yellow-400' : 'bg-green-500'}"></div>
                                    <div>
                                        <p class="font-bold text-slate-800 text-sm capitalize">${req.type.replace('_', ' ')}</p>
                                        <p class="text-[10px] text-slate-400 truncate max-w-[150px]">${req.description || 'Sem observações'}</p>
                                    </div>
                                </div>
                                <span class="text-[10px] font-bold px-2 py-1 rounded-lg ${req.status === 'pending' ? 'bg-yellow-50 text-yellow-700' : 'bg-green-50 text-green-700'}">
                                    ${req.status === 'pending' ? 'Pendente' : 'Concluído'}
                                </span>
                            `;
                            list.appendChild(div);
                        });
                    } else {
                        section.classList.add('hidden');
                    }
                } else {
                    showErrorToast('Não foi possível carregar as solicitações.');
                }
            } catch (error) {
                console.error('loadRequests', error);
            }
        }

        // --- ACCOUNT ---
        async function loadAccount() {
            try {
                const data = await callApi('account');
                if (data.success) {
                    const fmt = (v) => v.toLocaleString('pt-BR', {style: 'currency', currency: 'BRL'});
                    
                    document.getElementById('home-balance').textContent = fmt(data.summary.balance);
                    document.getElementById('acc-total').textContent = fmt(data.summary.total);
                    document.getElementById('acc-paid').textContent = fmt(data.summary.paid);
                    document.getElementById('acc-balance').textContent = fmt(data.summary.balance);

                    const list = document.getElementById('account-items');
                    list.innerHTML = '';
                    data.items.forEach(item => {
                        const div = document.createElement('div');
                        div.className = 'bg-white p-4 rounded-2xl shadow-sm border border-slate-100 flex justify-between items-center';
                        div.innerHTML = `
                            <div>
                                <p class="font-bold text-slate-800 text-sm">${item.description}</p>
                                <p class="text-[10px] text-slate-400 mt-0.5">${new Date(item.created_at).toLocaleDateString('pt-BR')}</p>
                            </div>
                            <span class="font-bold text-slate-700 text-sm">${fmt(parseFloat(item.total))}</span>
                        `;
                        list.appendChild(div);
                    });
                } else {
                    showErrorToast('Não foi possível carregar os dados da conta.');
                }
            } catch (error) {
                console.error('loadAccount', error);
            }
        }

        // --- CHAT ---
        async function loadChat() {
            try {
                const data = await callApi('chat_messages', { showError: false });
                if(data.success) {
                    const list = document.getElementById('chat-messages');
                    list.innerHTML = '';
                    data.data.forEach(msg => {
                        const isMe = msg.sender === 'guest';
                        const div = document.createElement('div');
                        div.className = `flex ${isMe ? 'justify-end' : 'justify-start'}`;
                        div.innerHTML = `
                            <div class="max-w-[80%] px-4 py-3 text-sm ${isMe ? 'chat-bubble-me' : 'chat-bubble-other'}">
                                <p class="leading-relaxed">${msg.message}</p>
                                <p class="text-[9px] opacity-60 mt-1 text-right">${new Date(msg.created_at.replace(' ', 'T')).toLocaleTimeString([], {hour: '2-digit', minute:'2-digit'})}</p>
                            </div>
                        `;
                        list.appendChild(div);
                    });
                    list.scrollTop = list.scrollHeight;
                }
            } catch (error) {
                console.error('loadChat', error);
            }
        }

        async function sendMessage() {
            const input = document.getElementById('chat-input');
            const text = input.value.trim();
            if(!text) return;

            try {
                await callApi('send_message', {
                    method: 'POST',
                    body: { message: text },
                    showError: false
                });
                input.value = '';
                logEvent('guest_chat_message');
                loadChat();
            } catch(e) {
                console.error('sendMessage', e);
                showErrorToast('Não foi possível enviar a mensagem.');
            }
        }

        // --- EXTRAS ---
        async function loadNewData() {
            try {
                const tours = await callApi('tours', { showError: false });
                if (tours.success) {
                    const list = document.getElementById('tours-list');
                    list.innerHTML = '';
                    tours.data.forEach(t => {
                        const div = document.createElement('div');
                        div.className = 'bg-white rounded-3xl p-4 shadow-sm border border-slate-100 flex gap-4 items-center active:scale-[0.98] transition-transform';
                        div.innerHTML = `
                            <img src="${t.image}" class="w-20 h-20 rounded-2xl object-cover bg-slate-200">
                            <div class="flex-1">
                                <h3 class="font-bold text-slate-900 text-sm mb-1">${t.name}</h3>
                                <p class="text-[10px] text-slate-500 line-clamp-2">${t.description}</p>
                                <button class="mt-2 text-xs font-bold text-slate-900 underline decoration-yellow-400 decoration-2 underline-offset-2">Saber mais</button>
                            </div>
                        `;
                        list.appendChild(div);
                    });
                }
            } catch (error) {
                console.error('loadNewData tours', error);
            }

            try {
                const partners = await callApi('partners', { showError: false });
                if (partners.success) {
                    const list = document.getElementById('partners-list');
                    list.innerHTML = '';
                    partners.data.forEach(p => {
                        const div = document.createElement('div');
                        div.className = 'bg-white rounded-3xl p-4 shadow-sm border border-slate-100 flex gap-4 items-center';
                        div.innerHTML = `
                             <div class="w-16 h-16 rounded-2xl bg-pink-50 text-pink-500 flex items-center justify-center font-bold text-xl">${p.name[0]}</div>
                             <div class="flex-1">
                                 <h3 class="font-bold text-slate-900 text-sm">${p.name}</h3>
                                 <p class="text-[10px] text-slate-500">${p.category} • ${p.discount}</p>
                             </div>
                        `;
                        list.appendChild(div);
                    });
                }
            } catch (error) {
                console.error('loadNewData partners', error);
            }

            try {
                const hotels = await callApi('hotels', { showError: false });
                if (hotels.success) {
                    const list = document.getElementById('hotels-list');
                    list.innerHTML = '';
                    list.className = 'flex gap-4 overflow-x-auto pb-8 snap-x hide-scrollbar px-6 -mx-6';
                    hotels.data.forEach(h => {
                        const div = document.createElement('div');
                        div.className = 'min-w-[85vw] bg-white rounded-3xl overflow-hidden shadow-sm border border-slate-100 active:scale-[0.98] transition-transform cursor-pointer snap-center';
                        div.onclick = () => window.open(h.url, '_blank');
                        div.innerHTML = `
                            <div class="h-48 bg-slate-200 relative">
                                <img src="${h.image}" class="w-full h-full object-cover">
                                <div class="absolute bottom-0 left-0 p-4 bg-gradient-to-t from-black/80 to-transparent w-full">
                                    <h3 class="font-bold text-white text-lg">${h.name}</h3>
                                    <p class="text-xs text-white/90 flex items-center gap-1">
                                       <span class="material-icons-round text-sm">location_on</span>
                                       ${h.location}
                                    </p>
                                </div>
                            </div>
                        `;
                        list.appendChild(div);
                    });
                }
            } catch (error) {
                console.error('loadNewData hotels', error);
            }
        }

        // Global state for Room Service
        let currentPdv = null;
        let currentServiceType = 'food'; // 'food' or 'spa'
        let cart = [];
        let menuData = {};

        function openRoomService() {
            currentServiceType = 'food';
            // Show PDV Selection Modal
            const modal = document.createElement('div');
            modal.id = 'pdv-modal';
            modal.className = 'fixed inset-0 bg-black/50 z-[60] flex items-center justify-center animate-fade-in';
            modal.onclick = (e) => { if(e.target === modal) closePdvModal(); };
            
            modal.innerHTML = `
                <div class="bg-white w-full sm:w-[420px] max-w-[520px] rounded-3xl p-6 animate-scale-up shadow-2xl max-h-[90vh] overflow-y-auto">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-serif text-slate-900">Escolha o Local</h3>
                        <button onclick="closePdvModal()" class="p-2 bg-slate-100 rounded-full text-slate-500">
                            <span class="material-icons-round text-lg">close</span>
                        </button>
                    </div>
                    
                    <div class="space-y-4">
                        <div onclick="selectPdv('Restaurante Principal')" class="p-4 border border-slate-200 rounded-2xl flex items-center gap-4 active:bg-slate-50 cursor-pointer">
                            <div class="w-12 h-12 bg-orange-100 text-orange-600 rounded-xl flex items-center justify-center">
                                <span class="material-icons-round text-2xl">restaurant</span>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900">Restaurante Principal</h4>
                                <p class="text-xs text-slate-500">Pratos, Sobremesas, Bebidas</p>
                            </div>
                        </div>
                        
                        <div onclick="selectPdv('Bar da Piscina')" class="p-4 border border-slate-200 rounded-2xl flex items-center gap-4 active:bg-slate-50 cursor-pointer">
                            <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-xl flex items-center justify-center">
                                <span class="material-icons-round text-2xl">local_bar</span>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900">Bar da Piscina</h4>
                                <p class="text-xs text-slate-500">Drinks, Petiscos, Sucos</p>
                            </div>
                        </div>

                        <div onclick="selectPdv('Bar')" class="p-4 border border-slate-200 rounded-2xl flex items-center gap-4 active:bg-slate-50 cursor-pointer">
                            <div class="w-12 h-12 bg-purple-100 text-purple-600 rounded-xl flex items-center justify-center">
                                <span class="material-icons-round text-2xl">wine_bar</span>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900">Bar</h4>
                                <p class="text-xs text-slate-500">Coquetéis e Vinhos</p>
                            </div>
                        </div>

                        <div onclick="selectPdv('Café')" class="p-4 border border-slate-200 rounded-2xl flex items-center gap-4 active:bg-slate-50 cursor-pointer">
                            <div class="w-12 h-12 bg-amber-100 text-amber-600 rounded-xl flex items-center justify-center">
                                <span class="material-icons-round text-2xl">coffee</span>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900">Café</h4>
                                <p class="text-xs text-slate-500">Cafés e Salgados</p>
                            </div>
                        </div>

                        <div onclick="selectPdv('Room Service')" class="p-4 border border-slate-200 rounded-2xl flex items-center gap-4 active:bg-slate-50 cursor-pointer">
                            <div class="w-12 h-12 bg-slate-100 text-slate-600 rounded-xl flex items-center justify-center">
                                <span class="material-icons-round text-2xl">room_service</span>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900">Room Service</h4>
                                <p class="text-xs text-slate-500">Entrega no Quarto</p>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            document.body.appendChild(modal);
        }

        function openBeautySalonService() {
            currentServiceType = 'beauty_salon';
            selectPdv('Salão de Beleza');
        }

        function openSpaService() {
            currentServiceType = 'spa';
            // Show Spa PDV Selection Modal
            const modal = document.createElement('div');
            modal.id = 'pdv-modal';
            modal.className = 'fixed inset-0 bg-black/50 z-[60] flex items-center justify-center animate-fade-in';
            modal.onclick = (e) => { if(e.target === modal) closePdvModal(); };
            
            modal.innerHTML = `
                <div class="bg-white w-full sm:w-[420px] max-w-[520px] rounded-3xl p-6 animate-scale-up shadow-2xl max-h-[90vh] overflow-y-auto">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-serif text-slate-900">Bem-estar e Relaxamento</h3>
                        <button onclick="closePdvModal()" class="p-2 bg-slate-100 rounded-full text-slate-500">
                            <span class="material-icons-round text-lg">close</span>
                        </button>
                    </div>
                    
                    <div class="space-y-4">
                        <div onclick="selectPdv('Spa Principal')" class="p-4 border border-slate-200 rounded-2xl flex items-center gap-4 active:bg-slate-50 cursor-pointer">
                            <div class="w-12 h-12 bg-teal-100 text-teal-600 rounded-xl flex items-center justify-center">
                                <span class="material-icons-round text-2xl">spa</span>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900">Spa Principal</h4>
                                <p class="text-xs text-slate-500">Massagens e Terapias</p>
                            </div>
                        </div>
                        
                        <div onclick="selectPdv('Sala de Estética')" class="p-4 border border-slate-200 rounded-2xl flex items-center gap-4 active:bg-slate-50 cursor-pointer">
                            <div class="w-12 h-12 bg-pink-100 text-pink-600 rounded-xl flex items-center justify-center">
                                <span class="material-icons-round text-2xl">face</span>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900">Sala de Estética</h4>
                                <p class="text-xs text-slate-500">Tratamentos Faciais e Corporais</p>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            document.body.appendChild(modal);
        }

        function closePdvModal() {
            const el = document.getElementById('pdv-modal');
            if(el) el.remove();
        }

        function selectPdv(name) {
            console.log('DEBUG: selectPdv called with', name);
            currentPdv = name;
            closePdvModal();
            // Increased delay and added error handling
            setTimeout(() => {
                console.log('DEBUG: calling openMenuModal');
                openMenuModal().catch(e => {
                    console.error('DEBUG: openMenuModal failed', e);
                    alert('Erro ao abrir menu: ' + e.message);
                });
            }, 300);
        }

        async function openMenuModal() {
            console.log('DEBUG: openMenuModal started');
            
            let action = 'get_menu';
            let query = {};
            // Determine if it is a SPA-like service (booking) or a Restaurant-like service (ordering)
            const isSpa = currentServiceType === 'spa' || currentServiceType === 'nautica' || currentServiceType === 'equipments' || currentServiceType === 'beauty_salon';

            // PDV Name Mapping
            const pdvMap = {
                'Restaurante Principal': 'restaurante',
                'Bar da Piscina': 'pool_bar',
                'Bar': 'bar',
                'Café': 'cafe',
                'Room Service': 'room_service'
            };

            if (currentServiceType === 'spa') {
                action = 'get_spa_menu';
            } else if (currentServiceType === 'beauty_salon') {
                action = 'get_spa_menu';
                query.type = 'beauty_salon';
            } else if (currentServiceType === 'nautica') {
                action = 'get_spa_menu';
                query.type = 'nautica';
            } else if (currentServiceType === 'equipments') {
                action = 'get_spa_menu';
                query.type = 'equipments';
            } else {
                // Default handling for food/restaurant
                if (pdvMap[currentPdv]) {
                    query.pdv = pdvMap[currentPdv];
                } else if (currentServiceType === 'pool_bar') {
                     query.pdv = 'pool_bar';
                }
            }

            console.log('DEBUG: API call config', { action, query, isSpa, currentPdv });

            try {
                // Build modal skeleton early so user sees the overlay immediately
                const modal = document.createElement('div');
                modal.id = 'menu-modal';
                // FORCE STYLES INLINE TO DEBUG VISIBILITY
                modal.style.cssText = 'position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: white; z-index: 99999; display: flex; flex-direction: column;';
                // modal.className = 'fixed inset-0 bg-white z-[9998] flex flex-col';
                
                // Construct HTML with care
                let html = `
                    <div class="px-6 py-4 border-b border-slate-100 flex justify-between items-center bg-white sticky top-0 z-10">
                        <button onclick="closeMenuModal()" class="p-2 -ml-2 text-slate-400">
                            <span class="material-icons-round">arrow_back</span>
                        </button>
                        <div class="text-center">
                            <h3 class="font-bold text-slate-900">${currentPdv}</h3>
                            <p class="text-xs text-slate-500">${isSpa ? 'Selecione um Serviço' : 'Cardápio Digital'}</p>
                        </div>
                        <div class="w-10"></div>
                    </div>`;

                if (!isSpa) {
                    html += `
                    <div id="order-notes-container" class="px-6 py-4 bg-slate-50 border-b border-slate-100">
                        <label class="block text-xs font-bold text-slate-500 mb-2">OBSERVAÇÕES DO PEDIDO</label>
                        <textarea id="order-notes" class="w-full bg-white border border-slate-200 rounded-xl p-3 text-sm focus:ring-2 focus:ring-slate-900 outline-none resize-none" rows="2" placeholder="Ex: Sem cebola, gelo e limão..."></textarea>
                    </div>`;
                }

                html += `
                    <div class="flex-1 overflow-y-auto p-6 pb-32 space-y-8" id="menu-content">
                        <p class="text-center text-slate-400">Carregando cardápio...</p>
                    </div>`;

                if (!isSpa) {
                    html += `
                    <div id="cart-preview" class="fixed bottom-0 left-0 w-full bg-white border-t border-slate-100 p-6 shadow-[0_-4px_6px_-1px_rgba(0,0,0,0.1)] transform translate-y-full transition-transform duration-300 z-[99999]" style="position: fixed; bottom: 0; left: 0; width: 100%; background-color: white; z-index: 99999; border-top: 1px solid #e2e8f0; padding: 1.5rem; box-shadow: 0 -4px 6px -1px rgba(0,0,0,0.1); transform: translateY(100%); transition: transform 0.3s;">
                        <div class="flex justify-between items-center mb-4">
                            <div>
                                <p class="text-xs text-slate-500">Total do Pedido</p>
                                <h3 class="text-xl font-bold text-slate-900" id="cart-total">R$ 0,00</h3>
                            </div>
                            <button id="btnConfirmRestaurant" data-action="restaurant-confirm" onclick="submitRestaurantRequest()" class="bg-slate-900 text-white px-6 py-3 rounded-xl font-bold text-sm shadow-lg shadow-slate-900/20" disabled>
                                Confirmar Pedido
                            </button>
                        </div>
                    </div>`;
                }

                modal.innerHTML = html;
                document.body.appendChild(modal);
                console.log('DEBUG: modal appended to body');

                // Check visibility periodically - REMOVED after fix
                /*
                const visCheck = setInterval(() => {
                    const m = document.getElementById('menu-modal');
                    if (!m) {
                        clearInterval(visCheck);
                    }
                }, 1000);
                */

                const data = await callApi(action, { query, showError: false });
                console.log('DEBUG: API response', data);
                
                if (data.success) {
                    const grouped = {};
                    if (Array.isArray(data.data)) {
                        data.data.forEach(item => {
                            const cat = item.category || 'Geral';
                            if(!grouped[cat]) grouped[cat] = [];
                            grouped[cat].push(item);
                        });
                        console.log('DEBUG: grouped data', grouped);
                        menuData = grouped;
                        populateMenuModal(modal);
                    } else {
                        console.error('DEBUG: data.data is not an array', data.data);
                        throw new Error('Formato de dados inválido.');
                    }
                } else {
                    throw new Error(data.message || 'Erro ao carregar cardápio.');
                }
            } catch (e) {
                console.error('openMenuModal error', e);
                const modal = document.getElementById('menu-modal');
                if (modal) {
                    const content = modal.querySelector('#menu-content');
                    if (content) {
                        content.innerHTML = `<p class="text-center text-red-500">Não foi possível carregar os itens. Tente novamente.<br><span class="text-xs">${e.message}</span></p>`;
                    }
                }
                showErrorToast('Erro de conexão ao carregar o cardápio.');
            }
        }

        function populateMenuModal(modal) {
            console.log('DEBUG: populateMenuModal called with modal:', modal, 'currentServiceType:', currentServiceType);
            if (!modal) return;
            const isSpa = currentServiceType === 'spa' || currentServiceType === 'nautica' || currentServiceType === 'equipments' || currentServiceType === 'beauty_salon';
            const container = modal.querySelector('#menu-content');
            console.log('DEBUG: container found:', container);
            if (!container) return;

            container.innerHTML = '';
            
            console.log('DEBUG: menuData keys:', Object.keys(menuData));

            if (!menuData || !Object.keys(menuData).length) {
                container.innerHTML = '<p class="text-center text-slate-400 py-10">Nenhum item disponível neste local.</p>';
                return;
            }

            let categories = Object.keys(menuData);
            if (currentPdv === 'Bar da Piscina') {
                categories = categories.filter(c => ['Bebidas', 'Snacks', 'Drinks', 'Sucos'].includes(c));
                if (categories.length === 0) categories = ['Bebidas'];
            }

            categories.forEach(cat => {
                console.log('DEBUG: processing category', cat);
                if (!menuData[cat]) {
                    console.log('DEBUG: no data for category', cat);
                    return;
                }
                const section = document.createElement('div');
                section.innerHTML = `
                    <h4 class="font-bold text-lg text-slate-900 mb-4 sticky top-16 bg-white/95 backdrop-blur py-2 -mx-6 px-6 border-b border-slate-50">${cat}</h4>
                    <div class="space-y-4">
                        ${menuData[cat].map(item => {
                            const safeItem = encodeURIComponent(JSON.stringify(item));
                            // safeName is not used in HTML here but kept for consistency
                            const safeName = item.name ? item.name.replace(/'/g, "\\'") : '';
                            return `
                            <div class="flex gap-4 items-start pb-4 border-b border-slate-50 last:border-0">
                                <div class="flex-1">
                                    <h5 class="font-bold text-slate-900 text-sm mb-1">${item.name}</h5>
                                    <p class="text-xs text-slate-500 leading-relaxed mb-2 line-clamp-2">${item.description || ''}</p>
                                    <div class="flex items-center gap-2">
                                        <span class="font-bold text-slate-900 text-sm">R$ ${parseFloat(item.price).toLocaleString('pt-BR', {minimumFractionDigits: 2})}</span>
                                        ${item.duration_minutes ? `<span class="text-xs text-slate-400">• ${item.duration_minutes} min</span>` : ''}
                                    </div>
                                </div>
                                ${!isSpa ? `
                                <div class="flex items-center gap-3 bg-slate-50 rounded-lg p-1.5 border border-slate-200" style="display: flex; align-items: center; gap: 0.75rem; background-color: #f8fafc; border-radius: 0.5rem; padding: 0.375rem; border: 1px solid #e2e8f0;">
                                    <button type="button" class="w-8 h-8 flex items-center justify-center rounded-md bg-white text-slate-600 shadow-sm active:scale-95 transition-transform" onclick="updateRestaurantCart(${item.id}, '${safeName}', ${item.price}, -1)" style="width: 2rem; height: 2rem; display: flex; align-items: center; justify-content: center; border-radius: 0.375rem; background-color: white; color: #475569; border: 1px solid #cbd5e1;">
                                        <span class="material-icons-round text-base">remove</span>
                                    </button>
                                    <span id="qty-${item.id}" class="w-6 text-center font-bold text-slate-900 text-sm" style="width: 1.5rem; text-align: center; font-weight: bold; font-size: 0.875rem; color: #0f172a;">0</span>
                                    <button type="button" class="w-8 h-8 flex items-center justify-center rounded-md bg-slate-900 text-white shadow-sm active:scale-95 transition-transform" onclick="updateRestaurantCart(${item.id}, '${safeName}', ${item.price}, 1)" style="width: 2rem; height: 2rem; display: flex; align-items: center; justify-content: center; border-radius: 0.375rem; background-color: #0f172a; color: white;">
                                        <span class="material-icons-round text-base">add</span>
                                    </button>
                                </div>
                                ` : `
                                <button type="button" class="spa-schedule-btn px-4 py-2 rounded-xl bg-slate-900 text-white text-xs font-bold active:scale-[0.98]" data-spa-item="${safeItem}">
                                    Agendar
                                </button>
                                `}
                            </div>
                        `; }).join('')}
                    </div>
                `;
                container.appendChild(section);
                console.log('DEBUG: appended section for', cat);
            });

            // Restore quantities if cart has items
            cart.forEach(c => {
                const el = document.getElementById(`qty-${c.id}`);
                if(el) el.textContent = c.qty;
            });

            modal.querySelectorAll('.spa-schedule-btn').forEach(btn => {
                btn.addEventListener('click', () => {
                    const encoded = btn.dataset.spaItem;
                    if (!encoded) return;
                    try {
                        const payload = JSON.parse(decodeURIComponent(encoded));
                        console.log('[SPA] schedule button clicked', payload.name);
                        openSpaBookingModal(payload);
                        closeMenuModal();
                    } catch (error) {
                        console.error('SPA payload parsing', error);
                    }
                });
            });
        }

        function closeMenuModal() {
            console.log('DEBUG: closeMenuModal called');
            const el = document.getElementById('menu-modal');
            if(el) {
                console.log('DEBUG: removing menu-modal');
                el.remove();
            } else {
                console.log('DEBUG: menu-modal not found to remove');
            }
            cart = [];
            updateCartUI();
        }

        function updateRestaurantCart(id, name, price, change) {
            console.log('DEBUG: updateRestaurantCart', id, name, change);
            const existingIndex = cart.findIndex(i => i.id === id);
            
            if (existingIndex >= 0) {
                cart[existingIndex].qty += change;
                if (cart[existingIndex].qty <= 0) {
                    cart.splice(existingIndex, 1);
                }
            } else if (change > 0) {
                cart.push({ id, name, price, qty: change });
            }

            // Update item quantity display
            const qtyEl = document.getElementById(`qty-${id}`);
            if (qtyEl) {
                const item = cart.find(i => i.id === id);
                qtyEl.textContent = item ? item.qty : '0';
            }

            updateCartUI();
        }

        function addToCart(id, name, price) {
            updateRestaurantCart(id, name, price, 1);
        }

        function updateCartUI() {
            const count = cart.reduce((a, b) => a + b.qty, 0);
            const total = cart.reduce((a, b) => a + (b.price * b.qty), 0);
            
            const badge = document.getElementById('cart-count');
            if(badge) {
                badge.textContent = count;
                badge.classList.toggle('hidden', count === 0);
            }

            const preview = document.getElementById('cart-preview');
            const totalEl = document.getElementById('cart-total');
            
            if(preview && totalEl) {
                totalEl.textContent = total.toLocaleString('pt-BR', {style: 'currency', currency: 'BRL'});
                if (count > 0) {
                    preview.style.transform = 'translateY(0)';
                    preview.classList.remove('translate-y-full');
                } else {
                    preview.style.transform = 'translateY(100%)';
                    preview.classList.add('translate-y-full');
                }
            }

            const confirmBtn = document.getElementById('btnConfirmRestaurant');
            if (confirmBtn) {
                const disabled = count === 0;
                confirmBtn.disabled = disabled;
                confirmBtn.classList.toggle('opacity-50', disabled);
                confirmBtn.classList.toggle('cursor-not-allowed', disabled);
            }
        }

        function toggleCart() {
            // In a full implementation, this would open a detailed cart view
            // For now, we rely on the bottom preview
        }

        async function submitRestaurantRequest() {
            const btn = document.getElementById('btnConfirmRestaurant');
            if (!btn) return;

            if (cart.length === 0) {
                showErrorToast('❌ Adicione pelo menos um item ao pedido.');
                return;
            }

            const reservationId = reservationData?.id;
            if (!reservationId) {
                showErrorToast('❌ Reserva inválida. Faça login novamente.');
                return;
            }

            const originalLabel = btn.textContent;
            btn.disabled = true;
            btn.textContent = 'Enviando...';

            const notes = document.getElementById('order-notes')?.value.trim() || '';
            const items = cart.map(item => ({
                name: item.name,
                qty: item.qty,
                price: parseFloat(item.price) || 0
            })).filter(item => item.qty > 0);

            if (items.length === 0) {
                showErrorToast('❌ Adicione pelo menos um item ao pedido.');
                btn.disabled = false;
                btn.textContent = originalLabel;
                return;
            }

            const payload = {
                type: 'restaurant',
                reservation_id: reservationId,
                items,
                notes,
                origin: 'guest_app'
            };

            try {
                if (!currentToken) {
                    showErrorToast('Sessão expirada. Faça login novamente.', 'Auth');
                    logout();
                    return;
                }

                const res = await fetch('/api.php?action=create_request', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Authorization': `Bearer ${currentToken}`
                    },
                    body: JSON.stringify(payload)
                });

                const raw = await res.text();
                let parsed = null;
                if (raw.trim()) {
                    try {
                        parsed = JSON.parse(raw);
                    } catch (error) {
                        parsed = null;
                    }
                }

                if (!res.ok) {
                    const message = parsed?.message || parsed?.error || raw.trim() || res.statusText;
                    if (parsed?.error_code === 'AUTH_REQUIRED') {
                        showErrorToast('Sessão expirada. Faça login novamente.', 'Auth');
                        logout();
                        return;
                    }
                    showErrorToast(`❌ Erro ao enviar pedido: ${message}`);
                    return;
                }

                const data = parsed || {};

                if (data.success) {
                    cart = [];
                    updateCartUI();
                    closeMenuModal();
                    loadRequests();
                    navTo('home');
                    showSuccessToast('Pedido enviado', '✅ Pedido enviado para confirmação');
                    logEvent('service_request', {service: 'restaurant', request_id: data.request_id});
                } else {
                    const message = data.message || data.error || 'Erro desconhecido';
                    if (data.error_code === 'AUTH_REQUIRED') {
                        showErrorToast('Sessão expirada. Faça login novamente.', 'Auth');
                        logout();
                        return;
                    }
                    showErrorToast(`❌ Erro ao enviar pedido: ${message}`);
                }
            } catch (error) {
                console.error('submitRestaurantRequest', error);
                showErrorToast('❌ Erro de conexão ao enviar pedido.');
            } finally {
                btn.disabled = cart.length === 0;
                btn.textContent = originalLabel;
            }
        }

        // --- TAXI LOGIC ---
        function openTaxiModal() {
            const modal = document.createElement('div');
            modal.id = 'taxi-modal';
            modal.className = 'fixed inset-0 bg-black/50 z-[60] flex items-center justify-center animate-fade-in';
            modal.onclick = (e) => { if(e.target === modal) closeTaxiModal(); };
            
            // Default date/time to now
            const now = new Date();
            const dateStr = now.toISOString().split('T')[0];
            const timeStr = now.toTimeString().slice(0,5);

            modal.innerHTML = `
                <div class="bg-white w-full sm:w-[400px] rounded-t-3xl sm:rounded-3xl p-6 animate-slide-up">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-serif text-slate-900">Chamar Táxi</h3>
                        <button onclick="closeTaxiModal()" class="p-2 bg-slate-100 rounded-full text-slate-500">
                            <span class="material-icons-round text-lg">close</span>
                        </button>
                    </div>
                    
                    <div class="space-y-4 mb-6">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Destino *</label>
                            <input type="text" id="taxi-destination" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-sm focus:ring-2 focus:ring-slate-900 outline-none font-medium" placeholder="Para onde você vai?">
                        </div>
                        
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Data *</label>
                                <input type="date" id="taxi-date" value="${dateStr}" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-sm focus:ring-2 focus:ring-slate-900 outline-none font-medium">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Horário *</label>
                                <input type="time" id="taxi-time" value="${timeStr}" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-sm focus:ring-2 focus:ring-slate-900 outline-none font-medium">
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-1">Observações</label>
                            <textarea id="taxi-notes" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-sm focus:ring-2 focus:ring-slate-900 outline-none resize-none" rows="2" placeholder="Ex: Preciso de porta-malas grande..."></textarea>
                        </div>
                    </div>
                    
                    <button onclick="submitTaxiRequest()" class="w-full bg-slate-900 text-white py-4 rounded-2xl font-bold shadow-lg shadow-slate-900/20 active:scale-[0.98] transition-transform">
                        Confirmar Solicitação
                    </button>
                </div>
            `;
            document.body.appendChild(modal);
        }

        function closeTaxiModal() {
            const el = document.getElementById('taxi-modal');
            if(el) el.remove();
        }

        async function submitTaxiRequest() {
            const dest = document.getElementById('taxi-destination').value.trim();
            const date = document.getElementById('taxi-date').value;
            const time = document.getElementById('taxi-time').value;
            const notes = document.getElementById('taxi-notes').value.trim();

            if(!dest || !date || !time) {
                alert('Por favor, preencha o destino, data e horário.');
                return;
            }

            try {
                const dateFmt = date.split('-').reverse().join('/');
                const desc = `Táxi para ${dest} em ${dateFmt} às ${time}` + (notes ? `. Obs: ${notes}` : '');

                const data = await callApi('create_request', {
                    method: 'POST',
                    body: {
                        type: 'taxi',
                        title: 'Solicitação de Táxi',
                        description: desc,
                        metadata: {
                            destination: dest,
                            date: date,
                            time: time,
                            notes: notes
                        }
                    }
                });
                if (data.success) {
                    closeTaxiModal();
                    openSuccessModal('Táxi Solicitado!', 'Sua solicitação foi enviada para a recepção.');
                    showSuccessToast('Táxi solicitado', 'Estamos acionando o motorista.');
                    loadRequests();
                    navTo('services');
                    logEvent('service_request', {service: 'taxi'});
                } else {
                    showErrorToast(data.message || 'Erro ao solicitar táxi.');
                }
            } catch(e) {
                console.error('submitTaxiRequest', e);
            }
        }

        function requestTaxi() {
            openTaxiModal();
        }

        // Amenities Logic
        let amenitiesCart = {};

        function updateAmenityQty(item, change) {
            if (!amenitiesCart[item]) amenitiesCart[item] = 0;
            amenitiesCart[item] += change;
            if (amenitiesCart[item] < 0) amenitiesCart[item] = 0;
            
            const qtyEl = document.getElementById(`amenity-qty-${item.replace(/\s+/g, '-')}`);
            if(qtyEl) qtyEl.textContent = amenitiesCart[item];
        }

        function openAmenitiesModal() {
            amenitiesCart = {};
            const modal = document.createElement('div');
            modal.id = 'amenities-modal';
            // FORCE HIGH Z-INDEX and FLEX
            modal.style.cssText = 'position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); z-index: 99999; display: flex; align-items: center; justify-content: center;';
            modal.className = 'animate-fade-in';
            modal.onclick = (e) => { if(e.target === modal) closeAmenitiesModal(); };
            
            const items = [
                'Shampoo', 'Condicionador', 'Sabonete', 'Toalha de Banho', 
                'Toalha de Rosto', 'Toalha de Piso', 'Papel Higiênico', 
                'Travesseiro Extra', 'Cobertor', 'Lençol Extra'
            ];

            modal.innerHTML = `
                <div class="bg-white w-full sm:w-[400px] rounded-t-3xl sm:rounded-3xl p-6 animate-slide-up max-h-[90vh] overflow-y-auto">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-serif text-slate-900">Solicitar Itens</h3>
                        <button onclick="closeAmenitiesModal()" class="p-2 bg-slate-100 rounded-full text-slate-500">
                            <span class="material-icons-round text-lg">close</span>
                        </button>
                    </div>
                    
                    <div class="space-y-4 mb-6">
                        ${items.map(item => `
                            <div class="flex justify-between items-center p-3 border border-slate-100 rounded-xl">
                                <span class="text-slate-700 font-medium text-sm">${item}</span>
                                <div class="flex items-center gap-3">
                                    <button onclick="updateAmenityQty('${item}', -1)" class="w-8 h-8 rounded-full bg-slate-100 text-slate-600 flex items-center justify-center active:bg-slate-200">
                                        <span class="material-icons-round text-sm">remove</span>
                                    </button>
                                    <span id="amenity-qty-${item.replace(/\s+/g, '-')}" class="w-6 text-center font-bold text-slate-900">0</span>
                                    <button onclick="updateAmenityQty('${item}', 1)" class="w-8 h-8 rounded-full bg-slate-900 text-white flex items-center justify-center active:bg-slate-800">
                                        <span class="material-icons-round text-sm">add</span>
                                    </button>
                                </div>
                            </div>
                        `).join('')}
                    </div>
                    
                    <button type="button" onclick="submitAmenities()" class="w-full bg-slate-900 text-white py-4 rounded-2xl font-bold shadow-lg shadow-slate-900/20">
                        Solicitar Itens
                    </button>
                </div>
            `;
            document.body.appendChild(modal);
        }

        function closeAmenitiesModal() {
            const el = document.getElementById('amenities-modal');
            if(el) el.remove();
        }

        async function submitAmenities() {
            const selected = [];
            for (const [item, qty] of Object.entries(amenitiesCart)) {
                if (qty > 0) selected.push(`${qty}x ${item}`);
            }
            
            if(selected.length === 0) {
                alert('Selecione pelo menos um item.');
                return;
            }

            const payload = {
                type: 'amenities',
                title: 'Solicitação de Amenities',
                description: selected.join(', '),
                priority: 'Hospede!',
                metadata: {
                    items: amenitiesCart
                }
            };

            try {
                const data = await callApi('create_request', {
                    method: 'POST',
                    body: payload
                });

                if (data.success) {
                    closeAmenitiesModal();
                    openSuccessModal('Solicitação Enviada!', 'A governança já foi notificada.');
                    showSuccessToast('Amenidades', 'Seu pedido já está sendo preparado.');
                    loadRequests();
                    navTo('services');
                } else {
                    showErrorToast(data.message || 'Erro ao enviar solicitação.');
                }
            } catch (e) {
                console.error('submitAmenities', e);
            }
        }

        // --- SPA BOOKING LOGIC ---
        let selectedSpaItem = null;
        let selectedSpaDate = null;
        let selectedSpaTime = null;
        let spaAvailabilitySlots = [];
        let spaAvailabilityChecked = false;

        function openSpaBookingModal(item) {
            selectedSpaItem = item;
            selectedSpaDate = new Date().toISOString().split('T')[0];
            selectedSpaTime = '';
            spaAvailabilitySlots = [];
            spaAvailabilityChecked = false;

            const modal = document.createElement('div');
            modal.id = 'spa-booking-modal';
            // Use inline styles to guarantee visibility, similar to menu-modal fix
            modal.style.cssText = 'position: fixed; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.5); z-index: 99999; display: flex; align-items: center; justify-content: center;';
            modal.onclick = (e) => { if(e.target === modal) closeSpaBookingModal(); };
            console.log('[SPA] open booking modal', item?.name);

            modal.innerHTML = `
                <div class="bg-white w-full sm:w-[400px] rounded-t-3xl sm:rounded-3xl p-6 animate-slide-up max-h-[90vh] overflow-y-auto" style="background-color: white; width: 100%; max-width: 400px; border-radius: 1.5rem; padding: 1.5rem; max-height: 90vh; overflow-y: auto;">
                    <div class="flex justify-between items-center mb-6">
                        <div>
                            <h3 class="text-xl font-serif text-slate-900">Agendar Horário</h3>
                            <p class="text-xs text-slate-500">${item.name}</p>
                        </div>
                        <button onclick="closeSpaBookingModal()" class="p-2 bg-slate-100 rounded-full text-slate-500">
                            <span class="material-icons-round text-lg">close</span>
                        </button>
                    </div>

                    <div class="space-y-4 mb-6">
                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Data</label>
                            <input type="date" id="spa-date" value="${selectedSpaDate}" min="${selectedSpaDate}" class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-sm focus:ring-2 focus:ring-slate-900 outline-none font-medium">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2" id="spa-time-label" style="display:none;">Horário escolhido</label>
                            <input type="time" id="spa-time" class="w-full bg-white border border-slate-200 rounded-xl px-3 py-2 text-sm font-medium" readonly style="display:none;">
                        </div>

                        <button id="spa-check-btn" class="w-full text-xs font-bold tracking-wide uppercase bg-slate-900 text-white rounded-2xl py-3 transition hover:bg-slate-800">
                            Verificar disponibilidade
                        </button>

                        <div id="spa-slots-container">
                            <label class="block text-xs font-bold text-slate-500 uppercase mb-2">Horários Disponíveis</label>
                            <div id="spa-slots" class="grid grid-cols-4 gap-2">
                                <div class="col-span-4 text-center py-4 text-slate-400 text-xs">Selecione uma data e clique em "Verificar disponibilidade".</div>
                            </div>
                        </div>

                        <div id="spa-availability-feedback" class="text-xs text-slate-500 min-h-[18px]"></div>

                        <div class="bg-slate-50 p-4 rounded-xl border border-slate-100">
                            <div class="flex justify-between mb-1">
                                <span class="text-sm text-slate-600">Valor</span>
                                <span class="text-sm font-bold text-slate-900">R$ ${parseFloat(item.price).toLocaleString('pt-BR', {minimumFractionDigits: 2})}</span>
                            </div>
                            <div class="flex justify-between">
                                <span class="text-sm text-slate-600">Duração</span>
                                <span class="text-sm font-bold text-slate-900">${item.duration_minutes} min</span>
                            </div>
                        </div>
                    </div>

                    <button id="spa-confirm-btn" onclick="confirmSpaBooking()" disabled class="w-full bg-slate-900 text-white py-4 rounded-2xl font-bold shadow-lg shadow-slate-900/20 active:scale-[0.98] transition-transform disabled:opacity-50 disabled:cursor-not-allowed">
                        Confirmar Agendamento
                    </button>
                </div>
            `;

            document.body.appendChild(modal);

            const dateInput = modal.querySelector('#spa-date');
            const timeInput = modal.querySelector('#spa-time');
            const checkBtn = modal.querySelector('#spa-check-btn');
            const confirmBtn = modal.querySelector('#spa-confirm-btn');
            const feedbackEl = modal.querySelector('#spa-availability-feedback');

            dateInput?.addEventListener('change', () => {
                selectedSpaDate = dateInput.value;
                spaAvailabilityChecked = false;
                selectedSpaTime = '';
                renderSpaSlotsMessage('Selecione uma data e clique em "Verificar disponibilidade".');
                if (feedbackEl) {
                    feedbackEl.textContent = '';
                    feedbackEl.className = 'text-xs text-slate-500 min-h-[18px]';
                }
                if (confirmBtn) confirmBtn.disabled = true;
                spaAvailabilitySlots = [];
                
                // Reset UI
                if(timeInput) {
                    timeInput.style.display = 'none';
                    timeInput.value = '';
                }
                const timeLabel = modal.querySelector('#spa-time-label');
                if(timeLabel) timeLabel.style.display = 'none';
                
                const slotsContainer = modal.querySelector('#spa-slots-container');
                if(slotsContainer) slotsContainer.style.display = 'block';
                
                const checkBtn = modal.querySelector('#spa-check-btn');
                if(checkBtn) checkBtn.style.display = 'block';
            });

            timeInput?.addEventListener('click', () => {
                 const slotsContainer = modal.querySelector('#spa-slots-container');
                 if(slotsContainer) slotsContainer.style.display = 'block';
                 
                 const checkBtn = modal.querySelector('#spa-check-btn');
                 if(checkBtn) checkBtn.style.display = 'block';
                 
                 if(timeInput) timeInput.style.display = 'none';
                 const timeLabel = modal.querySelector('#spa-time-label');
                 if(timeLabel) timeLabel.style.display = 'none';
            });

            checkBtn?.addEventListener('click', () => checkSpaAvailability(dateInput?.value, feedbackEl, confirmBtn, timeInput));
            updateSpaSlotsMessage();
        }

        function closeSpaBookingModal() {
            const el = document.getElementById('spa-booking-modal');
            if(el) el.remove();
        }

function updateSpaSlotsMessage(message = 'Selecione uma data e clique em "Verificar disponibilidade".') {
            const slotsContainer = document.getElementById('spa-slots');
            if(slotsContainer) {
                slotsContainer.innerHTML = `<div class="col-span-4 text-center py-4 text-slate-400 text-xs">${message}</div>`;
            }
        }

        async function checkSpaAvailability(date, feedbackEl, confirmBtn, timeInput) {
            const slotsContainer = document.getElementById('spa-slots');
            const checkBtn = document.getElementById('spa-check-btn');
            if (!slotsContainer || !checkBtn || !selectedSpaItem) return;

            if (!date) {
                if (feedbackEl) {
                    feedbackEl.textContent = 'Informe uma data antes de verificar.';
                    feedbackEl.className = 'text-xs text-amber-600 min-h-[18px]';
                }
                return;
            }

            selectedSpaDate = date;
            console.log('[SPA] checking availability', { date, service: selectedSpaItem.name, time: timeInput?.value });

            checkBtn.disabled = true;
            checkBtn.textContent = 'Verificando...';
            spaAvailabilitySlots = [];
            spaAvailabilityChecked = false;
            selectedSpaTime = '';
            updateSpaSlotsMessage('Verificando disponibilidade...');
            if (confirmBtn) confirmBtn.disabled = true;
            if (timeInput) timeInput.value = '';

            try {
                const data = await callApi('get_spa_availability', {
                    query: { service_id: selectedSpaItem.id, date },
                    showError: false
                });

                if (!data.success) {
                    throw new Error(data.message || 'Não foi possível verificar disponibilidade.');
                }
                spaAvailabilitySlots = Array.isArray(data.data) ? data.data : [];

                if (spaAvailabilitySlots.length === 0) {
                    updateSpaSlotsMessage('Nenhum horário disponível para esta data.');
                    if (feedbackEl) {
                        feedbackEl.textContent = 'Nenhuma vaga neste dia. Tente outra data.';
                        feedbackEl.className = 'text-xs text-red-500 min-h-[18px]';
                    }
                    return;
                }

                slotsContainer.innerHTML = spaAvailabilitySlots.map(time => `
                    <button type="button" class="slot-btn py-2 px-1 rounded-lg border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 focus:bg-slate-900 focus:text-white focus:border-slate-900 transition-colors" data-time="${time}">
                        ${time}
                    </button>
                `).join('');

                slotsContainer.querySelectorAll('.slot-btn').forEach(btn => {
                    btn.addEventListener('click', () => {
                        const slotTime = btn.dataset.time;
                        if (timeInput) timeInput.value = slotTime;
                        selectSpaSlot(slotTime, btn);
                        if (confirmBtn) confirmBtn.disabled = !(spaAvailabilityChecked && !!selectedSpaTime);
                    });
                });

                if (feedbackEl) {
                    feedbackEl.textContent = 'Selecione o horário desejado.';
                    feedbackEl.className = 'text-xs text-slate-500 min-h-[18px]';
                }
            } catch (error) {
                const message = error.message || 'Erro ao verificar disponibilidade.';
                console.error('[SPA] availability error', error);
                updateSpaSlotsMessage(message);
                if (feedbackEl) {
                    feedbackEl.textContent = message;
                    feedbackEl.className = 'text-xs text-red-500 min-h-[18px]';
                }
            } finally {
                checkBtn.disabled = false;
                checkBtn.textContent = 'Verificar disponibilidade';
            }
        }

        function selectSpaSlot(time, btn) {
            selectedSpaTime = time;
            spaAvailabilityChecked = spaAvailabilitySlots.includes(time);
            
            const timeInput = document.getElementById('spa-time');
            if (timeInput) {
                timeInput.value = time;
                timeInput.style.display = 'block';
            }
            const timeLabel = document.getElementById('spa-time-label');
            if (timeLabel) timeLabel.style.display = 'block';
            
            const slotsContainer = document.getElementById('spa-slots-container');
            if (slotsContainer) slotsContainer.style.display = 'none';
            
            const checkBtn = document.getElementById('spa-check-btn');
            if (checkBtn) checkBtn.style.display = 'none';

            const confirmBtn = document.getElementById('spa-confirm-btn');
            if (confirmBtn) {
                confirmBtn.disabled = !(spaAvailabilityChecked && !!selectedSpaTime);
            }
        }

        async function confirmSpaBooking() {
            if(!selectedSpaItem || !selectedSpaDate || !selectedSpaTime) {
                showErrorToast('Informe data e horário antes de confirmar.');
                return;
            }
            if (!spaAvailabilityChecked) {
                showErrorToast('Verifique disponibilidade antes de confirmar.');
                return;
            }
            console.log('[SPA] confirming booking', { service: selectedSpaItem.name, date: selectedSpaDate, time: selectedSpaTime });

            try {
                const data = await callApi('book_spa', {
                    method: 'POST',
                    body: {
                        service_id: selectedSpaItem.id,
                        date: selectedSpaDate,
                        time: selectedSpaTime
                    }
                });
                
                if(data.success) {
                    closeSpaBookingModal();
                    closeMenuModal();
                    openSuccessModal('Agendamento Confirmado!', `Seu horário para ${selectedSpaItem.name} foi reservado.`);
                    showSuccessToast('SPA agendado', `${selectedSpaItem.name} confirmado para ${selectedSpaDate} às ${selectedSpaTime}.`);
                    loadRequests();
                    navTo('services');
                    logEvent('spa_booking', { service: selectedSpaItem.name, date: selectedSpaDate, time: selectedSpaTime });
                } else {
                    showErrorToast(data.error || data.message || 'Erro ao agendar.');
                }
            } catch(e) {
                console.error('confirmSpaBooking', e);
            }
        }

        async function logEvent(name, metadata = {}) {
            if(!currentToken) return;
            try {
                await fetch(`${API_URL}?action=log_event`, {
                    method: 'POST',
                    headers: { 'Authorization': `Bearer ${currentToken}` },
                    body: JSON.stringify({ event_name: name, metadata: metadata })
                });
            } catch(e) {}
        }

        (function () {
            const banner = document.getElementById('guestCookieConsent');
            if (!banner) return;

            const storageKey = 'fusioncore_cookie_consent';
            let current = null;
            try { current = localStorage.getItem(storageKey); } catch (e) {}
            if (!current) {
                const match = document.cookie.match(/(?:^|; )fusioncore_cookie_consent=([^;]+)/);
                current = match ? decodeURIComponent(match[1]) : '';
            }

            if (!current) {
                banner.classList.remove('hidden');
            }

            function persistConsent(value) {
                try { localStorage.setItem(storageKey, value); } catch (e) {}
                document.cookie = 'fusioncore_cookie_consent=' + encodeURIComponent(value) + '; path=/; max-age=' + (60 * 60 * 24 * 365) + '; samesite=Lax<?= guest_cookie_domain() ? '; domain=' . guest_cookie_domain() : '' ?>';
                banner.classList.add('hidden');
            }

            banner.addEventListener('click', function (event) {
                const button = event.target.closest('[data-guest-cookie]');
                if (!button) return;
                persistConsent(button.getAttribute('data-guest-cookie') || 'essential');
            });
        })();
    </script>
</body>
</html>
