document.addEventListener('DOMContentLoaded', function() {
    const jokeBtn = document.getElementById('joke-btn');
    const autoJokeBtn = document.getElementById('auto-joke-btn');
    const jokeDisplay = document.getElementById('joke-display');
    const jokeLoader = document.getElementById('joke-loader');
    const jokeCount = document.getElementById('joke-count');
    const lastUpdate = document.getElementById('last-update');
    const autoStatus = document.getElementById('auto-status');
    let autoRefreshInterval = null;
    let autoRefreshOn = false;

    // Event listeners
    if (jokeBtn) {
        jokeBtn.addEventListener('click', fetchJokeViaPHP);
    }

    if (autoJokeBtn) {
        autoJokeBtn.addEventListener('click', toggleAutoRefresh);
    }

    // Function to fetch joke via PHP API
    async function fetchJokeViaPHP() {
        if (!jokeBtn || !jokeDisplay || !jokeLoader) return;
        
        // Show loading state
        jokeBtn.disabled = true;
        jokeDisplay.style.opacity = '0.5';
        jokeLoader.style.display = 'block';

        try {
            const formData = new FormData();
            formData.append('action', 'fetch');

            const response = await fetch('joke_api.php', {
                method: 'POST',
                body: formData
            });
            
            if (!response.ok) {
                throw new Error('PHP API responded with status: ' + response.status);
            }

            const data = await response.json();
            
            // Simulate loading for better UX
            setTimeout(() => {
                handleJokeResponse(data);
            }, 500);

        } catch (error) {
            handleJokeError(error);
        }
    }

    function handleJokeResponse(data) {
        jokeLoader.style.display = 'none';
        jokeDisplay.style.opacity = '1';
        jokeBtn.disabled = false;
        
        if (data.success) {
            displayJoke(data.data);
            if (jokeCount) jokeCount.textContent = data.jokes_loaded;
            if (lastUpdate) lastUpdate.textContent = data.timestamp;
        } else {
            jokeDisplay.innerHTML = '<strong>API Error!</strong><br>' + data.error + ' 💕';
        }
    }

    function handleJokeError(error) {
        jokeLoader.style.display = 'none';
        jokeDisplay.innerHTML = '<strong>Connection failed!</strong><br>Please check your internet connection! 💕';
        jokeDisplay.style.opacity = '1';
        jokeBtn.disabled = false;
        console.error('Error fetching joke:', error);
    }

    function displayJoke(data) {
        if (data.type === 'single') {
            jokeDisplay.innerHTML = data.joke;
        } else if (data.type === 'twopart') {
            jokeDisplay.innerHTML = `
                <strong>${data.setup}</strong><br><br>
                <em>${data.delivery}</em>
            `;
        }

        // Add animation
        jokeDisplay.style.animation = 'none';
        setTimeout(() => {
            jokeDisplay.style.animation = 'fadeInUp 0.5s ease';
        }, 10);
    }

    function toggleAutoRefresh() {
        autoRefreshOn = !autoRefreshOn;
        
        if (autoRefreshOn) {
            autoStatus.textContent = 'ON';
            autoJokeBtn.style.background = 'linear-gradient(135deg, #4CAF50, #45a049)';
            autoRefreshInterval = setInterval(fetchJokeViaPHP, 15000);
        } else {
            autoStatus.textContent = 'OFF';
            autoJokeBtn.style.background = 'linear-gradient(135deg, #FF6B6B, #FF8E53)';
            clearInterval(autoRefreshInterval);
        }
    }

    // Navigation smooth scrolling
    const navLinks = document.querySelectorAll('.nav-links a');
    navLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            e.preventDefault();
            const targetId = this.getAttribute('href');
            const targetSection = document.querySelector(targetId);
            
            if (targetSection) {
                targetSection.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Order form handling
    const orderForm = document.getElementById('order-form');
    const orderConfirmation = document.getElementById('order-confirmation');

    if (orderForm) {
        orderForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(orderForm);
            const name = formData.get('name');
            const phone = formData.get('phone');
            const drink = formData.get('drink');
            const treat = formData.get('treat');
            const notes = formData.get('notes');

            let confirmationHTML = `
                <h3 style="color: #4CAF50; margin-bottom: 1rem;">✅ Order Confirmed!</h3>
                <p><strong>Name:</strong> ${name}</p>
                <p><strong>Phone:</strong> ${phone}</p>
                <p><strong>Drink:</strong> ${drink}</p>
            `;

            if (treat) {
                confirmationHTML += `<p><strong>Treat:</strong> ${treat}</p>`;
            }

            if (notes) {
                confirmationHTML += `<p><strong>Special Instructions:</strong> ${notes}</p>`;
            }

            confirmationHTML += `
                <p style="margin-top: 1rem; padding-top: 1rem; border-top: 2px solid #4CAF50;">
                    <strong>Your order will be ready in 15 minutes!</strong> ☕💖
                </p>
            `;

            orderConfirmation.innerHTML = confirmationHTML;
            orderConfirmation.style.display = 'block';
            orderForm.reset();

            orderConfirmation.scrollIntoView({
                behavior: 'smooth',
                block: 'nearest'
            });
        });
    }

    // Newsletter form handling
    const newsletterForm = document.getElementById('newsletter-form');
    const newsletterConfirmation = document.getElementById('newsletter-confirmation');

    if (newsletterForm) {
        newsletterForm.addEventListener('submit', function(e) {
            e.preventDefault();
            
            const formData = new FormData(newsletterForm);
            const email = formData.get('email');

            newsletterConfirmation.innerHTML = `
                <h3 style="color: #4CAF50; margin-bottom: 0.5rem;">✅ Welcome to our community!</h3>
                <p>We've added <strong>${email}</strong> to our mailing list.</p>
                <p>Get ready for exclusive offers and updates! 💌</p>
            `;

            newsletterConfirmation.style.display = 'block';
            newsletterForm.reset();
        });
    }

    // Animation observers
    const menuCards = document.querySelectorAll('.menu-card');
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };

    const observer = new IntersectionObserver(function(entries) {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.animation = 'fadeInUp 0.6s ease forwards';
                observer.unobserve(entry.target);
            }
        });
    }, observerOptions);

    menuCards.forEach(card => {
        card.style.opacity = '0';
        observer.observe(card);
    });

    // Auto-scroll to profile section on page load
    setTimeout(() => {
        const profileSection = document.getElementById('profile');
        if (profileSection) {
            profileSection.scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }
    }, 1000);

    // Logout confirmation
    const logoutLinks = document.querySelectorAll('a[href*="logout"]');
    logoutLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            if (!confirm('Are you sure you want to logout?')) {
                e.preventDefault();
            }
        });
    });
});