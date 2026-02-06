const navToggle = document.querySelector('.nav-toggle');
const navLinks = document.querySelector('.nav-links');

if (navToggle) {
    navToggle.addEventListener('click', () => {
        navLinks.classList.toggle('open');
    });
}

const budgetRange = document.getElementById('budgetRange');
const durationSelect = document.getElementById('durationSelect');
const channelSelect = document.getElementById('channelSelect');
const totalOutput = document.querySelector('.calc-total');

function formatCurrency(value) {
    return new Intl.NumberFormat('en-IN', {
        style: 'currency',
        currency: 'INR',
        maximumFractionDigits: 0
    }).format(value);
}

function updateEstimate() {
    if (!budgetRange || !durationSelect || !channelSelect || !totalOutput) {
        return;
    }
    const monthly = Number(budgetRange.value);
    const months = Number(durationSelect.value);
    const channelFactor = Number(channelSelect.value);
    const total = monthly * months * channelFactor;
    totalOutput.textContent = formatCurrency(total);
}

[budgetRange, durationSelect, channelSelect].forEach((element) => {
    if (element) {
        element.addEventListener('input', updateEstimate);
    }
});

updateEstimate();
