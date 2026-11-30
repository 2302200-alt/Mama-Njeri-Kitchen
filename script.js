document.addEventListener("DOMContentLoaded", () => {
  const menuButton = document.querySelector(".menu-toggle");
  const nav = document.querySelector("nav");
  if (menuButton && nav) {
    menuButton.addEventListener("click", () => {
      const isOpen = nav.classList.toggle("open");
      menuButton.setAttribute("aria-expanded", String(isOpen));
    });
    nav.querySelectorAll("a").forEach(link => link.addEventListener("click", () => {
      nav.classList.remove("open");
      menuButton.setAttribute("aria-expanded", "false");
    }));
  }

  const dateInput = document.getElementById("date");
  if (dateInput) {
    const today = new Date();
    const localToday = new Date(today.getTime() - today.getTimezoneOffset() * 60000)
      .toISOString().split("T")[0];
    dateInput.min = localToday;
  }

  const form = document.getElementById("reservation-form");
  const message = document.getElementById("form-message");
  if (form) {
    form.addEventListener("submit", event => {
      const phone = document.getElementById("phone");
      const guests = document.getElementById("guests");
      const selectedDate = new Date(`${dateInput.value}T00:00:00`);
      const today = new Date();
      today.setHours(0, 0, 0, 0);
      message.textContent = "";
      message.className = "form-message";

      if (!form.checkValidity()) {
        event.preventDefault();
        message.textContent = "Please complete all required fields correctly.";
        message.classList.add("error");
        form.reportValidity();
        return;
      }
      if (!/^(\+254|0)[17]\d{8}$/.test(phone.value.trim())) {
        event.preventDefault();
        message.textContent = "Enter a valid Kenyan phone number, e.g. 0712345678 or +254712345678.";
        message.classList.add("error");
        phone.focus();
        return;
      }
      if (Number(guests.value) < 1 || Number(guests.value) > 30) {
        event.preventDefault();
        message.textContent = "Guest count must be between 1 and 30.";
        message.classList.add("error");
        guests.focus();
        return;
      }
      if (selectedDate < today) {
        event.preventDefault();
        message.textContent = "Please choose today or a future date.";
        message.classList.add("error");
        dateInput.focus();
      }
    });
  }
});
