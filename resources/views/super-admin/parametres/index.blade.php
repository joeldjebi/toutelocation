@include('super-admin.layouts.header')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h1 class="h3 mb-0 text-gray-800"><i class="fas fa-cog"></i> Paramètres</h1>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show" role="alert">
        {{ session('success') }}
        <button type="button" class="close" data-dismiss="alert" aria-label="Close">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

<div class="row">
    <div class="col-md-8">
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Paramètres de la plateforme</h6>
            </div>
            <div class="card-body">
                <form method="POST" action="{{ route('super-admin.parametres.update') }}">
                    @csrf
                    @method('PATCH')

                    <div class="form-group">
                        <label for="min_balance_for_listing"><strong>Solde minimum pour publier un objet</strong></label>
                        <div class="input-group">
                            <input type="number"
                                   class="form-control"
                                   id="min_balance_for_listing"
                                   name="min_balance_for_listing"
                                   value="{{ $settings['min_balance_for_listing'] }}"
                                   min="0"
                                   step="0.01">
                            <div class="input-group-append">
                                <span class="input-group-text">XOF</span>
                            </div>
                        </div>
                        <small class="form-text text-muted">Montant minimum que doit avoir un loueur pour pouvoir publier un objet</small>
                    </div>

                    <div class="form-group">
                        <label for="reservation_deduction_percent"><strong>Pourcentage de déduction par réservation</strong></label>
                        <div class="input-group">
                            <input type="number"
                                   class="form-control"
                                   id="reservation_deduction_percent"
                                   name="reservation_deduction_percent"
                                   value="{{ $settings['reservation_deduction_percent'] }}"
                                   min="0"
                                   max="100"
                                   step="0.01">
                            <div class="input-group-append">
                                <span class="input-group-text">%</span>
                            </div>
                        </div>
                        <small class="form-text text-muted">Modèle 1 – Pourcentage déduit de la balance du loueur à la confirmation</small>
                    </div>

                    <hr class="my-4">
                    <h6 class="text-primary mb-3"><i class="fas fa-credit-card"></i> Modèle 2 – Paiement client</h6>

                    <div class="form-group">
                        <label for="delai_paiement_jours"><strong>Délai de paiement (jours)</strong></label>
                        <input type="number"
                               class="form-control"
                               id="delai_paiement_jours"
                               name="delai_paiement_jours"
                               value="{{ $settings['delai_paiement_jours'] }}"
                               min="1"
                               max="90">
                        <small class="form-text text-muted">Délai accordé au client pour payer via le lien Jeko</small>
                    </div>

                    <div class="form-group">
                        <label><strong>Commission modèle 2</strong></label>
                        <div class="row">
                            <div class="col-md-4">
                                <select name="commission_model2_type" class="form-control">
                                    <option value="percent" {{ ($settings['commission_model2_type'] ?? 'percent') == 'percent' ? 'selected' : '' }}>Pourcentage</option>
                                    <option value="montant" {{ ($settings['commission_model2_type'] ?? '') == 'montant' ? 'selected' : '' }}>Montant fixe</option>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <div class="input-group">
                                    <input type="number"
                                           class="form-control"
                                           name="commission_model2_valeur"
                                           value="{{ $settings['commission_model2_valeur'] }}"
                                           min="0"
                                           step="0.01">
                                    <div class="input-group-append">
                                        <span class="input-group-text" id="commission_suffix">%</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <small class="form-text text-muted">Commission prélevée à la clôture (revient à la plateforme)</small>
                    </div>

                    <hr class="my-4">
                    <h6 class="text-primary mb-3"><i class="fas fa-user-cog"></i> Profil propriétaire</h6>
                    <div class="form-group">
                        <div class="custom-control custom-checkbox">
                            <input type="checkbox"
                                   class="custom-control-input"
                                   id="proprietaire_peut_changer_modele_economique"
                                   name="proprietaire_peut_changer_modele_economique"
                                   value="1"
                                   {{ ($settings['proprietaire_peut_changer_modele_economique'] ?? false) ? 'checked' : '' }}>
                            <label class="custom-control-label" for="proprietaire_peut_changer_modele_economique">
                                Autoriser les propriétaires à changer leur modèle économique depuis leur profil (Mon profil)
                            </label>
                        </div>
                        <small class="form-text text-muted">Si coché, les utilisateurs qui sont aussi propriétaires pourront voir et modifier leur modèle (Commission prépayée / Paiement client) sur la page Mon profil.</small>
                    </div>

                    <hr class="my-4">
                    <h6 class="text-primary mb-3"><i class="fas fa-list-alt"></i> Modèles économiques (libellés & explications)</h6>
                    <p class="small text-muted mb-3">Ces textes s'affichent dans les profils (Admin et Utilisateur) quand un modèle est sélectionné.</p>

                    @foreach(($modelesEconomiques ?? collect()) as $m)
                        <div class="border rounded p-3 mb-3">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <strong>{{ $m->code }}</strong>
                                <div class="custom-control custom-switch">
                                    <input type="checkbox"
                                           class="custom-control-input"
                                           id="modele_actif_{{ $m->id }}"
                                           name="modeles_economiques[{{ $m->code }}][actif]"
                                           value="1"
                                           {{ $m->actif ? 'checked' : '' }}>
                                    <label class="custom-control-label" for="modele_actif_{{ $m->id }}">Actif</label>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="mb-1"><strong>Nom</strong></label>
                                <input type="text"
                                       class="form-control"
                                       name="modeles_economiques[{{ $m->code }}][nom]"
                                       value="{{ old('modeles_economiques.' . $m->code . '.nom', $m->nom) }}"
                                       required>
                            </div>

                            <div class="form-group">
                                <label class="mb-1"><strong>Explication</strong></label>
                                <textarea class="form-control"
                                          name="modeles_economiques[{{ $m->code }}][description]"
                                          rows="3"
                                          placeholder="Texte affiché sous le sélecteur dans les profils">{{ old('modeles_economiques.' . $m->code . '.description', $m->description) }}</textarea>
                            </div>

                            <div class="form-group mb-0">
                                <label class="mb-1"><strong>Style (optionnel)</strong></label>
                                <select class="form-control"
                                        name="modeles_economiques[{{ $m->code }}][ui_class]">
                                    @php $ui = old('modeles_economiques.' . $m->code . '.ui_class', $m->ui_class); @endphp
                                    <option value="" {{ $ui === null || $ui === '' ? 'selected' : '' }}>Par défaut</option>
                                    <option value="alert-info" {{ $ui === 'alert-info' ? 'selected' : '' }}>Info</option>
                                    <option value="alert-success" {{ $ui === 'alert-success' ? 'selected' : '' }}>Succès</option>
                                    <option value="alert-warning" {{ $ui === 'alert-warning' ? 'selected' : '' }}>Avertissement</option>
                                    <option value="alert-danger" {{ $ui === 'alert-danger' ? 'selected' : '' }}>Danger</option>
                                </select>
                                <small class="form-text text-muted">Correspond à des classes Bootstrap (ex: <code>alert-info</code>).</small>
                            </div>
                        </div>
                    @endforeach

                    <div class="form-group">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save"></i> Enregistrer les paramètres
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">Informations</h6>
            </div>
            <div class="card-body">
                <p class="text-muted">
                    <i class="fas fa-info-circle"></i>
                    Les paramètres modifiés ici affecteront toute la plateforme.
                </p>
                <p class="text-muted">
                    <i class="fas fa-exclamation-triangle"></i>
                    Veillez à bien vérifier les valeurs avant de les enregistrer.
                </p>
            </div>
        </div>
    </div>
</div>

@include('super-admin.layouts.footer')
