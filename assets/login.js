const loginTab = document.getElementById("loginTab");
const registerTab = document.getElementById("registerTab");
const loginForm = document.getElementById("loginForm");
const registerForm = document.getElementById("registerForm");

loginTab.addEventListener("click", () => {
    loginForm.classList.remove("hidden");
    registerForm.classList.add("hidden");

    loginTab.classList.add("bg-white", "text-blue-600");
    loginTab.classList.remove("text-gray-500");

    registerTab.classList.add("text-gray-700");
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
