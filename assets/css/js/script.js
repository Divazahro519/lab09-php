document.addEventListener('DOMContentLoaded', function() {
    console.log('Sistem Data Barang - Script loaded!');
    
    function animateElements() {
        const elements = document.querySelectorAll('.btn-add, .btn-edit, .btn-delete, .action-btn');
        elements.forEach((element, index) => {
            element.style.animationDelay = `${index * 0.1}s`;
            element.classList.add('animate-pop');
        });
    }

    function setupFormValidation() {
        const forms = document.querySelectorAll('form');
        
        forms.forEach(form => {
            const hargaJual = form.querySelector('input[name="harga_jual"]');
            const hargaBeli = form.querySelector('input[name="harga_beli"]');
            
            if (hargaJual && hargaBeli) {
                form.addEventListener('submit', function(e) {
                    const hJual = parseInt(hargaJual.value);
                    const hBeli = parseInt(hargaBeli.value);
                    
                    if (hJual < hBeli) {
                        e.preventDefault();
                        showNotification('Harga jual tidak boleh lebih kecil dari harga beli!', 'error');
                        hargaJual.focus();
                        hargaJual.style.borderColor = '#ff6b6b';
                        hargaBeli.style.borderColor = '#ff6b6b';
                    }
                });

                [hargaJual, hargaBeli].forEach(input => {
                    input.addEventListener('input', function() {
                        this.style.borderColor = '#a2d2ff';
                    });
                });
            }

            const inputs = form.querySelectorAll('input, select');
            inputs.forEach(input => {
                input.addEventListener('focus', function() {
                    this.parentElement.style.transform = 'scale(1.02)';
                });
                
                input.addEventListener('blur', function() {
                    this.parentElement.style.transform = 'scale(1)';
                });
            });
        });
    }

    function showNotification(message, type = 'info') {
        const notification = document.createElement('div');
        notification.className = `notification ${type}`;
        notification.innerHTML = `
            <span>${message}</span>
            <button onclick="this.parentElement.remove()">&times;</button>
        `;

        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            border-radius: 10px;
            color: #333;
            font-weight: 600;
            z-index: 1000;
            animation: slideInRight 0.3s ease-out;
            display: flex;
            align-items: center;
            gap: 10px;
            max-width: 300px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.2);
        `;

        const colors = {
            success: 'linear-gradient(135deg, #c1fba4 0%, #a8e6a8 100%)',
            error: 'linear-gradient(135deg, #ffd1dc 0%, #ffb6c1 100%)',
            info: 'linear-gradient(135deg, #a2d2ff 0%, #89c2f8 100%)',
            warning: 'linear-gradient(135deg, #ffef9f 0%, #ffd966 100%)'
        };
        
        notification.style.background = colors[type] || colors.info;

        notification.querySelector('button').style.cssText = `
            background: none;
            border: none;
            font-size: 18px;
            cursor: pointer;
            padding: 0;
            width: 20px;
            height: 20px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        `;
        
        document.body.appendChild(notification);

        setTimeout(() => {
            if (notification.parentElement) {
                notification.style.animation = 'slideOutRight 0.3s ease-in';
                setTimeout(() => notification.remove(), 300);
            }
        }, 5000);
    }

    function setupConfirmationDialogs() {
        const deleteLinks = document.querySelectorAll('a.btn-delete, .logout-btn');
        
        deleteLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                if (!confirm('Apakah Anda yakin?')) {
                    e.preventDefault();
                }
            });
        });
    }

    function setupTableSearch() {
        const table = document.querySelector('table');
        if (!table) return;

        const searchContainer = document.createElement('div');
        searchContainer.innerHTML = `
            <input type="text" id="tableSearch" placeholder="Cari barang..." 
                   style="width: 100%; padding: 12px; margin: 10px 0; border: 2px solid #a2d2ff; border-radius: 10px; font-size: 16px;">
        `;
        
        table.parentElement.insertBefore(searchContainer, table);
        
        const searchInput = document.getElementById('tableSearch');
        
        searchInput.addEventListener('input', function() {
            const filter = this.value.toLowerCase();
            const rows = table.querySelectorAll('tbody tr');
            
            rows.forEach(row => {
                const text = row.textContent.toLowerCase();
                row.style.display = text.includes(filter) ? '' : 'none';
            });
        });

        searchInput.style.background = 'rgba(255, 255, 255, 0.9)';
    }

    function setupHoverEffects() {
        const cards = document.querySelectorAll('.features, .welcome-message, .quick-actions');
        cards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                this.style.transform = 'translateY(-5px)';
                this.style.boxShadow = '0 15px 35px rgba(0,0,0,0.2)';
            });
            
            card.addEventListener('mouseleave', function() {
                this.style.transform = 'translateY(0)';
                this.style.boxShadow = '0 10px 25px rgba(0,0,0,0.1)';
            });
        });
    }

    function showLoading() {
        const forms = document.querySelectorAll('form');
        forms.forEach(form => {
            form.addEventListener('submit', function() {
                const submitBtn = this.querySelector('button[type="submit"]');
                if (submitBtn) {
                    const originalText = submitBtn.textContent;
                    submitBtn.textContent = 'Loading...';
                    submitBtn.disabled = true;
                    setTimeout(() => {
                        submitBtn.textContent = originalText;
                        submitBtn.disabled = false;
                    }, 3000);
                }
            });
        });
    }

    function setupKeyboardShortcuts() {
        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey && e.key === '/') {
                e.preventDefault();
                const searchInput = document.getElementById('tableSearch');
                if (searchInput) {
                    searchInput.focus();
                }
            }
            
            if (e.key === 'Escape') {
                const searchInput = document.getElementById('tableSearch');
                if (searchInput) {
                    searchInput.value = '';
                    searchInput.dispatchEvent(new Event('input'));
                }
            }
        });
    }

    function init() {
        animateElements();
        setupFormValidation();
        setupConfirmationDialogs();
        setupTableSearch();
        setupHoverEffects();
        showLoading();
        setupKeyboardShortcuts();
        if (window.location.search.includes('page=home')) {
            setTimeout(() => {
                showNotification('Selamat datang di Sistem Data Barang! 🎉', 'success');
            }, 1000);
        }
    }

    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideInRight {
            from { transform: translateX(100%); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
        
        @keyframes slideOutRight {
            from { transform: translateX(0); opacity: 1; }
            to { transform: translateX(100%); opacity: 0; }
        }
        
        .animate-pop {
            animation: popIn 0.5s ease-out;
        }
        
        @keyframes popIn {
            0% { transform: scale(0.8); opacity: 0; }
            70% { transform: scale(1.1); opacity: 1; }
            100% { transform: scale(1); opacity: 1; }
        }
        
        .pulse {
            animation: pulse 2s infinite;
        }
        
        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.05); }
            100% { transform: scale(1); }
        }
    `;
    document.head.appendChild(style);
    init();
});

window.showNotification = function(message, type) {
    const event = new CustomEvent('showNotification', { 
        detail: { message, type } 
    });
    document.dispatchEvent(event);
};

document.addEventListener('showNotification', function(e) {
    const notification = document.createElement('div');
    notification.textContent = e.detail.message;
    notification.style.cssText = `
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 15px 20px;
        border-radius: 10px;
        background: linear-gradient(135deg, #a2d2ff 0%, #89c2f8 100%);
        color: #333;
        font-weight: 600;
        z-index: 1000;
        animation: slideInRight 0.3s ease-out;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    `;
    document.body.appendChild(notification);
    
    setTimeout(() => {
        notification.style.animation = 'slideOutRight 0.3s ease-in';
        setTimeout(() => notification.remove(), 300);
    }, 3000);
});