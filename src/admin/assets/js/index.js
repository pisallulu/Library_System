document.getElementById("toggleIcon").addEventListener("click", function () {
  const passwordInput = document.getElementById("password");
  if (passwordInput.type === "password") {
    passwordInput.type = "text";
    this.classList.remove("bi-eye-fill");
    this.classList.add("bi-eye-slash-fill");
  } else {
    passwordInput.type = "password";
    this.classList.remove("bi-eye-slash-fill");
    this.classList.add("bi-eye-fill");
  }
});