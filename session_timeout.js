const warningTime = 15 * 1000;
let timeoutWarning;

function startSessionTimer(){
	console.log("Session timer started")
	timeoutWarning = setTimeout(function(){
		alert("Your session has been expired");
		window.location.href = "session_timeout.php";
	}, warningTime);
}

window.addEventListener("load", startSessionTimer);
