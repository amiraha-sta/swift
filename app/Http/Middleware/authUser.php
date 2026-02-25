<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use LdapRecord\Connection;

class authUser
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        $username = session('NAME');
        $password = session('PASSWORD');

        $ldapaprn = 'm21\\'.$username;

        if($username != '' || $password != ''){
            $baseDN = "OU=ICT Unit,OU=MYDNS,dc=m21,dc=gov,dc=local";

            /*$ldap_con = ldap_connect("172.16.21.161") or die("Could not connect to LDAP server."); //Server Name
            ldap_set_option($ldap_con, LDAP_OPT_REFERRALS, 0);
            ldap_set_option($ldap_con, LDAP_OPT_PROTOCOL_VERSION, 3);

            if($ldap_con){
                //EA1
                try{
                    if(ldap_bind($ldap_con, $ldapaprn, $password)){
                    
                        $filter = '(sAMAccountName='.$username.')';
                        $attributes = array("name", "telephonenumber", "mail", "samaccountname");
                        $result = ldap_search($ldap_con, $baseDN, $filter, $attributes);

                        $entries = ldap_get_entries($ldap_con, $result);
                        $userDN = $entries[0]["name"][0];

                        //EA2
                        try{
                            if(ldap_bind($ldap_con, $userDN, $password)){

                            }


                        }catch(\Exception $e){
                            return redirect('/');
                        }

                    }
                }catch(\Exception $e){
                    return redirect('/');
                }
            }*/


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
                
            } catch (\LdapRecord\Auth\BindException $e) {
                $error = $e->getDetailedError();
            
                //log
            }

            
        }else{
            return redirect('/'); 
        }
        
        return $next($request);
    }
}
