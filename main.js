const card = document.querySelector(".card");
const navButtons = document.querySelectorAll(".card-nav button");

const selectView = (view) => {
  // Mengubah tombol yang aktif
  navButtons.forEach((button) => {
    button.classList.remove("active");

    if (button.classList.contains(view)) {
      button.classList.add("active");
    }
  });

  // SIGN IN
  if (view === "signin") {
    card.style.setProperty("--forms", "0%");
    card.style.setProperty("--hero", "0%");
    card.style.setProperty("--active", "33.33%");
  }

  // SIGN UP
  if (view === "signup") {
    card.style.setProperty("--forms", "-100%");
    card.style.setProperty("--hero", "-100%");
    card.style.setProperty("--active", "66.66%");
  }
};

// Agar tombol tetap benar setelah resize
let resizeTimer;

window.addEventListener("resize", () => {
  card.classList.add("resizing");

  clearTimeout(resizeTimer);

  resizeTimer = setTimeout(() => {
    card.classList.remove("resizing");

    const activeButton = document.querySelector(
      ".card-nav button.active"
    );

    if (activeButton) {
      if (activeButton.classList.contains("signup")) {
        selectView("signup");
      } else {
        selectView("signin");
      }
    }
  }, 150);
});