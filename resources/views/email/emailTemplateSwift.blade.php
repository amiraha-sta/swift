<!DOCTYPE html>
<html>
    <head>
        <style type="text/css">
            body{
                background-color: white;
                padding:6%;
                max-width: 800px;
                margin: 0 auto;
                font-family: "Lora", serif;
            }

            .lineContainer {

               border:none;
               border-bottom: 1px solid #939492;
            }
	   .logoContainer {
                border-radius: 12px;
                border-radius: 4px;
                /* padding-left: 16px; */
                padding-top: 16px;
                padding-bottom: 16px;
            }

            .titleContainer {
                margin-top: 30px;
                margin-bottom: 50px;
                font-weight: bold;
                font-size: 15px;
                padding-left: 16px;
            }

            .headerContainer {
                font-size: 12px;
                color: rgb(116, 116, 116);
                margin-bottom: 40px;
                padding-left: 16px;
            }

            .bodyContainer {
                font-size: 14px;
                margin-bottom: 30px;
                padding-left: 16px;
            }

            .linkContainer {
                font-size: 14px;
                margin-bottom: 30px;
                padding-left: 16px;
            }

            .footerContainer {
                font-size: 12px;
                color: rgb(92, 92, 92);
                margin-bottom: 40px;
                padding-left: 16px;
            }

            .thankYouContainer {
                font-size: 14px;
 		margin-bottom: 30px;
                padding-left: 16px;
            }

            .endNote {
                font-size: 12px;
                color: rgb(92, 92, 92);
                margin-bottom: 40px;
                padding-left: 16px;
                /* display:flex;
                justify-content: center; */
            }

            .endNoteLogo {
                /* display:flex;
                justify-content: center; */
            }
      </style>  
    </head>
    <body>

        <div class = "logoContainer">
            <header>
                <img src="https://apps.mydns.gov.tt/images/MYDNS-Logo-Single.png" alt="" width="200" />
            </header>
        </div>

        <div class = "titleContainer">
            <h2>{{$details['title']}}</h2>
        </div>

        <div class = "bodyContainer">
            <p>{{$details['body']}}</p>
        </div>


        <div class = "thankYouContainer">
            <p>Thanks,</p>
            <p>MYDNS TEAM</p>
        </div>

        <hr class="lineContainer">

        <div class = "endNoteContainer">
            <header class = "endNoteLogo">
               <img src="https://apps.mydns.gov.tt/images/MYDNS-Logo-Single.png" alt="" width="100" />
            </header>
            <p class="endNote">
               For any further information please contact our head office at (868) 628-6792
	   </p>
        </div>

    </body>
</html>

