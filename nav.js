function toggleMenu() {
    var dropdownList = document.getElementById("Dropdown");
    dropdownList.classList.toggle("show"); // Toggle the "show" class
}

window.onclick = function (event) {
    if (!event.target.matches('.icon')) {
        var dropdownList = document.getElementById("Dropdown");
        if (dropdownList.classList.contains('show')) {
            dropdownList.classList.remove('show');
        }
    }
};
