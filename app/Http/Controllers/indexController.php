<?php

namespace App\Http\Controllers;

use Illuminate\Support\Str;

use Illuminate\Http\Request;
use App\Jobs\emailDispatch;
use App\Jobs\emailDispatchError;
use App\Jobs\emailDispatchSwift;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\File;

use App\Models\Verified;
use App\Models\Swift_Plus;

use LdapRecord\Connection;


class indexController extends Controller
{

    public function register(){
        $username = session('NAME');
        $verifiedApps = Verified::where('id','<>','0')->get();
        return view('main', ['verifiedApps' => $verifiedApps, 'user' => strtoupper($username), 'count' => $verifiedApps->count()]);
    }


    public function remove(Request $request){

        $data = $request->all();

        $appSelection = $data["appSelection"];
        
        //ED1
        try{
            Verified::destroy($appSelection);
        }catch(\Exception $e){
            return response()->json(['success' => false, 'message' => "ED1"]);  
            //log error in action request file  
        }

        return response()->json(['success' => true]);    
    }



    public function store(Request $request){
        $data = $request->all();
        $username = session('NAME');
        $notUnique = true;

        while($notUnique){
            $random = Str::random(60);
            $appID = Str::random(5);

            $verifiedCheck = Verified::where('applicationID','=',$appID)->orWhere('token','=',$random)->get();

            if($verifiedCheck->isEmpty()){
                $notUnique = false;
            }
        }

        $newVerifiedApps = new Verified();

        $newVerifiedApps->applicationID = $appID;
        $newVerifiedApps->token = $random;
        $newVerifiedApps->app_name = $data["appName"];
        $newVerifiedApps->created_by = $username;
        //ES1
        try{
            $newVerifiedApps->save();
        }catch(\Exception $e){
            //log error in action request file
            return response()->json(['success' => false, 'message' => "ES1"],400);   
        }


        return response()->json(['success' => true, "token" => $random, "appID" => $appID, "appName" => $data["appName"]],200);

    }

