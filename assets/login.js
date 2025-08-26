const loginTab = document.getElementById("loginTab");
const registerTab = document.getElementById("registerTab");
const loginForm = document.getElementById("loginForm");
const registerForm = document.getElementById("registerForm");

loginTab.addEventListener("click", () => {
    loginForm.classList.remove("hidden");
    registerForm.classList.add("hidden");

    loginTab.classList.add("bg-white", "text-blue-600");
    loginTab.classList.remove("text-gray-500");

    registerTab.classList.add("text-gray-500");
    registerTab.classList.remove("bg-white", "text-blue-600");
});

registerTab.addEventListener("click", () => {
    registerForm.classList.remove("hidden");
    loginForm.classList.add("hidden");

    registerTab.classList.add("bg-white", "text-blue-600");
    registerTab.classList.remove("text-gray-500");

    loginTab.classList.add("text-gray-500", "hover:text-blue-600");
    loginTab.classList.remove("bg-white", "text-white");
});

const loginBtn = document.getElementById("loginBtn");
const registerBtn = document.getElementById("registerBtn");

// fake admin
const adminManager = [
    {
        id: "1",
        username: "user1",
        password: "password",
        email: "admin@gmail.com",
    },
    {
        id: "2",
        username: "user2",
        password: "password",
        email: "admin@gmail.com",
    },
];
//fake user
const users = [
    {
        id: "1",
        username: "user1",
        password: "password",
        email: "user1@gmail.com",
    },
    {
        id: "2",
        username: "user2",
        password: "password",
        email: "user2@gmail.com",
    },
];
loginBtn.addEventListener("click", () => {
    const emailLogin = document.getElementById("emailLogin").value.trim();
    const password = document.getElementById("password").value.trim();

    document.getElementById("emailError").textContent = "";
    document.getElementById("passwordError").textContent = "";

    let hasError = false;

    if (!emailLogin) {
        document.getElementById("emailError").textContent = "Email is required";
        hasError = true;
    }

    if (!password) {
        document.getElementById("passwordError").textContent = "Password is required";
        hasError = true;
    }

    if (hasError) return;

    // const foundUser = users.find((u) => u.email === emailLogin && u.password === password);

    if (adminManager.find((u) => u.email === emailLogin && u.password === password)) {
        alert("Welcome Admin!");
        location.assign("http://127.0.0.1:5500/dashboard.html");
    } else if (users.find((u) => u.email === emailLogin && u.password === password)) {
        alert("Welcome Member!");
        location.assign("http://127.0.0.1:5500/dashboardMember.html");
    } else {
        document.getElementById("passwordError").textContent = "Invalid email or password";
        console.log("false");
    }
});

registerBtn.addEventListener("click", () => {
    const emailLogin = document.getElementById("emailLogin").value.trim();
    const password = document.getElementById("password").value.trim();

    document.getElementById("emailError").textContent = "";
    document.getElementById("passwordError").textContent = "";

    let hasError = false;

    if (!emailLogin) {
        document.getElementById("emailError").textContent = "Email is required";
        hasError = true;
    }

    if (!password) {
        document.getElementById("passwordError").textContent = "Password is required";
        hasError = true;
    }

    if (hasError) return;

    const foundUser = users.find((u) => u.email === emailLogin && u.password === password);

    if (foundUser) {
        console.log(foundUser);
        console.log("true");
        alert("Login successful!");
        location.assign("./dashboardMember.html");
    } else {
        document.getElementById("passwordError").textContent = "Invalid email or password";
        console.log("false");
    }
});