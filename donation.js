document.addEventListener('DOMContentLoaded', () => {
    fetch('check_login.php')
        .then(response => response.json())
        .then(data => {
            if (!data.loggedIn) {
                alert('You need to sign in before accessing the donation page.');
                window.location.href = 'sign_in.php';
            }
        })
        .catch(error => {
            console.error('Error checking login status:', error);
        });
});
