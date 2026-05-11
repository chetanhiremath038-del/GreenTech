/**
 * =============================================
 * GREENTECH — SELL PAGE JAVASCRIPT
 * Professional · Modular · Interactive
 * =============================================
 */

"use strict";

/* ─────────────────────────────────────────
   1. CUSTOM CURSOR
───────────────────────────────────────── */
const CursorManager = (() => {
  const cursor   = document.getElementById("cursor");
  const follower = document.getElementById("cursorFollower");
  let mouseX = 0, mouseY = 0;
  let followerX = 0, followerY = 0;

  function init() {
    if (!cursor || !follower) return;

    document.addEventListener("mousemove", (e) => {
      mouseX = e.clientX;
      mouseY = e.clientY;
      cursor.style.left = mouseX + "px";
      cursor.style.top  = mouseY + "px";
    });

    // Smooth follower via rAF
    (function animateFollower() {
      followerX += (mouseX - followerX) * 0.12;
      followerY += (mouseY - followerY) * 0.12;
      follower.style.left = followerX + "px";
      follower.style.top  = followerY + "px";
      requestAnimationFrame(animateFollower);
    })();

    // Hover expansion
    document.querySelectorAll("a, button, .upload-area, select, input").forEach(el => {
      el.addEventListener("mouseenter", () => {
        cursor.style.width  = "18px";
        cursor.style.height = "18px";
        cursor.style.background = "rgba(34,197,94,0.6)";
        follower.style.width  = "50px";
        follower.style.height = "50px";
      });
      el.addEventListener("mouseleave", () => {
        cursor.style.width  = "10px";
        cursor.style.height = "10px";
        cursor.style.background = "#22c55e";
        follower.style.width  = "32px";
        follower.style.height = "32px";
      });
    });

    document.addEventListener("mouseleave", () => {
      cursor.style.opacity = "0";
      follower.style.opacity = "0";
    });
    document.addEventListener("mouseenter", () => {
      cursor.style.opacity = "1";
      follower.style.opacity = "0.6";
    });
  }

  return { init };
})();


/* ─────────────────────────────────────────
   2. PARTICLE CANVAS
───────────────────────────────────────── */
const ParticleSystem = (() => {
  const canvas = document.getElementById("particleCanvas");
  const ctx    = canvas ? canvas.getContext("2d") : null;
  let particles = [];
  let animId;

  class Particle {
    constructor() { this.reset(); }
    reset() {
      this.x  = Math.random() * canvas.width;
      this.y  = Math.random() * canvas.height;
      this.vx = (Math.random() - 0.5) * 0.3;
      this.vy = (Math.random() - 0.5) * 0.3;
      this.r  = Math.random() * 1.8 + 0.5;
      this.alpha = Math.random() * 0.5 + 0.1;
      this.life  = Math.random() * 200 + 100;
      this.age   = 0;
    }
    update() {
      this.x   += this.vx;
      this.y   += this.vy;
      this.age += 1;
      if (this.age > this.life) this.reset();
    }
    draw() {
      const fade = this.age < 20 ? this.age / 20 : this.age > this.life - 20 ? (this.life - this.age) / 20 : 1;
      ctx.beginPath();
      ctx.arc(this.x, this.y, this.r, 0, Math.PI * 2);
      ctx.fillStyle = `rgba(34,197,94,${this.alpha * fade})`;
      ctx.fill();
    }
  }

  function resize() {
    if (!canvas) return;
    canvas.width  = window.innerWidth;
    canvas.height = window.innerHeight;
  }

  function drawConnections() {
    for (let i = 0; i < particles.length; i++) {
      for (let j = i + 1; j < particles.length; j++) {
        const dx = particles[i].x - particles[j].x;
        const dy = particles[i].y - particles[j].y;
        const dist = Math.sqrt(dx * dx + dy * dy);
        if (dist < 100) {
          ctx.beginPath();
          ctx.strokeStyle = `rgba(34,197,94,${0.06 * (1 - dist / 100)})`;
          ctx.lineWidth = 0.5;
          ctx.moveTo(particles[i].x, particles[i].y);
          ctx.lineTo(particles[j].x, particles[j].y);
          ctx.stroke();
        }
      }
    }
  }

  function loop() {
    ctx.clearRect(0, 0, canvas.width, canvas.height);
    particles.forEach(p => { p.update(); p.draw(); });
    drawConnections();
    animId = requestAnimationFrame(loop);
  }

  function init() {
    if (!canvas || !ctx) return;
    resize();
    window.addEventListener("resize", resize);
    const count = Math.min(80, Math.floor(window.innerWidth / 18));
    particles = Array.from({ length: count }, () => new Particle());
    loop();
  }

  return { init };
})();


