const API = "../api.php?action=";

window.addEventListener("load", () => {
    const token = localStorage.getItem("token");

    if (token) {
        profile();     // user is probably logged in
        toggleForm();  // hide login form, show app
    }
});

function register() {
    fetch(API + "register", {
        method: "POST",
        body: JSON.stringify({
            name: uname.value,
            email: email.value,
            password: password.value
        })
    })
    .then(r => r.json())
    .then(d => {
        if(d.error){
            alert(d.error);
        }else{
            alert(d.message);
            window.location.reload();
        }
    });
}

function login() {
    fetch(API + "login", {
        method: "POST",
        body: JSON.stringify({
            email: email.value,
            password: password.value
        })
    })
    .then(r => r.json())
    .then(d => {
        if (d.token){
            localStorage.setItem("token", d.token);
            profile();
        }else{
            alert("Either the email address and/or password is incorrect,or\nthe account does not exist!");
        }
        
    });
}

function profile() {
    fetch(API + "profile", {
        headers: {
            "Authorization": "Bearer " + localStorage.getItem("token")
        }
    })
    .then(r => r.json())
    .then(d =>{
        toggleForm(d);
    });
}

// Logout

function logout() {
    isLogin = !isLogin;
    localStorage.removeItem("token");
    toggleForm();
}

let isLogin = true;


function toggleForm(msg = null) {

    if(!localStorage.getItem("token")){
        isLogin = !isLogin;
        document.getElementById("title").textContent = isLogin ? "Login" : "Register";
        document.getElementById("uname").style.display = isLogin ? "none" : "block";
        document.getElementById("email").style.display = "block";
        document.getElementById("password").style.display = "block";
        document.getElementById("toggle").style.display = "block";
        document.getElementById("actionBtn").textContent = isLogin ? "Login" : "Register";
        document.getElementById("actionBtn").onclick = isLogin ? login : register;

        document.querySelector(".toggle").textContent =
            isLogin ? "Don’t have an account? Register" : "Already have an account? Login";
    } else{
        document.getElementById("title").textContent = "Welcome, " + msg.name+"!";
        document.getElementById("uname").style.display = "none";
        document.getElementById("email").style.display = "none";
        document.getElementById("password").style.display = "none";
        document.getElementById("toggle").style.display = "none";
        document.getElementById("actionBtn").textContent = "Logout";
        document.getElementById("actionBtn").onclick = logout;
    }
}

