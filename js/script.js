document.addEventListener('DOMContentLoaded', function() {
    // Hamburger menu toggle
    const hamburger = document.querySelector('.hamburger');
    const navLinks = document.querySelector('.nav-links');
    if (hamburger && navLinks) {
        hamburger.addEventListener('click', () => {
            navLinks.classList.toggle('show');
        });
    }

    // Animated counters on home page
    const statNumbers = document.querySelectorAll('.stat-number');
    if (statNumbers.length) {
        const animateNumbers = () => {
            statNumbers.forEach(stat => {
                const target = parseInt(stat.getAttribute('data-target'));
                if (!target) return;
                let current = 0;
                const increment = target / 70;
                const updateCounter = () => {
                    current += increment;
                    if (current < target) {
                        stat.innerText = Math.floor(current);
                        requestAnimationFrame(updateCounter);
                    } else {
                        stat.innerText = target;
                    }
                };
                updateCounter();
            });
        };
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    animateNumbers();
                    observer.disconnect();
                }
            });
        }, { threshold: 0.3 });
        
        const statsSection = document.querySelector('.stats-section');
        if (statsSection) observer.observe(statsSection);
        else animateNumbers();
    }

    // Pledge button on action.html
    const pledgeBtn = document.getElementById('pledgeBtn');
    const pledgeMsg = document.getElementById('pledgeMsg');
    if (pledgeBtn) {
        pledgeBtn.addEventListener('click', () => {
            pledgeMsg.innerHTML = '🌊 Thank you, Ocean Guardian! Your pledge protects marine life. Share the movement!';
            pledgeMsg.style.marginTop = '1rem';
            pledgeMsg.style.fontWeight = 'bold';
            pledgeBtn.disabled = true;
            pledgeBtn.style.opacity = '0.6';
        });
    }
});