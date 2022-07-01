<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Http\File;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;


use App\Models\Verified;

class routeTest extends TestCase
{
    /**
     * A basic feature test example.
     *
     * @return void
     */

    public function testFailAuth(){

        $token = "";
        $appID = "";

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
                            ->withHeader('appID', $appID)
                            ->post('/api/general');

        $response->assertStatus(401);

    }

    public function testRoutePassGeneral(){

        $token = "8TuASCLKmY8ONOW2rxb7oLF9p8aptbwyURwVOox9M0mq6ek8F9o4PwZGLMYz";
        $appID = "hG4wk";

        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
                            ->withHeader('appID', $appID)
                            ->post('/api/general',[
                                "email" => "testing@email.com",
                                "app" => "testing",
                                "subject" => "test subject",
                                "title" => "test title"
                            ]);

        $response->assertStatus(200);

    }

    public function testRoutePassGeneralMass(){

        $token = "8TuASCLKmY8ONOW2rxb7oLF9p8aptbwyURwVOox9M0mq6ek8F9o4PwZGLMYz";
        $appID = "hG4wk";
        $response = $this->withHeader('Authorization', 'Bearer ' . $token)
                            ->withHeader('appID', $appID)
                            ->post('/api/generalMass',[
                                "emailList" => [
                                    "test1@email.com",
                                    "test2@email.com",
                                    "test3@email.com"
                                ],
                                "app" => "testing",
                                "subject" => "test subject",
                                "title" => "test title"
                            ]);

        $response->assertStatus(200);

    }

    public function testGetHomeRoute(){
        $response = $this->get('{{env("SUB_PATH")}}');

        $response->assertStatus(200);
    }

    public function testFailLogin(){
        $response = $this->post('{{env("SUB_PATH")}}',[
            "username" => "this",
            "password" => "is"
        ]);

        $response->assertStatus(401);
    }


    public function testPassLogin(){
        $response = $this->post('{{env("SUB_PATH")}}',[
            "username" => config('app.govUsername'),
            "password" => config('app.govPassword')
        ]);

        $response->assertStatus(200);
    }

    public function testRouteRegister(){
        $username = config('app.govUsername'); 
        $password = config('app.govPassword'); 

        session(['NAME' => $username]);
        session(['PASSWORD' => $password]);

        $verifiedApps = Verified::all();

        $view = $this->view('main', ['verifiedApps' => $verifiedApps, 'user' => strtoupper($username), 'count' => $verifiedApps->count()]);

        $view->assertSee(strtoupper(config('app.govUsername')));
    }

    public function testRouteStore(){
        $username = config('app.govUsername');
        $password = config('app.govPassword'); 

        session(['NAME' => $username]);
        session(['PASSWORD' => $password]);
        $response = $this->post('{{env("SUB_PATH")}}/home',["appName" => "testing"]);

        $delete = Verified::where('app_name','=','testing')->delete();
        $response->assertStatus(200);
    }

    /* public function testSwiftPlusWithAttachments(){
        $this->withoutMiddleware();

        $file1 = new File(Storage::path('tests/test1.txt'));
        $file2 = new File(Storage::path('tests/test2.txt'));

        $response = $this->post('/api/swift_plus',[
                                "subject" => "test subject",
                                "title" => "test title",
                                "body" => "test body",
                                "attachments" => [
                                    $file1,
                                    $file2
                                ],
                                "emailList" => [
                                    "test1@email.com",
                                    "test2@email.com",
                                    "test3@email.com"
                                ],
                            ]);

        $response->assertStatus(200);
    } */


    public function testSwiftPlusWithoutAttachments(){
        $this->withoutMiddleware();

        $file1 = new File(Storage::path('tests/test1.txt'));
        $file2 = new File(Storage::path('tests/test2.txt'));

        $response = $this->post('/api/swift_plus',[
                                "subject" => "test subject",
                                "title" => "test title",
                                "body" => "test body",
                                "attachments" => [],
                                "emailList" => [
                                    "test1@email.com",
                                    "test2@email.com",
                                    "test3@email.com"
                                ],
                            ]);

        $response->assertStatus(200);
    }
}
