const pageLoader = document.getElementById('pageLoader');
const navToggle = document.getElementById('navToggle');
const mainNav = document.getElementById('mainNav');
const trainerSearch = document.getElementById('trainerSearch');
const trainerFilters = document.querySelectorAll('.filter-btn');
const trainerCards = document.querySelectorAll('.trainer-card');
const programSearch = document.getElementById('programSearch');
const programGoal = document.getElementById('programGoal');
const programDifficulty = document.getElementById('programDifficulty');
const programCards = document.querySelectorAll('.program-card');
const testimonialSlides = document.querySelectorAll('.testimonial-card');
const testimonialDots = document.querySelectorAll('.slider-dot');
const feedbackModal = document.getElementById('feedbackModal');
const feedbackClose = document.getElementById('feedbackClose');
const bmiForm = document.getElementById('bmiForm');
const bmiValue = document.getElementById('bmiValue');
const bmiStatus = document.getElementById('bmiStatus');
const goalMessage = document.getElementById('goalMessage');
const waterProgress = document.getElementById('waterProgress');
const calorieProgress = document.getElementById('calorieProgress');
const trainingProgress = document.getElementById('trainingProgress');
const trainerSearchInput = document.getElementById('trainerSearch');
const programSearchInput = document.getElementById('programSearch');
const newsForm = document.getElementById('newsletterForm');
const trainerSelect = document.getElementById('trainerSelect');
const membershipPlan = document.getElementById('membershipPlan');
const sessionDate = document.getElementById('sessionDate');
const sessionTime = document.getElementById('sessionTime');
const phpBaseUrl = (() => {
    const isLocalHost = ['localhost', '127.0.0.1'].includes(window.location.hostname);
    const isPhpServer = window.location.port === '8000';
    return isLocalHost && !isPhpServer ? 'http://localhost:8000' : '';
})();

let currentTestimonial = 0;
let trainerAvailability = [];

const fallbackPlans = [
    { name: 'Starter Plan', price: '$49.00' },
    { name: 'Pro Plan', price: '$89.00' },
    { name: 'Elite Transformation Plan', price: '$149.00' }
];

const fallbackAvailability = [
    { name: 'Joel Carter', specialization: 'Strength Training Specialist', availability: [{ date: '2026-06-01', times: ['06:00 AM', '08:00 AM'] }] },
    { name: 'Mia Thompson', specialization: 'Cardio and Endurance Coach', availability: [{ date: '2026-06-02', times: ['10:00 AM', '04:00 PM'] }] },
    { name: 'Ava Reed', specialization: 'Yoga and Recovery Coach', availability: [{ date: '2026-06-03', times: ['06:00 PM'] }] }
];

window.addEventListener('load', async () => {
    document.querySelectorAll('form[action="index.php"]').forEach(form => {
        form.action = phpBaseUrl ? `${phpBaseUrl}/index.php` : 'index.php';
    });

    pageLoader?.classList.add('loaded');
    setTimeout(() => pageLoader?.remove(), 700);
    revealOnScroll();
    startCounters();
    activateTestimonial(0);
    await loadBookingData();
    if (window.pageFeedback) {
        openFeedback(window.pageFeedback.message, window.pageFeedback.type);
    }
});

navToggle?.addEventListener('click', () => {
    mainNav?.classList.toggle('open');
});

window.addEventListener('scroll', revealOnScroll);

trainerSearchInput?.addEventListener('input', () => filterTrainers());
trainerFilters.forEach(button => button.addEventListener('click', () => {
    trainerFilters.forEach(btn => btn.classList.remove('active'));
    button.classList.add('active');
    filterTrainers(button.dataset.filter);
}));

programSearchInput?.addEventListener('input', filterPrograms);
programGoal?.addEventListener('change', filterPrograms);
programDifficulty?.addEventListener('change', filterPrograms);

testimonialDots.forEach(dot => dot.addEventListener('click', () => {
    activateTestimonial(Number(dot.dataset.index));
}));

feedbackClose?.addEventListener('click', () => closeFeedback());
feedbackModal?.addEventListener('click', event => {
    if (event.target === feedbackModal) closeFeedback();
});

