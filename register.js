// REGISTER LOGIC

document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("loginForm");

  form.addEventListener("submit", function (e) {
    e.preventDefault();

    const inputs = form.querySelectorAll("input");

    const userData = {
      firstName: inputs[0].value,
      lastName: inputs[1].value,
      username: inputs[2].value,
      email: inputs[3].value,
      password: inputs[4].value,
      confirmPassword: inputs[5].value
    };

    // check password match
    if (userData.password !== userData.confirmPassword) {
      alert("❌ Passwords do not match");
      return;
    }

    // save to localStorage
    localStorage.setItem("user", JSON.stringify(userData));

    alert("✅ Registration Successful!");

    // redirect to login page
    window.location.href = "Login.html";
  });
});
const photoInput = document.getElementById('photoInput');
const avatarPreview = document.getElementById('avatarPreview');
const avatarPlaceholder = document.getElementById('avatarPlaceholder');
const photoHint = document.getElementById('photoHint');
const removePhotoBtn = document.getElementById('removePhotoBtn');

photoInput.addEventListener('change', function () {
  const file = this.files[0];
  if (!file) return;

  const reader = new FileReader();
  reader.onload = (e) => {
    avatarPreview.src = e.target.result;
    avatarPreview.style.display = 'block';
    avatarPlaceholder.style.display = 'none';
    photoHint.textContent = file.name.length > 24 ? file.name.slice(0, 22) + '…' : file.name;
    removePhotoBtn.style.display = 'block';
  };
  reader.readAsDataURL(file);
});

function removePhoto() {
  avatarPreview.src = '';
  avatarPreview.style.display = 'none';
  avatarPlaceholder.style.display = 'flex';
  photoHint.textContent = 'Click to upload profile photo';
  removePhotoBtn.style.display = 'none';
  photoInput.value = '';
}