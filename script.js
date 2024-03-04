function login() {
  console.log("login Cliocked");
}

function signUp() {
  prompt("Hello");
}
function togglePages() {
  var page1 = document.querySelector(".page1");
  var page2 = document.querySelector(".page2");

  if (page1.body.style.hidden == "true") {
    // If page 1 is visible, hide it and show page 2
    page1.body.style.hidden = "false";
    page2.classList.add("visible");
  } else {
    // If page 2 is visible or both are hidden, hide page 2 and show page 1
    page2.classList.remove("visible");
    page1.classList.add("visible");
  }
}