bmiForm?.addEventListener('submit', event => {
    event.preventDefault();
    const height = Number(document.getElementById('height').value);
    const weight = Number(document.getElementById('weight').value);
    const level = document.getElementById('activityLevel').value;
    if (!height || !weight) return;
    const bmi = (weight / ((height / 100) ** 2)).toFixed(1);
    bmiValue.textContent = bmi;
    const category = getBmiCategory(bmi);
    bmiStatus.textContent = category.status;
    goalMessage.textContent = category.message;
    const water = 40 + {active: 20, moderate: 0, light: -10}[level] || 40;
    waterProgress.style.width = `${Math.min(100, water)}%`;
    calorieProgress.style.width = level === 'active' ? '78%' : level === 'moderate' ? '65%' : '52%';
    trainingProgress.style.width = level === 'active' ? '88%' : level === 'moderate' ? '72%' : '58%';
});

newsForm?.addEventListener('submit', event => {
    event.preventDefault();
    openFeedback('You are now subscribed to premium member updates!', 'success');
    newsForm.reset();
});

trainerSelect?.addEventListener('change', () => {
    populateDateOptions(trainerSelect.value);
    sessionTime.innerHTML = '<option value="">Select a date first</option>';
});

sessionDate?.addEventListener('change', () => {
    populateTimeOptions(trainerSelect.value, sessionDate.value);
});

function revealOnScroll() {
    document.querySelectorAll('.reveal').forEach(section => {
        const rect = section.getBoundingClientRect();
        if (rect.top < window.innerHeight - 80) {
            section.classList.add('visible');
        }
    });
}

function startCounters() {
    document.querySelectorAll('.counter-number').forEach(counter => {
        const target = Number(counter.dataset.target);
        let count = 0;
        const speed = 30;
        const increment = Math.ceil(target / 120);
        const interval = setInterval(() => {
            count += increment;
            counter.textContent = count.toLocaleString();
            if (count >= target) {
                counter.textContent = target.toLocaleString();
                clearInterval(interval);
            }
        }, speed);
    });
}

function filterTrainers(active = null) {
    const searchTerm = trainerSearchInput.value.toLowerCase();
    trainerCards.forEach(card => {
        const category = card.dataset.category.toLowerCase();
        const title = card.querySelector('h3').textContent.toLowerCase();
        const text = card.textContent.toLowerCase();
        const matchesSearch = text.includes(searchTerm) || title.includes(searchTerm);
        const matchesFilter = !active || active === 'all' || category === active.toLowerCase();
        card.style.display = matchesSearch && matchesFilter ? 'grid' : 'none';
    });
}

function filterPrograms() {
    const searchTerm = programSearchInput.value.toLowerCase();
    const selectedGoal = programGoal.value;
    const selectedLevel = programDifficulty.value;
    programCards.forEach(card => {
        const goal = card.dataset.goal.toLowerCase();
        const level = card.dataset.level.toLowerCase();
        const title = card.querySelector('h3').textContent.toLowerCase();
        const text = card.textContent.toLowerCase();
        const matchesSearch = searchTerm === '' || text.includes(searchTerm) || title.includes(searchTerm);
        const matchesGoal = selectedGoal === 'all' || goal === selectedGoal.toLowerCase();
        const matchesLevel = selectedLevel === 'all' || level === selectedLevel.toLowerCase();
        card.style.display = matchesSearch && matchesGoal && matchesLevel ? 'grid' : 'none';
    });
}

function activateTestimonial(index) {
    testimonialSlides.forEach((slide, idx) => slide.classList.toggle('active', idx === index));
    testimonialDots.forEach((dot, idx) => dot.classList.toggle('active', idx === index));
    currentTestimonial = index;
}

setInterval(() => {
    currentTestimonial = (currentTestimonial + 1) % testimonialSlides.length;
    activateTestimonial(currentTestimonial);
}, 7500);

function openFeedback(message, type = 'info') {
    const title = type === 'success' ? 'Success' : type === 'error' ? 'Error' : 'Notification';
    document.getElementById('feedbackTitle').textContent = title;
    document.getElementById('feedbackMessage').textContent = message;
    feedbackModal?.classList.add('show');
}

