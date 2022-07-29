@extends('Layout.layout')
    @section('Title', 'Application')
    @section('Content')
    <body>

    <div class="modal fade" id="myModal" tabindex="-1" aria-labelledby="exampleModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title" id="exampleModalLabel">MYDNS SWIFT</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body">
        <p id = "modalInfo" class="modalInfo"></p>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary modalButton" data-bs-dismiss="modal">Close</button>
      </div>
    </div>
  </div>
</div>

        <div class="container-fluid vh-100 vw-100 main">
            <div class = "row d-flex justify-content-center align-items-center h-100 w-100 m-0">
    
                
                <div class = "col-xl-8 col-lg-8 col-md-10 col-12 p-2 formComponent"> 
                    <div class = "row selection m-0 pt-2">
                        <div class = "col-4">
                            <label class = "typeSelection"><input type = "radio" name = "typeSelection" checked onclick = "showRegister();"/>     Register App</label></br>
                            <label class = "typeSelection"><input type = "radio" name = "typeSelection" onclick = "showRemove();"/>     Remove App</label>
                        </div>
                        <div class = "col-4 d-flex justify-content-center align-items-center">
                        <label class = "typeSelection">{{$user}}</label>
                        </div>
                        <div class="col-4 d-flex align-items-center">
                            <div class="row w-100 m-0 p-0 d-flex justify-content-end align-items-center">
                                <div class="col-6">
                                    <button class="btn btn-secondary logout text-center" id="dashboard">dashboard</button>
                                </div>
                                <div class="col-6">
                                    <button class="btn btn-secondary logout text-center" id="logout">logout</button>
                                </div>
                            </div>
                        </div>
                        <!-- <div class = "col-4 d-flex justify-content-end align-items-center">
                            <button class="btn btn-secondary logout text-center" id="logout">logout</button>
                        </div> -->
                        
                    </div>
