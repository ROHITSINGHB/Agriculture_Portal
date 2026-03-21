<?php
include ('fsession.php');
ini_set('memory_limit', '-1');

if(!isset($_SESSION['farmer_login_user'])){
header("location: ../index.php");} // Redirecting To Home Page
$query4 = "SELECT * from farmerlogin where email='$user_check'";
              $ses_sq4 = mysqli_query($conn, $query4);
              $row4 = mysqli_fetch_assoc($ses_sq4);
              $para1 = $row4['farmer_id'];
              $para2 = $row4['farmer_name'];
			  
?>

<!DOCTYPE html>
<html>
<?php require ('fheader.php');  ?>
 <style>

.chat-box {
  height: 59vh; 
  overflow-y: scroll;
}


		.message {
			margin-bottom: 10px;
			padding: 10px;
			padding-bottom: 0;
			border-radius: 10px;
			display: inline-block;
			max-width: 85%;
		
			
			word-wrap: break-word;
			white-space: normal;
		}

		.left-side {
			background-color: lightgray;
			float: left;
		}

		.right-side {
			background-color: lightgreen;
			float: right;
		}		
			
		.popup {
			position: fixed;
			bottom: 20vh;
			left: 50%;
			transform: translateX(-50%);
			background-color: rgba(0, 0, 0, 0.6);
			color: white;
			border-radius: 5px;
			padding: 10px 20px;
			font-size: 16px;
			display: none;
		}
				
 </style>
  <body class="bg-white" id="top">
  
<?php include ('fnav.php');  ?>
 	
  <section class="section section-shaped section-lg">
    <div class="shape shape-style-1 shape-primary">
      <span></span>
      <span></span>
      <span></span>
      <span></span>
      <span></span>
      <span></span>
      <span></span>
      <span></span>
      <span></span>
      <span></span>
    </div>
<!-- ======================================================================================================================================== -->


    <div class="container-fluid">
        <div class="row">
            <div class="col-md-12 ">
			
				<div class="card text-white bg-gradient-white mt--6">
				
				<div class="card-header bg-gradient-secondary d-flex">

					<span class="text-default display-4">
						<img src="../assets/img/chatgpt.svg" class="rounded-circle img-fluid" width="" alt="Chat GPT Logo"> Chat GPT
					</span>

					<div class="ml-auto">
						<button class="btn btn-info" onclick="window.print()">Print</button>
						<button class="btn btn-danger mr-2 " onclick="clearContent()">Clear Chat</button>					
					</div>								
				</div>

				 <div class="card-body chat-box rounded p1" id="chatbox"><span id="copy-popup" class="popup">Copied!</span></div>
				 							
							 <div class="card-footer bg-gradient-secondary">
                                <div class="form-group row">
                                    <div class="col-md-10 mb-1">
                                        <input id="userInput" type="text" class="form-control text-dark"
                                            placeholder="Type your message here..." />
                                    </div>

                                    <div class="col-md-2">
                                        <input id="sendButton" type="button" value="SUBMIT" class=" form-control btn btn-success btn-block" />
                                    </div>
                                </div>
                            </div>
							
	 </div>

    </div>
       </div>
	</div>
		
</section>

    <?php require("footer.php");?>
<script>
function clearContent(){
    document.getElementById('chatbox').innerHTML = '';
}
	
const url = new URL(window.location.href);
const apiKey = "AIzaSyB50ZIox-s8KvjTGjhqHEsICBMMJxA4qtE";   // apikey 
const chatbox = $("#chatbox");
const userInput = $("#userInput");
const sendButton = $("#sendButton");
let messages = [];

sendButton.on("click", () => {
    const message = userInput.val();
    if (message) {
        messages.push({
            "role": "user",
            "content": message
        });
		const displaytext = window.markdownit().render(message);
		let userMessageHtml = '<pre><div class="message right-side "  >' + displaytext + '</div></pre>';
		chatbox.append(userMessageHtml);
		chatbox.animate({ scrollTop: 20000000 }, "slow");
        userInput.val("");
        sendButton.val("Generating Response...");
		sendButton.prop("disabled", true);
        fetchMessages();
    }
});


