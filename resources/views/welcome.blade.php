<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ config('app.name', 'Laravel') }}</title>
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
        @vite(['resources/js/app.js'])
    </head>
    <body class="bg-light">
        <div class="container min-vh-100 d-flex flex-column">
            <header class="d-flex justify-content-end gap-2 py-4">
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-outline-secondary">{{ __('Dashboard') }}</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-secondary">{{ __('Log in') }}</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-primary">{{ __('Register') }}</a>
                        @endif
                    @endauth
                @endif
            </header>

            <main class="row flex-grow-1 align-items-center justify-content-center pb-5">
                <div class="col-lg-8 col-xl-7">
                    <section class="card shadow-sm">
                        <div class="card-body p-4 p-md-5">
                            <h1 class="h3 mb-3">{{ __("Let's get started") }}</h1>
                            <p class="text-secondary mb-4">
                                {{ __('With so many options available to you, we suggest you start with the following:') }}
                            </p>

                            <div class="list-group mb-4">
                                <a href="https://laravel.com/docs" target="_blank" rel="noopener" class="list-group-item list-group-item-action">
                                    <span class="fw-semibold">{{ __('Read the Documentation') }}</span>
                                    <span class="d-block small text-secondary">{{ __('Learn about the Laravel framework and its features.') }}</span>
                                </a>
                                <a href="https://laracasts.com" target="_blank" rel="noopener" class="list-group-item list-group-item-action">
                                    <span class="fw-semibold">{{ __('Watch Laracasts') }}</span>
                                    <span class="d-block small text-secondary">{{ __('Explore video tutorials for Laravel and web development.') }}</span>
                                </a>
                            </div>

                            <p class="text-secondary mb-0">
                                {{ __('Ready to build? Visit') }}
                                <a href="https://cloud.laravel.com" target="_blank" rel="noopener">{{ __('Laravel Cloud') }}</a>
                                {{ __('or view the') }}
                                <a href="https://github.com/laravel/framework/blob/13.x/CHANGELOG.md" target="_blank" rel="noopener">{{ __('latest framework changes') }}</a>.
                            </p>
                        </div>
                    </section>
                </div>
            </main>
        </div>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    </body>
</html>
