// ===== HAMBURGER =====
const hamburger = document.getElementById('hamburger');
const navbar = document.getElementById('navbar');

hamburger?.addEventListener('click', () => {
  hamburger.classList.toggle('open');
  navbar.classList.toggle('open');
});

// Close nav on link click
document.querySelectorAll('.navbar a').forEach(a => {
  a.addEventListener('click', () => {
    hamburger?.classList.remove('open');
    navbar?.classList.remove('open');
  });
});

// ===== SCROLL REVEAL =====
const observerOptions = { threshold: 0.15, rootMargin: '0px 0px -40px 0px' };

const revealObserver = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.style.opacity = '1';
      entry.target.style.transform = 'translateY(0)';
      revealObserver.unobserve(entry.target);
    }
  });
}, observerOptions);

document.querySelectorAll('.card, .tip-card, .counter-card, .stat-item').forEach((el, i) => {
  el.style.opacity = '0';
  el.style.transform = 'translateY(30px)';
  el.style.transition = `opacity 0.5s ease ${i * 0.07}s, transform 0.5s ease ${i * 0.07}s`;
  revealObserver.observe(el);
});

// ===== ANIMATED COUNTERS (stats strip) =====
function animateCounter(el, target, suffix = '') {
  const duration = 1800;
  const start = performance.now();
  const isDecimal = target % 1 !== 0;

  function update(now) {
    const elapsed = now - start;
    const progress = Math.min(elapsed / duration, 1);
    const eased = 1 - Math.pow(1 - progress, 3);
    const value = eased * target;
    el.textContent = isDecimal ? value.toFixed(1) : Math.round(value);
    if (progress < 1) requestAnimationFrame(update);
  }
  requestAnimationFrame(update);
}

const statsObserver = new IntersectionObserver((entries) => {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      const nums = entry.target.querySelectorAll('[data-target]');
      nums.forEach(el => {
        const target = parseFloat(el.dataset.target);
        animateCounter(el, target);
      });
      statsObserver.unobserve(entry.target);
    }
  });
}, { threshold: 0.5 });

const statsStrip = document.querySelector('.stats-strip');
if (statsStrip) statsObserver.observe(statsStrip);

// ===== QUIZ =====
const quizData = [
  {
    question: 'Which toxic metal is commonly found in old CRT television screens?',
    options: ['Lithium', 'Lead', 'Titanium', 'Zinc'],
    correct: 1,
    explanation: 'CRT screens contain large amounts of lead, which is highly toxic if released into soil or water.'
  },
  {
    question: 'What percentage of e-waste is formally recycled globally?',
    options: ['Less than 20%', 'About 40%', 'More than 60%', 'Around 50%'],
    correct: 0,
    explanation: 'Only about 17.4% of e-waste is formally recycled — the rest ends up in landfills or is informally processed.'
  },
  {
    question: 'Which action is BEST before disposing of an old smartphone?',
    options: ['Throw it in the bin', 'Sell or donate it if working', 'Burn it', 'Bury it in your garden'],
    correct: 1,
    explanation: 'Donating or selling a working device extends its life and reduces e-waste significantly.'
  },
  {
    question: 'Which valuable material can be recovered from circuit boards?',
    options: ['Iron', 'Gold', 'Plastic', 'Glass'],
    correct: 1,
    explanation: 'Circuit boards contain recoverable gold, silver, palladium, and copper — worth billions globally.'
  },
  {
    question: 'What does "e-waste" include?',
    options: ['Only mobile phones', 'Food packaging only', 'Discarded electrical & electronic equipment', 'Only computer monitors'],
    correct: 2,
    explanation: 'E-waste covers all discarded electrical and electronic equipment, from phones to refrigerators.'
  }
];

let currentQ = 0;
let score = 0;
let answered = false;

function buildProgress() {
  const bar = document.getElementById('quizProgress');
  if (!bar) return;
  bar.innerHTML = quizData.map((_, i) => {
    let cls = '';
    if (i < currentQ) cls = 'done';
    else if (i === currentQ) cls = 'active';
    return `<div class="quiz-progress-dot ${cls}"></div>`;
  }).join('');
}

function loadQuestion() {
  const q = quizData[currentQ];
  document.getElementById('questionText').textContent = q.question;
  document.getElementById('quizCount').textContent = `Question ${currentQ + 1} of ${quizData.length}`;
  document.getElementById('quizNext').disabled = true;
  document.getElementById('quizFeedback').className = 'quiz-feedback';
  document.getElementById('quizFeedback').textContent = '';
  answered = false;

  const letters = ['A', 'B', 'C', 'D'];
  document.getElementById('quizOptions').innerHTML = q.options.map((opt, i) => `
    <button class="quiz-option" onclick="selectAnswer(${i})">
      <span class="option-letter">${letters[i]}</span>
      ${opt}
    </button>
  `).join('');

  buildProgress();
}

function selectAnswer(idx) {
  if (answered) return;
  answered = true;

  const q = quizData[currentQ];
  const options = document.querySelectorAll('.quiz-option');
  const feedback = document.getElementById('quizFeedback');

  options.forEach(o => o.classList.add('disabled'));
  options[idx].classList.add(idx === q.correct ? 'correct' : 'wrong');
  if (idx !== q.correct) options[q.correct].classList.add('correct');

  if (idx === q.correct) {
    score++;
    feedback.className = 'quiz-feedback correct-fb';
    feedback.innerHTML = `✅ Correct! ${q.explanation}`;
  } else {
    feedback.className = 'quiz-feedback wrong-fb';
    feedback.innerHTML = `❌ Not quite. ${q.explanation}`;
  }

  document.getElementById('quizNext').disabled = false;
}

document.getElementById('quizNext')?.addEventListener('click', () => {
  currentQ++;
  if (currentQ >= quizData.length) {
    showResult();
  } else {
    loadQuestion();
  }
});

function showResult() {
  document.getElementById('quizContent').style.display = 'none';
  const result = document.getElementById('quizResult');
  result.classList.add('show');
  document.getElementById('resultScore').textContent = `${score}/${quizData.length}`;

  let label = '';
  const pct = score / quizData.length;
  if (pct === 1) label = '🌟 Perfect score! You\'re an e-waste expert!';
  else if (pct >= 0.6) label = '👍 Great work! You know your e-waste facts.';
  else label = '📚 Keep learning — every bit of awareness helps!';
  document.getElementById('resultLabel').textContent = label;
}

function restartQuiz() {
  currentQ = 0;
  score = 0;
  answered = false;
  document.getElementById('quizContent').style.display = 'block';
  document.getElementById('quizResult').classList.remove('show');
  loadQuestion();
}

// Init quiz
loadQuestion();

// ===== HEADER SCROLL EFFECT =====
window.addEventListener('scroll', () => {
  const header = document.querySelector('.header');
  if (window.scrollY > 60) {
    header.style.background = 'rgba(2,6,23,0.98)';
  } else {
    header.style.background = 'rgba(2,6,23,0.85)';
  }
});