<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Create Account | Patrozen</title>

    <script src="https://cdn.tailwindcss.com"></script>

    <style>
        body {
            font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif;
        }
    </style>
<meta name="robots" content="noindex,nofollow"><link rel="stylesheet" href="{{ asset('css/site-resilience.css') }}?v=2"><link rel="stylesheet" href="{{ asset('css/patrozen-light.css') }}?v=1">
</head>

<body class="auth-page min-h-screen bg-white text-slate-900">

<div class="min-h-screen flex">

    <div class="hidden lg:flex lg:w-1/2 relative overflow-hidden bg-slate-50 p-12 border-r border-slate-200">

        <div class="absolute -top-32 -right-32 w-96 h-96 bg-blue-100 rounded-full blur-3xl"></div>
        <div class="absolute -bottom-32 -left-32 w-96 h-96 bg-blue-100 rounded-full blur-3xl"></div>

        <div class="relative z-10 flex flex-col justify-between w-full">

            <div>

                <a href="{{ route('home') }}"><img src="{{ asset('images/patrozen-logo-light.svg') }}" alt="Patrozen home" width="180" height="35"></a>

                <div class="mt-24 max-w-xl">

                    <p class="text-sm uppercase tracking-[0.3em] font-semibold text-blue-600">
                        Start Something Great
                    </p>

                    <h1 class="mt-5 text-5xl font-bold leading-tight text-slate-900">
                        Turn your idea into a digital product.
                    </h1>

                    <p class="mt-6 text-lg text-slate-600 leading-relaxed">
                        Tell us what you want to build and our team will help
                        transform your idea into a scalable digital solution.
                    </p>

                </div>

                <figure class="mt-10 max-w-xl"><img class="w-full rounded-xl" src="{{ asset('images/seo/development.webp') }}" alt="People collaborating on technology projects in a modern workspace" width="1200" height="800" loading="lazy" decoding="async"></figure>
            </div>
            <div class="text-sm text-slate-500">
                © {{ date('Y') }} Patrozen. All rights reserved.
            </div>

        </div>

    </div>


    <div class="w-full lg:w-1/2 flex items-center justify-center px-6 py-12">

        <div class="w-full max-w-md">

            <div class="mb-10 lg:hidden">
                <div class="text-2xl font-bold text-slate-900">
                    Patrozen
                </div>
            </div>


            <div class="mb-8">

                <h2 class="text-3xl font-bold text-slate-900">
                    Create your account
                </h2>

                <p class="mt-2 text-slate-500">
                    Start working with our agency.
                </p>

            </div>


            @if ($errors->any())

                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4">

                    @foreach ($errors->all() as $error)

                        <p class="text-sm text-red-600">
                            {{ $error }}
                        </p>

                    @endforeach

                </div>

            @endif


            <form method="POST" action="{{ url('/register') }}" class="space-y-5">

                @csrf


                <div>

                    <label class="mb-2 block text-sm font-medium text-slate-700">
                        Full name
                    </label>

                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        autofocus
                        placeholder="Your full name"
                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"
                    >

                </div>


                <div>

                    <label class="mb-2 block text-sm font-medium text-slate-700">
                        Email address
                    </label>

                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        placeholder="you@example.com"
                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"
                    >

                </div>


                <div>

                    <label class="mb-2 block text-sm font-medium text-slate-700">
                        Phone number
                    </label>

                    <input
                        type="text"
                        name="phone"
                        value="{{ old('phone') }}"
                        placeholder="+91 98765 43210"
                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"
                    >

                </div>





                <div>

                    <label class="mb-2 block text-sm font-medium text-slate-700">
                        Password
                    </label>

                    <input
                        type="password"
                        name="password"
                        minlength="12"
                        maxlength="72"
                        required
                        placeholder="Minimum 12 characters"
                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"
                    >

                </div>


                <div>

                    <label class="mb-2 block text-sm font-medium text-slate-700">
                        Confirm password
                    </label>

                    <input
                        type="password"
                        name="password_confirmation"
                        minlength="12"
                        maxlength="72"
                        required
                        placeholder="Repeat your password"
                        class="w-full rounded-xl border border-slate-200 bg-white px-4 py-3.5 text-slate-900 outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-4 focus:ring-blue-500/10"
                    >

                </div>


                <button
                    type="submit"
                    class="w-full rounded-xl bg-blue-600 px-4 py-3.5 font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-500/20"
                >
                    Create account
                </button>

            </form>


            <div class="mt-8 text-center text-sm text-slate-500">

                Already have an account?

                <a
                    href="{{ route('login') }}"
                    class="font-semibold text-blue-600 hover:text-blue-700"
                >
                    Sign in
                </a>

            </div>

        </div>

    </div>

</div>

<footer class="auth-policy-links"><a href="{{ route('contact') }}">Contact support</a> · <a href="{{ route('privacy') }}">Privacy policy</a> · <a href="{{ route('terms') }}">Terms and conditions</a></footer></body>
</html>
