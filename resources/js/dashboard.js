// Simple dashboard JS to call exams API
import axios from "axios";

function setAuthHeader(token) {
    if (token) {
        axios.defaults.headers.common["Authorization"] = `Bearer ${token}`;
    } else {
        delete axios.defaults.headers.common["Authorization"];
    }
}

function saveToken(token) {
    localStorage.setItem("api_token", token);
    setAuthHeader(token);
}

function clearToken() {
    localStorage.removeItem("api_token");
    setAuthHeader(null);
}

window.login = async function () {
    const email = document.getElementById("login-email").value;
    const password = document.getElementById("login-password").value;
    try {
        const res = await axios.post("/api/v1/login", { email, password });
        const token = res.data.token;
        if (token) {
            saveToken(token);
            document.getElementById("login-box").classList.add("hidden");
            document.getElementById("dashboard-box").classList.remove("hidden");
            document.getElementById("login-status").textContent = email;
            await loadExams();
        }
    } catch (err) {
        console.error(err);
        alert("فشل تسجيل الدخول");
    }
};

window.logout = async function () {
    try {
        await axios.post("/api/v1/logout");
    } catch (err) {
        // ignore
    }
    clearToken();
    document.getElementById("login-box").classList.remove("hidden");
    document.getElementById("dashboard-box").classList.add("hidden");
    document.getElementById("exams-list").innerHTML = "";
};

window.loadExams = async function () {
    try {
        const res = await axios.get("/api/v1/exams");
        const list = document.getElementById("exams-list");
        list.innerHTML = "";
        // collection returned by resource is in data.data when paginated
        const items = res.data.data || res.data;
        items.forEach((e) => {
            const li = document.createElement("li");
            li.textContent = `${e.title} — ${e.academic_year || ""}`;
            list.appendChild(li);
        });
    } catch (err) {
        console.error(err);
        if (err.response && err.response.status === 401) {
            alert("غير مصرح - الرجاء تسجيل الدخول");
            logout();
        }
    }
};

// initialize
const existing = localStorage.getItem("api_token");
if (existing) {
    setAuthHeader(existing);
    // show dashboard and load data when DOM ready
    window.addEventListener("DOMContentLoaded", () => {
        const loginBox = document.getElementById("login-box");
        const dashBox = document.getElementById("dashboard-box");
        if (loginBox) loginBox.classList.add("hidden");
        if (dashBox) dashBox.classList.remove("hidden");
        loadExams();
    });
}