    public function login(Request $request){
        
        $data = $request->all();

        $username = $data['username'];
        
        $username = rtrim($username);
        $username = ltrim($username);

        $password = $data['password'];

        $ldapaprn = 'm21\\'.$username;

        $baseDN = "OU=ICT Unit,OU=MYDNS,dc=m21,dc=gov,dc=local";

        /*$ldap_con = ldap_connect("172.16.21.161") or die("Could not connect to LDAP server."); //Server Name
        ldap_set_option($ldap_con, LDAP_OPT_REFERRALS, 0);
        ldap_set_option($ldap_con, LDAP_OPT_PROTOCOL_VERSION, 3);

        if($ldap_con){
            //EL1
            try{
                if(ldap_bind($ldap_con, $ldapaprn, $password)){
                
                    $filter = '(sAMAccountName='.$username.')';
                    $attributes = array("name", "telephonenumber", "mail", "samaccountname");
                    $result = ldap_search($ldap_con, $baseDN, $filter, $attributes);

                    $entries = ldap_get_entries($ldap_con, $result);
                    try{
                        $userDN = $entries[0]["name"][0];
                    }catch(\Exception $e){
                        return response()->json(['success' => 'Incorrect username or password', 'error' => $e->getMessage()],401);
                    }

                    
                    try{
                        if(ldap_bind($ldap_con, $userDN, $password)){

                        
                            session(['NAME' => $username]);
                            session(['PASSWORD' => $password]);
                            return response()->json(['success' => 'Success']);
                        }
                    }catch(\Exception $e){
                        return response()->json(['success' => 'Incorrect username or password', 'error' => $e->getMessage()],401);
                    }

                   
                    
                }else{
                    //Error Handling
                    return response()->json(['success' => '*Admin bind failure'],400);
                }
            }catch(\Exception $e){
                return response()->json(['success' => 'Incorrect username or password', 'error' => $e->getMessage()],401);
            }
        }else{
            return response()->json(['success' => 'ldap connection failed'],400);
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
            session(['NAME' => $username]);
            session(['PASSWORD' => $password]);
            return response()->json(['success' => 'Success']);
        } catch (\LdapRecord\Auth\BindException $e) {
            $error = $e->getDetailedError();
            //log error in ldap file
            return response()->json(['success' => 'Incorrect username or password', 'error' => $error->getErrorMessage(), 'nextError' => $error->getDiagnosticMessage()]);
        }

    }

    public function index(){
        session(['NAME' => ""]);
        session(['PASSWORD' => ""]);

        return view('index');
    }

    public function general(Request $request){
        $data = $request->all();


        if(!isset($data['email'])){
            return response()->json(['message' => 'Error: No email given.'], 400);
        }else{
            $email = $data['email'];
        }
        
        if(!isset($data['name'])){
           $name = "Applicant"; 
        }else{
            $name = $data['name'];
        }

        if(!isset($data['logo'])){
            $logo = "https://apps.mydns.gov.tt/images/MYDNS-Logo-Single.png"; 
         }else{
             $logo = $data['logo'];
         }

         $app = $data["app"];

        

        $title = "The Youth Agricultural Homestead Programme (YAHP)";
        $subject = 'Your YAHP registration is confirmed';
        $header = "Dear ".$name.",";
        $body = "Thank you! We have received your submission to participate in our programme. Kindly note that the Evaluation of Application Forms will be done.  On completion of this exercise, successful applicants will receive notification via email on the next steps.  Unsuccessful applicants will not be contacted.
 
        \n\nThank you for your interest in the Friendly Society Advisory Council's Logo/Slogan Competition.
               ";
        $contact = "xxx-xxxx";

        try{
            emailDispatch::dispatch($email,$title,$subject,$header,$body,$contact,$logo)->delay(10);
        }catch(\Exception $e){
            //log error in action request file
            $subject = $app.' Email Error';
            $title = 'There has been a '.$app.' error';
            $body = "Error: ". $e;
            $email = "dillon.raymond@gov.tt";

            emailDispatchError::dispatch($email,$title,$subject,$body,$logo)->delay(10);
            
            return response()->json(['message' => 'There has been an error in your request. Please contact the IT Unit for further assistance.'], 400);
        }

        return response()->json(['message' => 'success'],200);
    }



    public function generalMass(Request $request){
        $data = $request->all();

        if(!isset($data['emailList'])){
            return response()->json(['message' => 'Error: No emails given.'], 400);
        }else{
            $emailList = $data['emailList'];
        }
        

        if(!isset($data['name'])){
           $name = "Applicant"; 
        }else{
            $name = $data['name'];
        }

        if(!isset($data['logo'])){
            $logo = "https://apps.mydns.gov.tt/images/MYDNS-Logo-Single.png"; 
         }else{
             $logo = $data['logo'];
         }

        

        $title = "The Youth Agricultural Homestead Programme (YAHP)";
        $subject = 'Your YAHP registration is confirmed';
        $header = "Dear ".$name.",";
        $body = "Thank you! We have received your submission to participate in our programme. Kindly note that the Evaluation of Application Forms will be done.  On completion of this exercise, successful applicants will receive notification via email on the next steps.  Unsuccessful applicants will not be contacted.
 
        \n\nThank you for your interest in the Friendly Society Advisory Council's Logo/Slogan Competition.
               ";
        $contact = "xxx-xxxx";

        $count = 10;
        foreach($emailList as $email){
            try{
                emailDispatch::dispatch($email,$title,$subject,$header,$body,$contact,$logo)->delay($count);
            }catch(\Exception $e){
                //log error in action request file
                $subject = $app.' Email Error';
                $title = 'There has been a '.$app.' error';
                $body = "Error: ". $e;
                $email = "dillon.raymond@gov.tt";
    
                emailDispatchError::dispatch($email,$title,$subject,$body,$logo)->delay($count);
            }
            $count += 8;
        }
        

        return response()->json(['message' => 'success'],200);
    }

    public function swiftPlus(Request $request){
        $data = $request->all();

        $subject = $data['subject'];
        $title = $data['title'];
        $body = $data['body'];
        $attachmentList = [];
        $emailList = $data['emailList'];
        $emailingList = [];
        foreach($emailList as $email){
            if($email !== '' && $email !== null){
                array_push($emailingList, $email);
            }
        }
        $attachments = $data['attachments'];
        if($attachments != null){
            foreach($attachments as $attachment){
                if($attachment !== null){
                    $name = $attachment->getClientOriginalName();
                    $path = $attachment->path();
                    Storage::putFileAs('public', new File($path), $name);
                    $filePath = Storage::disk('public')->path($name);
                    array_push($attachmentList,$filePath);
                }    
                
            }
        }

        $details = [
            'title' => $title,
            'body' => $body,
       ];

       try{
            foreach($emailingList as $emails){
                
                emailDispatchSwift::dispatch(strval($emails),$title,$body,$subject,$attachmentList)->delay(10);
                //Mail::to(strval($emails))->send(new emailTemplate_plus($details,$subject,$attachmentList));
            }
            
            return response()->json(['success' => true,'message' => 'success']);
        
        
        }catch(\Exception $e){
            //log error in action request file
            $logo = "https://apps.mydns.gov.tt/images/MYDNS-Logo-Single.png"; 
            $subject = 'MYDNS SWIFT PLUS error';
            $title = 'There has been an error in the application';
            $body = "Error: ". $e;
            $email = "dillon.raymond@gov.tt";

            emailDispatchError::dispatch($email,$title,$subject,$body,$logo)->delay(15);
            
            return response()->json(['success' => false,'message' => 'There has been an error in your request, please see the dedicated email for more details.']);
        }
        
    }



    public function swiftLogin(Request $request){
        
        $data = $request->all();

        $username = $data['username'];
        
        $username = rtrim($username);
        $username = ltrim($username);

        $password = $data['password'];

        $ldapaprn = "m21\\".$username;

/*         return response()->json(['success' => false, 'message' => 'Incorrect username or password3', 'username' => $username, 'password' => $password, 'ldap' => $ldapaprn],401);
 */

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
            $random = Str::random(60);
            $newToken = new Swift_Plus();
            $newToken->username = $username;
            $newToken->token = $random;
            $newToken->save();

            return response()->json(['success' => true, 'token' => $random, 'username' => $username]);
        } catch (\LdapRecord\Auth\BindException $e) {
            $error = $e->getDetailedError();
            return response()->json(['success' => false, 'message' => 'Incorrect username or password', 'error' => $error->getErrorMessage(), 'nextError' => $error->getDiagnosticMessage()],401);
            //log error in ldap file
        }