/* ─────────────────────────────────────────
   3. HEADER — SCROLL EFFECT
───────────────────────────────────────── */
const HeaderManager = (() => {
  const header = document.getElementById("header");

  function init() {
    if (!header) return;
    window.addEventListener("scroll", () => {
      header.classList.toggle("scrolled", window.scrollY > 60);
    }, { passive: true });
  }

  return { init };
})();


/* ─────────────────────────────────────────
   4. MOBILE MENU
───────────────────────────────────────── */
const MobileMenu = (() => {
  const btn  = document.getElementById("hamburger");
  const menu = document.getElementById("mobileMenu");

  function init() {
    if (!btn || !menu) return;
    btn.addEventListener("click", () => {
      const open = menu.classList.toggle("open");
      btn.classList.toggle("open", open);
      btn.setAttribute("aria-expanded", open);
    });

    // Close on outside click
    document.addEventListener("click", (e) => {
      if (!menu.contains(e.target) && !btn.contains(e.target)) {
        menu.classList.remove("open");
        btn.classList.remove("open");
      }
    });
  }

  return { init };
})();


/* ─────────────────────────────────────────
   5. ECO RING ANIMATION
───────────────────────────────────────── */
const EcoRing = (() => {
  function init() {
    const ring = document.getElementById("ecoRing");
    if (!ring) return;

    // circumference = 2π × 34 ≈ 213.6
    const circumference = 2 * Math.PI * 34;
    const targetOffset  = circumference * (1 - 0.98); // 98%

    const observer = new IntersectionObserver((entries) => {
      if (entries[0].isIntersecting) {
        ring.style.strokeDashoffset = targetOffset;
        observer.disconnect();
      }
    }, { threshold: 0.5 });

    observer.observe(ring);
  }

  return { init };
})();


/* ─────────────────────────────────────────
   6. TOAST NOTIFICATIONS
───────────────────────────────────────── */
const Toast = (() => {
  const el = document.getElementById("toast");
  let timer;

  function show(message, type = "default", duration = 3000) {
    if (!el) return;
    el.textContent = message;
    el.className   = `toast ${type} show`;
    clearTimeout(timer);
    timer = setTimeout(() => {
      el.classList.remove("show");
    }, duration);
  }

  return { show };
})();


/* ─────────────────────────────────────────
   7. FORM VALIDATION HELPERS
───────────────────────────────────────── */
const Validator = (() => {
  function showError(id, msg) {
    const el = document.getElementById(id);
    if (el) el.textContent = msg;
  }

  function clearError(id) {
    const el = document.getElementById(id);
    if (el) el.textContent = "";
  }

  function validateEmail(email) {
    return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
  }

  function validatePhone(phone) {
    return /^[+\d\s\-()]{7,15}$/.test(phone.trim());
  }

  function validatePincode(pin) {
    return /^\d{6}$/.test(pin.trim());
  }

  function validateStep1() {
    let valid = true;

    const name  = document.getElementById("fullName")?.value.trim();
    const phone = document.getElementById("phone")?.value.trim();
    const email = document.getElementById("email")?.value.trim();

    clearError("nameError");
    clearError("phoneError");
    clearError("emailError");

    if (!name || name.length < 2) {
      showError("nameError", "Please enter your full name.");
      valid = false;
    }
    if (!validatePhone(phone)) {
      showError("phoneError", "Enter a valid phone number.");
      valid = false;
    }
    if (!validateEmail(email)) {
      showError("emailError", "Enter a valid email address.");
      valid = false;
    }

    return valid;
  }

  function validateStep2() {
    let valid = true;

    const device    = document.getElementById("deviceName")?.value.trim();
    const category  = document.getElementById("category")?.value;
    const condition = document.getElementById("condition")?.value;

    clearError("deviceError");
    clearError("categoryError");
    clearError("conditionError");

    if (!device) {
      showError("deviceError", "Please enter the device name.");
      valid = false;
    }
    if (!category) {
      showError("categoryError", "Select a category.");
      valid = false;
    }
    if (!condition) {
      showError("conditionError", "Select the device condition.");
      valid = false;
    }

    return valid;
  }

  function validateStep3() {
    let valid = true;

    const address = document.getElementById("address")?.value.trim();
    const city    = document.getElementById("city")?.value.trim();
    const pincode = document.getElementById("pincode")?.value.trim();
    const date    = document.getElementById("pickupDate")?.value;
    const img     = document.getElementById("imageUpload");

    clearError("addressError");
    clearError("cityError");
    clearError("pincodeError");
    clearError("dateError");

    if (!address || address.length < 10) {
      showError("addressError", "Enter your full pickup address.");
      valid = false;
    }
    if (!city) {
      showError("cityError", "Enter your city.");
      valid = false;
    }
    if (!validatePincode(pincode)) {
      showError("pincodeError", "Enter a valid 6-digit pincode.");
      valid = false;
    }
    if (!date) {
      showError("dateError", "Please select a pickup date.");
      valid = false;
    } else {
      const today    = new Date();
      today.setHours(0,0,0,0);
      const selected = new Date(date);
      if (selected < today) {
        showError("dateError", "Pickup date must be today or later.");
        valid = false;
      }
    }
    if (!img?.files?.length) {
      Toast.show("📸 Please upload a device image.", "error");
      valid = false;
    }

    return valid;
  }

  return { validateStep1, validateStep2, validateStep3 };
})();


