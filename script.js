// ===== THEME HANDLING (LIGHT / DARK) =====
function setTheme(isDark) {
  const body = document.body;
  const toggleBtn = document.getElementById("themeToggle");

  if (isDark) {
    body.classList.add("dark");
    localStorage.setItem("theme", "dark");
    if (toggleBtn) toggleBtn.textContent = "☀️ Light Mode";
  } else {
    body.classList.remove("dark");
    localStorage.setItem("theme", "light");
    if (toggleBtn) toggleBtn.textContent = "🌙 Dark Mode";
  }
}

document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("regForm");
  const msgBox = document.getElementById("msg-box");
  const address = document.getElementById("address");
  const charCount = document.getElementById("charCount");
  const themeToggle = document.getElementById("themeToggle");
  const printBtn = document.getElementById("printBtn");

  // ===== Apply saved theme on load =====
  const savedTheme = localStorage.getItem("theme");
  if (savedTheme === "dark") {
    setTheme(true);
  } else {
    setTheme(false);
  }

  // Toggle theme on button click
  if (themeToggle) {
    themeToggle.addEventListener("click", () => {
      const isDark = document.body.classList.contains("dark");
      setTheme(!isDark);
    });
  }

  // Print button (on result page)
  if (printBtn) {
    printBtn.addEventListener("click", () => {
      window.print();
    });
  }

  // Live character count for address
  if (address && charCount) {
    charCount.textContent = `${address.value.length} / 250 characters`;
    address.addEventListener("input", () => {
      charCount.textContent = `${address.value.length} / 250 characters`;
    });
  }

  // Form submit validation
  if (form) {
    form.addEventListener("submit", (e) => {
      let errors = [];

      const fullname = document.getElementById("fullname").value.trim();
      const email = document.getElementById("email").value.trim();
      const phone = document.getElementById("phone").value.trim();
      const course = document.getElementById("course").value;
      const dob = document.getElementById("dob").value;
      const addressVal = address.value.trim();
      const agree = document.getElementById("agree").checked;

      // Simple checks
      if (!fullname) errors.push("Full Name is required.");
      if (!email) errors.push("Email is required.");
      if (!phone || !/^[0-9]{10}$/.test(phone)) {
        errors.push("Valid 10-digit Mobile Number is required.");
      }

      // Gender selected?
      const genderSelected = document.querySelector(
        'input[name="gender"]:checked'
      );
      if (!genderSelected) errors.push("Please select a Gender.");

      if (!course) errors.push("Please select a Course.");
      if (!dob) errors.push("Date of Birth is required.");
      if (!addressVal) errors.push("Address is required.");
      if (!agree) errors.push("Please confirm that information is correct.");

      if (errors.length > 0) {
        e.preventDefault(); // Stop form submission
        msgBox.className = "";
        msgBox.classList.add("error");
        msgBox.innerHTML = errors.join("<br>");
        msgBox.style.display = "block";

        // Simple jQuery effect to highlight card on error
        if (window.$) {
          $(".card").stop(true, true).fadeOut(80).fadeIn(80);
        }
      } else {
        // No errors: small success message + loading animation on button
        msgBox.className = "";
        msgBox.classList.add("success");
        msgBox.textContent = "Form looks good! Submitting...";
        msgBox.style.display = "block";

        const submitBtn = form.querySelector(".btn.primary");
        if (submitBtn) {
          submitBtn.classList.add("loading");
        }
        // Allow form to submit normally to process.php
      }
    });
  }
});

// jQuery: highlight form-group on focus/blur
$(document).ready(function () {
  $("input, select, textarea").on("focus", function () {
    $(this).closest(".form-group").addClass("focused");
  });

  $("input, select, textarea").on("blur", function () {
    $(this).closest(".form-group").removeClass("focused");
  });
});
