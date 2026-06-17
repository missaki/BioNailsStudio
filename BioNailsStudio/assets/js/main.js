/*
 * Bio Nails Studio - frontend interactions
 * Cod extras din index.php pentru structură mai clară.
 * Logica a fost păstrată neschimbată.
 */

/* ===== Course details + registration interactions ===== */
const courseDetailsModal = document.getElementById('courseDetailsModal');
        const courseDetailsCarousel = document.getElementById('courseDetailsCarousel');
        const courseSelect = document.getElementById('courseSelect');
        const leadSection = document.getElementById('inscriere');

        if (courseDetailsModal && courseDetailsCarousel) {
            courseDetailsModal.addEventListener('show.bs.modal', event => {
                const trigger = event.relatedTarget;
                const courseIndex = Number(trigger?.getAttribute('data-course-index') || 0);
                const carousel = bootstrap.Carousel.getOrCreateInstance(courseDetailsCarousel, {
                    interval: false,
                    ride: false
                });

                carousel.to(courseIndex);
            });
        }

        document.querySelectorAll('.course-register-btn').forEach(button => {
            button.addEventListener('click', () => {
                const selectedCourse = button.getAttribute('data-course-title') || '';

                if (courseSelect) {
                    courseSelect.value = selectedCourse;
                }

                const modal = bootstrap.Modal.getInstance(courseDetailsModal);

                if (modal) {
                    modal.hide();
                }

                setTimeout(() => {
                    if (leadSection) {
                        leadSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                    }
                }, 250);
            });
        });

/* ===== Scroll reveal + parallax interactions ===== */
document.addEventListener('DOMContentLoaded', () => {
            const parallaxMap = [
                ['.hero-bg', -0.10, 0],
                ['.hero-hand', 0.08, 0],
                ['.video-bubble', -0.07, -0.02],
                ['.format-chips', 0.05, 0.02],
                ['.vertical-label', 0.06, 0],
                ['.bottle', -0.12, -0.03],
                ['.jar', 0.12, 0.03],
                ['.brush-left', -0.10, -0.03],
                ['.bottle-right', 0.10, 0.03],
                ['.benefit-jar-left', -0.12, -0.04],
                ['.benefit-brush', 0.10, 0.03],
                ['.benefit-jar-right', -0.08, 0.04],
                ['.about-fan', 0.12, 0.04],
                ['.aliona', -0.04, 0],
                ['.lead-fan', 0.10, -0.03],
                ['.lead-logo', -0.04, 0],
                ['.test-brush', 0.10, -0.03],
                ['.test-jar', -0.10, 0.04],
                ['.faq-brush', 0.08, -0.02],
                ['.faq-bottle', -0.08, 0.02],
                ['.gallery img', 0.035, 0],
                ['.pdf-book-img', -0.035, 0],
                ['.course-card', 0.018, 0],
                ['.benefit-card', -0.018, 0],
                ['.testimonial-card', 0.018, 0]
            ];

            const parallaxItems = [];

            parallaxMap.forEach(([selector, speedY, speedX]) => {
                document.querySelectorAll(selector).forEach((element, index) => {
                    element.classList.add('parallax-item');
                    parallaxItems.push({
                        element,
                        speedY,
                        speedX,
                        offset: (index % 3) * 4
                    });
                });
            });

            const revealSelectors = [
                '.courses-section .text-center',
                '.course-card',
                '.benefits-section .text-center',
                '.benefit-card',
                '.about-section .row',
                '.lead-left',
                '.lead-right',
                '.testimonials-section .text-center',
                '.testimonial-card',
                '.gallery .col-md-4',
                '.gallery-question',
                '.faq-section .text-center',
                '.accordion-item',
                '.guide-section .row',
                '.footer .row > div'
            ];

            const revealItems = [];

            revealSelectors.forEach(selector => {
                document.querySelectorAll(selector).forEach((element, index) => {
                    element.classList.add('reveal-item');
                    element.style.setProperty('--reveal-delay', `${Math.min(index * 0.06, 0.30)}s`);
                    revealItems.push(element);
                });
            });

            const observer = new IntersectionObserver(entries => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.classList.add('is-visible');
                        observer.unobserve(entry.target);
                    }
                });
            }, {
                threshold: 0.15,
                rootMargin: '0px 0px -8% 0px'
            });

            revealItems.forEach(element => observer.observe(element));

            let ticking = false;

            function updateParallax() {
                const viewportMiddle = window.innerHeight / 2;

                parallaxItems.forEach(({ element, speedY, speedX, offset }) => {
                    const rect = element.getBoundingClientRect();
                    const elementMiddle = rect.top + rect.height / 2;
                    const distance = elementMiddle - viewportMiddle;
                    const y = Math.max(Math.min(-distance * speedY + offset, 90), -90);
                    const x = Math.max(Math.min(-distance * speedX, 45), -45);

                    element.style.setProperty('--parallax-y', `${y.toFixed(2)}px`);
                    element.style.setProperty('--parallax-x', `${x.toFixed(2)}px`);
                });

                ticking = false;
            }

            function requestParallaxUpdate() {
                if (!ticking) {
                    window.requestAnimationFrame(updateParallax);
                    ticking = true;
                }
            }

            updateParallax();
            window.addEventListener('scroll', requestParallaxUpdate, { passive: true });
            window.addEventListener('resize', requestParallaxUpdate);
        });
