/** File: js/main.js | Purpose: Frontend logic and interactivity | Author: AI-Solutions Dev Team | Year: 2025 */
'use strict';

document.addEventListener('DOMContentLoaded', () => {
    /* --------------------------------------------------------
       1. STICKY NAVIGATION
    -------------------------------------------------------- */
    const navbar = document.querySelector('.navbar');
    const handleScroll = () => {
        if (window.scrollY > 50) {
            navbar.classList.add('scrolled');
        } else {
            navbar.classList.remove('scrolled');
        }
    };
    window.addEventListener('scroll', handleScroll);

    /* --------------------------------------------------------
       2. HAMBURGER MENU
    -------------------------------------------------------- */
    const navToggle = document.getElementById('navToggle');
    const navLinksContainer = document.querySelector('.nav-links');
    const navLinks = document.querySelectorAll('.nav-link');

    if (navToggle) {
        navToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            navToggle.classList.toggle('open');
            navLinksContainer.classList.toggle('open');
            document.body.classList.toggle('overflow-hidden'); // Prevent scroll when menu is open
        });
    }

    // Close on link click or outside click
    navLinks.forEach(link => {
        link.addEventListener('click', () => {
            navLinksContainer.classList.remove('open');
            navToggle.classList.remove('open');
            document.body.classList.remove('overflow-hidden');
        });
    });

    document.addEventListener('click', (e) => {
        if (!navbar.contains(e.target) && navLinksContainer.classList.contains('open')) {
            navLinksContainer.classList.remove('open');
            navToggle.classList.remove('open');
            document.body.classList.remove('overflow-hidden');
        }
    });

    /* --------------------------------------------------------
       3. ACTIVE NAV LINK
    -------------------------------------------------------- */
    const currentPath = window.location.pathname;
    navLinks.forEach(link => {
        const href = link.getAttribute('href');
        if (currentPath.includes(href) && href !== 'index.php' && href !== './') {
            link.classList.add('active');
        } else if ((currentPath.endsWith('/') || currentPath.endsWith('index.php')) && (href === 'index.php' || href === './')) {
            link.classList.add('active');
        }
    });

    /* --------------------------------------------------------
       4. INTERSECTION OBSERVER (SCROLL ANIMATIONS)
    -------------------------------------------------------- */
    const observerOptions = {
        threshold: 0.15
    };

    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.classList.add('animated');
            }
        });
    }, observerOptions);

    const animateElements = document.querySelectorAll('.animate-on-scroll');
    animateElements.forEach(el => observer.observe(el));

    /* --------------------------------------------------------
       5. CONTACT FORM VALIDATION
    -------------------------------------------------------- */
    const contactForm = document.getElementById('contactForm');
    const charCount = document.getElementById('charCount');
    const jobDetails = document.getElementById('job_details');

    if (jobDetails && charCount) {
        jobDetails.addEventListener('input', () => {
            const length = jobDetails.value.length;
            charCount.textContent = `${length} / 50 minimum characters`;
            if (length >= 50) {
                charCount.style.color = 'var(--accent-teal)';
            } else {
                charCount.style.color = 'var(--text-muted)';
            }
        });
    }

    const validateField = (input, regex, errorId) => {
        const errorSpan = document.getElementById(errorId);
        let isValid = false;

        if (input.tagName === 'SELECT') {
            isValid = input.value !== "";
        } else if (input.id === 'job_details') {
            isValid = input.value.length >= 50;
        } else {
            isValid = regex.test(input.value);
        }

        if (!isValid) {
            input.classList.add('error');
            if (errorSpan) errorSpan.style.display = 'block';
        } else {
            input.classList.remove('error');
            if (errorSpan) errorSpan.style.display = 'none';
        }
        return isValid;
    };

    if (contactForm) {
        contactForm.addEventListener('submit', (e) => {
            let isFormValid = true;

            const validations = [
                { id: 'full_name', regex: /^.{2,}$/, error: 'error-full_name' },
                { id: 'email', regex: /^[^\s@]+@[^\s@]+\.[^\s@]+$/, error: 'error-email' },
                { id: 'phone', regex: /^[\d\s\+\-\(\)]{7,15}$/, error: 'error-phone' },
                { id: 'country', regex: null, error: 'error-country' },
                { id: 'job_title', regex: /^.{2,}$/, error: 'error-job_title' },
                { id: 'job_details', regex: null, error: 'error-job_details' }
            ];

            validations.forEach(v => {
                const input = document.getElementById(v.id);
                if (!validateField(input, v.regex, v.error)) {
                    isFormValid = false;
                }
            });

            if (!isFormValid) {
                e.preventDefault();
            }
        });

        // Blur validation
        ['full_name', 'email', 'phone', 'job_title'].forEach(id => {
            const el = document.getElementById(id);
            el.addEventListener('blur', () => {
                const v = {
                    'full_name': /^.{2,}$/,
                    'email': /^[^\s@]+@[^\s@]+\.[^\s@]+$/,
                    'phone': /^[\d\s\+\-\(\)]{7,15}$/,
                    'job_title': /^.{2,}$/
                }[id];
                validateField(el, v, `error-${id}`);
            });
        });
    }

    /* --------------------------------------------------------
       6. AI CHAT WIDGET
    -------------------------------------------------------- */
    const chatToggle = document.querySelector('.ai-chat-toggle');
    const chatPanel = document.querySelector('.ai-chat-panel');
    const chatClose = document.querySelector('.ai-chat-close');
    const chatForm = document.getElementById('aiChatForm');
    const chatInput = document.getElementById('aiChatInput');
    const chatBody = document.querySelector('.ai-chat-body');
    const chatSuggestions = document.getElementById('chatSuggestions');

    const suggestionData = [
        "What is AI-Solutions?",
        "What software do you offer?",
        "Tell me about DEX Monitoring",
        "How much does it cost?",
        "Where is your office?"
    ];

    const toggleChat = () => {
        if (chatPanel.style.display === 'flex') {
            chatPanel.style.display = 'none';
        } else {
            chatPanel.style.display = 'flex';
            if (chatBody.children.length === 0) {
                welcomeUser();
            }
        }
    };

    const welcomeUser = async () => {
        addMessage('bot', "Hello! 👋 I am your AI-Solutions virtual consultant. I'm trained to help you optimize your digital employee experience.");
        await sleep(600);
        addMessage('bot', "How can I assist your innovation journey today?");
        renderSuggestions();
    };

    const renderSuggestions = () => {
        chatSuggestions.innerHTML = '';
        suggestionData.forEach(text => {
            const chip = document.createElement('div');
            chip.className = 'suggestion-chip';
            chip.textContent = text;
            chip.onclick = () => handleUserInput(text);
            chatSuggestions.appendChild(chip);
        });
    };

    const handleUserInput = async (text) => {
        if (!text.trim()) return;
        addMessage('user', text);
        chatInput.value = '';
        chatSuggestions.innerHTML = ''; // Hide suggestions during processing

        // Simulate Thought Process
        const thoughts = ["Analyzing your request...", "Scanning knowledge base...", "Formulating response..."];
        for(const thought of thoughts) {
            showThought(thought);
            await sleep(800);
        }

        showTyping();
        await sleep(1000);

        try {
            const response = await fetch('assistant.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ message: text })
            });
            const data = await response.json();
            removeTyping();

            if (data.reply) {
                addMessage('bot', data.reply);
            } else {
                addMessage('bot', "I'm sorry, I'm experiencing a brief diagnostic pause. Please try again or visit our Contact page.");
            }
        } catch (err) {
            removeTyping();
            addMessage('bot', "Neural link interrupted. Please check your connectivity.");
        } finally {
            renderSuggestions(); // Show suggestions again
        }
    };

    const addMessage = (role, text) => {
        removeThoughts();
        const bubble = document.createElement('div');
        bubble.className = `chat-bubble ${role}-bubble`;
        bubble.textContent = text;
        chatBody.appendChild(bubble);
        chatBody.scrollTop = chatBody.scrollHeight;
    };

    const showThought = (text) => {
        removeThoughts();
        const label = document.createElement('div');
        label.className = 'thought-label';
        label.id = 'activeThought';
        label.textContent = text;
        chatBody.appendChild(label);
        chatBody.scrollTop = chatBody.scrollHeight;
    };

    const removeThoughts = () => {
        const t = document.getElementById('activeThought');
        if (t) t.remove();
    };

    const showTyping = () => {
        removeThoughts();
        const typing = document.createElement('div');
        typing.className = 'chat-bubble bot-bubble typing-bubble';
        typing.innerHTML = '<span></span><span></span><span></span>';
        typing.id = 'typingIndicator';
        chatBody.appendChild(typing);
        chatBody.scrollTop = chatBody.scrollHeight;
    };

    const removeTyping = () => {
        const typing = document.getElementById('typingIndicator');
        if (typing) typing.remove();
    };

    const sleep = (ms) => new Promise(resolve => setTimeout(resolve, ms));

    if (chatToggle) chatToggle.addEventListener('click', toggleChat);
    if (chatClose) chatClose.addEventListener('click', () => chatPanel.style.display = 'none');

    if (chatForm) {
        chatForm.addEventListener('submit', (e) => {
            e.preventDefault();
            handleUserInput(chatInput.value);
        });
    }

    /* --------------------------------------------------------
       7. GALLERY FILTER & LIGHTBOX
    -------------------------------------------------------- */
    const galleryFilters = document.getElementById('galleryFilters');
    const galleryGrid = document.getElementById('galleryGrid');

    const lightbox = document.getElementById('lightbox');
    const lightboxImg = document.getElementById('lightboxImg');
    const lightboxTitle = document.getElementById('lightboxTitle');
    const lightboxCaption = document.getElementById('lightboxCaption');
    const lightboxKicker = document.getElementById('lightboxKicker');
    const lightboxThumbs = document.getElementById('lightboxThumbs');
    const lightboxPrev = lightbox?.querySelector('.lightbox-prev');
    const lightboxNext = lightbox?.querySelector('.lightbox-next');

    if (lightbox && lightboxImg) {
        let activeAlbum = [];
        let activeIndex = 0;
        let activeAlbumTitle = '';
        let activeAlbumSubtitle = '';

        const getAlbumPhotos = (item) => {
            try {
                return JSON.parse(item.dataset.photos || '[]');
            } catch (err) {
                return [];
            }
        };

        const closeLightbox = () => {
            lightbox.classList.remove('open');
            lightbox.setAttribute('aria-hidden', 'true');
            document.body.classList.remove('overflow-hidden');
        };

        const renderAlbumPhoto = (index) => {
            if (!activeAlbum.length) return;
            activeIndex = (index + activeAlbum.length) % activeAlbum.length;
            const photo = activeAlbum[activeIndex];

            lightboxImg.src = photo.src;
            lightboxImg.alt = photo.title || activeAlbumTitle;
            if (lightboxTitle) lightboxTitle.textContent = photo.title || activeAlbumTitle;
            if (lightboxCaption) lightboxCaption.textContent = photo.caption || '';
            if (lightboxKicker) lightboxKicker.textContent = `${activeAlbumSubtitle} | ${activeIndex + 1} of ${activeAlbum.length}`;

            if (lightboxThumbs) {
                lightboxThumbs.querySelectorAll('.lightbox-thumb').forEach((thumb, thumbIndex) => {
                    thumb.classList.toggle('active', thumbIndex === activeIndex);
                    thumb.setAttribute('aria-pressed', thumbIndex === activeIndex ? 'true' : 'false');
                });
            }
        };

        const renderThumbnails = () => {
            if (!lightboxThumbs) return;
            lightboxThumbs.innerHTML = '';
            activeAlbum.forEach((photo, index) => {
                const thumb = document.createElement('button');
                thumb.className = 'lightbox-thumb';
                thumb.type = 'button';
                thumb.setAttribute('aria-label', `View ${photo.title || `photo ${index + 1}`}`);
                thumb.innerHTML = `<img src="${photo.src}" alt="">`;
                thumb.addEventListener('click', () => renderAlbumPhoto(index));
                lightboxThumbs.appendChild(thumb);
            });
        };

        const openGalleryAlbum = (photos, title, subtitle) => {
            activeAlbum = photos;
            if (!activeAlbum.length) return;

            activeAlbumTitle = title || 'Photo Gallery';
            activeAlbumSubtitle = subtitle || 'Gallery album';
            renderThumbnails();
            renderAlbumPhoto(0);
            lightbox.classList.add('open');
            lightbox.setAttribute('aria-hidden', 'false');
            document.body.classList.add('overflow-hidden');
        };

        if (galleryFilters && galleryGrid) {
            galleryFilters.addEventListener('click', (e) => {
                const btn = e.target.closest('.filter-btn');
                if (!btn) return;

                galleryFilters.querySelectorAll('.filter-btn').forEach(b => b.classList.remove('active'));
                btn.classList.add('active');

                const filter = btn.dataset.filter;
                const matchingItems = [];
                galleryGrid.querySelectorAll('.gallery-item').forEach(item => {
                    const show = filter === 'all' || item.dataset.category === filter;
                    item.style.display = show ? '' : 'none';
                    if (show) {
                        item.classList.add('animated');
                        matchingItems.push(item);
                    }
                });

                const selectedPhotos = matchingItems.flatMap(item => getAlbumPhotos(item));
                const filterLabel = btn.textContent.trim();
                const title = filter === 'all' ? 'AI-Solutions Promotional Event Gallery' : `${filterLabel} Photo Gallery`;
                const subtitle = filter === 'all' ? 'All events' : filterLabel;
                openGalleryAlbum(selectedPhotos, title, subtitle);
            });
        }

        document.querySelectorAll('.gallery-item').forEach(item => {
            item.addEventListener('click', () => {
                let albumPhotos = getAlbumPhotos(item);

                if (!albumPhotos.length) {
                    const img = item.querySelector('img');
                    albumPhotos = [{ src: img.src, title: img.alt, caption: '' }];
                }

                openGalleryAlbum(
                    albumPhotos,
                    item.dataset.title || 'Photo Gallery',
                    item.dataset.subtitle || 'Gallery album'
                );
            });
        });

        lightboxPrev?.addEventListener('click', (e) => {
            e.stopPropagation();
            renderAlbumPhoto(activeIndex - 1);
        });

        lightboxNext?.addEventListener('click', (e) => {
            e.stopPropagation();
            renderAlbumPhoto(activeIndex + 1);
        });

        lightbox.querySelector('.lightbox-close')?.addEventListener('click', closeLightbox);
        lightbox.addEventListener('click', (e) => {
            if (e.target === lightbox) closeLightbox();
        });

        document.addEventListener('keydown', (e) => {
            if (!lightbox.classList.contains('open')) return;
            if (e.key === 'Escape') closeLightbox();
            if (e.key === 'ArrowLeft') renderAlbumPhoto(activeIndex - 1);
            if (e.key === 'ArrowRight') renderAlbumPhoto(activeIndex + 1);
        });
    }

    /* --------------------------------------------------------
       7b. LOAD MORE ARTICLES
    -------------------------------------------------------- */
    const loadMoreBtn = document.getElementById('loadMoreArticles');
    const articlesGrid = document.getElementById('articlesGrid');
    if (loadMoreBtn && articlesGrid) {
        loadMoreBtn.addEventListener('click', async () => {
            const offset = parseInt(loadMoreBtn.dataset.offset, 10);
            const btnText = loadMoreBtn.querySelector('.btn-text');
            const btnLoading = loadMoreBtn.querySelector('.btn-loading');
            btnText.style.display = 'none';
            btnLoading.style.display = 'inline';
            loadMoreBtn.disabled = true;

            try {
                const res = await fetch(`api/load-articles.php?offset=${offset}&limit=6`);
                const data = await res.json();
                if (data.success && data.html) {
                    articlesGrid.insertAdjacentHTML('beforeend', data.html);
                    loadMoreBtn.dataset.offset = offset + data.count;
                    if (!data.hasMore) loadMoreBtn.parentElement.style.display = 'none';
                }
            } catch (err) {
                console.error('Failed to load articles', err);
            } finally {
                btnText.style.display = 'inline';
                btnLoading.style.display = 'none';
                loadMoreBtn.disabled = false;
            }
        });
    }

    /* --------------------------------------------------------
       7c. FEEDBACK FORM VALIDATION
    -------------------------------------------------------- */
    const feedbackForm = document.getElementById('feedbackForm');
    if (feedbackForm) {
        feedbackForm.addEventListener('submit', (e) => {
            let valid = true;
            const name = document.getElementById('full_name');
            const email = document.getElementById('email');
            const message = document.getElementById('message');
            const rating = feedbackForm.querySelector('input[name="rating"]:checked');

            if (!name?.value.trim() || name.value.length < 2) { name?.classList.add('error'); valid = false; }
            if (!email?.value.match(/^[^\s@]+@[^\s@]+\.[^\s@]+$/)) { email?.classList.add('error'); valid = false; }
            if (!rating) valid = false;
            if (!message?.value.trim() || message.value.length < 20) { message?.classList.add('error'); valid = false; }
            if (!valid) e.preventDefault();
        });
    }

    /* --------------------------------------------------------
       7d. EVENT REGISTRATION VALIDATION
    -------------------------------------------------------- */
    const eventForm = document.getElementById('eventRegisterForm');
    if (eventForm) {
        eventForm.addEventListener('submit', (e) => {
            const phone = document.getElementById('phone');
            const email = document.getElementById('email');
            let valid = true;
            if (phone && !/^[\d\s\+\-\(\)]{7,15}$/.test(phone.value)) { phone.classList.add('error'); valid = false; }
            if (email && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)) { email.classList.add('error'); valid = false; }
            if (!valid) e.preventDefault();
        });
    }

    /* --------------------------------------------------------
       8. DASHBOARD EXPANDABLE ROWS
    -------------------------------------------------------- */
    const viewBtns = document.querySelectorAll('.view-btn');
    viewBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const id = btn.getAttribute('data-id');
            const row = document.getElementById(`detail-${id}`);
            if (row.style.display === 'none') {
                row.style.display = 'table-row';
                btn.textContent = 'Hide Details';
            } else {
                row.style.display = 'none';
                btn.textContent = 'View Details';
            }
        });
    });

    /* --------------------------------------------------------
       9. SMOOTH ANCHOR SCROLL
    -------------------------------------------------------- */
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            const targetId = this.getAttribute('href');
            if(targetId === '#') return;
            e.preventDefault();
            const target = document.querySelector(targetId);
            if (target) {
                const offset = 80;
                const bodyRect = document.body.getBoundingClientRect().top;
                const elementRect = target.getBoundingClientRect().top;
                const elementPosition = elementRect - bodyRect;
                const offsetPosition = elementPosition - offset;

                window.scrollTo({
                    top: offsetPosition,
                    behavior: 'smooth'
                });
            }
        });
    });

    /* --------------------------------------------------------
       10. PASSWORD VISIBILITY TOGGLE (ADMIN LOGIN)
    -------------------------------------------------------- */
    const passToggle = document.getElementById('passToggle');
    const passInput = document.getElementById('password');
    if (passToggle && passInput) {
        passToggle.addEventListener('click', () => {
            const type = passInput.getAttribute('type') === 'password' ? 'text' : 'password';
            passInput.setAttribute('type', type);
            passToggle.querySelector('i').classList.toggle('fa-eye');
            passToggle.querySelector('i').classList.toggle('fa-eye-slash');
        });
    }


    /* --------------------------------------------------------
       12. ADMIN SIDEBAR LOGIC
    -------------------------------------------------------- */
    const adminSidebarToggle = document.getElementById('adminSidebarToggle');
    const adminSidebar = document.getElementById('adminSidebar');

    if (adminSidebarToggle && adminSidebar) {
        adminSidebarToggle.addEventListener('click', (e) => {
            e.stopPropagation();
            adminSidebar.classList.toggle('open');
        });

        // Close sidebar on mobile when clicking main content
        const adminMain = document.querySelector('.admin-main-content');
        if (adminMain) {
            adminMain.addEventListener('click', () => {
                if (window.innerWidth <= 768) {
                    adminSidebar.classList.remove('open');
                }
            });
        }
    }

    // Active link detection for admin sidebar
    if (adminSidebar) {
        const sidebarLinks = adminSidebar.querySelectorAll('a');
        const currentLoc = window.location.pathname;
        
        sidebarLinks.forEach(link => {
            const href = link.getAttribute('href');
            if (href && href !== '#' && currentLoc.includes(href)) {
                sidebarLinks.forEach(l => l.classList.remove('active'));
                link.classList.add('active');
            }
        });
    }

    /* --------------------------------------------------------
       13. CSV EXPORT LOGIC
    -------------------------------------------------------- */
    const exportBtn = document.getElementById('exportCsv');
    if (exportBtn) {
        exportBtn.addEventListener('click', () => {
            const table = document.getElementById('inquiryTable');
            const rows = table.querySelectorAll('tr');
            let csvContent = "data:text/csv;charset=utf-8,";

            rows.forEach((row, index) => {
                // Skip hidden detail rows
                if (row.classList.contains('job-detail-row')) return;

                const cols = row.querySelectorAll('td, th');
                const rowData = Array.from(cols)
                    .map(col => `"${col.innerText.replace(/"/g, '""').replace(/\n/g, ' ')}"`)
                    .join(",");
                csvContent += rowData + "\r\n";
            });

            const encodedUri = encodeURI(csvContent);
            const link = document.createElement("a");
            link.setAttribute("href", encodedUri);
            link.setAttribute("download", `AI_Solutions_Inquiries_${new Date().toISOString().split('T')[0]}.csv`);
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        });
    }
});