/* ─────────────────────────────────────────
   8. STEP NAVIGATOR
───────────────────────────────────────── */
const StepNavigator = (() => {
  let current = 1;
  const totalSteps = 3;

  function goTo(step) {
    // Deactivate current
    const prevStep = document.getElementById(`step${current}`);
    if (prevStep) prevStep.classList.remove("active");

    // Activate new
    current = step;
    const nextStep = document.getElementById(`step${current}`);
    if (nextStep) nextStep.classList.add("active");

    updateStepsBar();
    scrollToCard();
  }

  function updateStepsBar() {
    for (let i = 1; i <= totalSteps; i++) {
      const stepEl = document.querySelector(`.step[data-step="${i}"]`);
      const lineEl = document.querySelectorAll(".step-line")[i - 1];
      if (!stepEl) continue;
      stepEl.classList.remove("active", "done");
      if (i < current)       stepEl.classList.add("done");
      else if (i === current) stepEl.classList.add("active");
      if (lineEl) lineEl.classList.toggle("done", i < current);
    }
  }

  function scrollToCard() {
    const card = document.getElementById("sellCard");
    if (card) {
      const top = card.getBoundingClientRect().top + window.scrollY - 120;
      window.scrollTo({ top, behavior: "smooth" });
    }
  }

  function init() {
    // Step 1 → 2
    document.getElementById("toStep2")?.addEventListener("click", () => {
      if (Validator.validateStep1()) goTo(2);
      else Toast.show("⚠️ Please fix the errors above.", "error");
    });

    // Step 2 → 1 (back)
    document.getElementById("toStep1Back")?.addEventListener("click", () => goTo(1));

    // Step 2 → 3
    document.getElementById("toStep3")?.addEventListener("click", () => {
      if (Validator.validateStep2()) goTo(3);
      else Toast.show("⚠️ Please fill all required fields.", "error");
    });

    // Step 3 → 2 (back)
    document.getElementById("toStep2Back")?.addEventListener("click", () => goTo(2));
  }

  return { init, goTo };
})();


/* ─────────────────────────────────────────
   9. PRICE ESTIMATOR
───────────────────────────────────────── */
const PriceEstimator = (() => {
  const prices = {
    "Mobile":      { Working: [800, 5000],  "Partially Working": [200, 800],  "Not Working": [50, 200] },
    "Laptop":      { Working: [2000, 12000], "Partially Working": [500, 2000], "Not Working": [100, 500] },
    "Accessories": { Working: [100, 1000],  "Partially Working": [30, 100],   "Not Working": [10, 50]  },
    "Battery":     { Working: [200, 800],   "Partially Working": [50, 200],   "Not Working": [10, 50]  },
    "TV / Monitor":{ Working: [1000, 8000], "Partially Working": [200, 1000], "Not Working": [50, 200] },
    "Refrigerator":{ Working: [1500, 9000], "Partially Working": [300, 1500], "Not Working": [80, 300] },
    "Other":       { Working: [100, 2000],  "Partially Working": [30, 200],   "Not Working": [10, 50]  },
  };

  function estimate() {
    const category  = document.getElementById("category")?.value;
    const condition = document.getElementById("condition")?.value;
    const estimator = document.getElementById("priceEstimator");
    const priceVal  = document.getElementById("priceValue");
    if (!estimator || !priceVal) return;

    if (category && condition && prices[category]?.[condition]) {
      const [min, max] = prices[category][condition];
      priceVal.textContent = `₹${min.toLocaleString("en-IN")} – ₹${max.toLocaleString("en-IN")}`;
      estimator.classList.add("visible");
    } else {
      estimator.classList.remove("visible");
    }
  }

  function init() {
    document.getElementById("category")?.addEventListener("change",  estimate);
    document.getElementById("condition")?.addEventListener("change", estimate);
  }

  return { init };
})();


