
        // JavaScript to switch between the two pages
        function showPage(pageId) {
            // Hide all main pages
            document.getElementById('welcome-page').style.display = 'none'; 
            document.getElementById('dashboard-page').style.display = 'none';
            // Adding the donate page to the list of pages to hide
            const donatePage = document.getElementById('donate-page');
            if (donatePage) {
                donatePage.style.display = 'none';
            }

            // Show the requested page
            const requestedPage = document.getElementById(pageId);
            if (requestedPage) {
                requestedPage.style.display = 'block';
            }
        }
        
        // Initially show the welcome page
        window.onload = function() {
            showPage('welcome-page');
        };

//code made for hide the login button and register button
        // ... your existing showPage() function ...

        // This function will check if the user is logged in and hide the buttons.
        function updateAuthButtons() {
            // Check for a flag in local storage.
            // In a real application, you'd set this after a successful login.
            const isLoggedIn = localStorage.getItem('isLoggedIn') === 'true'; 
            const loginButton = document.querySelector('.auth-buttons .login');
            const registerButton = document.querySelector('.auth-buttons .register');

            if (isLoggedIn) {
                // If logged in, hide the Login and Register buttons.
                if (loginButton) loginButton.style.display = 'none';
                if (registerButton) registerButton.style.display = 'none';
            } else {
                // If not logged in, ensure they are visible.
                if (loginButton) loginButton.style.display = 'inline-block';
                if (registerButton) registerButton.style.display = 'inline-block';
            }
        }
        
        // Initial call to hide/show buttons on page load
        window.onload = function() {
            showPage('welcome-page');
            updateAuthButtons();
        };
function showPage(pageId) {
        document.getElementById('welcome-page').style.display = 'none';
        document.getElementById('dashboard-page').style.display = 'none';
        const donatePage = document.getElementById('donate-page');
        if (donatePage) {
            donatePage.style.display = 'none';
        }

        const requestedPage = document.getElementById(pageId);
        if (requestedPage) {
            requestedPage.style.display = 'block';
        }
    }

    function updateAuthButtons() {
        const isLoggedIn = localStorage.getItem('isLoggedIn') === 'true';
        const loginButton = document.querySelector('.auth-buttons .login');
        const registerButton = document.querySelector('.auth-buttons .register');
        const adminLoginButton = document.querySelector('.auth-buttons a[href="adminlogin.html"]'); // Select the Admin Login button
        const logoutButton = document.querySelector('.auth-buttons .logout');

        if (isLoggedIn) {
            if (loginButton) loginButton.style.display = 'none';
            if (registerButton) registerButton.style.display = 'none';
            if (adminLoginButton) adminLoginButton.style.display = 'none';
            if (logoutButton) logoutButton.style.display = 'block';
        } else {
            if (loginButton) loginButton.style.display = 'inline-block';
            if (registerButton) registerButton.style.display = 'inline-block';
            if (adminLoginButton) adminLoginButton.style.display = 'inline-block';
            if (logoutButton) logoutButton.style.display = 'none';
        }
    }
    
    // Add the logout function
    function logout() {
        // Remove the login flag from local storage
        localStorage.removeItem('isLoggedIn');
        // Hide dashboard and show welcome page
        showPage('welcome-page');
        // Update button visibility
        updateAuthButtons();
    }

    // Attach the logout function to the new button
    document.addEventListener('DOMContentLoaded', () => {
        const logoutButton = document.querySelector('.auth-buttons .logout');
        if (logoutButton) {
            logoutButton.addEventListener('click', logout);
        }
    });

    // Initial call to hide/show buttons and page on load
    window.onload = function() {
        showPage('welcome-page');
        updateAuthButtons();
    };

    
   // javascript.js

function userLoggedIn(isLoggedIn) {
    const loginBtn = document.querySelector(".btn.login");
    const registerBtn = document.querySelector(".btn.register");
    const adminLoginBtn = document.querySelectorAll(".btn.register")[1]; // 2nd register is Admin Login
    const logoutBtn = document.querySelector(".btn.logout");

    if (isLoggedIn) {
        // Hide login, register, admin login
        loginBtn.style.display = "none";
        registerBtn.style.display = "none";
        adminLoginBtn.style.display = "none";

        // Show logout
        logoutBtn.style.display = "inline-block";
    } else {
        // Show login, register, admin login
        loginBtn.style.display = "inline-block";
        registerBtn.style.display = "inline-block";
        adminLoginBtn.style.display = "inline-block";

        // Hide logout
        logoutBtn.style.display = "none";
    }
}

// Example: User login successful
// Call this after user logs in
// userLoggedIn(true);

// Example: User logout
// Call this after logout button click
document.querySelector(".btn.logout").addEventListener("click", function () {
    userLoggedIn(false);
    alert("You have logged out successfully!");
});

