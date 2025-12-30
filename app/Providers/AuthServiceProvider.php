<?php
        namespace App\Providers;

        // use Illuminate\Support\Facades\Gate;
        use App\Models\Admin;
        use App\Models\User;
        use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
        use Illuminate\Support\Facades\Gate;

        class AuthServiceProvider extends ServiceProvider
        {
                /**
                 * The model to policy mappings for the application.
                 * @var array<class-string, class-string>
                 */
                protected $policies = [
                        //
                ];


                /**
                 * Register any authentication / authorization services.
                 */
                public function boot()
                : void {
                        Gate::before(
                                function (Admin|User $user, string $ability) {
                                        return ($user->hasRole('Super Admin') |
                                                $user->hasRole('Super User')) ?
                                                true : null;
                                }
                        );
                }
        }
