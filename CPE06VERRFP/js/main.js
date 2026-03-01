// Ensure the DOM is fully loaded before running script
document.addEventListener('DOMContentLoaded', function() {

    // Post Filter
    const filterItems = document.querySelectorAll('.filter-item');
    const postBoxes = document.querySelectorAll('.post-box');

    filterItems.forEach(item => {
        item.addEventListener('click', () => {
            // Remove active class from previous filter
            filterItems.forEach(filter => {
                filter.classList.remove('active-filter');
            });
            // Add active class to clicked filter
            item.classList.add('active-filter');

            const selectedFilter = item.dataset.filter; // Get the data-filter value (e.g., 'all', 'design', 'tech', 'mobile')

            postBoxes.forEach(post => {
                // If 'all' is selected, show all posts
                if (selectedFilter === 'all') {
                    post.style.display = 'block'; 
                } else {
                    // Check if the post's class list contains the selected filter
    
                    if (post.classList.contains(selectedFilter)) {
                        post.style.display = 'block'; // Show  post
                    } else {
                        post.style.display = 'none'; // Hide  post
                    }
                }
            });
        });
    });

 
    // Find the 'All' filter item and click it programmatically.
    const allFilter = document.querySelector('.filter-item[data-filter="all"]');
    if (allFilter) {
        allFilter.click(); // Simulate a click on 'All'
    }
});

// Main JavaScript (for navigation and form handling)
        // Function to display messages to the user
        function showMessage(message, type) {
            const formMessage = document.getElementById('formMessage');
            formMessage.textContent = message;
            formMessage.className = ''; // Clear existing classes
            formMessage.classList.add(type);
            formMessage.style.display = 'block';
            setTimeout(() => {
                formMessage.style.display = 'none';
            }, 5000); // Hide after 5 seconds
        }

        document.addEventListener('DOMContentLoaded', function() {
            const contactForm = document.getElementById('contactForm');
            if (contactForm) {
                contactForm.addEventListener('submit', (e) => {
                    e.preventDefault(); // Prevent default form submission

                    const name = document.getElementById('name').value;
                    const email = document.getElementById('email').value;
                    const subject = document.getElementById('subject').value;
                    const message = document.getElementById('message').value;

                    if (!name || !email || !subject || !message) {
                        showMessage('Please fill in all fields.', 'error');
                        return;
                    }

                    // Simulate form submission success
                    showMessage('Your message has been submitted successfully!', 'success');
                    contactForm.reset(); // Clear the form
                });
            }

            // --- Navigation Bar and Dropdown Logic (copied from other pages for consistency) ---
            let loginBtn = document.querySelector(".login-btn");
            let dropLogin = document.querySelector(".drop-login");

            if (loginBtn && dropLogin) {
                loginBtn.onclick = () => {
                    dropLogin.classList.toggle("drop-login-open");
                };
            }

            let menu = document.querySelector(".menu-icon");
            let navbar = document.querySelector(".navbar");

            if (menu && navbar) {
                menu.onclick = () => {
                    menu.classList.toggle("move");
                    navbar.classList.toggle("open-menu");
                };
            }

            window.onscroll = () => {
                if (menu) menu.classList.remove("move");
                if (navbar) navbar.classList.remove("open-menu");
                if (dropLogin) dropLogin.classList.remove("drop-login-open");
            };

            let header = document.querySelector("header");
            if (header) {
                window.addEventListener("scroll", () => {
                    header.classList.toggle("shadow", window.scrollY > 0);
                });
            }
        });