userInput.on("keydown", (event) => {
    if (event.keyCode === 13 && !event.ctrlKey && !event.shiftKey) {
        event.preventDefault();
        sendButton.click();
    } else if (event.keyCode === 13 && (event.ctrlKey || event.shiftKey)) {
        event.preventDefault();
        const cursorPosition = userInput.prop("selectionStart");
        const currentValue = userInput.val();

        userInput.val(
            currentValue.slice(0, cursorPosition) +
            "\n" +
            currentValue.slice(cursorPosition)
        );
        userInput.prop("selectionStart", cursorPosition + 1);

        userInput.prop("selectionEnd", cursorPosition + 1);
    }
});

function fetchMessages() {
    // We'll send only the latest user message to Gemini (stateless chat)
    const lastMessage = messages[messages.length - 1].content;

    var settings = {
        url: "https://generativelanguage.googleapis.com/v1/models/gemini-1.5-flash-latest:generateContent?key=" + apiKey,
        method: "POST",
        timeout: 0,
        headers: {
            "Content-Type": "application/json"
        },
        data: JSON.stringify({
            contents: [
                {
                    parts: [
                        { text: lastMessage }
                    ]
                }
            ]
        })
    };

    $.ajax(settings).done(function (response) {
        // Gemini response structure:
        // response.candidates[0].content.parts[0].text
        const reply =
            response &&
            response.candidates &&
            response.candidates[0] &&
            response.candidates[0].content &&
            response.candidates[0].content.parts &&
            response.candidates[0].content.parts[0].text
                ? response.candidates[0].content.parts[0].text
                : "Sorry, I couldn't understand the response from the model.";

        messages.push({
            role: "assistant",
            content: reply
        });

        const htmlText = window.markdownit().render(reply);
        const botId = CryptoJS.MD5(htmlText);
        const botMessageHtml =
            '<pre><div class="message left-side" id="' + botId + '">' +
            htmlText +
            '</div><i class="far fa-clipboard ml-1 btn btn-outline-dark" id="' +
            botId +
            '-copy"></i></pre>';

        chatbox.append(botMessageHtml);

        // Copy-to-clipboard logic
        var copyIcon = document.getElementById(botId + '-copy');
        var copyText = document.getElementById(botId);

        copyIcon.addEventListener("click", function () {
            var tempTextarea = document.createElement("textarea");
            tempTextarea.value = copyText.textContent;
            document.body.appendChild(tempTextarea);
            tempTextarea.select();
            document.execCommand("copy");
            document.body.removeChild(tempTextarea);

            var copyPopup = document.getElementById("copy-popup");
            copyPopup.style.display = "block";
            setTimeout(function () {
                copyPopup.style.display = "none";
            }, 1000);
        });

        chatbox.animate({ scrollTop: 20000000 }, "slow");
        sendButton.val("SUBMIT");
        sendButton.prop("disabled", false);
    }).fail(function (jqXHR, textStatus, errorThrown) {
        sendButton.val("ERROR");

        let msg = "Unknown error";
        try {
            if (jqXHR.responseJSON && jqXHR.responseJSON.error && jqXHR.responseJSON.error.message) {
                msg = jqXHR.responseJSON.error.message;
            } else if (jqXHR.responseText) {
                msg = jqXHR.responseText;
            }
        } catch (e) { }

        let errorText = "Error: " + msg;
        let errorMessage = '<pre><div class="message left-side text-danger">' + errorText + '</div></pre>';
        chatbox.append(errorMessage);
        chatbox.animate({ scrollTop: 20000000 }, "slow");
    });
}

 </script>
  
</body>
</html>