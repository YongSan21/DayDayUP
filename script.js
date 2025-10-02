document.addEventListener("DOMContentLoaded", function() {
    var button = document.getElementById("backBtn");

    window.onscroll = function() {
        if (window.pageYOffset > 20) {
            button.style.display = "block";
        } else {
            button.style.display = "none";
        }
    };

    button.onclick = function() {
        window.scrollTo({top: 0, behavior: 'smooth'});
    };
});
