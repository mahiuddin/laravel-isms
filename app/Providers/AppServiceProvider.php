<?php

namespace App\Providers;

use App\Models\Institution;
use App\Models\User;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Event;

use App\Policies\UserPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\URL;

use BezhanSalleh\LanguageSwitch\LanguageSwitch;
use BezhanSalleh\LanguageSwitch\Events\LocaleChanged;
use Illuminate\Support\Facades\Auth;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {

        if (config('app.env') === 'production') {
            URL::forceScheme('https');
        }
        
        // Inside boot():
        Gate::policy(User::class, UserPolicy::class);

        LanguageSwitch::configureUsing(function (LanguageSwitch $switch) {
            $switch
                ->locales(['en', 'bn'])
                ->labels([
                    'en' => 'English',
                    'bn' => 'বাংলা',
                ])
                ->userPreferredLocale(function () {
                    $user = Auth::user();

                    $userLocale = $user?->getAttribute('locale');

                    if (in_array($userLocale, ['en', 'bn'], true)) {
                        return $userLocale;
                    }

                    $institutionLocale = Institution::query()
                        ->value('default_locale');

                    return in_array($institutionLocale, ['en', 'bn'], true)
                        ? $institutionLocale
                        : 'en';
                });
        });

        Event::listen(
            LocaleChanged::class,
            function (LocaleChanged $event): void {

                if (! in_array($event->locale, ['en', 'bn'], true)) {
                    return;
                }

                $user = Auth::user();

                if ($user instanceof User) {
                    User::query()
                        ->whereKey($user->getKey())
                        ->update([
                            'locale' => $event->locale,
                        ]);
                }
            }
        );
    }
}