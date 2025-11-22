<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Location d\'objets')</title>

    <!-- Favicon -->
    <link rel="icon" type="image/png" href="{{ asset('images/toutelocationicone.png') }}">
    <link rel="shortcut icon" type="image/png" href="{{ asset('images/toutelocationicone.png') }}">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, 'Helvetica Neue', Arial, sans-serif;
            color: #2d3748;
            background: #f7fafc;
            line-height: 1.6;
        }
        .header {
            background: #ffffff;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            padding: 1rem 0;
            position: sticky;
            top: 0;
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
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 2rem 1.5rem;
        }
        .footer {
            background: #1a202c;
            color: #e2e8f0;
            padding: 4rem 0 2rem;
            margin-top: 6rem;
            position: relative;
        }
        .footer::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 1px;
            background: rgba(215, 21, 20, 0.3);
        }
        .footer-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 1.5rem;
        }
        .footer-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 3rem;
            margin-bottom: 3rem;
        }
        .footer-section h3 {
            color: white;
            font-size: 1.25rem;
            font-weight: 600;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .footer-section h3 i {
            color: #d71514;
        }
        .footer-section p {
            color: #cbd5e0;
            line-height: 1.8;
            margin-bottom: 1rem;
        }
        .footer-links {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        .footer-links li {
            margin-bottom: 0.75rem;
        }
        .footer-links a {
            color: #cbd5e0;
            text-decoration: none;
            transition: all 0.3s ease;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
        }
        .footer-links a:hover {
            color: #d71514;
            transform: translateX(5px);
        }
        .footer-links a i {
            font-size: 0.75rem;
            color: #d71514;
        }
        .footer-contact-item {
            display: flex;
            align-items: start;
            gap: 1rem;
            margin-bottom: 1rem;
            color: #cbd5e0;
        }
        .footer-contact-item i {
            color: #d71514;
            margin-top: 0.25rem;
            min-width: 20px;
        }
        .footer-social {
            display: flex;
            gap: 1rem;
            margin-top: 1.5rem;
        }
        .footer-social a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            background: rgba(215, 21, 20, 0.1);
            border: 1px solid rgba(215, 21, 20, 0.2);
            border-radius: 50%;
            color: #cbd5e0;
            text-decoration: none;
            transition: all 0.3s ease;
        }
        .footer-social a:hover {
            background: #d71514;
            border-color: #d71514;
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 4px 12px rgba(215, 21, 20, 0.3);
        }
        .footer-bottom {
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            padding-top: 2rem;
            text-align: center;
            color: #a0aec0;
            font-size: 0.875rem;
        }
        .footer-logo {
            font-size: 1.5rem;
            font-weight: 700;
            color: #d71514;
            margin-bottom: 1rem;
            display: inline-block;
        }
        @media (max-width: 768px) {
            .footer {
                padding: 3rem 0 1.5rem;
                margin-top: 4rem;
            }
            .footer-grid {
                grid-template-columns: 1fr;
                gap: 2rem;
            }
            .footer-social {
                justify-content: center;
            }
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
        .btn-secondary {
            background: #e2e8f0;
            color: #2d3748;
        }
        .btn-secondary:hover {
            background: #cbd5e0;
        }
        .alert {
            padding: 1rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
        }
        .alert-success {
            background: #c6f6d5;
            color: #22543d;
            border-left: 4px solid #38a169;
        }
        .alert-danger {
            background: #fed7d7;
            color: #742a2a;
            border-left: 4px solid #e53e3e;
        }
        .form-group {
            margin-bottom: 1.25rem;
        }
        .form-label {
            display: block;
            margin-bottom: 0.5rem;
            font-weight: 500;
            color: #4a5568;
        }
        .form-control {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.2s;
        }
        .form-control:focus {
            outline: none;
            border-color: #4a5568;
            box-shadow: 0 0 0 3px rgba(74, 85, 104, 0.1);
        }
        .text-danger {
            color: #e53e3e;
            font-size: 0.875rem;
            margin-top: 0.25rem;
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
        }
    </style>
    @stack('styles')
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
                    @auth
                        <li>
                            <a href="{{ route('public.user.dashboard') }}" style="display: flex; align-items: center; gap: 0.5rem;">
                                <i class="fas fa-user"></i> Mon espace
                            </a>
                        </li>
                        <li>
                            <form action="{{ route('public.auth.logout') }}" method="POST" style="display: inline; margin: 0;">
                                @csrf
                                <button type="submit" style="background: none; border: none; color: #4a5568; text-decoration: none; font-weight: 500; cursor: pointer; font-size: 1rem; padding: 0; display: flex; align-items: center; gap: 0.5rem;">
                                    <i class="fas fa-sign-out-alt"></i> Déconnexion
                                </button>
                            </form>
                        </li>
                    @else
                        <li><a href="{{ route('public.auth.login') }}">Connexion</a></li>
                        <li><a href="{{ route('public.auth.register') }}" class="btn btn-primary" style="padding: 0.5rem 1rem; margin: 0; color: white;">Inscription</a></li>
                    @endauth
                </ul>
            </nav>
        </div>
    </header>

    <main>
        @yield('content')
    </main>

    <footer class="footer">
        <div class="footer-content">
            <div class="footer-grid">
                <div class="footer-section">
                    <h3>
                        <img src="{{ asset('images/toutelocation.png') }}" alt="Toute Location" style="height: 40px; width: auto; margin-bottom: 0.5rem; display: block;">
                    </h3>
                    <p>Votre plateforme de confiance pour la location d'objets du quotidien. Trouvez ce dont vous avez besoin, quand vous en avez besoin.</p>
                    <div class="footer-social">
                        <a href="#" aria-label="Facebook"><i class="fab fa-facebook-f"></i></a>
                        <a href="#" aria-label="Twitter"><i class="fab fa-twitter"></i></a>
                        <a href="#" aria-label="Instagram"><i class="fab fa-instagram"></i></a>
                        <a href="#" aria-label="LinkedIn"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>

                <div class="footer-section">
                    <h3><i class="fas fa-link"></i> Liens rapides</h3>
                    <ul class="footer-links">
                        <li><a href="{{ route('public.objets.index') }}"><i class="fas fa-chevron-right"></i> Catalogue</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Comment ça marche</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Devenir loueur</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> FAQ</a></li>
                        <li><a href="#"><i class="fas fa-chevron-right"></i> Conditions d'utilisation</a></li>
                    </ul>
                </div>

                <div class="footer-section">
                    <h3><i class="fas fa-headset"></i> Contact</h3>
                    <div class="footer-contact-item">
                        <i class="fas fa-map-marker-alt"></i>
                        <div>
                            <strong>Adresse</strong><br>
                            Abidjan, Côte d'Ivoire
                        </div>
                    </div>
                    <div class="footer-contact-item">
                        <i class="fas fa-phone"></i>
                        <div>
                            <strong>Téléphone</strong><br>
                            <a href="tel:+225000000000" style="color: #cbd5e0; text-decoration: none;">+225 00 00 00 00</a>
                        </div>
                    </div>
                    <div class="footer-contact-item">
                        <i class="fas fa-envelope"></i>
                        <div>
                            <strong>Email</strong><br>
                            <a href="mailto:contact@toutelocation.ci" style="color: #cbd5e0; text-decoration: none;">contact@toutelocation.ci</a>
                        </div>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }}
                    <img src="{{ asset('images/toutelocation.png') }}" alt="Toute Location" style="height: 20px; width: auto; vertical-align: middle; margin: 0 0.25rem;">
                    Tous droits réservés.</p>
            </div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>

