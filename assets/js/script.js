(function () {
    // =========================================================================
    // DOM Helpers
    // =========================================================================
    const $ = (selector, scope = document) => scope.querySelector(selector);
    const $$ = (selector, scope = document) => Array.from(scope.querySelectorAll(selector));

    const loadingScreen = $('#loading-screen');
    const navToggle = $('#nav-toggle');
    const navMenu = $('#nav-menu');
    const header = $('.header');
    const cartBtn = $('#cart-btn');

    // =========================================================================
    // Loading Screen
    // =========================================================================
    window.addEventListener('load', () => {
        if (!loadingScreen) return;
        setTimeout(() => {
            loadingScreen.style.opacity = '0';
            setTimeout(() => {
                loadingScreen.style.display = 'none';
            }, 350);
        }, 600);
    });

    // =========================================================================
    // Navigation & Scrolling
    // =========================================================================
    if (navToggle && navMenu) {
        navToggle.addEventListener('click', () => {
            const expanded = navToggle.getAttribute('aria-expanded') === 'true';
            navToggle.setAttribute('aria-expanded', String(!expanded));
            navToggle.classList.toggle('active');
            navMenu.classList.toggle('active');
        });

        $$('.nav-link', navMenu).forEach(link => {
            link.addEventListener('click', () => {
                navToggle.setAttribute('aria-expanded', 'false');
                navToggle.classList.remove('active');
                navMenu.classList.remove('active');
            });
        });
    }

    if (header) {
        const updateHeader = () => {
            if (window.scrollY > 80) {
                header.classList.add('scrolled');
            } else {
                header.classList.remove('scrolled');
            }
        };

        updateHeader();
        window.addEventListener('scroll', updateHeader, { passive: true });
    }

    $$('a[href^="#"]').forEach(anchor => {
        const targetId = anchor.getAttribute('href');
        if (!targetId || targetId === '#') return;

        anchor.addEventListener('click', event => {
            const targetElement = document.querySelector(targetId);
            if (!targetElement) return;
            event.preventDefault();
            targetElement.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });

    $$('[data-scroll-target]').forEach(trigger => {
        trigger.addEventListener('click', event => {
            const targetSelector = trigger.dataset.scrollTarget;
            const targetElement = targetSelector ? document.querySelector(targetSelector) : null;
            if (!targetElement) return;
            event.preventDefault();
            targetElement.scrollIntoView({ behavior: 'smooth', block: 'start' });
        });
    });

    // =========================================================================
    // Quick Search
    // =========================================================================
    const quickSearchForm = $('.search-form');
    const globalSearchInput = $('.search-input');
    const quickSearchInput = $('#part-input');

    if (quickSearchForm) {
        const brandSelect = $('#brand-select');
        const modelSelect = $('#model-select');
        const yearSelect = $('#year-select');

        const carData = {
            'BMW': { models: ['3 Serisi', '5 Serisi', 'X3', 'X5'], years: ['2023', '2022', '2021', '2020', '2019'] },
            'Mercedes': { models: ['C-Class', 'E-Class', 'GLC', 'GLE'], years: ['2023', '2022', '2021', '2020', '2019'] },
            'Audi': { models: ['A3', 'A4', 'Q3', 'Q5'], years: ['2023', '2022', '2021', '2020', '2019'] },
            'Volkswagen': { models: ['Golf', 'Passat', 'Tiguan', 'Touareg'], years: ['2023', '2022', '2021', '2020', '2019'] },
            'Ford': { models: ['Focus', 'Fiesta', 'Kuga', 'Mondeo'], years: ['2022', '2021', '2020', '2019', '2018'] },
            'Renault': { models: ['Clio', 'Megane', 'Kadjar', 'Koleos'], years: ['2022', '2021', '2020', '2019', '2018'] },
            'Peugeot': { models: ['208', '308', '3008', '5008'], years: ['2022', '2021', '2020', '2019', '2018'] }
        };

        const resetSelect = (select, placeholder) => {
            if (!select) return;
            select.innerHTML = `<option value="">${placeholder}</option>`;
        };

        if (brandSelect && modelSelect && yearSelect) {
            brandSelect.addEventListener('change', () => {
                const selectedBrand = brandSelect.value;
                resetSelect(modelSelect, 'Model Seçin');
                resetSelect(yearSelect, 'Yıl Seçin');

                if (selectedBrand && carData[selectedBrand]) {
                    carData[selectedBrand].models.forEach(model => {
                        const option = document.createElement('option');
                        option.value = model;
                        option.textContent = model;
                        modelSelect.appendChild(option);
                    });

                    carData[selectedBrand].years.forEach(year => {
                        const option = document.createElement('option');
                        option.value = year;
                        option.textContent = year;
                        yearSelect.appendChild(option);
                    });
                }
            });
        }

        quickSearchForm.addEventListener('submit', event => {
            event.preventDefault();
            const brand = brandSelect?.value;
            const model = modelSelect?.value;
            const year = yearSelect?.value;
            const partName = quickSearchInput?.value.trim();

            if (!brand || !model || !year || !partName) {
                showNotification('Lütfen arama alanlarının tamamını doldurun.', 'error');
                return;
            }

            showNotification(`${brand} ${model} ${year} için "${partName}" aranıyor...`, 'success');
        });
    }

    $$('.suggestion-chip').forEach(chip => {
        chip.addEventListener('click', () => {
            const suggestion = chip.dataset.search;
            if (quickSearchInput) {
                quickSearchInput.value = suggestion;
            }
            if (globalSearchInput) {
                globalSearchInput.value = suggestion;
            }
        });
    });

    if (globalSearchInput) {
        const searchButton = $('.search-btn');
        const performGlobalSearch = () => {
            const query = globalSearchInput.value.trim();
            if (!query) {
                showNotification('Lütfen aramak istediğiniz parçayı yazın.', 'error');
                return;
            }
            showNotification(`"${query}" için sonuçlar hazırlanıyor...`, 'info');
        };

        searchButton?.addEventListener('click', event => {
            event.preventDefault();
            performGlobalSearch();
        });

        globalSearchInput.addEventListener('keydown', event => {
            if (event.key === 'Enter') {
                event.preventDefault();
                performGlobalSearch();
            }
        });
    }

    // =========================================================================
    // Animation Helpers
    // =========================================================================
    const revealElements = [
        ...$$('.reveal'),
        ...$$('.category-card'),
        ...$$('.feature-card'),
        ...$$('.product-card'),
        ...$$('.step-card'),
        ...$$('.testimonial-card'),
        ...$$('.blog-card'),
        ...$$('.faq-item'),
        ...$$('.value-card'),
        ...$$('.timeline-item'),
        ...$$('.team-card')
    ];

    if (revealElements.length) {
        const revealObserver = new IntersectionObserver((entries, observer) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                    entry.target.classList.add('visible');
                    observer.unobserve(entry.target);
                }
            });
        }, { threshold: 0.12 });

        revealElements.forEach((element, index) => {
            element.style.opacity = '0';
            element.style.transform = 'translateY(40px)';
            element.style.transition = `opacity 0.6s ease ${(index % 6) * 0.08}s, transform 0.6s ease ${(index % 6) * 0.08}s`;
            revealObserver.observe(element);
        });
    }

    const statsObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                const targetValue = parseInt(entry.target.dataset.target, 10);
                let current = 0;
                const increment = Math.max(1, Math.floor(targetValue / 90));
                const counter = setInterval(() => {
                    current += increment;
                    if (current >= targetValue) {
                        current = targetValue;
                        clearInterval(counter);
                    }
                    entry.target.textContent = current.toLocaleString('tr-TR');
                }, 20);
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.5 });

    $$('.stat-number').forEach(stat => statsObserver.observe(stat));

    // =========================================================================
    // Product Filters
    // =========================================================================
    const productFilters = $$('.product-filter');
    const productCards = $$('.product-card');

    if (productFilters.length && productCards.length) {
        const updateProducts = category => {
            productFilters.forEach(button => {
                const isActive = button.dataset.filter === category || (category === 'all' && button.dataset.filter === 'all');
                button.classList.toggle('active', isActive);
                button.setAttribute('aria-selected', String(isActive));
            });

            productCards.forEach(card => {
                const cardCategory = card.dataset.category;
                const shouldShow = category === 'all' || cardCategory === category;
                card.style.display = shouldShow ? 'flex' : 'none';
            });
        };

        productFilters.forEach(button => {
            button.addEventListener('click', () => {
                updateProducts(button.dataset.filter || 'all');
            });
        });

        updateProducts('all');
    }

    // =========================================================================
    // Contact Form
    // =========================================================================
    const contactForm = $('#contactForm');
    if (contactForm) {
        contactForm.addEventListener('submit', event => {
            event.preventDefault();
            const formData = new FormData(contactForm);
            const requiredFields = ['firstName', 'lastName', 'email', 'subject', 'message', 'privacy'];
            const invalidField = requiredFields.find(field => {
                if (field === 'privacy') {
                    return !contactForm.querySelector(`#${field}`)?.checked;
                }
                return !formData.get(field)?.toString().trim();
            });

            if (invalidField) {
                showNotification('Lütfen zorunlu alanları eksiksiz doldurun.', 'error');
                return;
            }

            const email = formData.get('email');
            if (email && !isValidEmail(email.toString())) {
                showNotification('Geçerli bir e-posta adresi girin.', 'error');
                return;
            }

            const submitButton = contactForm.querySelector('.contact-submit');
            const originalText = submitButton?.innerHTML;
            if (submitButton) {
                submitButton.disabled = true;
                submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Gönderiliyor...';
            }

            setTimeout(() => {
                showNotification('Mesajınız başarıyla gönderildi! En kısa sürede dönüş yapacağız.', 'success');
                contactForm.reset();
                if (submitButton && originalText) {
                    submitButton.disabled = false;
                    submitButton.innerHTML = originalText;
                }
            }, 1800);
        });
    }

    // =========================================================================
    // Newsletter Form
    // =========================================================================
    const newsletterForm = $('#newsletter-form');
    if (newsletterForm) {
        newsletterForm.addEventListener('submit', event => {
            event.preventDefault();
            const emailInput = $('#newsletter-email');
            const email = emailInput?.value.trim();
            if (!email || !isValidEmail(email)) {
                showNotification('Lütfen geçerli bir e-posta adresi girin.', 'error');
                return;
            }

            showNotification('Aboneliğiniz başarıyla oluşturuldu. Teşekkür ederiz!', 'success');
            newsletterForm.reset();
        });
    }

    // =========================================================================
    // Auth Forms
    // =========================================================================
    const loginForm = $('#login-form');
    if (loginForm) {
        loginForm.addEventListener('submit', event => {
            event.preventDefault();
            const email = $('#email')?.value.trim();
            const password = $('#password')?.value.trim();
            const errorMessage = $('#error-message');
            const successMessage = $('#success-message');

            const setMessage = (element, message) => {
                if (!element) return;
                element.textContent = message;
                element.style.display = 'block';
            };

            if (!email || !password) {
                setMessage(errorMessage, 'Lütfen e-posta ve şifrenizi girin.');
                if (successMessage) successMessage.style.display = 'none';
                return;
            }

            if (successMessage) {
                successMessage.textContent = 'Giriş yapılıyor...';
                successMessage.style.display = 'block';
            }
            if (errorMessage) errorMessage.style.display = 'none';

            setTimeout(() => {
                if (successMessage) successMessage.textContent = 'Giriş başarılı! Yönlendiriliyorsunuz...';
                setTimeout(() => {
                    window.location.href = 'index.html';
                }, 1200);
            }, 1000);
        });
    }

    const registerTabs = $$('.register-tab');
    const registerForms = $$('.register-form');

    if (registerTabs.length && registerForms.length) {
        registerTabs.forEach(tab => {
            tab.addEventListener('click', () => {
                const selectedTab = tab.dataset.tab;
                registerTabs.forEach(button => button.classList.toggle('active', button === tab));
                registerForms.forEach(form => form.classList.toggle('active', form.dataset.form === selectedTab));
            });
        });

        const customerForm = $('#customer-form');
        const storeForm = $('#store-form');

        const handleRegisterForm = (form, onValidate) => {
            if (!form) return;
            form.addEventListener('submit', event => {
                event.preventDefault();
                if (!onValidate()) return;

                showNotification('Kayıt işleminiz alındı. Giriş sayfasına yönlendiriliyorsunuz...', 'success');
                setTimeout(() => {
                    window.location.href = 'login.php';
                }, 1800);
            });
        };

        handleRegisterForm(customerForm, () => {
            const name = $('#customer-name')?.value.trim();
            const email = $('#customer-email')?.value.trim();
            const tc = $('#customer-tc')?.value.trim();
            const phone = $('#customer-phone')?.value.trim();
            const password = $('#customer-password')?.value.trim();

            if (!name || !email || !tc || !phone || !password) {
                showNotification('Lütfen tüm alanları doldurun.', 'error');
                return false;
            }
            if (!isValidEmail(email)) {
                showNotification('Geçerli bir e-posta adresi girin.', 'error');
                return false;
            }
            if (tc.length !== 11) {
                showNotification('TC kimlik numarası 11 haneli olmalıdır.', 'error');
                return false;
            }
            if (password.length < 6) {
                showNotification('Şifre en az 6 karakter olmalıdır.', 'error');
                return false;
            }
            return true;
        });

        handleRegisterForm(storeForm, () => {
            const storeName = $('#store-name')?.value.trim();
            const email = $('#store-email')?.value.trim();
            const phone = $('#store-phone')?.value.trim();
            const address = $('#store-address')?.value.trim();
            const tax = $('#store-tax')?.value.trim();
            const password = $('#store-password')?.value.trim();

            if (!storeName || !email || !phone || !address || !tax || !password) {
                showNotification('Lütfen tüm alanları doldurun.', 'error');
                return false;
            }
            if (!isValidEmail(email)) {
                showNotification('Geçerli bir e-posta adresi girin.', 'error');
                return false;
            }
            if (tax.length !== 10) {
                showNotification('Vergi numarası 10 haneli olmalıdır.', 'error');
                return false;
            }
            if (password.length < 6) {
                showNotification('Şifre en az 6 karakter olmalıdır.', 'error');
                return false;
            }
            return true;
        });
    }

    // =========================================================================
    // Cart Demo Interaction
    // =========================================================================
    if (cartBtn) {
        cartBtn.addEventListener('click', event => {
            event.preventDefault();
            showNotification('Sepetinizde şu anda ürün bulunmuyor.', 'info');
        });
    }

    $$('.product-card .btn').forEach(button => {
        button.addEventListener('click', () => {
            const title = button.closest('.product-card')?.querySelector('.product-title')?.textContent || 'Seçili ürün';
            showNotification(`${title} sepete ekleniyor...`, 'success');
        });
    });

    // =========================================================================
    // FAQ Interaction
    // =========================================================================
    const faqItems = $$('.faq-item');
    if (faqItems.length) {
        faqItems.forEach(item => {
            const question = $('.faq-question', item);
            const answer = $('.faq-answer', item);
            if (!question || !answer) return;

            question.addEventListener('click', () => {
                const isActive = item.classList.contains('active');
                faqItems.forEach(other => {
                    other.classList.remove('active');
                    const otherQuestion = $('.faq-question', other);
                    if (otherQuestion) {
                        otherQuestion.setAttribute('aria-expanded', 'false');
                    }
                });

                if (!isActive) {
                    item.classList.add('active');
                    question.setAttribute('aria-expanded', 'true');
                } else {
                    item.classList.remove('active');
                    question.setAttribute('aria-expanded', 'false');
                }
            });
        });
    }

    // =========================================================================
    // Utility Functions
    // =========================================================================
    function showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `notification ${type}`;
        notification.textContent = message;
        document.body.appendChild(notification);

        requestAnimationFrame(() => {
            notification.classList.add('visible');
        });

        setTimeout(() => {
            notification.classList.remove('visible');
            setTimeout(() => notification.remove(), 300);
        }, 3200);
    }

    function isValidEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }
})();
