@extends('layouts.app')
@section('title', __('Profile').' - '.config('app.name'))

@section('content')
    <div class="mx-auto mt-8 sm:mt-12 px-4 sm:px-6">
        <div class="w-full max-w-2xl mx-auto">
            @if(session()->has('success'))
                <x-alert type="success" class="mb-6">{{session('success')}}</x-alert>
            @endif
            <div class="flex items-stretch gap-6 mb-6">
                <img src="{{Auth::user()->avatar}}" alt="avatar" class="w-24 h-24 sm:w-32 sm:h-32 rounded-full object-cover">
                <div class="flex flex-col justify-between">
                    <div class="">
                        <h1 class="text-xl font-heading mb-2">{{Auth::user()->name}}</h1>
                        <div class="text-ink-muted h-fit">
                            <p>{{__('Account creation:')}} {{Auth::user()->created_at?->translatedFormat('d F Y')}} </p>
                        </div>
                    </div>
                    <div>
                        <a href="https://gravatar.com/profile" target="_blank" class="text-sm font-semibold underline underline-offset-3">{{__('Set your avatar on')}} Gravatar</a>
                    </div>
                </div>
            </div>
            <div class="border border-b-0 border-line px-5 pt-5 rounded-t-2xl">
                <h2 class="font-heading text-lg inline-flex items-center gap-2"><x-tabler-user-cog /> {{__('Your informations')}}</h2>
            </div>
            <div class="border border-t-0 border-line px-5 pt-5 pb-5 mb-6 rounded-b-2xl">
                <form method="POST">
                    @csrf
                    <x-forms.input type="text" name="name" label="{{__('Fullname')}}" required :value="Auth::user()->name" />
                    <x-forms.input type="email" name="email" label="{{__('Email')}}" required :value="Auth::user()->email" />
                    <x-forms.input type="password" name="password" label="{{__('Password')}}" help="Laisse vide pour garder ton mot de passe actuel" />
                    <x-forms.input type="password" name="password_confirmation" label="{{__('Confirm password')}}" />

                    <hr class="border-line my-6">
                    <div class="mb-2.5">
                        <h3 class="font-semibold mb-1">{{__('Notifications par e-mail')}}</h3>
                        <p class="text-sm text-ink-muted">
                            {{__('Reçois ta sélection de recettes chaque jour par e-mail.')}}
                        </p>
                    </div>
                    <label for="email-notifications" class="mi-check mb-2">
                        <input id="email-notifications" name="is_email_notifications_active" type="checkbox" @checked(Auth::user()->isEmailNotificationsActive())>
                        {{__('Activate Email recipe suggestions')}}
                    </label>

                    <hr class="border-line my-6">
                    <div class="mb-2.5">
                        <h2 class="font-semibold mb-1">{{__('Régime alimentaire')}}</h2>
                        <p class="text-sm text-ink-muted">
                            {{__('Tes suggestions s\'adaptent à ce choix.')}}
                        </p>
                    </div>
                    <x-forms.select name="preferred_diet" :value="Auth::user()->preferred_diet?->value" :options="collect(['' => __('Aucune préférence')])->merge(collect(\App\DietEnum::cases())->mapWithKeys(fn($case) => [$case->value => $case->getLabel()]))" />

                    <div class="flex justify-end">
                        <x-forms.button icon="tabler-device-floppy" label="Save" />
                    </div>
                </form>
            </div>

            <div class="border border-b-0 border-line px-5 pt-5 rounded-t-2xl">
                <h2 class="font-heading text-lg inline-flex items-center gap-2"><x-tabler-sun /> {{__('Meteo')}}</h2>
            </div>
            <div x-data="meteo" class="border border-t-0 border-line px-5 pt-5 pb-5 mb-6 rounded-b-2xl">
                <form method="POST" action="{{route('profile.store.meteo')}}">
                    @csrf
                    <div>
                        <div class="mb-4">
                            <label for="input-meteo_city" class="mi-label">{{__("Place's name")}}</label>
                            <div>
                                <input id="input-meteo_city" autocomplete="off" type="text" @input.debounce.300ms="updateLocationSearch($el.value)" value="{{Auth::user()->meteo_city}}" name="meteo_city" class="mi-input mt-1.5">
                                <span class="mi-help block mt-1.5">{{__('Cherche ton adresse pour remplir automatiquement les coordonnées géographiques.')}}</span>
                                <div class="relative" @click.away="show=false">
                                    <div x-cloak x-show="show" class="absolute top-1 left-0 right-0 z-20 rounded-xl bg-surface-raised border shadow-lg p-1">
                                        <template x-for="res in results" class="p-2">
                                            <div class="hover:bg-surface-muted px-3 py-2 text-sm rounded-md cursor-pointer" @click="setLocationData(res)" x-text="res.properties?.label"></div>
                                        </template>
                                        <div x-show="results.length === 0" class="p-2">
                                            <p class="text-ink-muted">{{__('Searching')}}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <x-forms.input type="number" step="any" name="meteo_lat" label="{{__('Latitude')}}" required :value="Auth::user()->meteo_lat" />
                        <x-forms.input type="number" step="any" name="meteo_lon" label="{{__('Longitude')}}" required :value="Auth::user()->meteo_lon" />
                    </div>
                    <div class="flex justify-end">
                        <x-forms.button icon="tabler-device-floppy" label="Save" />
                    </div>
                </form>
            </div>
        </div>



        <div class="w-full max-w-2xl mx-auto">
            <div class="border border-b-0 border-line px-5 pt-5 rounded-t-2xl">
                <h2 class="font-heading text-lg inline-flex items-center gap-2"><x-tabler-plug-connected /> {{__('Integrations')}}</h2>
                <div>
                    <p class="text-sm text-ink-muted mt-1">{{__('Connecte tes comptes pour recevoir ta sélection du jour.')}}</p>
                </div>
            </div>
            <div class="border border-t-0 border-line pt-3 mb-6 rounded-b-2xl">
                <div x-data="{ open: false }" class="border-b border-line last:border-b-0">
                    <button type="button" @click="open = !open" class="w-full flex items-center gap-3 px-5 py-4 text-left cursor-pointer">
                        <div class="bg-[#29a9ea] w-10 h-10 shrink-0 rounded-full flex justify-center items-center">
                            <x-tabler-brand-telegram class="text-white w-6 h-6"/>
                        </div>
                        <div class="flex-1">
                            <p class="font-medium">Telegram</p>
                            <p class="text-sm {{Auth::user()->isTelegramAccountSetup() ? 'text-success' : 'text-ink-muted'}}">{{Auth::user()->isTelegramAccountSetup() ? __("Active") : __('Inactive')}}</p>
                        </div>
                        <x-tabler-chevron-down class="w-5 h-5 transition-transform" ::class="open ? 'rotate-180' : ''"/>
                    </button>
                    <div x-cloak x-show="open" x-transition class="px-5 pb-5">
                        <p class="text-sm text-ink-muted mb-3">{{__('Reçois ta sélection de recettes chaque jour sur Telegram.')}}</p>
                        <a target="_blank" href="{{sprintf('https://t.me/%s', str_replace('@', '', config('services.telegram-bot-api.bot_username')))}}" class="mi-btn mi-btn-primary mi-btn-sm"><x-tabler-plug class="mi-ic" />{{__('Link your account')}}</a>
                    </div>
                </div>

                <div x-data="{ open: false }" class="border-b border-line last:border-b-0">
                    <button type="button" @click="open = !open" class="w-full flex items-center gap-3 px-5 py-4 text-left cursor-pointer">
                        <div class="bg-primary w-10 h-10 shrink-0 rounded-full flex justify-center items-center">
                            <x-tabler-mail class="text-ink-inverse w-6 h-6"/>
                        </div>
                        <div class="flex-1">
                            <p class="font-medium">Email</p>
                            <p class="text-sm {{Auth::user()->isEmailNotificationsActive() ? 'text-success' : 'text-ink-muted'}}">{{Auth::user()->isEmailNotificationsActive() ? __("Active") : __('Inactive')}}</p>
                        </div>
                        <x-tabler-chevron-down class="w-5 h-5 transition-transform" ::class="open ? 'rotate-180' : ''"/>
                    </button>
                    <div x-cloak x-show="open" x-transition class="px-5 pb-5">
                        <p class="text-sm text-ink-muted">{{__("Active les notifications e-mail dans la section « Tes informations » ci-dessus.")}}</p>
                    </div>
                </div>

                <div x-data="{ open: false }" class="border-b border-line last:border-b-0">
                    <button type="button" @click="open = !open" class="w-full flex items-center gap-3 px-5 py-4 text-left cursor-pointer">
                        <div class="bg-[#5865F2] w-10 h-10 shrink-0 rounded-full flex justify-center items-center">
                            <x-tabler-brand-discord class="text-white w-6 h-6"/>
                        </div>
                        <div class="flex-1">
                            <p class="font-medium">Discord</p>
                            <p class="text-sm {{Auth::user()->isDiscordAccountSetup() ? 'text-success' : 'text-ink-muted'}}">{{Auth::user()->isDiscordAccountSetup() ? __("Active") : __('Inactive')}}</p>
                        </div>
                        <x-tabler-chevron-down class="w-5 h-5 transition-transform" ::class="open ? 'rotate-180' : ''"/>
                    </button>
                    <div x-cloak x-show="open" x-transition class="px-5 pb-5">
                        <p class="text-sm text-ink-muted mb-3">{{__("Le bot doit partager un serveur avec toi avant de pouvoir t'envoyer un message privé.")}}</p>
                        @if(config('services.discord.client_id'))
                            <a target="_blank" href="{{sprintf('https://discord.com/oauth2/authorize?client_id=%s&scope=bot&permissions=0', config('services.discord.client_id'))}}" class="mb-3 mi-btn mi-btn-secondary mi-btn-sm"><x-tabler-brand-discord class="mi-ic" />{{__('Ajouter le bot à un serveur')}}</a>
                        @endif
                        <form method="POST" action="{{route('profile.store.discord')}}" class="flex items-center gap-2">
                            @csrf
                            <input type="text" name="discord_user_id" placeholder="{{__('ID Discord')}}" title="{{__("Active le mode développeur dans Discord (Paramètres > Avancés), puis clic droit sur ton profil pour copier ton ID.")}}" class="mi-input h-9 min-w-0">
                            <button type="submit" class="mi-btn mi-btn-primary mi-btn-sm"><x-tabler-plug class="mi-ic" />{{__('Link your account')}}</button>
                        </form>
                        <p class="text-xs text-ink-muted mt-1">{{__("Astuce : active le mode développeur dans Discord (Paramètres > Avancés), puis clic droit sur ton profil pour copier ton ID.")}}</p>
                    </div>
                </div>
            </div>
        </div>

        @push('scripts')
            <script>
                document.addEventListener('DOMContentLoaded', () => {
                    let pass = document.querySelector('#input-password');
                    let passConf = document.querySelector('#input-password_confirmation');
                    if (!pass || !passConf) return;
                    document.addEventListener('input', () => {
                        if(pass.value.length > 0 && pass.value !== passConf.value) {
                            passConf.classList.add('border-danger');
                            pass.classList.add('border-danger');
                        } else {
                            passConf.classList.remove('border-danger');
                            pass.classList.remove('border-danger');

                            if(pass.value.length > 0 && pass.value === passConf.value) {
                                passConf.classList.add('border-success');
                                pass.classList.add('border-success');
                            } else {
                                passConf.classList.remove('border-success');
                                pass.classList.remove('border-success');
                            }
                        }
                    })
                })

                document.addEventListener('alpine:init', () => {
                    Alpine.data('meteo', () => ({
                        endpoint: "https://api-adresse.data.gouv.fr/search/",
                        show: false,
                        results: [],
                        updateLocationSearch(val) {
                            if(val.length > 2) {
                                this.show = true;
                                fetch(`${this.endpoint}?q=${encodeURIComponent(val)}`)
                                    .then(response => response.json())
                                    .then(data => {
                                        this.show = true;
                                        this.results = data.features;
                                    })
                            }
                        },
                        setLocationData(res) {
                            this.show = false;
                            document.querySelector('input[name="meteo_city"]').value = res.properties.label;
                            document.querySelector('input[name="meteo_lat"]').value = res.geometry.coordinates[1];
                            document.querySelector('input[name="meteo_lon"]').value = res.geometry.coordinates[0];
                        }
                    }))
                })
            </script>
        @endpush
    </div>
@endsection
