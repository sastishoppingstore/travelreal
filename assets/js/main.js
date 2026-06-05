/**
 * WorldLink Travel & Recruitment - Main JavaScript
 */

document.addEventListener('DOMContentLoaded', function() {
    
    // Initialize tooltips
    const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    tooltipTriggerList.forEach(el => new bootstrap.Tooltip(el));
    
    // Initialize popovers
    const popoverTriggerList = document.querySelectorAll('[data-bs-toggle="popover"]');
    popoverTriggerList.forEach(el => new bootstrap.Popover(el));
    
    // Navbar scroll effect
    const navbar = document.querySelector('.navbar');
    if (navbar) {
        window.addEventListener('scroll', () => {
            if (window.scrollY > 50) {
                navbar.style.boxShadow = '0 4px 20px rgba(0,0,0,0.1)';
            } else {
                navbar.style.boxShadow = 'none';
            }
        });
    }
    
    // 3D tilt effect for cards
    document.querySelectorAll('.tilt-3d').forEach(card => {
        card.addEventListener('mousemove', function(e) {
            const rect = this.getBoundingClientRect();
            const x = e.clientX - rect.left;
            const y = e.clientY - rect.top;
            const centerX = rect.width / 2;
            const centerY = rect.height / 2;
            const rotateX = (y - centerY) / 20;
            const rotateY = (centerX - x) / 20;
            this.style.transform = `perspective(1000px) rotateX(${rotateX}deg) rotateY(${rotateY}deg) translateZ(10px)`;
        });
        
        card.addEventListener('mouseleave', function() {
            this.style.transform = 'perspective(1000px) rotateX(0) rotateY(0) translateZ(0)';
        });
    });
    
    // Toast notifications
    window.showToast = function(message, type = 'success') {
        const toast = document.createElement('div');
        toast.className = `wl-toast ${type}`;
        toast.innerHTML = `<i class="fas fa-${type === 'success' ? 'check-circle' : type === 'error' ? 'exclamation-circle' : 'info-circle'} me-2"></i>${message}`;
        toast.style.background = type === 'success' ? '#198754' : type === 'error' ? '#DC3545' : '#0D6EFD';
        document.body.appendChild(toast);
        
        setTimeout(() => toast.classList.add('show'), 10);
        setTimeout(() => {
            toast.classList.remove('show');
            setTimeout(() => toast.remove(), 400);
        }, 3000);
    };
    
    // Smooth scroll for anchor links
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function(e) {
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                e.preventDefault();
                target.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        });
    });
    
    // Back to top button
    const backToTop = document.createElement('button');
    backToTop.innerHTML = '<i class="fas fa-arrow-up"></i>';
    backToTop.className = 'btn btn-primary rounded-circle shadow-lg';
    backToTop.style.cssText = 'position:fixed;bottom:90px;right:20px;width:50px;height:50px;display:none;z-index:1030;align-items:center;justify-content:center;';
    document.body.appendChild(backToTop);
    
    window.addEventListener('scroll', () => {
        backToTop.style.display = window.scrollY > 500 ? 'flex' : 'none';
    });
    
    backToTop.addEventListener('click', () => {
        window.scrollTo({ top: 0, behavior: 'smooth' });
    });
    
    // Counter animation
    document.querySelectorAll('[data-counter]').forEach(el => {
        const target = parseInt(el.dataset.counter);
        const duration = 2000;
        const step = target / (duration / 16);
        let current = 0;
        
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const timer = setInterval(() => {
                        current += step;
                        if (current >= target) {
                            el.textContent = target.toLocaleString();
                            clearInterval(timer);
                        } else {
                            el.textContent = Math.floor(current).toLocaleString();
                        }
                    }, 16);
                    observer.unobserve(el);
                }
            });
        });
        observer.observe(el);
    });
    
    // Lazy loading images
    document.querySelectorAll('img[data-src]').forEach(img => {
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    img.src = img.dataset.src;
                    img.removeAttribute('data-src');
                    observer.unobserve(img);
                }
            });
        });
        observer.observe(img);
    });
    
    // Form validation
    document.querySelectorAll('form[data-validate]').forEach(form => {
        form.addEventListener('submit', function(e) {
            let valid = true;
            this.querySelectorAll('[required]').forEach(field => {
                if (!field.value.trim()) {
                    valid = false;
                    field.classList.add('is-invalid');
                } else {
                    field.classList.remove('is-invalid');
                }
            });
            if (!valid) {
                e.preventDefault();
                showToast('Please fill in all required fields.', 'error');
            }
        });
    });
    
    // AJAX helper
    window.ajax = function(options) {
        return new Promise((resolve, reject) => {
            const xhr = new XMLHttpRequest();
            xhr.open(options.method || 'GET', options.url, true);
            xhr.setRequestHeader('X-Requested-With', 'XMLHttpRequest');
            if (options.headers) {
                Object.entries(options.headers).forEach(([key, value]) => {
                    xhr.setRequestHeader(key, value);
                });
            }
            xhr.onload = () => {
                if (xhr.status >= 200 && xhr.status < 300) {
                    try {
                        resolve(JSON.parse(xhr.responseText));
                    } catch {
                        resolve(xhr.responseText);
                    }
                } else {
                    reject(xhr);
                }
            };
            xhr.onerror = () => reject(xhr);
            xhr.send(options.data || null);
        });
    };
    
    // Airport autocomplete
    window.initAirportAutocomplete = function(inputId, callback) {
        const input = document.getElementById(inputId);
        if (!input) return;
        
        let debounceTimer;
        input.addEventListener('input', function() {
            clearTimeout(debounceTimer);
            const query = this.value.trim();
            if (query.length < 2) return;
            
            debounceTimer = setTimeout(() => {
                ajax({
                    method: 'GET',
                    url: `${BASE_URL}/api/airports.php?search=${encodeURIComponent(query)}`
                }).then(data => {
                    showAirportSuggestions(input, data.airports || [], callback);
                }).catch(() => {});
            }, 300);
        });
    };
    
    function showAirportSuggestions(input, airports, callback) {
        let dropdown = input.parentElement.querySelector('.airport-dropdown');
        if (!dropdown) {
            dropdown = document.createElement('div');
            dropdown.className = 'airport-dropdown';
            dropdown.style.cssText = 'position:absolute;top:100%;left:0;right:0;max-height:300px;overflow-y:auto;background:white;border-radius:12px;box-shadow:0 10px 40px rgba(0,0,0,0.15);z-index:1060;';
            input.parentElement.style.position = 'relative';
            input.parentElement.appendChild(dropdown);
        }
        
        if (airports.length === 0) {
            dropdown.innerHTML = '<div class="p-3 text-muted">No airports found</div>';
        } else {
            dropdown.innerHTML = airports.map(a => `
                <div class="airport-option p-3 border-bottom" style="cursor:pointer;transition:background 0.2s;" 
                     onmouseover="this.style.background='#f8f9fa'" onmouseout="this.style.background='white'">
                    <div class="d-flex align-items-center gap-3">
                        <span style="font-size:1.5rem;">${getFlagEmoji(a.country_code)}</span>
                        <div class="flex-grow-1">
                            <div class="fw-bold">${a.name}</div>
                            <small class="text-muted">${a.city}, ${a.country} · ${a.iata_code}</small>
                        </div>
                        <span class="badge bg-primary">${a.iata_code}</span>
                    </div>
                </div>
            `).join('');
            
            dropdown.querySelectorAll('.airport-option').forEach((el, i) => {
                el.addEventListener('click', () => {
                    input.value = `${airports[i].iata_code} - ${airports[i].name}`;
                    input.dataset.iata = airports[i].iata_code;
                    dropdown.remove();
                    if (callback) callback(airports[i]);
                });
            });
        }
        
        document.addEventListener('click', function close(e) {
            if (!input.contains(e.target)) {
                dropdown.remove();
                document.removeEventListener('click', close);
            }
        });
    }
    
    function getFlagEmoji(countryCode) {
        if (!countryCode) return '';
        const code = countryCode.toUpperCase();
        return String.fromCodePoint(...[...code].map(c => 127397 + c.charCodeAt(0)));
    }
});
