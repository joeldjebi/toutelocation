<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Inscription</title>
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
            max-width: 600px;
            margin: 0 auto;
        }
        h1 {
            color: #2d3748;
            margin-bottom: 4px;
            font-size: 22px;
            font-weight: 600;
        }
        .subtitle {
            color: #718096;
            margin-bottom: 20px;
            font-size: 13px;
        }
        .form-group {
            margin-bottom: 14px;
        }
        label {
            display: block;
            color: #4a5568;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 5px;
        }
        input[type="text"],
        input[type="email"],
        input[type="password"],
        textarea,
        select {
            width: 100%;
            padding: 8px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 6px;
            font-size: 13px;
            transition: all 0.2s;
            background: #fff;
            font-family: inherit;
        }
        textarea {
            resize: vertical;
            min-height: 60px;
        }
        input[type="text"]:focus,
        input[type="email"]:focus,
        input[type="password"]:focus,
        textarea:focus,
        select:focus {
            outline: none;
            border-color: #d71514;
            box-shadow: 0 0 0 3px rgba(215, 21, 20, 0.1);
        }
        .row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 14px;
        }
        @media (max-width: 640px) {
            .row {
                grid-template-columns: 1fr;
            }
        }
        button {
            width: 100%;
            padding: 10px;
            background: #d71514;
            color: white;
            border: none;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
            cursor: pointer;
            transition: all 0.2s;
            margin-top: 8px;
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
            font-size: 12px;
            margin-top: 4px;
        }
        .alert {
            background: #fed7d7;
            color: #c53030;
            padding: 10px 12px;
            margin-bottom: 18px;
            border-radius: 6px;
            border-left: 4px solid #e53e3e;
            font-size: 13px;
        }
        .link {
            text-align: center;
            margin-top: 18px;
            padding-top: 18px;
            border-top: 1px solid #e2e8f0;
        }
        .link a {
            color: #d71514;
            text-decoration: none;
            font-size: 13px;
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
                        <li><a href="{{ route('public.auth.login') }}">Connexion</a></li>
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
        <h1>Inscription</h1>
        <p class="subtitle">Créez votre compte loueur</p>

        @if ($errors->any())
            <div class="alert">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif

        <form method="POST" action="{{ route('admin.register') }}">
            @csrf

            <div class="row">
                <div class="form-group">
                    <label for="nom">Nom *</label>
                    <input type="text" id="nom" name="nom" value="{{ old('nom') }}" required>
                    @error('nom')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="prenoms">Prénoms *</label>
                    <input type="text" id="prenoms" name="prenoms" value="{{ old('prenoms') }}" required>
                    @error('prenoms')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-group">
                <label for="email">Email *</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required>
                @error('email')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="mobile">Téléphone mobile *</label>
                <input type="text" id="mobile" name="mobile" value="{{ old('mobile') }}" required>
                @error('mobile')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="nom_structure">Nom de la structure *</label>
                <input type="text" id="nom_structure" name="nom_structure" value="{{ old('nom_structure') }}" required>
                @error('nom_structure')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="adresse">Adresse *</label>
                <textarea id="adresse" name="adresse" rows="3" required>{{ old('adresse') }}</textarea>
                @error('adresse')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group" id="ville-commune-wrapper" data-communes-url="{{ url('objets/villes') }}">
                <label for="ville_id">Ville</label>
                <select id="ville_id" name="ville_id">
                    <option value="">— Choisir une ville —</option>
                    @foreach($villes as $ville)
                        <option value="{{ $ville->id }}" {{ old('ville_id') == $ville->id ? 'selected' : '' }}>
                            {{ $ville->nom }}
                        </option>
                    @endforeach
                </select>
                @error('ville_id')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group" id="commune-wrapper" style="{{ old('ville_id') ? '' : 'display: none;' }}">
                <label for="commune_id">Commune</label>
                <select id="commune_id" name="commune_id">
                    <option value="">— Choisir une commune —</option>
                    @if(old('ville_id'))
                        @php
                            $communesOld = \App\Models\Commune::where('ville_id', old('ville_id'))->orderBy('nom')->get();
                        @endphp
                        @foreach($communesOld as $commune)
                            <option value="{{ $commune->id }}" {{ old('commune_id') == $commune->id ? 'selected' : '' }}>
                                {{ $commune->nom }}
                            </option>
                        @endforeach
                    @endif
                </select>
                @error('commune_id')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group" style="background: #f7fafc; padding: 1rem; border-radius: 8px; border: 1px solid #e2e8f0;">
                <label for="modele_economique">Modèle économique *</label>
                <select id="modele_economique" name="modele_economique" required>
                    <option value="commission_prepayee" {{ old('modele_economique', 'commission_prepayee') == 'commission_prepayee' ? 'selected' : '' }}>
                        Commission prépayée – Vous rechargez votre balance, une commission est déduite à chaque réservation confirmée
                    </option>
                    <option value="paiement_client" {{ old('modele_economique') == 'paiement_client' ? 'selected' : '' }}>
                        Paiement client – Le client paie via lien Jeko (location + caution), vous êtes crédité à la clôture
                    </option>
                </select>
                @error('modele_economique')
                    <div class="error">{{ $message }}</div>
                @enderror
            </div>

            <div class="row">
                <div class="form-group">
                    <label for="password">Mot de passe *</label>
                    <input type="password" id="password" name="password" required>
                    @error('password')
                        <div class="error">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="password_confirmation">Confirmer le mot de passe *</label>
                    <input type="password" id="password_confirmation" name="password_confirmation" required>
                </div>
            </div>

            <button type="submit">S'inscrire</button>
        </form>

        <div class="link">
            <a href="{{ route('admin.login') }}">Déjà un compte ? Se connecter</a>
        </div>
    </div>

    <script>
    (function() {
        var villeSelect = document.getElementById('ville_id');
        var communeSelect = document.getElementById('commune_id');
        var communeWrapper = document.getElementById('commune-wrapper');
        var baseUrl = document.getElementById('ville-commune-wrapper').getAttribute('data-communes-url');

        if (!villeSelect || !communeSelect) return;

        villeSelect.addEventListener('change', function() {
            var villeId = this.value;
            communeSelect.innerHTML = '<option value="">— Choisir une commune —</option>';
            communeSelect.disabled = true;

            if (!villeId) {
                communeWrapper.style.display = 'none';
                return;
            }

            communeWrapper.style.display = 'block';
            fetch(baseUrl + '/' + villeId + '/communes', {
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
            })
                .then(function(r) { return r.json(); })
                .then(function(communes) {
                    communes.forEach(function(c) {
                        var opt = document.createElement('option');
                        opt.value = c.id;
                        opt.textContent = c.nom;
                        communeSelect.appendChild(opt);
                    });
                    communeSelect.disabled = false;
                })
                .catch(function() {
                    communeSelect.disabled = false;
                });
        });
    })();
    </script>
</body>
</html>
