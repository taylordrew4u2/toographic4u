(() => {
  const menuButton = document.querySelector(".menu-toggle");
  const nav = document.querySelector(".primary-nav");
  if (menuButton && nav) {
    menuButton.addEventListener("click", () => {
      const open = menuButton.getAttribute("aria-expanded") !== "true";
      menuButton.setAttribute("aria-expanded", String(open));
      menuButton.setAttribute("aria-label", open ? "Close menu" : "Open menu");
      nav.classList.toggle("is-open", open);
    });
    nav.querySelectorAll("a").forEach(link => link.addEventListener("click", () => {
      nav.classList.remove("is-open");
      menuButton.setAttribute("aria-expanded", "false");
      menuButton.setAttribute("aria-label", "Open menu");
    }));
  }

  const tabs = [...document.querySelectorAll(".mood-tab")];
  const cards = [...document.querySelectorAll(".product-card[data-category]")];
  tabs.forEach(tab => tab.addEventListener("click", () => {
    tabs.forEach(item => {
      const active = item === tab;
      item.classList.toggle("is-active", active);
      item.setAttribute("aria-pressed", String(active));
    });
    cards.forEach(card => {
      card.hidden = tab.dataset.filter !== "all" && card.dataset.category !== tab.dataset.filter;
    });
  }));

  const assistant = document.querySelector("[data-clip-assistant]");
  if (assistant) {
    const message = assistant.querySelector("[data-clip-message]");
    const messageText = assistant.querySelector("[data-clip-text]");
    const mascot = assistant.querySelector(".clip-mascot");
    const close = assistant.querySelector(".clip-close");
    const lines = [
      "Have you tried turning your life off and back on?",
      "Your away message is still doing numbers.",
      "AIM says you're away. Same.",
      "Your top 8 was a hostile work environment.",
      "The internet used to beep. We had no idea how good we had it.",
      "You've got mail. It is probably a bill.",
      "Do you want to save this conversation? It won't help.",
      "Do not let me name the boat. I will.",
      "You're doing great. By 2004 standards.",
      "I was promised a dancing baby. Where is it?",
      "Your screen name was legally too revealing.",
      "This website has a visitor counter in its heart."
    ];
    let lineIndex = 0;
    let dismissed = false;
    const showLine = () => {
      let next = lineIndex;
      while (lines.length > 1 && next === lineIndex) next = Math.floor(Math.random() * lines.length);
      lineIndex = next;
      messageText.textContent = lines[lineIndex];
    };
    const setOpen = open => {
      message.hidden = !open;
      mascot.setAttribute("aria-expanded", String(open));
      if (open) dismissed = false;
    };
    mascot.addEventListener("click", () => {
      if (message.hidden) {
        setOpen(true);
        showLine();
      } else {
        showLine();
      }
    });
    close.addEventListener("click", () => {
      dismissed = true;
      setOpen(false);
    });
    const speakLater = () => {
      window.setTimeout(() => {
        if (!document.hidden && !dismissed && !message.hidden) showLine();
        speakLater();
      }, 16000 + Math.random() * 22000);
    };
    speakLater();
  }

  const reducedMotion = window.matchMedia("(prefers-reduced-motion: reduce)");
  if (!reducedMotion.matches) {
    const sparkle = () => {
      if (document.hidden) return;
      const star = document.createElement("span");
      star.className = "falling-glitter";
      star.setAttribute("aria-hidden", "true");
      star.textContent = ["✦", "✧", "✳", "⋆"][Math.floor(Math.random() * 4)];
      star.style.left = `${4 + Math.random() * 92}vw`;
      star.style.setProperty("--glitter-drift", `${Math.round(Math.random() * 70 - 35)}px`);
      star.style.setProperty("--glitter-spin", `${Math.round(Math.random() * 100 - 50)}deg`);
      star.style.fontSize = `${10 + Math.floor(Math.random() * 10)}px`;
      document.body.appendChild(star);
      window.setTimeout(() => star.remove(), 3400);
    };
    const sprinkleLater = () => {
      window.setTimeout(() => {
        if (!document.hidden) {
          const count = 2 + Math.floor(Math.random() * 3);
          for (let i = 0; i < count; i++) window.setTimeout(sparkle, i * 180);
        }
        sprinkleLater();
      }, 9000 + Math.random() * 17000);
    };
    sprinkleLater();
  }
})();