/* ─────────────────────────────────────────
   10. IMAGE UPLOAD & DRAG-DROP
───────────────────────────────────────── */
const ImageUploader = (() => {
  const area      = document.getElementById("uploadArea");
  const input     = document.getElementById("imageUpload");
  const preview   = document.getElementById("previewImage");
  const removeBtn = document.getElementById("removeImg");

  function showPreview(file) {
    if (!file || !file.type.startsWith("image/")) {
      Toast.show("❌ Please upload a valid image file.", "error");
      return;
    }
    if (file.size > 10 * 1024 * 1024) {
      Toast.show("❌ Image too large. Max 10MB.", "error");
      return;
    }
    const url = URL.createObjectURL(file);
    preview.src = url;
    preview.style.display = "block";
    removeBtn.style.display = "block";
    area.querySelector(".upload-inner").style.display = "none";
    Toast.show("✅ Image uploaded!", "success");
  }

  function clearPreview() {
    preview.src = "";
    preview.style.display = "none";
    removeBtn.style.display = "none";
    area.querySelector(".upload-inner").style.display = "block";
    if (input) input.value = "";
  }

  function init() {
    if (!area || !input) return;

    // Click to browse
    area.addEventListener("click", (e) => {
      if (e.target !== removeBtn) input.click();
    });

    input.addEventListener("change", (e) => {
      if (e.target.files[0]) showPreview(e.target.files[0]);
    });

    // Remove
    removeBtn?.addEventListener("click", (e) => {
      e.stopPropagation();
      clearPreview();
    });

    // Drag & Drop
    area.addEventListener("dragenter", (e) => {
      e.preventDefault();
      area.classList.add("drag-over");
    });
    area.addEventListener("dragleave", () => area.classList.remove("drag-over"));
    area.addEventListener("dragover", (e) => e.preventDefault());
    area.addEventListener("drop", (e) => {
      e.preventDefault();
      area.classList.remove("drag-over");
      const file = e.dataTransfer.files[0];
      if (file) {
        // Sync to input via DataTransfer
        try {
          const dt = new DataTransfer();
          dt.items.add(file);
          input.files = dt.files;
        } catch (_) {}
        showPreview(file);
      }
    });
  }

  return { init };
})();


/* ─────────────────────────────────────────
   11. PICKUP DATE — SET MIN TO TODAY
───────────────────────────────────────── */
function setMinDate() {
  const dateInput = document.getElementById("pickupDate");
  if (!dateInput) return;
  const today = new Date();
  const yyyy  = today.getFullYear();
  const mm    = String(today.getMonth() + 1).padStart(2, "0");
  const dd    = String(today.getDate()).padStart(2, "0");
  dateInput.min = `${yyyy}-${mm}-${dd}`;
}


