@extends('layouts.app', ['hasHeader' => false])
@section('title', __('Register').' - '.config('app.name'))
@section('meta')
    <meta property="og:image" content="{{asset('images/website_cover.jpg')}}" />
@endsection
@section('content')
    <div class="w-full h-dvh overflow-x-hidden ">
        <div class="grid grid-cols-1 md:grid-cols-5 h-full gap-5 p-6">
            <div class="w-full h-full my-auto mx-auto md:col-span-2">
                <div class="mx-auto h-full flex flex-col justify-center gap-8 max-w-md">
                    <a href="{{route('login')}}" class="py-3 block" aria-label="{{ config('app.name') }}">
                        <x-icon-logo class="w-48"></x-icon-logo>
                    </a>

                    <div>
                        <h1 class="font-heading text-2xl mb-6">{{__('Register')}}</h1>
                        <p class="mb-6 text-ink-muted">
                            {{__("Trouve de l'inspiration pour tes repas du quotidien, mets de côté les recettes qui te plaisent et reçois tous les jours une entrée, un plat et un dessert pour ta journée.")}}
                        </p>
                        <form method="POST">
                            @csrf
                            <x-forms.input type="text" name="name" label="{{__('Fullname')}}" required />
                            <x-forms.input type="hidden" name="last_name" />

                            <x-forms.input type="email" name="email" label="{{__('Email')}}" required />

                            <x-forms.input type="password" name="password" label="{{__('Password')}}" required />

                            <x-forms.input type="password" name="password_confirmation" label="{{__('Password confirmation')}}" required />

                            <hr class="mb-5"/>

                            <img src="{{ captcha_src() }}" class="mb-4 rounded-lg" alt="{{ __('Security challenge') }}">

                            <x-forms.input type="number" name="captcha" label="{{__('Challenge de sécurité')}}" required />

                            <div class="flex justify-end items-center gap-2">
                                <p class="text-sm py-2 text-ink-muted grow "><a href="{{route('login')}}" class="underline">{{__('Already have an account ? Login.')}}</a></p>
                                <button type="submit" class="mi-btn mi-btn-primary">
                                    {{__('Register')}}
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <div class="hidden md:block relative col-span-3 ">
                <img src="{{asset('images/register.jpg')}}" alt="" class="object-center object-cover w-full h-full max-h-[95dvh] rounded-3xl"/>
                <a class="absolute bottom-4 right-5 text-white text-sm font-light" href="https://www.freepik.com/free-photo/fresh-organic-mixed-fruit-vegetables_13311286.htm#page=2&query=vegetable&position=16&from_view=keyword&track=ais_hybrid&uuid=391df862-4275-4180-902d-fe7b0d217b7d">Image by rawpixel.com on freepik</a>
            </div>
        </div>
    </div>
@endsection
