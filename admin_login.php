<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Administration | AURA</title>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,600;1,300;1,400;1,600&family=Jost:wght@200;300;400;500&display=swap" rel="stylesheet">
    <style>
    *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

    html, body {
        min-height: 100vh;
        font-family: 'Jost', sans-serif;
        color: #f0e8e4;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #0a0608;
        overflow: hidden;
    }

    /* Fond géométrique sobre */
    .bg {
        position: fixed; inset: 0; z-index: 0;
        background:
            radial-gradient(ellipse at 50% 0%, rgba(163,107,119,0.12) 0%, transparent 60%),
            #0a0608;
    }

    .bg::before {
        content: '';
        position: absolute; top: 50%; left: 50%;
        transform: translate(-50%,-50%);
        width: 700px; height: 700px;
        border-radius: 50%;
        border: 1px solid rgba(163,107,119,0.06);
        animation: rotate 50s linear infinite;
    }

    .bg::after {
        content: '';
        position: absolute; top: 50%; left: 50%;
        transform: translate(-50%,-50%);
        width: 500px; height: 500px;
        border-radius: 50%;
        border: 1px solid rgba(163,107,119,0.08);
        animation: rotate 35s linear infinite reverse;
    }

    @keyframes rotate {
        from { transform: translate(-50%,-50%) rotate(0deg); }
        to   { transform: translate(-50%,-50%) rotate(360deg); }
    }

    .container {
        position: relative; z-index: 10;
        width: 100%; max-width: 400px; padding: 20px;
    }

    .card {
        background: rgba(20,8,12,0.7);
        backdrop-filter: blur(30px);
        border: 1px solid rgba(163,107,119,0.15);
        border-radius: 20px;
        padding: 50px 40px;
        box-shadow: 0 40px 80px rgba(0,0,0,0.6);
        position: relative;
        overflow: hidden;
    }

    /* Reflet haut de la card */
    .card::before {
        content: '';
        position: absolute; top: 0; left: 20%; right: 20%;
        height: 1px;
        background: linear-gradient(90deg, transparent, rgba(196,144,155,0.3), transparent);
    }

    /* Badge admin */
    .admin-badge {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        margin-bottom: 30px;
    }

    .badge-icon {
        width: 40px; height: 40px;
        background: rgba(163,107,119,0.1);
        border: 1px solid rgba(163,107,119,0.2);
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 18px;
    }

    .badge-text {
        font-size: 10px;
        letter-spacing: 3px;
        text-transform: uppercase;
        color: rgba(196,144,155,0.6);
    }

    .card-logo {
        font-family: 'Cormorant Garamond', serif;
        font-size: 42px;
        font-style: italic;
        font-weight: 300;
        color: #f0e8e4;
        text-align: center;
        letter-spacing: 3px;
        margin-bottom: 6px;
        text-shadow: 0 0 40px rgba(163,107,119,0.4);
    }

    .card-sub {
        font-size: 10px;
        letter-spacing: 4px;
        text-transform: uppercase;
        color: rgba(196,144,155,0.5);
        text-align: center;
        margin-bottom: 40px;
    }

    .field { margin-bottom: 30px; position: relative; }

    .field label {
        display: block;
        font-size: 10px; letter-spacing: 3px;
        text-transform: uppercase;
        color: rgba(240,232,228,0.35);
        margin-bottom: 10px;
    }

    .input-wrapper { position: relative; display: flex; align-items: center; }

    .field input {
        width: 100%; background: transparent; border: none;
        border-bottom: 1px solid rgba(163,107,119,0.3);
        padding: 10px 35px 10px 0;
        color: #f0e8e4; font-family: 'Jost', sans-serif;
        font-size: 15px; outline: none; transition: all 0.3s;
    }
    .field input::placeholder { color: rgba(240,232,228,0.18); font-size: 13px; }
    .field input:focus { border-color: rgba(196,144,155,0.7); }

    .field-line {
        position: absolute; bottom: 0; left: 0;
        height: 1px; width: 0;
        background: linear-gradient(90deg, #a36b77, #e8b4be);
        transition: width 0.5s cubic-bezier(0.4,0,0.2,1);
    }
    .field:focus-within .field-line { width: 100%; }

    .toggle-pwd {
        position: absolute; right: 0; top: 50%; transform: translateY(-50%);
        background: none; border: none; cursor: pointer; padding: 5px;
        color: rgba(196,144,155,0.4); transition: color 0.3s;
    }
    .toggle-pwd:hover { color: #c4909b; }
    .toggle-pwd svg { width: 16px; height: 16px; }

    .btn {
        width: 100%; padding: 15px;
        background: transparent; color: #f0e8e4;
        border: 1px solid rgba(163,107,119,0.4);
        font-family: 'Jost', sans-serif;
        font-size: 11px; letter-spacing: 4px;
        text-transform: uppercase; cursor: pointer;
        margin-top: 10px; transition: all 0.4s;
        position: relative; overflow: hidden;
    }
    .btn::before {
        content: ''; position: absolute; inset: 0;
        background: linear-gradient(135deg, #6a2a37, #a36b77);
        transform: translateY(100%);
        transition: transform 0.4s cubic-bezier(0.4,0,0.2,1);
    }
    .btn:hover { border-color: transparent; color: white; box-shadow: 0 10px 30px rgba(163,107,119,0.3); }
    .btn:hover::before { transform: translateY(0); }
    .btn span { position: relative; z-index: 1; }

    .alert {
        padding: 11px 15px; border-radius: 8px;
        margin-bottom: 20px; font-size: 12px; text-align: center;
    }
    .alert-error   { background: rgba(198,40,40,0.12); color: #e57373; border: 1px solid rgba(198,40,40,0.2); }
    .alert-warning { background: rgba(224,123,0,0.12); color: #ffb74d; border: 1px solid rgba(224,123,0,0.2); }

    .back-link {
        display: block; text-align: center;
        margin-top: 25px; font-size: 11px;
        color: rgba(240,232,228,0.25);
        text-decoration: none; letter-spacing: 1px;
        transition: color 0.3s;
    }
    .back-link:hover { color: rgba(240,232,228,0.5); }

    /* Avertissement sécurité */
    .security-note {
        margin-top: 25px; padding: 12px 15px;
        background: rgba(163,107,119,0.05);
        border: 1px solid rgba(163,107,119,0.1);
        border-radius: 8px;
        font-size: 11px;
        color: rgba(240,232,228,0.25);
        text-align: center;
        line-height: 1.6;
    }
    </style>
</head>
<body>

    <div class="bg"></div>

    <div class="container">
        <div class="card">

            <div class="admin-badge">
                <div class="badge-icon">🔐</div>
                <div class="badge-text">Espace Administrateur</div>
            </div>

            <div class="card-logo">Aura</div>
            <div class="card-sub">Accès restreint</div>

            <div id="msg-container">
                <script>
                    const params = new URLSearchParams(window.location.search);
                    const msg = params.get('msg');
                    const container = document.getElementById('msg-container');
                    if (msg === 'identifiants_incorrects') {
                        container.innerHTML = '<div class="alert alert-error">❌ Identifiants incorrects.</div>';
                    } else if (msg === 'acces_refuse') {
                        container.innerHTML = '<div class="alert alert-error">❌ Accès refusé — compte non administrateur.</div>';
                    } else if (msg === 'champs_vides') {
                        container.innerHTML = '<div class="alert alert-warning">⚠️ Veuillez remplir tous les champs.</div>';
                    }
                </script>
            </div>

            <form action="../php/admin_connexion.php" method="POST">
                <div class="field">
                    <label>Adresse e-mail</label>
                    <div class="input-wrapper">
                        <input type="email" name="email" placeholder="admin@aura.fr" required>
                    </div>
                    <div class="field-line"></div>
                </div>
                <div class="field">
                    <label>Mot de passe</label>
                    <div class="input-wrapper">
                        <input type="password" name="mot_de_passe" id="mdp" placeholder="••••••••••••" required>
                        <button type="button" class="toggle-pwd" onclick="togglePwd()">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                            </svg>
                        </button>
                    </div>
                    <div class="field-line"></div>
                </div>
                <button type="submit" class="btn"><span>Accéder au panneau</span></button>
            </form>

            <a href="index.php" class="back-link">← Retour au site</a>

            <div class="security-note">
                🔒 Accès réservé aux administrateurs AURA.<br>
                Toute tentative non autorisée est enregistrée.
            </div>

        </div>
    </div>

    <script>
    function togglePwd() {
        const input = document.getElementById('mdp');
        const btn = input.nextElementSibling;
        const isPassword = input.type === 'password';
        input.type = isPassword ? 'text' : 'password';
        btn.innerHTML = isPassword
            ? `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" width="16" height="16"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/></svg>`
            : `<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor" width="16" height="16"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>`;
    }
    </script>

</body>
</html>