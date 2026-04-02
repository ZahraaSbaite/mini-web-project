// auth.js — Redirect to homepage after login/registration (no alerts)

// Initialize mock users (only create accounts, NEVER auto-login)
function initMockUsers() {
    if (!localStorage.getItem('users')) {
        const users = [
            { email: 'student@example.com', password: 'password123', name: 'Demo Student', role: 'student' },
            { email: 'teacher@example.com', password: 'password123', name: 'Demo Teacher', role: 'teacher' }
        ];
        localStorage.setItem('users', JSON.stringify(users));
    }
}

// Register new user
function registerUser(name, email, password, role) {
    const users = JSON.parse(localStorage.getItem('users') || '[]');
    if (users.some(u => u.email === email)) {
        return false; // Email exists
    }
    users.push({ name, email, password, role });
    localStorage.setItem('users', JSON.stringify(users));
    return true;
}

// Validate login credentials
function loginUser(email, password) {
    const users = JSON.parse(localStorage.getItem('users') || '[]');
    return users.find(u => u.email === email && u.password === password);
}

// Set current logged-in user
function setCurrentUser(email) {
    localStorage.setItem('currentUser', email);
}

// Get current user object
function getCurrentUser() {
    const email = localStorage.getItem('currentUser');
    if (!email) return null;
    const users = JSON.parse(localStorage.getItem('users') || '[]');
    return users.find(u => u.email === email) || null;
}

// Check if user is logged in
function isUserLoggedIn() {
    return !!localStorage.getItem('currentUser');
}

// Check if current user is a teacher
function isTeacher() {
    const user = getCurrentUser();
    return user && user.role === 'teacher';
}

// Check if current user is a student
function isStudent() {
    const user = getCurrentUser();
    return user && user.role === 'student';
}

// Logout current user
function logout() {
    localStorage.removeItem('currentUser');
}

// Initialize mock users
initMockUsers();

// Handle registration form
document.getElementById('registerForm')?.addEventListener('submit', function (e) {
    e.preventDefault();
    const name = document.getElementById('name').value.trim();
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;
    const confirmPassword = document.getElementById('confirmPassword').value;
    const role = document.querySelector('input[name="role"]:checked')?.value || 'student';
    const errorDiv = document.getElementById('register-error');
    errorDiv.textContent = '';

    // Validation
    if (!name || !email || !password) {
        errorDiv.textContent = 'All fields are required.';
        return;
    }
    if (password.length < 6) {
        errorDiv.textContent = 'Password must be at least 6 characters.';
        return;
    }
    if (password !== confirmPassword) {
        errorDiv.textContent = 'Passwords do not match.';
        return;
    }
    if (!email.includes('@') || !email.includes('.')) {
        errorDiv.textContent = 'Please enter a valid email.';
        return;
    }

    // Register user
    if (!registerUser(name, email, password, role)) {
        errorDiv.textContent = 'Email already registered.';
        return;
    }

    // ✅ AUTO-LOGIN after registration
    setCurrentUser(email);
    
    // ✅ REDIRECT TO HOMEPAGE (no alert message)
    window.location.href = 'index.html';
});

// Handle login form
document.getElementById('loginForm')?.addEventListener('submit', function (e) {
    e.preventDefault();
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value;
    const errorDiv = document.getElementById('login-error');
    errorDiv.textContent = '';

    const user = loginUser(email, password);
    if (user) {
        // ✅ SET LOGIN STATE
        setCurrentUser(email);
        
        // ✅ REDIRECT TO HOMEPAGE (no alert message)
        window.location.href = 'index.html';
    } else {
        errorDiv.textContent = 'Invalid email or password.';
    }
});