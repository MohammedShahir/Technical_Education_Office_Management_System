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

window.auth = {
    setAuthHeader,
    saveToken,
    clearToken,
};

// Note: login is handled server-side via POST /admin/login.
// JS helpers remain for API token use: clearToken() and setAuthHeader().

// auto-init header if token exists
const existing = localStorage.getItem("api_token");
if (existing) setAuthHeader(existing);
