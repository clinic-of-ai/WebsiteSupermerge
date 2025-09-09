document.addEventListener('DOMContentLoaded', function() {

    const mobileMenuToggle = document.querySelector('.mobile-menu-toggle');
    const mainNav = document.querySelector('.main-nav');
    
    if (mobileMenuToggle && mainNav) {
        mobileMenuToggle.addEventListener('click', function() {
            this.classList.toggle('active');
            mainNav.classList.toggle('active');
        });
    }
    

    const dropdownToggles = document.querySelectorAll('.dropdown-toggle');
    
    dropdownToggles.forEach(function(toggle) {
        toggle.addEventListener('click', function() {
            const dropdown = this.parentElement;
            dropdown.classList.toggle('active');
            

            document.querySelectorAll('.dropdown.active').forEach(function(activeDropdown) {
                if (activeDropdown !== dropdown) {
                    activeDropdown.classList.remove('active');
                }
            });
        });
    });
    

    document.addEventListener('click', function(event) {
        if (!event.target.closest('.dropdown')) {
            document.querySelectorAll('.dropdown.active').forEach(function(dropdown) {
                dropdown.classList.remove('active');
            });
        }
    });
    

    const passwordInput = document.getElementById('password');
    const strengthMeter = document.getElementById('password-strength-meter');
    const strengthText = document.getElementById('password-strength-text');
    
    if (passwordInput && strengthMeter && strengthText) {
        passwordInput.addEventListener('input', function() {
            const password = this.value;
            const strength = calculatePasswordStrength(password);
            

            strengthMeter.value = strength.score;
            

            let strengthLabel = '';
            let strengthClass = '';
            
            switch (strength.score) {
                case 0:
                    strengthLabel = 'Very Weak';
                    strengthClass = 'very-weak';
                    break;
                case 1:
                    strengthLabel = 'Weak';
                    strengthClass = 'weak';
                    break;
                case 2:
                    strengthLabel = 'Fair';
                    strengthClass = 'fair';
                    break;
                    case 3:
                        strengthLabel = 'Good';
                        strengthClass = 'good';
                        break;
                    case 4:
                        strengthLabel = 'Strong';
                        strengthClass = 'strong';
                        break;
                }
                
                strengthText.textContent = strengthLabel;
                

                strengthText.className = '';
                strengthText.classList.add(strengthClass);
            });
        }
        

        function calculatePasswordStrength(password) {
            let score = 0;
            

            if (password.length >= 8) {
                score += 1;
            }
            

            if (/[a-z]/.test(password)) {
                score += 1;
            }
            

            if (/[A-Z]/.test(password)) {
                score += 1;
            }
            

            if (/[0-9]/.test(password)) {
                score += 1;
            }
            

            if (/[^a-zA-Z0-9]/.test(password)) {
                score += 1;
            }
            

            if (password.length < 6) {
                score = Math.max(0, score - 1);
            } else if (password.length >= 16) {
                score = Math.min(4, score + 1);
            }
            
            return {
                score: Math.min(4, Math.floor(score * 0.8))
            };
        }
        

        const copyButtons = document.querySelectorAll('.copy-btn');
        
        copyButtons.forEach(function(button) {
            button.addEventListener('click', function() {
                const textToCopy = this.getAttribute('data-copy');
                const tempInput = document.createElement('textarea');
                tempInput.value = textToCopy;
                document.body.appendChild(tempInput);
                tempInput.select();
                document.execCommand('copy');
                document.body.removeChild(tempInput);
                

                const originalText = this.textContent;
                this.textContent = 'Copied!';
                this.classList.add('copied');
                
                setTimeout(() => {
                    this.textContent = originalText;
                    this.classList.remove('copied');
                }, 2000);
            });
        });
        

        const challengeForm = document.getElementById('challenge-form');
        
        if (challengeForm) {
            challengeForm.addEventListener('submit', function(event) {
                event.preventDefault();
                
                const flagInput = document.getElementById('flag');
                const submitButton = document.querySelector('#challenge-form button[type="submit"]');
                const resultDiv = document.getElementById('submission-result');
                
                if (!flagInput.value.trim()) {
                    resultDiv.innerHTML = '<div class="alert alert-danger">Please enter a flag.</div>';
                    return;
                }
                

                submitButton.disabled = true;
                submitButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting...';
                

                const formData = new FormData(this);
                

                fetch(this.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                .then(response => response.json())
                .then(data => {

                    submitButton.disabled = false;
                    submitButton.innerHTML = 'Submit Flag';
                    

                    if (data.success) {
                        resultDiv.innerHTML = `<div class="alert alert-success">${data.message}</div>`;
                        

                        if (data.completed) {
                            document.querySelector('.challenge-status').innerHTML = '<i class="fas fa-check-circle"></i> Completed';
                            document.querySelector('.challenge-card').classList.add('completed');
                            

                            showConfetti();
                        }
                    } else {
                        resultDiv.innerHTML = `<div class="alert alert-danger">${data.message}</div>`;
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    submitButton.disabled = false;
                    submitButton.innerHTML = 'Submit Flag';
                    resultDiv.innerHTML = '<div class="alert alert-danger">An error occurred. Please try again.</div>';
                });
            });
        }
        

        function showConfetti() {
            const canvas = document.createElement('canvas');
            canvas.id = 'confetti-canvas';
            document.body.appendChild(canvas);
            
            const confetti = window.confetti.create(canvas, {
                resize: true,
                useWorker: true
            });
            
            confetti({
                particleCount: 100,
                spread: 70,
                origin: { y: 0.6 }
            });
            
            setTimeout(() => {
                confetti.reset();
                document.body.removeChild(canvas);
            }, 3000);
        }
        

        const countdownElement = document.getElementById('challenge-countdown');
        
        if (countdownElement) {
            const endTime = parseInt(countdownElement.getAttribute('data-end-time'));
            
            function updateCountdown() {
                const now = Math.floor(Date.now() / 1000);
                const timeLeft = endTime - now;
                
                if (timeLeft <= 0) {
                    countdownElement.innerHTML = '<span class="expired">Time Expired</span>';
                    

                    const challengeForm = document.getElementById('challenge-form');
                    if (challengeForm) {
                        const submitButton = challengeForm.querySelector('button[type="submit"]');
                        submitButton.disabled = true;
                        submitButton.innerHTML = 'Time Expired';
                    }
                    
                    return;
                }
                
                const hours = Math.floor(timeLeft / 3600);
                const minutes = Math.floor((timeLeft % 3600) / 60);
                const seconds = timeLeft % 60;
                
                countdownElement.innerHTML = `
                    <span class="countdown-item">${hours.toString().padStart(2, '0')}</span>:
                    <span class="countdown-item">${minutes.toString().padStart(2, '0')}</span>:
                    <span class="countdown-item">${seconds.toString().padStart(2, '0')}</span>
                `;
                
                setTimeout(updateCountdown, 1000);
            }
            
            updateCountdown();
        }
        

        const hintToggles = document.querySelectorAll('.hint-toggle');
        
        hintToggles.forEach(function(toggle) {
            toggle.addEventListener('click', function() {
                const hintContent = this.nextElementSibling;
                
                if (hintContent.style.display === 'none' || hintContent.style.display === '') {
                    hintContent.style.display = 'block';
                    this.innerHTML = '<i class="fas fa-chevron-up"></i> Hide Hint';
                    

                    if (this.hasAttribute('data-locked') && this.getAttribute('data-locked') === 'true') {
                        const hintId = this.getAttribute('data-hint-id');
                        showHintUnlockModal(hintId);
                        hintContent.style.display = 'none';
                    }
                } else {
                    hintContent.style.display = 'none';
                    this.innerHTML = '<i class="fas fa-chevron-down"></i> Show Hint';
                }
            });
        });
        

        function showHintUnlockModal(hintId) {
            const modal = document.createElement('div');
            modal.className = 'modal';
            modal.innerHTML = `
                <div class="modal-content">
                    <span class="modal-close">&times;</span>
                    <h2>Unlock Hint</h2>
                    <p>Are you sure you want to unlock this hint? You will lose 10 points from your score for this challenge.</p>
                    <div class="modal-buttons">
                        <button class="btn btn-secondary modal-cancel">Cancel</button>
                        <button class="btn btn-primary modal-confirm" data-hint-id="${hintId}">Unlock Hint</button>
                    </div>
                </div>
            `;
            
            document.body.appendChild(modal);
            

            setTimeout(() => {
                modal.classList.add('show');
            }, 10);
            

            modal.querySelector('.modal-close').addEventListener('click', function() {
                closeModal(modal);
            });
            

            modal.querySelector('.modal-cancel').addEventListener('click', function() {
                closeModal(modal);
            });
            

            modal.querySelector('.modal-confirm').addEventListener('click', function() {
                const hintId = this.getAttribute('data-hint-id');
                unlockHint(hintId, modal);
            });
            

            modal.addEventListener('click', function(event) {
                if (event.target === modal) {
                    closeModal(modal);
                }
            });
        }
        

        function closeModal(modal) {
            modal.classList.remove('show');
            setTimeout(() => {
                document.body.removeChild(modal);
            }, 300);
        }
        

        function unlockHint(hintId, modal) {
            const formData = new FormData();
            formData.append('hint_id', hintId);
            formData.append('csrf_token', document.querySelector('input[name="csrf_token"]').value);
            
            fetch('unlock_hint.php', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {

                    closeModal(modal);
                    

                    const hintToggle = document.querySelector(`.hint-toggle[data-hint-id="${hintId}"]`);
                    hintToggle.setAttribute('data-locked', 'false');
                    

                    const hintContent = hintToggle.nextElementSibling;
                    hintContent.style.display = 'block';
                    hintToggle.innerHTML = '<i class="fas fa-chevron-up"></i> Hide Hint';
                    

                    const pointsDisplay = document.getElementById('challenge-points');
                    if (pointsDisplay) {
                        pointsDisplay.textContent = data.points;
                    }
                } else {

                    const modalContent = modal.querySelector('.modal-content');
                    const errorDiv = document.createElement('div');
                    errorDiv.className = 'alert alert-danger';
                    errorDiv.textContent = data.message;
                    

                    const existingError = modalContent.querySelector('.alert');
                    if (existingError) {
                        modalContent.removeChild(existingError);
                    }
                    
                    modalContent.insertBefore(errorDiv, modalContent.querySelector('.modal-buttons'));
                }
            })
            .catch(error => {
                console.error('Error:', error);
                

                const modalContent = modal.querySelector('.modal-content');
                const errorDiv = document.createElement('div');
                errorDiv.className = 'alert alert-danger';
                errorDiv.textContent = 'An error occurred. Please try again.';
                

                const existingError = modalContent.querySelector('.alert');
                if (existingError) {
                    modalContent.removeChild(existingError);
                }
                
                modalContent.insertBefore(errorDiv, modalContent.querySelector('.modal-buttons'));
            });
        }
    });