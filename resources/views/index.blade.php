<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Home</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <nav class="w-full border-b border-gray-200 sticky backdrop-blur top-0 z-50 shadow-sm">
        <div class="max-w-6xl mx-auto px-6 py-4 flex items-center justify-between ">
            <a href="#" class="text-xl font-semibold text-gray-800">{{ __('landing.nav_home') }}</a>
            <div class="flex items-center gap-6 text-gray-600">
                <a class="hover:text-gray-900" href="#">{{ __('landing.nav_features') }}</a>
                <a class="hover:text-gray-900" href="#">{{ __('landing.nav_pricing') }}</a>
                <a class="hover:text-gray-900" href="#">{{ __('landing.nav_contact') }}</a>
                <!-- <a class="hover:text-gray-900" href="#">{{ __('landing.nav_language') }}</a> -->
                <!-- Target = Combo Box -->
            </div>
            <div class="flex items-center gap-2 text-gray-600">
                <a class="hover:text-gray-900" href="{{ route('locale.switch', 'id') }}">Indonesia</a>
                |
                <a class="hover:text-gray-900" href="{{ route('locale.switch', 'en') }}">English</a>
            </div>
        </div>
    </nav>

    <!-- Hero -->
    <section class="pt-28 pb-20 text-center">
        <div class="max-w-3xl mx-auto px-6">
            <h1 class="text-4xl font-semibold text-gray-800 mb-4">
                {{ __('landing.hero_title') }}
            </h1>
            <p class="text-gray-600 leading-relaxed text-lg mb-6">
                {{ __('landing.hero_subtitle') }}
            </p>

            <a href="#" class="text-blue-600 hover:underline font-medium">
                {{ __('landing.hero_cta') }}
            </a>
        </div>
    </section>


    <!-- Features -->
    <section class="mt-24">
        <h2 class="text-2xl font-semibold text-center text-gray-800">
            {{ __('landing.features_title') }}
        </h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-10 max-w-6xl mx-auto px-6">
            <div class="border border-gray-200 p-6 rounded-xl hover:shadow-sm transition">
                <h3 class="font-semibold text-gray-800 text-lg mb-2">{{ __('landing.feature_1_title') }}</h3>
                <p class="text-gray-600">{{ __('landing.feature_1_desc') }}</p>
            </div>
            <div class="border border-gray-200 p-6 rounded-xl hover:shadow-sm transition">
                <h3 class="font-semibold text-gray-800 text-lg mb-2">{{ __('landing.feature_2_title') }}</h3>
                <p class="text-gray-600">{{ __('landing.feature_2_desc') }}</p>
            </div>
            <div class="border border-gray-200 p-6 rounded-xl hover:shadow-sm transition">
                <h3 class="font-semibold text-gray-800 text-lg mb-2">{{ __('landing.feature_3_title') }}</h3>
                <p class="text-gray-600">{{ __('landing.feature_3_desc') }}</p>
            </div>
        </div>
    </section>

    <!-- Pricing -->
    <section class="mt-24">
        <h2 class="text-2xl font-semibold text-center text-gray-800">
            {{ __('landing.pricing_title') }}
        </h2>
        <p class="text-center text-gray-600 leading-relaxed mt-2">
            {{ __('landing.pricing_subtitle') }}
        </p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-10 max-w-6xl mx-auto px-6">
            <div class="border border-gray-200 p-6 rounded-2xl hover:shadow-sm transition">
                <h4 class="text-3xl font-semibold text-gray-800">
                    {{ __('landing.pricing_free_title') }}
                    <span class="text-lg font-normal">{{ __('landing.pricing_free_price') }}</span>
                </h4>
                <p class="text-gray-600 mt-2">{{ __('landing.pricing_free_desc') }}</p>
            </div>

            <div class="border border-gray-200 p-6 rounded-2xl hover:shadow-sm transition">
                <h4 class="text-3xl font-semibold text-gray-800">
                    {{ __('landing.pricing_pro_title') }}
                    <span class="text-lg font-normal">{{ __('landing.pricing_pro_price') }}</span>
                </h4>
                <p class="text-gray-600 mt-2">{{ __('landing.pricing_pro_desc') }}</p>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="mt-28 text-center">
        <h2 class="text-2xl font-semibold text-gray-800 mb-4">
            {{ __('landing.cta_section_title') }}
        </h2>

        <button class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition font-medium">
            {{ __('landing.cta_section_button') }}
        </button>
    </section>

    <!-- Footer -->
    <footer class="mt-24 py-6 text-center text-gray-500 border-t border-gray-200">
        {{ __('landing.footer_rights') }}
    </footer>
</body>

</html>