<hr/>
                    <div class = "row m-0 p-0 displayOn" id = "register">
                        <div class = "row w-100 text-center registerHeaderContainer">
                            <h3 class="loginHeader">REGISTER APPLICATION</h3>
                        </div>

                        <div class = "row w-100 d-flex align-items-center justify-content-center text-center ErrorContainer">
                            <div class = "col-9">
                                <span class = "error" id="applicationError"></span>
                            </div>
                        </div>

                        <div class = "row w-100 d-flex align-items-center justify-content-center text-center inputContainer">
                            <div class = "col-9">
                                <input type="text" class = "form-control input text-muted" placeholder="application name" id="appName"/>
                            </div>
                        </div>

                        <div class = "row w-100 d-flex align-items-center justify-content-center text-center submitContainer">
                            <div class = "col-7" id = "submitContainer">
                                <button class="btn btn-primary submit" id="submit">Register</button>
                            </div>

                            <div class = "col-7 displayOff" id="submitLoading">
                            <button class="btn btn-primary submit" type="button" disabled>
                                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                
                            </button>
                        </div>
                            
                        </div>
                    </div>



                    <div class = "row m-0 p-0 displayOff" id = "remove">
                        <div class = "row w-100 text-center registerHeaderContainer">
                            <h3 class="loginHeader">REMOVE APPLICATION</h3>
                        </div>

                        <div class = "row w-100 d-flex align-items-center justify-content-center text-center ErrorContainer">
                            <div class = "col-9">
                                <span class = "error" id="removeError"></span>
                            </div>
                        </div>

                        <div class = "row w-100 d-flex align-items-center justify-content-center text-center inputContainer">
                            <div class = "col-6">
                                @if($count > 0)
                                    <select class = "form-select" id = "appSelection">
                                    @foreach($verifiedApps as $verifiedApp)

                                        <option value = "{{$verifiedApp->id}}">{{$verifiedApp->app_name}}</option>

                                    @endforeach
                                    </select>
                                @else
                                    <label>No apps registered</label>
                                @endif
                            </div>
                        </div>

                        <div class = "row w-100 d-flex align-items-center justify-content-center text-center submitContainer">
                            <div class = "col-7" id="removeContainer">
                                <button class="btn btn-danger submit" id="removeButton">remove</button>
                            </div>

                            <div class = "col-7 displayOff" id="removeLoading">
                            <button class="btn btn-danger submit" type="button" disabled>
                                <span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span>
                                
                            </button>
                            
                        </div>
                    </div>
                    

                </div>
            </div>

        </div>


    <script>


        function showRegister(){
            $("#register").addClass("displayOn");
            $("#register").removeClass("displayOff");
            $("#remove").addClass("displayOff");
            $("#remove").removeClass("displayOn");
        }


        function showRemove(){
            $("#register").removeClass("displayOn");
            $("#register").addClass("displayOff");
            $("#remove").removeClass("displayOff");
            $("#remove").addClass("displayOn");
        }

        $(document).ready(function() {

            $('#logout').on('click', function(event) {
                window.location.href = "{{route('index')}}";
            });

            $('#dashboard').on('click', function(event) {
                window.location.href = "{{config('app.url')}}/{{config('horizon.path')}}";
            });

            $('#submit').on('click', function(event) {
                event.preventDefault();
                $('#modalInfo').empty();
                $('#applicationError').empty();
                    appName = $('#appName').val();
                    if(appName !== ""){
                        count = 0;
                    }else{
                        count = 1;
                    }

                    if(count === 0){
                        $('#submitContainer').addClass("displayOff");
                        $('#submitContainer').removeClass("displayOn");

                        $('#submitLoading').removeClass("displayOff");
                        $('#submitLoading').addClass("displayOn");
                        let _token = $('meta[name="csrf-token"]').attr('content');
                        $.ajax({

                                url:"{{route('registerStore')}}",
                                type:"POST",
                                data:{
                                    _token: _token,
                                    appName: appName,
                                },
                                success:function(response){
                                    if(response){
                                        if(response.success){
                                            
                                            $('#modalInfo').append("The application '"+ response.appName + "' has been successfully registered.<br/> The Application ID and verified token should be saved securely in the service that uses the MYDNS SWIFT api and sent with each api request.<br/><br/><br/> <b>Application ID:<br/> "+response.appID+"<br/><br/> Token: "+response.token+"</b>")
                                            $("#myModal").modal("show");
                                            $('#submitContainer').addClass("displayOn");
                                            $('#submitContainer').removeClass("displayOff");

                                            $('#submitLoading').removeClass("displayOn");
                                            $('#submitLoading').addClass("displayOff");
                                            $('#myModal').on('hidden.bs.modal', function () {
                                                location.reload(true);
                                            })
                                        }else{
                                            
                                            $('#modalInfo').append("There was an error in your request. code: "+response.message)
                                            $("#myModal").modal("show");

                                            $('#submitContainer').addClass("displayOn");
                                            $('#submitContainer').removeClass("displayOff");

                                            $('#submitLoading').removeClass("displayOn");
                                            $('#submitLoading').addClass("displayOff");
                                        }

                                    }
                                    
                            }
                        });
                    }else{
                        $('#applicationError').append("application name is required");
                    }
                

                
            });


            $('#removeButton').on('click', function(event) {
                event.preventDefault();
                $('#removeError').empty();
                    appSelection = $('#appSelection').val();
                    $('#modalInfo').empty();

                    $('#removeContainer').addClass("displayOff");
                    $('#removeContainer').removeClass("displayOn");

                    $('#removeLoading').removeClass("displayOff");
                    $('#removeLoading').addClass("displayOn");
                    let _token = $('meta[name="csrf-token"]').attr('content');
                    $.ajax({

                            url:"{{route('remove')}}",
                            type:"POST",
                            data:{
                                _token: _token,
                                appSelection: appSelection,
                            },
                            success:function(response){
                                if(response){
                                    if(response.success){
                                        
                                        $('#modalInfo').append("The application has been removed. Please note that its respective Application ID and verified token will no longer be usable in the MYDNS SWIFT api authorization process.")
                                        $("#myModal").modal("show");
                                        $('#removeContainer').addClass("displayOn");
                                        $('#removeContainer').removeClass("displayOff");

                                        $('#removeLoading').removeClass("displayOn");
                                        $('#removeLoading').addClass("displayOff");
                                        $('#myModal').on('hidden.bs.modal', function () {
                                                location.reload(true);
                                        })
                                    }else{
                                        
                                        $('#modalInfo').append("There was an error in your request. code: "+response.message)
                                        $("#myModal").modal("show");
                                        $('#removeContainer').addClass("displayOn");
                                        $('#removeContainer').removeClass("displayOff");

                                        $('#removeLoading').removeClass("displayOn");
                                        $('#removeLoading').addClass("displayOff"); 
                                    }

                                }
                                
                        }
                    });
                    
                

                
            });
        });
    </script>
    </body>
    @endsection