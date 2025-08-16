// Convert the auto timeout value to milliseconds
var timeout = auto_timeout * 1000;
var appUrl = $('meta[name="app-url"]').attr('content');
// Variables to store the idle timer and the countdown interval
var idleTimer = null;
var timerInterval = null;

$(document).ready(function() {
    $("body").trigger("mousemove");
    $('body').append(html);
});

// Event listener for various user interactions that reset the idle timer
$(document).on(
    'mousemove click mouseup mousedown keydown keypress keyup submit change mouseenter scroll resize dblclick',
    function() {
        sayOut();
    });

// Function to reset the idle timer and start the countdown
function sayOut() {
    clearTimeout(idleTimer);
    clearInterval(timerInterval);
    stayLoggedIn();
    var i = 0;
    console.log(timeout);
    
    idleTimer = setTimeout(
        function() {
            showReminder();
            i++;
            console.log('Time Count :' + i);
        },
        timeout);
}

// Function to show the auto-logout reminder popup and start the countdown
function showReminder() {
    var countdown = popup_show;
    $("#auto-logout").modal('show');
    timerInterval = setInterval(
        function() {
            countdown--;
            if (countdown > -1) {
                $("#reminder-timer").text(countdown);
            } else {
                $("#auto-logout").find('.popup-message').text('Logout.....');
                $("#auto-logout").find(".popup-content").hide();
                clearInterval(timerInterval);
                logout();
            }
        },
        1000);
}

// Function to hide the auto-logout popup and reset the countdown display
function stayLoggedIn() {
    $("#auto-logout").modal('hide');
    $("#reminder-timer").text(popup_show);
}


var html = `<div class="modal fade" id="auto-logout" aria-modal="true">
  <div class="modal-dialog">
    <div class="modal-content" id="auto-logout-content">
        <div class="modal-header">
          <h5 class="modal-title h6">Auto Logout</h5>
          <button type="button" class="close" data-dismiss="modal">
          </button>
        </div>
        <div class="modal-body">
          <h6 class = "pt-5 pb-5 text-center popup-message"> The system will logout automatically
               in <span id="reminder-timer"> `+ popup_show+` </span>
           seconds.</h6></div>
        </div>
    </div>
  </div>
</div>`;

function logout(){
    window.location.href = appUrl+'logout';

}