        /*$ldap_con = ldap_connect("172.16.21.161") or die("Could not connect to LDAP server."); //Server Name
        ldap_set_option($ldap_con, LDAP_OPT_REFERRALS, 0);
        ldap_set_option($ldap_con, LDAP_OPT_PROTOCOL_VERSION, 3);

        if($ldap_con){
            //EL1
            try{
                if(ldap_bind($ldap_con, $ldapaprn, $password)){
                
                    $filter = '(sAMAccountName='.$username.')';
                    $attributes = array("name", "telephonenumber", "mail", "samaccountname");
                    $result = ldap_search($ldap_con, $baseDN, $filter, $attributes);

                    $entries = ldap_get_entries($ldap_con, $result);
                    try{
                        $userDN = $entries[0]["name"][0];
                    }catch(\Exception $e){
                        return response()->json(['success' => false, 'message' => 'Incorrect username or password'],401);
                    }

                    
                    try{
                        if(ldap_bind($ldap_con, $userDN, $password)){

                            $random = Str::random(60);
                            $newToken = new Swift_Plus();
                            $newToken->username = $username;
                            $newToken->token = $random;
                            $newToken->save();

                            return response()->json(['success' => true, 'token' => $random, 'username' => $username]);
                        }
                    }catch(\Exception $e){
                        return response()->json(['success' => false, 'message' => 'Incorrect username or password'],401);
                    }

                   
                    
                }else{
                    //Error Handling
                    return response()->json(['success' => false, 'message' => '*Admin bind failure'],400);
                }
            }catch(\Exception $e){
                return response()->json(['success' => false, 'message' => 'Incorrect username or password'],401);
            }
        }else{
            return response()->json(['success' => false, 'message' => 'ldap connection failed'],400);
        }*/
    }

    public function verify(Request $request){
        return response()->json(['success' => true],200);
    }

    public function removeToken(Request $request){
        $data = $request->all();

        $verified = Swift_Plus::where('username','=',$data['Username'])
                                ->get();

        if(!$verified->isEmpty()){
            //RT1
            try{
                Swift_Plus::destroy($verified->id);
            }catch(\Exception $e){
                return response()->json(['success' => false, 'message' => "RT1"]);    
            }
        }
        

        return response()->json(['success' => true]);

    }


}
