// 1. Header Animation (fade-in)
window.addEventListener('DOMContentLoaded', () => {
  const header = document.querySelector('header');
  if (header) {
    header.style.opacity = 0;
    header.style.transition = 'opacity 1.2s ease';
    setTimeout(() => { header.style.opacity = 1; }, 300);
  }
});

// 2. Button Glow Effect on Hover/Click
document.querySelectorAll('button, .btn, .buy-btn').forEach(btn => {
  btn.addEventListener('mouseenter', () => {
    btn.style.boxShadow = '0 0 20px #FFC857, 0 0 40px #16817A';
  });
  btn.addEventListener('mouseleave', () => {
    btn.style.boxShadow = '';
  });
  btn.addEventListener('click', () => {
    btn.style.boxShadow = '0 0 40px #FF6F61';
    setTimeout(() => { btn.style.boxShadow = ''; }, 300);
  });
});

// 3. Card Scale/Shadow Pulse on Hover
document.querySelectorAll('.card, .concert-card, .artist-card').forEach(card => {
  card.addEventListener('mouseenter', () => {
    card.style.transform = 'scale(1.04)';
    card.style.boxShadow = '0 0 32px #FF6F61';
    card.style.transition = 'transform 0.2s, box-shadow 0.2s';
  });
  card.addEventListener('mouseleave', () => {
    card.style.transform = '';
    card.style.boxShadow = '';
  });
});

// 4. Section Reveal on Scroll (fade-in)
const revealSections = document.querySelectorAll('main > section, .featured, .artists, .concerts, .admin-container');
const revealOnScroll = () => {
  revealSections.forEach(sec => {
    const rect = sec.getBoundingClientRect();
    if (rect.top < window.innerHeight - 50) {
      sec.style.opacity = 1;
      sec.style.transform = 'translateY(0)';
    }
  });
};
revealSections.forEach(sec => {
  sec.style.opacity = 0;
  sec.style.transform = 'translateY(40px)';
  sec.style.transition = 'opacity 0.8s, transform 0.8s';
});
window.addEventListener('scroll', revealOnScroll);
window.addEventListener('DOMContentLoaded', revealOnScroll);

// 5. Modal Popup (for ticket info/artist bios)
document.querySelectorAll('.open-modal').forEach(btn => {
  btn.addEventListener('click', () => {
    const modal = document.querySelector('.modal');
    if (modal) {
      modal.style.display = 'block';
      setTimeout(() => { modal.style.opacity = 1; }, 50);
    }
  });
});
document.querySelectorAll('.close-modal').forEach(btn => {
  btn.addEventListener('click', () => {
    const modal = document.querySelector('.modal');
    if (modal) {
      modal.style.opacity = 0;
      setTimeout(() => { modal.style.display = 'none'; }, 300);
    }
  });
});

// 6. Background Animation (floating musical notes)
setInterval(() => {
  const note = document.createElement('div');
  note.textContent = '♩';
  note.style.position = 'fixed';
  note.style.left = Math.random() * window.innerWidth + 'px';
  note.style.top = '-40px';
  note.style.fontSize = (24 + Math.random() * 24) + 'px';
  note.style.color = ['#62f7ffff', '#9d022eff', '#fcd304ff'][Math.floor(Math.random()*3)];
  note.style.opacity = 0.7;
  note.style.pointerEvents = 'none';
  note.style.transition = 'top 4s linear, opacity 4s linear';
  document.body.appendChild(note);
  setTimeout(() => {
    note.style.top = window.innerHeight + 'px';
    note.style.opacity = 0;
  }, 50);
  setTimeout(() => { note.remove(); }, 4000);
}, 200);

// 7. Main Menu Animation (fade-in & glow)
window.addEventListener('DOMContentLoaded', () => {
  // Fade-in for main menu/logo and nav links
  const mainMenu = document.querySelector('.main-menu');
  if (mainMenu) {
    mainMenu.querySelectorAll('h1, nav, ul li').forEach((el, i) => {
      el.style.opacity = 0;
      el.style.transform = 'translateY(40px)';
      el.style.transition = `opacity 0.8s ${0.2 + i * 0.15}s, transform 0.8s ${0.2 + i * 0.15}s`;
      setTimeout(() => {
        el.style.opacity = 1;
        el.style.transform = 'translateY(0)';
      }, 200 + i * 150);
    });
    // Glow animation for logo
    const logo = mainMenu.querySelector('h1');
    if (logo) {
      logo.style.animation = 'logoGlow 2s infinite alternate';
    }
  }
});

const style = document.createElement('style');
style.innerHTML = `
@keyframes logoGlow {
  from {
    text-shadow: 0 0 20px #C72C48, 0 0 10px #FF4F81;
  }
  to {
    text-shadow: 0 0 40px #FF4F81, 0 0 20px #C72C48;
  }
}
`;
document.head.appendChild(style);

// About Section Animation (fade-in)
window.addEventListener('DOMContentLoaded', () => {
  const aboutSection = document.querySelector('.aboutus main');
  if (aboutSection) {
    aboutSection.querySelectorAll('h2, h3, p').forEach((el, i) => {
      el.style.opacity = 0;
      el.style.transform = 'translateY(40px)';
      el.style.transition = `opacity 0.8s ${0.2 + i * 0.15}s, transform 0.8s ${0.2 + i * 0.15}s`;
      setTimeout(() => {
        el.style.opacity = 1;
        el.style.transform = 'translateY(0)';
      }, 200 + i * 150);
    });
  }
});