const duration = 5000;
const stepTime = 10;

const updateNumber = (element, targetNumber) => {
    let currentNumber = 1;
    const increment = targetNumber / (duration / stepTime);

    const interval = setInterval(() => {
        if (currentNumber < targetNumber) {
            currentNumber += increment;
            element.innerText = Math.floor(currentNumber) + "+";
        } else {
            clearInterval(interval);
            element.innerText = targetNumber + "+";
        }
    }, stepTime);
};

const numbers = document.querySelectorAll('.number');

numbers.forEach(number => {
    const target = parseInt(number.getAttribute('data-target'));
    updateNumber(number, target);
});