<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Connexion</title>
    <link rel="icon" type="image/png" href="{{ asset('images/toutelocationicone.png') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, sans-serif;
            background: #f5f7fa;
            min-height: 100vh;
            padding: 20px;
            padding-top: 90px;
        }
        .header {
            background: #ffffff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            padding: 1rem 0;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            z-index: 100;
        }
        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .logo {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            text-decoration: none;
            font-size: 1.5rem;
            font-weight: 700;
            color: #2d3748;
        }
        .logo img {
            height: 50px;
            width: auto;
            object-fit: contain;
        }
        .nav-links {
            display: flex;
            gap: 2rem;
            list-style: none;
            align-items: flex-end;
        }
        .nav-links a {
            color: #4a5568;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.2s;
        }
        .nav-links a:hover {
            color: #2d3748;
        }
        .btn {
            display: inline-block;
            padding: 0.75rem 1.5rem;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.2s;
            border: none;
            cursor: pointer;
            font-size: 1rem;
        }
        .btn-primary {
            background: #d71514;
            color: white;
            box-shadow: 0 4px 15px rgba(215, 21, 20, 0.3);
        }
        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(215, 21, 20, 0.4);
            background: #b81211;
        }
        .nav-dropdown {
            position: relative;
        }
        .nav-dropdown:hover .dropdown-menu,
        .nav-dropdown:focus-within .dropdown-menu {
            display: block;
        }
        .dropdown-menu {
            position: absolute;
            top: 100%;
            right: 0;
            background: white;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            border-radius: 8px;
            padding: 0.5rem 0;
            margin-top: 0.5rem;
            min-width: 200px;
            list-style: none;
            z-index: 1000;
            display: none;
        }
        .dropdown-menu li {
            margin: 0;
        }
        .dropdown-menu a {
            display: block;
            padding: 0.75rem 1.25rem;
            color: #4a5568;
            text-decoration: none;
            transition: background 0.2s;
        }
        .dropdown-menu a:hover {
            background: #f7fafc;
            color: #2d3748;
        }
        .dropdown-menu a i {
            margin-right: 0.5rem;
            color: #d71514;
        }
        @media (max-width: 768px) {
            .nav-links {
                gap: 1rem;
                font-size: 0.9rem;
            }
            .header-content {
                flex-direction: column;
                gap: 1rem;
            }
            .dropdown-menu {
                right: auto;
                left: 0;
            }
        }
        .container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            padding: 24px;
            width: 100%;
            max-width: 420px;
            margin: 0 auto;
        }
        h1 {
            color: #2d3748;
            margin-bottom: 8px;
            font-size: 28px;
            font-weight: 600;
        }
        .subtitle {
            color: #718096;
            margin-bottom: 30px;
            font-size: 14px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            color: #4a5568;
            font-size: 14px;
            font-weight: 500;
            margin-bottom: 8px;
        }
        input[type="email"],
        input[type="password"] {
            width: 100%;
            padding: 12px 16px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.2s;
            background: #fff;
        }
        input[type="email"]:focus,
        input[type="password"]:focus {
            outline: none;
            border-color: #d71514;
            box-shadow: 0 0 0 3px rgba(215, 21, 20, 0.1);
        }
        .checkbox-group {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
        }
        .checkbox-group label {
            margin: 0;
            cursor: pointer;
            font-weight: 400;
        }
        button {
            width: 100%;
            padding: 12px;
            background: #d71514;
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            margin-top: 10px;
        }
        button:hover {
            background: #b81211;
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(215, 21, 20, 0.3);
        }
        button:active {
            transform: translateY(0);
        }
        .error {
            color: #e53e3e;
            font-size: 13px;
            margin-top: 6px;
        }
        .alert {
            background: #fed7d7;
            color: #c53030;
            padding: 12px 16px;
            margin-bottom: 24px;
            border-radius: 8px;
            border-left: 4px solid #e53e3e;
            font-size: 14px;
        }
        .link {
            text-align: center;
            margin-top: 24px;
            padding-top: 24px;
            border-top: 1px solid #e2e8f0;
        }
        .link a {
            color: #d71514;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
        }
        .link a:hover {
            text-decoration: underline;
        }
        .logo-container {
            text-align: center;
            margin-bottom: 2rem;
        }
        .logo-container img {
            height: 60px;
            width: auto;
            object-fit: contain;
        }
        /* Modal styles */
        .modal-overlay {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: rgba(0, 0, 0, 0.5);
            z-index: 2000;
            align-items: center;
            justify-content: center;
        }
        .modal-overlay.active {
            display: flex;
        }
        .modal-content {
            background: white;
            border-radius: 12px;
            padding: 2rem;
            max-width: 400px;
            width: 90%;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            animation: modalFadeIn 0.3s ease;
            position: relative;
        }
        @keyframes modalFadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .modal-header {
            text-align: center;
            margin-bottom: 1.5rem;
        }
        .modal-header h3 {
            font-size: 1.5rem;
            color: #2d3748;
            margin-bottom: 0.5rem;
        }
        .modal-header p {
            color: #718096;
            font-size: 0.9rem;
        }
        .modal-options {
            display: flex;
            flex-direction: column;
            gap: 1rem;
        }
        .modal-option {
            display: flex;
            align-items: center;
            padding: 1rem 1.25rem;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            text-decoration: none;
            color: #4a5568;
            transition: all 0.2s;
            cursor: pointer;
        }
        .modal-option:hover {
            border-color: #d71514;
            background: #fff5f5;
            color: #2d3748;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(215, 21, 20, 0.15);
        }
        .modal-option i {
            font-size: 1.5rem;
            color: #d71514;
            margin-right: 1rem;
            width: 30px;
        }
        .modal-option-content {
            flex: 1;
        }
        .modal-option-content strong {
            display: block;
            font-size: 1rem;
            margin-bottom: 0.25rem;
        }
        .modal-option-content span {
            font-size: 0.875rem;
            color: #718096;
        }
        .modal-close {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: none;
            border: none;
            font-size: 1.5rem;
            color: #718096;
            cursor: pointer;
            padding: 0.5rem;
            line-height: 1;
            transition: color 0.2s;
        }
        .modal-close:hover {
            color: #2d3748;
        }
        @media (max-width: 768px) {
            .modal-content {
                padding: 1.5rem;
            }
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="header-content">
            <a href="{{ route('public.objets.index') }}" class="logo">
                <img src="{{ asset('images/toutelocation.png') }}" alt="Toute Location">
            </a>
            <nav>
                <ul class="nav-links">
                    <li><a href="{{ route('public.objets.index') }}">Catalogue</a></li>
                    <li><a href="{{ route('public.contact.index') }}">Contact</a></li>
                    @guest
                        <li><a href="#" onclick="event.preventDefault(); openLoginModal();" style="cursor: pointer;">Connexion</a></li>
                        <li class="nav-dropdown">
                            <a href="#" class="btn btn-primary" style="padding: 0.5rem 1rem; margin: 0; color: white; display: flex; align-items: center; gap: 0.5rem;">
                                <i class="fas fa-user-plus"></i> S'inscrire
                                <i class="fas fa-chevron-down" style="font-size: 0.75rem; margin-left: 0.25rem;"></i>
                            </a>
                            <ul class="dropdown-menu">
                                <li>
                                    <a href="{{ route('public.auth.register') }}">
                                        <i class="fas fa-shopping-cart"></i> Comme client
                                    </a>
                                </li>
                                <li>
                                    <a href="{{ route('admin.register') }}">
                                        <i class="fas fa-store"></i> Comme loueur
                                    </a>
                                </li>
                            </ul>
                        </li>
                    @else
                        <li>
                            <a href="{{ route('public.user.dashboard') }}" style="display: flex; align-items: center; gap: 0.5rem;">
                                <i class="fas fa-user"></i> Mon espace
                            </a>
                        </li>
                    @endguest
                </ul>
            </nav>
        </div>
    </header>

    <div class="container">
        <h1>Connexion</h1>
        <p class="subtitle">Accédez à votre espace administrateur</p>

        @if ($errors->any())
            <div class="alert">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.login') }}">
            @csrf
            
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus>
                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="password">Mot de passe</label>
                <input type="password" id="password" name="password" required>
                @error('password')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <div class="checkbox-group">
                    <input type="checkbox" id="remember" name="remember">
                    <label for="remember">Se souvenir de moi</label>
                </div>
            </div>

            <button type="submit">Se connecter</button>
        </form>

        <div class="link">
            <a href="{{ route('admin.register') }}">Pas encore de compte ? S'inscrire</a>
        </div>
    </div>

    <!-- Modal de sélection du type de connexion -->
    <div id="loginModal" class="modal-overlay" onclick="if(event.target === this) closeLoginModal();">
        <div class="modal-content">
            <button class="modal-close" onclick="closeLoginModal();">&times;</button>
            <div class="modal-header">
                <h3><i class="fas fa-sign-in-alt"></i> Se connecter</h3>
                <p>Choisissez votre type de compte</p>
            </div>
            <div class="modal-options">
                <a href="{{ route('public.auth.login') }}" class="modal-option">
                    <i class="fas fa-shopping-cart"></i>
                    <div class="modal-option-content">
                        <strong>Comme client</strong>
                        <span>Accéder à vos réservations</span>
                    </div>
                    <i class="fas fa-chevron-right" style="font-size: 1rem; color: #cbd5e0;"></i>
                </a>
                <a href="{{ route('admin.login') }}" class="modal-option">
                    <i class="fas fa-store"></i>
                    <div class="modal-option-content">
                        <strong>Comme loueur</strong>
                        <span>Gérer vos objets et réservations</span>
                    </div>
                    <i class="fas fa-chevron-right" style="font-size: 1rem; color: #cbd5e0;"></i>
                </a>
            </div>
        </div>
    </div>

    <script>
        function openLoginModal() {
            document.getElementById('loginModal').classList.add('active');
            document.body.style.overflow = 'hidden';
        }

        function closeLoginModal() {
            document.getElementById('loginModal').classList.remove('active');
            document.body.style.overflow = '';
        }

        // Fermer le modal avec la touche Escape
        document.addEventListener('keydown', function(e) {
            if (e.key === 'Escape') {
                closeLoginModal();
            }
        });
    </script>
</body>
</html>