/* ─────────────────────────────────────────
   12. FORM SUBMISSION
───────────────────────────────────────── */
const FormSubmitter = (() => {
  function collectData() {
    return {
      name:      document.getElementById("fullName")?.value.trim(),
      phone:     document.getElementById("phone")?.value.trim(),
      email:     document.getElementById("email")?.value.trim(),
      device:    document.getElementById("deviceName")?.value.trim(),
      category:  document.getElementById("category")?.value,
      condition: document.getElementById("condition")?.value,
      price:     document.getElementById("expectedPrice")?.value || "—",
      address:   document.getElementById("address")?.value.trim(),
      city:      document.getElementById("city")?.value.trim(),
      pincode:   document.getElementById("pincode")?.value.trim(),
      date:      document.getElementById("pickupDate")?.value,
      desc:      document.getElementById("description")?.value.trim() || "—",
    };
  }

  function renderSuccess(data) {
    const formatted = new Date(data.date).toLocaleDateString("en-IN", {
      weekday: "long", year: "numeric", month: "long", day: "numeric"
    });

    document.getElementById("successDetails").innerHTML = `
      <strong style="color:#e2e8f0">Summary</strong><br>
      👤 ${data.name} &nbsp;|&nbsp; 📱 ${data.phone}<br>
      ✉️ ${data.email}<br>
      💻 ${data.device} (${data.category} · ${data.condition})<br>
      📍 ${data.address}, ${data.city} – ${data.pincode}<br>
      📅 Pickup on <strong style="color:#22c55e">${formatted}</strong>
    `;

    // Hide all steps, show success
    document.querySelectorAll(".form-step").forEach(el => el.classList.remove("active"));
    document.getElementById("successState").style.display = "block";

    // Update steps bar to all done
    document.querySelectorAll(".step").forEach(el => {
      el.classList.remove("active");
      el.classList.add("done");
    });
    document.querySelectorAll(".step-line").forEach(el => el.classList.add("done"));

    Toast.show("🎉 Pickup request submitted!", "success", 4000);
  }

  function init() {
    const btn = document.getElementById("submitBtn");
    if (!btn) return;

    btn.addEventListener("click", async () => {
      if (!Validator.validateStep3()) return;

      const btnText   = btn.querySelector(".btn-text");
      const btnLoader = btn.querySelector(".btn-loader");

      // Loading state
      btn.disabled            = true;
      btnText.style.display   = "none";
      btnLoader.style.display = "inline";

      // Simulate async API call
      await new Promise(resolve => setTimeout(resolve, 1800));

      btn.disabled            = false;
      btnText.style.display   = "inline";
      btnLoader.style.display = "none";

      const data = collectData();
      renderSuccess(data);
    });
  }

  return { init };
})();


/* ─────────────────────────────────────────
   13. INPUT — LIVE VALIDATION FEEDBACK
───────────────────────────────────────── */
function setupLiveValidation() {
  const fields = [
    { id: "fullName",   errId: "nameError",     check: v => v.trim().length >= 2,                msg: "Name too short." },
    { id: "phone",      errId: "phoneError",    check: v => /^[+\d\s\-()]{7,15}$/.test(v.trim()), msg: "Invalid phone." },
    { id: "email",      errId: "emailError",    check: v => /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v), msg: "Invalid email." },
    { id: "deviceName", errId: "deviceError",   check: v => v.trim().length > 0,                msg: "Required." },
    { id: "city",       errId: "cityError",     check: v => v.trim().length > 0,                msg: "Required." },
    { id: "pincode",    errId: "pincodeError",  check: v => /^\d{6}$/.test(v.trim()),           msg: "6-digit pincode." },
    { id: "address",    errId: "addressError",  check: v => v.trim().length >= 10,              msg: "Address too short." },
  ];

  fields.forEach(({ id, errId, check, msg }) => {
    const el = document.getElementById(id);
    if (!el) return;
    el.addEventListener("blur", () => {
      const errEl = document.getElementById(errId);
      if (!errEl) return;
      if (!check(el.value)) {
        errEl.textContent = msg;
        el.closest(".input-wrap, .field-group")?.classList.add("has-error");
      } else {
        errEl.textContent = "";
        el.closest(".input-wrap, .field-group")?.classList.remove("has-error");
      }
    });
  });
}


/* ─────────────────────────────────────────
   14. INTERSECTION OBSERVER — FADE IN
───────────────────────────────────────── */
function setupScrollReveal() {
  const els = document.querySelectorAll(".sell-card, .info-card, .eco-stat, .trust-badges");
  if (!els.length) return;

  const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
      if (entry.isIntersecting) {
        entry.target.style.opacity   = "1";
        entry.target.style.transform = "translateY(0)";
        observer.unobserve(entry.target);
      }
    });
  }, { threshold: 0.15 });

  els.forEach(el => {
    el.style.opacity   = "0";
    el.style.transform = "translateY(24px)";
    el.style.transition = "opacity 0.6s ease, transform 0.6s ease";
    observer.observe(el);
  });
}


/* ─────────────────────────────────────────
   15. BOOT
───────────────────────────────────────── */
document.addEventListener("DOMContentLoaded", () => {
  CursorManager.init();
  ParticleSystem.init();
  HeaderManager.init();
  MobileMenu.init();
  EcoRing.init();
  StepNavigator.init();
  PriceEstimator.init();
  ImageUploader.init();
  FormSubmitter.init();
  setMinDate();
  setupLiveValidation();
  setupScrollReveal();

  console.log("%c🌿 GreenTech Sell Page Loaded", "color:#22c55e;font-size:14px;font-weight:700;");
});