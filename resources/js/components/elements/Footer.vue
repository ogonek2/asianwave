<template>
    <footer class="cyber-footer">
        <div class="container">
            <div class="footer-content">
                <div class="footer-section">
                    <div class="footer-logo">
                        <h1 class="cyber-glitch-2">ASIAN WAVE</h1>
                        <p>Твій фестиваль!</p>
                    </div>
                    <div class="footer-description">
                        <p>Дводенний фестиваль для поціновувачів аніме та косплею, азіатської культури та гік тусовок.</p>
                    </div>
                </div>
                
                <div class="footer-section">
                    <h3>Навігація</h3>
                    <ul class="footer-links">
                        <li><router-link to="/">Головна</router-link></li>
                        <li><router-link to="/about">Інформація</router-link></li>
                        <li><router-link to="/schedule">Розклад</router-link></li>
                        <li><router-link to="/news">Новини</router-link></li>
                        <li><router-link to="/contacts">Контакти</router-link></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>Швидкі посилання</h3>
                    <ul class="footer-links">
                        <li><router-link to="/questionnaire">Подати заявку</router-link></li>
                        <li><a href="https://ottry.com/events/asian-wave-2025" target="_blank">Придбати квиток</a></li>
                        <li><router-link to="/lecture-schedule">Графік лекцій</router-link></li>
                    </ul>
                </div>
                
                <div class="footer-section">
                    <h3>Соціальні мережі</h3>
                    <div class="social-links">
                        <a href="https://www.instagram.com/nice_guys_party_kyiv?igsh=OXd4N2l1aTBsNWRt" target="_blank" class="social-link">
                            <i class="fa-brands fa-instagram"></i>
                        </a>
                        <a href="#" target="_blank" class="social-link">
                            <i class="fa-brands fa-facebook"></i>
                        </a>
                        <a href="#" target="_blank" class="social-link">
                            <i class="fa-brands fa-telegram"></i>
                        </a>
                    </div>
                    <div class="footer-contact">
                        <p><i class="fa-solid fa-phone"></i> +38 (093) 149-09-96</p>
                        <p><i class="fa-solid fa-envelope"></i> info@asianwave.ua</p>
                    </div>
                </div>
            </div>
            
            <div class="footer-bottom">
                <div class="footer-scanner cyber-glitch-3"></div>
                <p>&copy; {{ currentYear }} ASIAN WAVE. Всі права захищено.</p>
                <p class="footer-tech">[SYSTEM: ONLINE] [STATUS: ACTIVE]</p>
            </div>
        </div>
    </footer>
</template>

<script>
export default {
    name: 'Footer',
    computed: {
        currentYear() {
            return new Date().getFullYear();
        }
    }
}
</script>

<style scoped>
.cyber-footer {
    background: #000;
    border-top: 2px solid var(--var-color-1, #00ffff);
    position: relative;
    padding: 60px 0 30px;
    overflow: hidden;
}

.cyber-footer::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 2px;
    background: linear-gradient(90deg, transparent, var(--var-color-1, #00ffff), transparent);
    animation: scan-line 3s linear infinite;
}

@keyframes scan-line {
    0% { transform: translateX(-100%); }
    100% { transform: translateX(100%); }
}

.footer-content {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 40px;
    margin-bottom: 40px;
}

.footer-section h3 {
    color: var(--var-color-1, #00ffff);
    font-size: 18px;
    margin-bottom: 20px;
    text-transform: uppercase;
    letter-spacing: 2px;
    position: relative;
    padding-bottom: 10px;
}

.footer-section h3::after {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 50px;
    height: 2px;
    background: var(--var-color-3, #ff006e);
}

.footer-logo h1 {
    font-size: 32px;
    color: var(--var-color-1, #00ffff);
    margin-bottom: 10px;
}

.footer-logo p {
    color: var(--var-color-3, #ff006e);
    font-size: 14px;
}

.footer-description p {
    color: rgba(255, 255, 255, 0.7);
    line-height: 1.6;
    margin-top: 15px;
}

.footer-links {
    list-style: none;
    padding: 0;
    margin: 0;
}

.footer-links li {
    margin-bottom: 12px;
}

.footer-links a {
    color: rgba(255, 255, 255, 0.8);
    text-decoration: none;
    transition: all 0.3s ease;
    display: inline-block;
    position: relative;
}

.footer-links a::before {
    content: '> ';
    color: var(--var-color-1, #00ffff);
    opacity: 0;
    transition: opacity 0.3s ease;
}

.footer-links a:hover {
    color: var(--var-color-1, #00ffff);
    transform: translateX(5px);
}

.footer-links a:hover::before {
    opacity: 1;
}

.social-links {
    display: flex;
    gap: 15px;
    margin-bottom: 20px;
}

.social-link {
    width: 40px;
    height: 40px;
    display: flex;
    align-items: center;
    justify-content: center;
    border: 2px solid var(--var-color-1, #00ffff);
    color: var(--var-color-1, #00ffff);
    text-decoration: none;
    transition: all 0.3s ease;
    position: relative;
    overflow: hidden;
}

.social-link::before {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 0;
    height: 0;
    background: var(--var-color-1, #00ffff);
    transform: translate(-50%, -50%);
    transition: all 0.3s ease;
    border-radius: 50%;
}

.social-link:hover::before {
    width: 100%;
    height: 100%;
}

.social-link:hover {
    color: #000;
    box-shadow: 0 0 20px var(--var-color-1, #00ffff);
}

.social-link i {
    position: relative;
    z-index: 1;
}

.footer-contact p {
    color: rgba(255, 255, 255, 0.7);
    margin: 8px 0;
    font-size: 14px;
}

.footer-contact i {
    color: var(--var-color-1, #00ffff);
    margin-right: 8px;
}

.footer-bottom {
    border-top: 1px solid rgba(0, 255, 255, 0.2);
    padding-top: 20px;
    text-align: center;
    position: relative;
}

.footer-scanner {
    position: absolute;
    top: -1px;
    left: 0;
    right: 0;
    height: 2px;
    background: var(--var-color-1, #00ffff);
    box-shadow: 0 0 10px var(--var-color-1, #00ffff);
}

.footer-bottom p {
    color: rgba(255, 255, 255, 0.6);
    margin: 5px 0;
    font-size: 14px;
}

.footer-tech {
    color: var(--var-color-1, #00ffff) !important;
    font-family: monospace;
    letter-spacing: 2px;
}

@media (max-width: 768px) {
    .footer-content {
        grid-template-columns: 1fr;
        gap: 30px;
    }
}
</style>