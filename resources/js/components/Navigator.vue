<template>
    <div id="header" class="header" :class="{ scrolled: isScrolled }">
        <div class="header-top-line"></div>
        <nav class="navigator" :class="{ open: isOpen }">
            <div id="logo-name" class="logo-wrapper">
                <router-link to="/" class="logo-link">
                    <h1 class="logo-title">ASIAN WAVE</h1>
                    <small class="logo-subtitle">- Твій фестиваль!</small>
                    <div class="logo-underline"></div>
                </router-link>
            </div>
            <div class="burger" @click="toggleMenu">
                <div class="burger-line"></div>
                <div class="burger-line"></div>
                <div class="burger-line"></div>
            </div>
            <ul class="nav-links">
                <li v-for="(link, index) in navLinks" :key="index" :style="{ animationDelay: `${index * 0.1}s` }">
                    <router-link 
                        :to="link.to" 
                        class="nav-link"
                        @click="closeMenu">
                        <span class="link-text">{{ link.text }}</span>
                        <span class="link-indicator"></span>
                    </router-link>
                </li>
                <li class="nav-buttons">
                    <div class="buttons">
                        <a href="https://ottry.com/events/asian-wave-2025" target="_blank">
                            <button class="cyber-button-small bg-red fg-white nav-button">
                                Квиток
                                <span class="glitchtext">Вперед</span>
                                <span class="tag fg-white">AW</span>
                            </button>
                        </a>
                        <router-link to="/questionnaire" @click="closeMenu">
                            <button class="cyber-button-small bg-blue fg-white nav-button">
                                Подати заявку
                                <span class="glitchtext">Вперед</span>
                                <span class="tag fg-white">AW</span>
                            </button>
                        </router-link>
                    </div>
                </li>
            </ul>
        </nav>
    </div>
</template>

<script>
export default {
    name: 'Navigator',
    data() {
        return {
            isOpen: false,
            isScrolled: false,
            navLinks: [
                { to: '/', text: 'ГОЛОВНА' },
                { to: '/about', text: 'ІНФОРМАЦІЯ' },
                { to: '/schedule', text: 'РОЗКЛАД' },
                { to: '/news', text: 'НОВИНИ' },
                { to: '/contacts', text: 'КОНТАКТИ ТА ЛОКАЦІЯ' }
            ]
        }
    },
    mounted() {
        window.addEventListener('scroll', this.handleScroll);
    },
    beforeDestroy() {
        window.removeEventListener('scroll', this.handleScroll);
    },
    methods: {
        toggleMenu() {
            this.isOpen = !this.isOpen;
        },
        closeMenu() {
            this.isOpen = false;
        },
        handleScroll() {
            this.isScrolled = window.scrollY > 50;
        }
    }
}
</script>

<style scoped>
.header {
    background: rgba(0, 0, 0, 0.95);
    color: white;
    padding: 0.5rem 2rem;
    position: sticky;
    top: 0;
    z-index: 1000;
    backdrop-filter: blur(10px);
    transition: all 0.3s ease;
    border-bottom: 1px solid transparent;
}

