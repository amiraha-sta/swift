@extends('Layout.layout')
    @section('Title', 'Application')
    @section('Content')
    <body>

        <div class="container-fluid vh-100 vw-100 main">
            <div class = "row d-flex justify-content-center align-items-center h-100 w-100 m-0">
                <div class = "col-xl-5 col-lg-8 col-md-10 col-12 p-2 formComponent"> 
                    <div class = "row w-100 d-flex align-items-center justify-content-center text-center loginHeaderContainer">
                        <h3 class="loginHeader">LOGIN</h3>
                    </div>

                    <div class = "row w-100 d-flex align-items-center justify-content-center text-center ErrorContainer">
                        <div class = "col-9">
                            <span class = "error" id="loginError"></span>
                        </div>
                    </div>

                    <div class = "row w-100 d-flex align-items-center justify-content-center text-center inputContainer">
                        <div class = "col-9">
                            <input type="text" class = "form-control input text-muted" placeholder="username" id="username"/>
                        </div>
                    </div>

                    <div class = "row w-100 d-flex align-items-center justify-content-center text-center inputContainer">
                        <div class = "col-9">
                            <input type="password" class = "form-control input text-muted" placeholder="password" id="password"/>
                        </div>
                    </div>

                    <div class = "row w-100 d-flex align-items-center justify-content-center text-center submitContainer">
                        <div class = "col-7 displayOn" id = "submitContainer">
                            <button class="btn btn-primary submit " id="submit">Submit</button>
                        </div>

                        <div class = "col-7 displayOff" id="submitLoading">
                            <button class="btn btn-primary submit" type="button" disabled>
                                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                
                            </button>
                        </div>
                        
                    </div>

                </div>
            </div>

        </div>


    <script>
        $(document).ready(function() {

            $('#submit').on('click', function(event) {
                event.preventDefault();
                $('#loginError').empty();

                username = $('#username').val();
                password = $('#password').val();
                count = 0;

                if(username === "" || username === undefined){
                    count = 1;
                }

                if(password === "" || password === undefined){
                    count = 1;
                }

                if(count === 0){
                    $('#submitContainer').addClass("displayOff");
                    $('#submitContainer').removeClass("displayOn");

                    $('#submitLoading').removeClass("displayOff");
                    $('#submitLoading').addClass("displayOn");
                    let _token = $('meta[name="csrf-token"]').attr('content');
                    $.ajax({
                            url:"{{route('indexStore')}}",
                            type:"POST",
                            data:{
                                username: username,
                                password: password,
                                _token: _token
                            },
                            success:function(response){
                                if(response){
                                    if(response.success == 'Success'){
                                        //console.log(response);
                                        window.location.href = "{{route('register')}}";
                                    }else{
                                        $("#loginError").append(response.success);

                                        $('#submitContainer').addClass("displayOn");
                                        $('#submitContainer').removeClass("displayOff");

                                        $('#submitLoading').removeClass("displayOn");
                                        $('#submitLoading').addClass("displayOff");
                                    }

                                }
                                
                            }
                        });
                }else{
                    $('#loginError').append("username and password is required");
                }

            });
        });
    </script>
    </body>
    @endsection