function closeFeedback() {
    feedbackModal?.classList.remove('show');
}

async function loadBookingData() {
    try {
        const [plansRes, availabilityRes] = await Promise.all([
            fetch(phpEndpoint('index.php?action=plans_json'), { cache: 'no-store' }),
            fetch(phpEndpoint('index.php?action=availability_json'), { cache: 'no-store' })
        ]);

        const plansText = await plansRes.text();
        const availabilityText = await availabilityRes.text();

        const plans = safeParseJson(plansText, fallbackPlans);
        const availability = safeParseJson(availabilityText, fallbackAvailability);

        membershipPlan.innerHTML = '<option value="">Choose a plan</option>';
        plans.forEach(plan => {
            const option = document.createElement('option');
            option.value = plan.name;
            option.textContent = `${plan.name} — ${plan.price}`;
            membershipPlan.appendChild(option);
        });

        trainerAvailability = availability;
        trainerSelect.innerHTML = '<option value="">Choose a trainer</option>';
        availability.forEach(trainer => {
            const option = document.createElement('option');
            option.value = trainer.name;
            option.textContent = `${trainer.name} (${trainer.specialization})`;
            trainerSelect.appendChild(option);
        });
    } catch (error) {
        console.error('Booking data load failed', error);
        applyFallbackBookingData();
    }
}

function safeParseJson(text, fallback) {
    try {
        const parsed = JSON.parse(text);
        return Array.isArray(parsed) ? parsed : fallback;
    } catch (error) {
        console.warn('JSON parse failed, using fallback data.', error);
        return fallback;
    }
}

function phpEndpoint(path) {
    return phpBaseUrl ? `${phpBaseUrl}/${path}` : path;
}

function applyFallbackBookingData() {
    membershipPlan.innerHTML = '<option value="">Choose a plan</option>';
    fallbackPlans.forEach(plan => {
        const option = document.createElement('option');
        option.value = plan.name;
        option.textContent = `${plan.name} — ${plan.price}`;
        membershipPlan.appendChild(option);
    });

    trainerAvailability = fallbackAvailability;
    trainerSelect.innerHTML = '<option value="">Choose a trainer</option>';
    fallbackAvailability.forEach(trainer => {
        const option = document.createElement('option');
        option.value = trainer.name;
        option.textContent = `${trainer.name} (${trainer.specialization})`;
        trainerSelect.appendChild(option);
    });
}

function populateDateOptions(trainerName) {
    sessionDate.innerHTML = '<option value="">Select a date</option>';
    const trainer = trainerAvailability.find(item => item.name === trainerName);
    if (!trainer) return;
    trainer.availability.forEach(slot => {
        const option = document.createElement('option');
        option.value = slot.date;
        option.textContent = slot.date;
        sessionDate.appendChild(option);
    });
}

function populateTimeOptions(trainerName, date) {
    sessionTime.innerHTML = '<option value="">Select a time</option>';
    const trainer = trainerAvailability.find(item => item.name === trainerName);
    if (!trainer) return;
    const slot = trainer.availability.find(item => item.date === date);
    if (!slot) return;
    slot.times.forEach(time => {
        const option = document.createElement('option');
        option.value = time;
        option.textContent = time;
        sessionTime.appendChild(option);
    });
}

function getBmiCategory(bmi) {
    if (bmi < 18.5) {
        return {status: 'Underweight', message: 'Focus on strength work and balanced nutrition to build muscle.'};
    }
    if (bmi < 25) {
        return {status: 'Ideal Range', message: 'Maintain your routine and keep pushing toward your next milestone.'};
    }
    if (bmi < 30) {
        return {status: 'Overweight', message: 'Consistency with training and nutrition will help you lean down.'};
    }
    return {status: 'High BMI', message: 'A structured plan with accountability will support safe transformation.'};
}

(function manageMobileNav() {
    document.querySelectorAll('.main-nav a').forEach(link => {
        link.addEventListener('click', () => mainNav.classList.remove('open'));
    });
})();
