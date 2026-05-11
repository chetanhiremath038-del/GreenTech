// ── GreenTech Login Logic (No Backend) ──

function loginUser(event) {
  event.preventDefault();

  const user = document.getElementById('loginUser').value.trim();
  const pass = document.getElementById('loginPass').value.trim();

  // Just check fields are not empty, then redirect
  if (!user || !pass) {
    showError('⚠ Please enter your email and password to continue.');
    return;
  }

  // No backend — accept any input and go to homepage
  hideError();

  const btn = document.querySelector('.login-btn');
  btn.textContent = 'Logging in...';
  btn.disabled = true;

  setTimeout(() => {
    window.location.href = 'index.html';
  }, 800);
}

function togglePassword() {
  const input = document.getElementById('loginPass');
  const btn   = document.querySelector('.toggle-pass');
  if (input.type === 'password') {
    input.type = 'text';
    btn.textContent = '🙈';
  } else {
    input.type = 'password';
    btn.textContent = '👁';
  }
}

function showError(msg) {
  const err = document.getElementById('errorMsg');
  err.textContent = msg;
  err.classList.add('show');
}

function hideError() {
  document.getElementById('errorMsg').classList.remove('show');
}

document.addEventListener('DOMContentLoaded', () => {
  document.getElementById('loginUser').addEventListener('input', hideError);
  document.getElementById('loginPass').addEventListener('input', hideError);
});

document.addEventListener('DOMContentLoaded', () => {
  const form = document.getElementById('loginForm');

  form.addEventListener('submit', loginUser);

  document.getElementById('loginUser').addEventListener('input', hideError);
  document.getElementById('loginPass').addEventListener('input', hideError);
});

document.addEventListener("DOMContentLoaded", () => {
  const savedUser = JSON.parse(localStorage.getItem("user"));

  const usernameField = document.getElementById("loginUser");

  if (savedUser && usernameField) {
    usernameField.addEventListener("focus", () => {
      usernameField.value = savedUser.username;
    });
  }
});