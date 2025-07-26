document.querySelectorAll(".read-more-btn").forEach(function (btn) {
  btn.addEventListener("click", function () {
    const moreText = btn.previousElementSibling.querySelector(".read-more");
    if (moreText.style.display === "inline") {
      moreText.style.display = "none";
      btn.textContent = "Read More";
    } else {
      moreText.style.display = "inline";
      btn.textContent = "Read Less";
    }
  });
});
const buttons = document.querySelectorAll(".tab-button");
const contents = document.querySelectorAll(".tab-content");

buttons.forEach((button) => {
  button.addEventListener("click", () => {
    // Remove active class from all buttons
    buttons.forEach((btn) => btn.classList.remove("active"));

    // Add active class to clicked button
    button.classList.add("active");

    // Hide all contents
    contents.forEach((content) => content.classList.remove("active"));

    // Show matching content
    const tabId = button.getAttribute("data-tab");
    document.getElementById(tabId).classList.add("active");
  });
});
