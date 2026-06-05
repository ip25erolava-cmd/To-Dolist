const loginBtn =
document.getElementById("loginBtn");

const loginModal =
document.getElementById("loginModal");

const closeBtn =
document.getElementById("closeBtn");

if(loginBtn){

    loginBtn.addEventListener("click", () => {

        loginModal.style.display = "flex";

    });
}

closeBtn.addEventListener("click", () => {

    loginModal.style.display = "none";

});

window.addEventListener("click", (e) => {

    if(e.target == loginModal){

        loginModal.style.display = "none";
    }

});

const historyBtn =
document.getElementById("historyBtn");


const historyModal =
document.getElementById("historyModal");


const closeHistory =
document.getElementById("closeHistory");

historyBtn.addEventListener("click", () => {

    historyModal.style.display = "flex";

});

closeHistory.addEventListener("click", () => {

    historyModal.style.display = "none";

});






