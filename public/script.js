const form = document.getElementById("registerForm");

if (form) {
  form.addEventListener("submit", function(e) {
  e.preventDefault(); // chặn submit mặc định

  // lấy từng input
  let fullName = document.getElementById("fullName").value.trim();
  let email = document.getElementById("email").value.trim();
  let password = document.getElementById("password").value;
  let confirmPassword = document.getElementById("confirmPassword").value;

  // lấy từng div error
  let nameError = document.getElementById("nameError");
  let emailError = document.getElementById("emailError");
  let passError = document.getElementById("passError");
  let confirmError = document.getElementById("confirmError");

  // reset lỗi
  nameError.textContent = "";
  emailError.textContent = "";
  passError.textContent = "";
  confirmError.textContent = "";

  let isValid = true;

  // bắt lỗi đơn giản
  if (fullName === "") {
    nameError.textContent = "Vui lòng nhập họ tên";
    isValid = false;
  }
  if (email === "") {
    emailError.textContent = "Vui lòng nhập email";
    isValid = false;
  }
  if (password === "") {
    passError.textContent = "Vui lòng nhập mật khẩu";
    isValid = false;
  }
  if (confirmPassword !== password || confirmPassword === "") {
    confirmError.textContent = "Mật khẩu nhập lại không khớp";
    isValid = false;
  }

  if (isValid) {
    alert("Đăng ký thành công!");
    form.submit(); // cho phép gửi form
  }
  });
}
// --------------------------------------------------------------
const loginForm = document.getElementById("loginForm");

if (loginForm) {
  loginForm.addEventListener("submit", function(e) {
  e.preventDefault();

  let email = document.getElementById("loginEmail").value.trim();
  let password = document.getElementById("loginPassword").value;

  let emailError = document.getElementById("loginEmailError");
  let passError = document.getElementById("loginPassError");

  // reset lỗi
  emailError.textContent = "";
  passError.textContent = "";

  let isValid = true;

  if (email === "") {
    emailError.textContent = "Vui lòng nhập email";
    isValid = false;
  }

  if (password === "") {
    passError.textContent = "Vui lòng nhập mật khẩu";
    isValid = false;
  }

  if (isValid) {
    alert("Đăng nhập thành công!");
    loginForm.submit();
  }
  });
}
