<?php

namespace App\Providers;

use Illuminate\Support\Facades\Gate;
use Laravel\Horizon\Horizon;
use Laravel\Horizon\HorizonApplicationServiceProvider;

use LdapRecord\Connection;


class HorizonServiceProvider extends HorizonApplicationServiceProvider
{
    /**
     * Bootstrap any application services.
     *
     * @return void
     */
    public function boot()
    {
        parent::boot();

        // Horizon::routeSmsNotificationsTo('15556667777');
        // Horizon::routeMailNotificationsTo('example@example.com');
        // Horizon::routeSlackNotificationsTo('slack-webhook-url', '#channel');

        //Horizon::night();
    }

    /**
     * Register the Horizon gate.
     *
     * This gate determines who can access Horizon in non-local environments.
     *
     * @return void
     */
    protected function gate()
    {
        Gate::define('viewHorizon', function ($user = null) {
            /* return in_array($user->email, [
                //
            ]); */

            $username = session('NAME');
            $password = session('PASSWORD');

            $ldapaprn = 'm21\\'.$username;

            if($username != '' || $password != ''){
                $baseDN = "OU=ICT Unit,OU=MYDNS,dc=m21,dc=gov,dc=local";
                $connection = new Connection([
                    // Mandatory Configuration Options
                    'hosts'            => ['172.16.21.161'],
                    'base_dn'          => $baseDN,
                    'username'         => $ldapaprn,
                    'password'         => $password,
                
                    // Optional Configuration Options
                    'port'             => 389,
                    'use_ssl'          => false,
                    'use_tls'          => false,
                
                ]);
                
                try {
                    $connection->connect();
                    return true;
                } catch (\LdapRecord\Auth\BindException $e) {
                    $error = $e->getDetailedError();
                
                    //log
                }
            }else{
                abort(403);
            }

           
        });
    }
}
