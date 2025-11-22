@extends('public.layouts.app')

@section('title', 'Contactez-nous')

@push('styles')
<style>
    .contact-hero {
        background: #d71514;
        color: white;
        padding: 2.5rem 0;
        margin-bottom: 2rem;
        text-align: center;
    }
    .contact-hero h1 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 0.75rem;
    }
    .contact-hero p {
        font-size: 1rem;
        opacity: 0.95;
    }
    .contact-container {
        max-width: 1200px;
        margin: 0 auto;
        padding: 0 1.5rem;
    }
    .contact-grid {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 2rem;
        margin-bottom: 2rem;
    }
    .contact-info {
        background: white;
        padding: 1.75rem;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        border: 1px solid #f0f0f0;
    }
    .contact-info h2 {
        font-size: 1.5rem;
        color: #1a202c;
        margin-bottom: 1.25rem;
        font-weight: 600;
    }
    .contact-item {
        display: flex;
        align-items: start;
        gap: 1rem;
        margin-bottom: 1.5rem;
        padding-bottom: 1.5rem;
        border-bottom: 1px solid #e2e8f0;
    }
    .contact-item:last-child {
        border-bottom: none;
        margin-bottom: 0;
        padding-bottom: 0;
    }
    .contact-icon {
        width: 42px;
        height: 42px;
        background: #d71514;
        color: white;
        border-radius: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }
    .contact-details h3 {
        font-size: 1rem;
        color: #1a202c;
        margin-bottom: 0.375rem;
        font-weight: 600;
    }
    .contact-details p,
    .contact-details a {
        color: #718096;
        text-decoration: none;
        line-height: 1.5;
        font-size: 0.9375rem;
    }
    .contact-details a:hover {
        color: #d71514;
    }
    .contact-form {
        background: white;
        padding: 1.75rem;
        border-radius: 12px;
        box-shadow: 0 2px 12px rgba(0,0,0,0.08);
        border: 1px solid #f0f0f0;
    }
    .contact-form h2 {
        font-size: 1.5rem;
        color: #1a202c;
        margin-bottom: 1.25rem;
        font-weight: 600;
    }
    .form-row {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 1rem;
    }
    @media (max-width: 968px) {
        .contact-grid {
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }
        .form-row {
            grid-template-columns: 1fr;
        }
    }
    @media (max-width: 768px) {
        .contact-hero {
            padding: 2rem 0;
        }
        .contact-hero h1 {
            font-size: 1.75rem;
        }
        .contact-hero p {
            font-size: 0.9375rem;
        }
        .contact-info,
        .contact-form {
            padding: 1.5rem;
        }
        .contact-info h2,
        .contact-form h2 {
            font-size: 1.25rem;
        }
    }
</style>
@endpush

@section('content')
<div class="contact-hero">
    <div class="contact-container">
        <h1>Contactez-nous</h1>
        <p>Nous sommes là pour répondre à toutes vos questions</p>
    </div>
</div>

<div class="container">
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="contact-grid">
        <!-- Informations de contact -->
        <div class="contact-info">
            <h2>Nos coordonnées</h2>
            
            <div class="contact-item">
                <div class="contact-icon">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <div class="contact-details">
                    <h3>Adresse</h3>
                    <p>Abidjan, Côte d'Ivoire</p>
                </div>
            </div>

            <div class="contact-item">
                <div class="contact-icon">
                    <i class="fas fa-phone"></i>
                </div>
                <div class="contact-details">
                    <h3>Téléphone</h3>
                    <a href="tel:+225000000000">+225 00 00 00 00</a>
                </div>
            </div>

            <div class="contact-item">
                <div class="contact-icon">
                    <i class="fas fa-envelope"></i>
                </div>
                <div class="contact-details">
                    <h3>Email</h3>
                    <a href="mailto:contact@toutelocation.ci">contact@toutelocation.ci</a>
                </div>
            </div>

            <div class="contact-item">
                <div class="contact-icon">
                    <i class="fas fa-clock"></i>
                </div>
                <div class="contact-details">
                    <h3>Horaires</h3>
                    <p>Lundi - Vendredi : 8h00 - 18h00<br>
                    Samedi : 9h00 - 13h00</p>
                </div>
            </div>
        </div>

        <!-- Formulaire de contact -->
        <div class="contact-form">
            <h2>Envoyez-nous un message</h2>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul style="margin: 0; padding-left: 1.5rem;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('public.contact.send') }}">
                @csrf

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label">Nom *</label>
                        <input type="text"
                               name="nom"
                               class="form-control @error('nom') is-invalid @enderror"
                               value="{{ old('nom') }}"
                               required
                               autofocus>
                        @error('nom')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group">
                        <label class="form-label">Email *</label>
                        <input type="email"
                               name="email"
                               class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email') }}"
                               required>
                        @error('email')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Téléphone</label>
                    <input type="tel"
                           name="telephone"
                           class="form-control @error('telephone') is-invalid @enderror"
                           value="{{ old('telephone') }}">
                    @error('telephone')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Sujet *</label>
                    <input type="text"
                           name="sujet"
                           class="form-control @error('sujet') is-invalid @enderror"
                           value="{{ old('sujet') }}"
                           required>
                    @error('sujet')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Message *</label>
                    <textarea name="message"
                              class="form-control @error('message') is-invalid @enderror"
                              rows="5"
                              required>{{ old('message') }}</textarea>
                    @error('message')
                        <div class="text-danger">{{ $message }}</div>
                    @enderror
                </div>

                <button type="submit" class="btn btn-primary" style="width: 100%; padding: 0.75rem; font-size: 1rem;">
                    <i class="fas fa-paper-plane"></i> Envoyer le message
                </button>
            </form>
        </div>
    </div>
</div>
@endsection

