<x-layout title="Aanvraag beoordelen">
    <x-page-heading title="Aanvraag #{{ $toeslagRequest->id }}" intro="Beoordeel deze interne oefenaanvraag. Deel alleen informatie die de burger mag zien." label="Medewerker" />

    <section class="section">
        <div class="container detail-grid">
            <div>
                @if(session('success'))
                    <div class="flash flash-success">{{ session('success') }}</div>
                @endif

                @if($errors->any())
                    <div class="flash flash-error"><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
                @endif

                <div class="card detail-card">
                    <span class="status-badge status-{{ $toeslagRequest->status }}">{{ $toeslagRequest->statusLabel() }}</span>
                    <h2>{{ config("toeslagen.allowances.{$toeslagRequest->allowance_slug}.name") }}</h2>
                    <dl>
                        <dt>Burger</dt><dd>{{ $toeslagRequest->user->name }}</dd>
                        <dt>Contact</dt><dd>{{ $toeslagRequest->user->email }}</dd>
                        <dt>Toeslagjaar</dt><dd>{{ $toeslagRequest->benefit_year }}</dd>
                        <dt>Indicatief bedrag</dt><dd>@if($toeslagRequest->estimated_monthly_amount !== null)€ {{ number_format((float) $toeslagRequest->estimated_monthly_amount, 2, ',', '.') }} per maand @else Geen betrouwbaar bedrag beschikbaar. @endif</dd>
                        <dt>Beoordeling berekening</dt><dd>{{ str_replace('_', ' ', $toeslagRequest->eligibility_status ?? 'onbekend') }}</dd>
                        <dt>Ingediend</dt><dd>{{ $toeslagRequest->submitted_at?->format('d-m-Y H:i') }}</dd>
                        <dt>Opmerking</dt><dd>{{ data_get($toeslagRequest->data, 'notes') ?: 'Geen opmerking toegevoegd.' }}</dd>
                    </dl>
                </div>

                <section class="message-section">
                    <h2>Communicatie</h2>
                    @forelse($toeslagRequest->messages as $message)
                        <article class="message-card {{ $message->sender?->isMedewerker() ? 'message-staff' : 'message-user' }}">
                            <div><strong>{{ $message->sender?->isMedewerker() ? 'Medewerker' : 'Burger' }}</strong><span>{{ $message->created_at->format('d-m-Y H:i') }}</span></div>
                            <p>{{ $message->body }}</p>
                        </article>
                    @empty
                        <p class="small">Er zijn nog geen berichten.</p>
                    @endforelse
                </section>
            </div>

            <aside class="detail-sidebar">
                @can('review', $toeslagRequest)
                    <div class="card form-card compact-form">
                        <h2>Status wijzigen</h2>
                        <form class="form-grid" method="POST" action="{{ route('medewerker.aanvragen.update', $toeslagRequest) }}">
                            @csrf
                            @method('PUT')
                            <label>Nieuwe status
                                <select name="status" required>
                                    <option value="">Kies een volgende status</option>
                                    @foreach($statuses as $key => $label)
                                        @if($toeslagRequest->canTransitionTo($key))
                                            <option value="{{ $key }}">{{ $label }}</option>
                                        @endif
                                    @endforeach
                                </select>
                            </label>
                            <label>Toelichting<textarea name="review_note" rows="5" maxlength="4000" placeholder="Verplicht bij informatie opvragen, goedkeuren of afwijzen."></textarea></label>
                            <button class="button button-primary" type="submit">Status opslaan</button>
                        </form>
                    </div>

                    @if($toeslagRequest->canTransitionTo(\App\Models\ToeslagRequest::STATUS_AANVULLENDE_INFORMATIE))
                        <div class="card form-card compact-form">
                            <h2>Informatie opvragen</h2>
                            <form class="form-grid" method="POST" action="{{ route('medewerker.aanvragen.informatie.store', $toeslagRequest) }}">
                                @csrf
                                <label>Vraag aan de burger<textarea name="body" rows="5" maxlength="4000" required></textarea></label>
                                <button class="button button-secondary" type="submit">Verzoek versturen</button>
                            </form>
                        </div>
                    @endif
                @else
                    <x-notice title="Aanvraag niet wijzigbaar"><p>Deze aanvraag wacht op een reactie van de burger of heeft een definitieve interne status.</p></x-notice>
                @endcan
            </aside>
        </div>
    </section>
</x-layout>
