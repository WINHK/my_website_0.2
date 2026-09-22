<div class="language-switcher flex gap-2">
    @php
        $currentLocale = app()->getLocale();
        $supportedLocales = config('app.supported_locales', ['en']);
    @endphp

    @foreach ($supportedLocales as $locale)
        @php
            $localeNames = [
                'en' => __('messages.general.english'),
                'zh-HK' => __('messages.general.chinese_hk'),
            ];
            $localeName = $localeNames[$locale] ?? $locale;
        @endphp

        <a href="{{ request()->fullUrlWithQuery(['lang' => $locale]) }}"
           class="px-3 py-1.5 rounded-sm text-sm transition-all
                  {{ $currentLocale === $locale
                      ? 'bg-black dark:bg-white text-white dark:text-black font-semibold'
                      : 'border border-[#19140035] dark:border-[#3E3E3A] hover:border-black dark:hover:border-white text-[#1b1b18] dark:text-[#EDEDEC]' }}">
            {{ $localeName }}
        </a>
    @endforeach
</div>
