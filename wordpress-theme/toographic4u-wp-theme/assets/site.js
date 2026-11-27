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
      "Your MySpace song just started blasting in the computer lab.",
      "Your AIM away message was a song lyric and a cry for help.",
      "Your flip phone took nine business days to send one blurry photo.",
      "Burning a CD for your crush and naming it something cryptic. Big move.",
      "Your mom picked up the house phone during your AIM conversation.",
      "Downloading one ringtone cost more than the whole song.",
      "Your MySpace Top 8 was basically the Supreme Court.",
      "You typed 'k' with T9 and hit 5 four times first.",
      "That iPod had 300 songs and 8,000 scratches.",
      "You took 40 MySpace selfies before one made the profile.",
      "Waiting for your crush to comment 'hey' on your bulletin.",
      "The family computer was in the living room. No privacy. Just vibes.",
      "Your first digital camera ate AA batteries for breakfast.",
      "You had a ringtone that was just a MIDI version of a real song.",
      "Writing 'BRB' in your away message, then vanishing until tomorrow.",
      "Your iPod playlist had a name that was supposed to explain your whole personality.",
      "Playing Snake on a Nokia instead of paying attention in class.",
      "Signing a yearbook with the same lyric you put in your AIM profile."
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
