<x-filament-panels::page>

    <div class="space-y-6">

        <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-sm dark:border-gray-700 dark:bg-gray-900">

            <h2 class="text-2xl font-bold text-gray-900 dark:text-white">
                {{ __('dashboard.welcome') }},
                {{ app()->getLocale() === 'bn'
                    ? (
                        auth()->user()->teacher?->name_bn
                        ?: auth()->user()->teacher?->name_en
                        ?: auth()->user()->name
                    )
                    : (
                        auth()->user()->teacher?->name_en
                        ?: auth()->user()->name
                    )
                }}!
            </h2>

            <p class="mt-2 text-gray-600 dark:text-gray-300">
                {{ __('dashboard.teacher_welcome_message') }}
            </p>

        </div>

    </div>

</x-filament-panels::page>