.header-top-line {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 2px;
    background: linear-gradient(90deg, 
        transparent, 
        var(--var-color-1, #00ffff), 
        var(--var-color-3, #ff006e),
        var(--var-color-1, #00ffff),
        transparent);
    animation: header-line-scan 3s linear infinite;
}

@keyframes header-line-scan {
    0% { transform: translateX(-100%); }
    100% { transform: translateX(100%); }
}

.header.scrolled {
    background: rgba(0, 0, 0, 0.98);
    border-bottom-color: var(--var-color-1, #00ffff);
    box-shadow: 0 2px 20px rgba(0, 255, 255, 0.2);
}

.navigator {
    display: flex;
    align-items: center;
    justify-content: space-between;
    position: relative;
    padding: 0.5rem 0;
}

.logo-wrapper {
    z-index: 10;
}

.logo-link {
    text-decoration: none;
    color: inherit;
    display: inline-block;
    position: relative;
}

.logo-title {
    font-size: 24px;
    color: var(--var-color-1, #00ffff);
    margin: 0;
    text-transform: uppercase;
    letter-spacing: 3px;
    transition: all 0.3s ease;
    position: relative;
}

.logo-link:hover .logo-title {
    text-shadow: 0 0 10px var(--var-color-1, #00ffff);
    transform: scale(1.05);
}

.logo-subtitle {
    display: block;
    font-size: 12px;
    color: var(--var-color-3, #ff006e);
    margin-top: -5px;
}

.logo-underline {
    position: absolute;
    bottom: -5px;
    left: 0;
    width: 0;
    height: 2px;
    background: var(--var-color-3, #ff006e);
    transition: width 0.3s ease;
}

.logo-link:hover .logo-underline {
    width: 100%;
}

.nav-links {
    display: flex;
    gap: 30px;
    list-style: none;
    padding-left: 0;
    margin: 0;
    align-items: center;
}

.nav-link {
    color: rgba(255, 255, 255, 0.8);
    text-decoration: none;
    text-transform: uppercase;
    font-size: 14px;
    font-weight: 600;
    letter-spacing: 1px;
    position: relative;
    padding: 5px 0;
    transition: all 0.3s ease;
    display: block;
}

.nav-link::before {
    content: '';
    position: absolute;
    bottom: 0;
    left: 0;
    width: 0;
    height: 2px;
    background: var(--var-color-1, #00ffff);
    transition: width 0.3s ease;
    box-shadow: 0 0 10px var(--var-color-1, #00ffff);
}

.nav-link:hover {
    color: var(--var-color-1, #00ffff);
}

.nav-link:hover::before {
    width: 100%;
}

.nav-link.router-link-active {
    color: var(--var-color-1, #00ffff);
}

.nav-link.router-link-active::before {
    width: 100%;
}

.link-indicator {
    position: absolute;
    right: -15px;
    top: 50%;
    transform: translateY(-50%);
    width: 4px;
    height: 4px;
    background: var(--var-color-3, #ff006e);
    border-radius: 50%;
    opacity: 0;
    transition: opacity 0.3s ease;
    box-shadow: 0 0 5px var(--var-color-3, #ff006e);
}

.nav-link.router-link-active .link-indicator {
    opacity: 1;
}

.nav-buttons {
    margin-left: auto;
}

.navigator .buttons {
    display: flex;
    gap: 10px;
}

.nav-button {
    transition: all 0.3s ease;
}

.nav-button:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 20px rgba(0, 255, 255, 0.4);
}

/* Burger button */
.burger {
    display: none;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    gap: 5px;
    cursor: pointer;
    position: absolute;
    right: 0;
    top: 50%;
    transform: translateY(-50%);
    width: 30px;
    height: 30px;
    z-index: 2001;
    padding: 0 2rem;
}

.burger-line {
    width: 25px;
    height: 3px;
    background: var(--var-color-1, #00ffff);
    transform-origin: center;
    transition: all 0.3s ease;
    box-shadow: 0 0 5px var(--var-color-1, #00ffff);
}

.navigator.open .burger-line:nth-child(1) {
    transform: rotate(45deg) translate(5px, 5px);
    background: var(--var-color-3, #ff006e);
}

.navigator.open .burger-line:nth-child(2) {
    opacity: 0;
}

.navigator.open .burger-line:nth-child(3) {
    transform: rotate(-45deg) translate(5px, -5px);
    background: var(--var-color-3, #ff006e);
}

/* Responsive */
@media (max-width: 980px) {
    .header {
        padding: 0.5rem 1rem;
    }

    .burger {
        display: flex;
    }

    .nav-links {
        display: none;
        flex-direction: column;
        background: rgba(0, 0, 0, 0.98);
        position: absolute;
        top: 100%;
        left: 0;
        width: 100%;
        z-index: 2000;
        padding: 2rem 1rem;
        box-shadow: 0 5px 20px rgba(0, 255, 255, 0.3);
        border-top: 1px solid var(--var-color-1, #00ffff);
        gap: 20px;
    }

    .navigator.open .nav-links {
        display: flex;
        animation: slideDown 0.3s ease;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .nav-link {
        width: 100%;
        text-align: center;
        padding: 10px;
        border-bottom: 1px solid rgba(0, 255, 255, 0.1);
    }

    .nav-buttons {
        margin-left: 0;
        width: 100%;
    }

    .navigator .buttons {
        flex-direction: column;
        width: 100%;
    }

    .nav-button {
        width: 100%;
    }

    .logo-title {
        font-size: 20px;
    }
}
</style>
