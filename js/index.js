document.addEventListener("DOMContentLoaded", () => {
  // ----- ELEMENTS -----
  const loginBtn = document.getElementById("loginBtn");
  const logoutBtn = document.getElementById("logoutBtn");
  const signupBtn = document.getElementById("signupBtn");
  const loginModal = document.getElementById("loginModal");
  const signupModal = document.getElementById("signupModal");
  const closeLogin = document.getElementById("closeModal");
  const closeSignup = document.getElementById("closeSignup");
  const userStatus = document.getElementById("userStatus");

  // ----- MODAL SHOW/HIDE -----
  loginBtn.addEventListener("click", (e) => {
    e.preventDefault();
    loginModal.style.display = "flex";
  });

  signupBtn.addEventListener("click", (e) => {
    e.preventDefault();
    signupModal.style.display = "flex";
  });

  closeLogin.addEventListener("click", () => loginModal.style.display = "none");
  closeSignup.addEventListener("click", () => signupModal.style.display = "none");

  window.addEventListener("click", (e) => {
    if (e.target === loginModal) loginModal.style.display = "none";
    if (e.target === signupModal) signupModal.style.display = "none";
  });

  // ----- LOGIN -----
  document.getElementById("loginForm").addEventListener("submit", async (e) => {
    e.preventDefault();

    const username = document.getElementById("username").value;
    const password = document.getElementById("password").value;

    const formData = new FormData();
    formData.append("username", username);
    formData.append("password", password);

    try {
      const res = await fetch("customer/auth/login.php", { method: "POST", body: formData });
      const data = await res.json();

    

      if (data.status === "success") {
       window.location.href = "customer/index.php";
      }
    } catch (err) {
      console.error(err);
      alert("Login failed. Try again.");
    }
  });

  // ----- SIGNUP -----
 document.getElementById("signupForm").addEventListener("submit", async (e) => {
  e.preventDefault();

  const username = document.getElementById("newUser").value;
  const email = document.getElementById("newEmail").value;
  const password = document.getElementById("newPass").value;
  const confirm = document.getElementById("confirmPass").value;

  if (password !== confirm) {
    alert("Passwords do not match!");
    return;
  }

  const formData = new FormData();
  formData.append("username", username);
  formData.append("email", email);
  formData.append("password", password);
  formData.append("confirm_password", confirm);

  try {
    const res = await fetch("customer/auth/signup.php", { method: "POST", body: formData });
    const data = await res.json();

    alert(data.message);

    if (data.status === "success") {
      // Redirect to customer/index.php on successful signup
      window.location.href = "customer/index.php";
    }
  } catch (err) {
    console.error(err);
    alert("Signup failed. Try again.");
  }
});
 });

