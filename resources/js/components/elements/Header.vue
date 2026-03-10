<template>
    <section class="Header pf">
        <div class="header-bg-overlay"></div>
        <div class="header-scan-line"></div>
        <div class="container">
            <div class="content">
                <div class="tag-list line-accent">
                    <h1 class="header-typing">
                        <span class="cursor-blink">HDD:/</span>
                    </h1>
                    <ul class="tag-list-animated">
                        <li v-for="(tag, index) in tags" :key="index" :style="{ animationDelay: `${index * 0.1}s` }">
                            ./{{ tag }}
                        </li>
                    </ul>
                </div>
                <div class="line-accent text-t">
                    <h1 class="header-title cyber-glitch-2">ASIAN WAVE</h1>
                    <div class="title-underline"></div>
                </div>
                <div class="line-accent text-t command-lines">
                    <p class="command-line">
                        <span class="prompt">$</span> cd ./ukraine/kyiv/festival/ASIAN WAVE
                    </p>
                    <p class="command-line success-line">
                        <span class="prompt">✓</span> ./ASIAN WAVE: Request success <span class="code-status">{code:200}</span>
                    </p>
                    <p class="command-line info-line">
                        <span class="prompt">></span> System ready. Loading festival data...
                    </p>
                </div>
                <div class="buttons line-accent">
                    <a href="https://ottry.com/events/asian-wave-2025" target="_blank">
                        <button class="cyber-button-big bg-red fg-white pulse-button">
                            Придбати квиток
                            <span class="glitchtext">Вперед</span>
                            <span class="tag fg-white">AW</span>
                        </button>
                    </a>
                    <router-link to="/about">
                        <button class="cyber-button-big bg-blue fg-white">
                            Дізнатися більше
                            <span class="glitchtext">Вперед</span>
                            <span class="tag fg-white">AW</span>
                        </button>
                    </router-link>
                </div>
            </div>
            <div class="header-image-wrapper">
                <div class="character-container">
                    <img src="/storage/source/persone/Picsart_25-03-28_21-57-31-794.png" 
                         alt="ASIAN WAVE"
                         class="header-image character-glitch">
                    <div class="glitch-overlay glitch-overlay-1"></div>
                    <div class="glitch-overlay glitch-overlay-2"></div>
                    <div class="glitch-overlay glitch-overlay-3"></div>
                    <div class="image-scanner"></div>
                    <div class="character-static"></div>
                </div>
            </div>
        </div>
    </section>
</template>


<script>
export default {
    name: 'Header',
    data() {
        return {
            tags: ['COSPLAY', 'K-POP', 'MUSIC', 'ЯРМАРОК', 'ФОТОЗОНИ', 'АРКАДНІ АВТОМАТИ', 'Лекції та майстер класи']
        }
    },
    mounted() {
        this.animateCommandLines();
    },
    methods: {
        animateCommandLines() {
            // Анимация появления командных строк
            const lines = this.$el.querySelectorAll('.command-line');
            lines.forEach((line, index) => {
                setTimeout(() => {
                    line.style.opacity = '1';
                    line.style.transform = 'translateX(0)';
                }, 500 + (index * 300));
            });
        }
    }
}
</script>

<style scoped>
.Header {
    position: relative;
    overflow: hidden;
}

.header-bg-overlay {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background: 
        radial-gradient(circle at 20% 50%, rgba(0, 255, 255, 0.1) 0%, transparent 50%),
        radial-gradient(circle at 80% 50%, rgba(255, 0, 110, 0.1) 0%, transparent 50%);
    pointer-events: none;
    z-index: 1;
}

.header-scan-line {
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 2px;
    background: linear-gradient(90deg, transparent, var(--var-color-1, #00ffff), transparent);
    box-shadow: 0 0 20px var(--var-color-1, #00ffff);
    animation: header-scan 4s linear infinite;
    z-index: 5;
}

@keyframes header-scan {
    0% { left: -100%; }
    100% { left: 100%; }
}

.header-typing {
    position: relative;
}

.cursor-blink::after {
    content: '_';
    animation: blink-cursor 1s infinite;
    color: var(--var-color-1, #00ffff);
}

@keyframes blink-cursor {
    0%, 50% { opacity: 1; }
    51%, 100% { opacity: 0; }
}

.tag-list-animated li {
    opacity: 0;
    transform: translateY(10px);
    animation: fadeInUp 0.5s ease forwards;
}

@keyframes fadeInUp {
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.header-title {
    position: relative;
    display: inline-block;
}

.title-underline {
    position: absolute;
    bottom: -10px;
    left: 0;
    width: 0;
    height: 3px;
    background: linear-gradient(90deg, var(--var-color-3, #ff006e), var(--var-color-1, #00ffff));
    animation: underline-expand 1.5s ease forwards;
    box-shadow: 0 0 10px var(--var-color-3, #ff006e);
}

@keyframes underline-expand {
    to { width: 100%; }
}

.command-lines {
    font-family: 'Courier New', monospace;
}

.command-line {
    opacity: 0;
    transform: translateX(-20px);
    transition: all 0.5s ease;
    margin: 8px 0;
    position: relative;
}

.prompt {
    color: var(--var-color-1, #00ffff);
    margin-right: 8px;
    font-weight: bold;
}

.code-status {
    color: var(--var-color-3, #ff006e);
    animation: pulse-code 2s infinite;
}

@keyframes pulse-code {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.6; }
}

.success-line {
    color: #00ff00;
}

.info-line {
    color: rgba(255, 255, 255, 0.7);
}

.header-image-wrapper {
    position: absolute;
    top: 0;
    right: 0;
    width: auto;
    height: 100%;
    z-index: 1;
    pointer-events: none;
}

.character-container {
    position: relative;
    right: -100px;
    transform: translateY(-50%);
    width: auto;
    max-width: 800px;
    height: 150%;
    z-index: 1;
    overflow: visible;
}

.header-image {
    position: relative;
    display: block;
    width: auto;
    max-width: 800px;
    height: 150%;
    object-fit: contain;
    object-position: right center;
    z-index: 2;
    filter: drop-shadow(0 0 20px rgba(0, 255, 255, 0.5));
}

.character-glitch {
    animation: character-glitch-main 8s ease-in-out infinite;
}

/* Основной глюч эффект - инверсия цветов */
@keyframes character-glitch-main {
    0%, 90%, 100% {
        filter: drop-shadow(0 0 20px rgba(0, 255, 255, 0.5)) hue-rotate(0deg) invert(0);
        transform: translate(0, 0) scale(1);
    }
    5% {
        filter: drop-shadow(0 0 30px rgba(255, 0, 110, 0.8)) hue-rotate(90deg) invert(1);
        transform: translate(2px, -2px) scale(1.01);
    }
    6% {
        filter: drop-shadow(0 0 20px rgba(0, 255, 255, 0.5)) hue-rotate(0deg) invert(0);
        transform: translate(0, 0) scale(1);
    }
    15% {
        filter: drop-shadow(0 0 25px rgba(255, 255, 0, 0.7)) hue-rotate(180deg) invert(0.5);
        transform: translate(-1px, 1px) scale(0.99);
    }
    16% {
        filter: drop-shadow(0 0 20px rgba(0, 255, 255, 0.5)) hue-rotate(0deg) invert(0);
        transform: translate(0, 0) scale(1);
    }
    45% {
        filter: drop-shadow(0 0 20px rgba(0, 255, 255, 0.5)) hue-rotate(0deg) invert(0);
        transform: translate(0, 0) scale(1);
    }
    46% {
        filter: drop-shadow(0 0 35px rgba(255, 0, 110, 1)) hue-rotate(270deg) invert(1);
        transform: translate(3px, -3px) scale(1.02);
    }
    47% {
        filter: drop-shadow(0 0 25px rgba(0, 255, 255, 0.6)) hue-rotate(180deg) invert(0.3);
        transform: translate(-2px, 2px) scale(0.98);
    }
    48% {
        filter: drop-shadow(0 0 20px rgba(0, 255, 255, 0.5)) hue-rotate(0deg) invert(0);
        transform: translate(0, 0) scale(1);
    }
    75% {
        filter: drop-shadow(0 0 20px rgba(0, 255, 255, 0.5)) hue-rotate(0deg) invert(0);
        transform: translate(0, 0) scale(1);
    }
    76% {
        filter: drop-shadow(0 0 30px rgba(255, 255, 0, 0.8)) hue-rotate(90deg) invert(0.7);
        transform: translate(-1px, -1px) scale(1.01);
    }
    77% {
        filter: drop-shadow(0 0 20px rgba(0, 255, 255, 0.5)) hue-rotate(0deg) invert(0);
        transform: translate(0, 0) scale(1);
    }
}

/* Glitch оверлеи для дополнительных эффектов */
.glitch-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: inherit;
    opacity: 0;
    mix-blend-mode: screen;
    pointer-events: none;
    z-index: 3;
}

.glitch-overlay-1 {
    background: linear-gradient(90deg, 
        transparent 0%, 
        rgba(0, 255, 255, 0.3) 25%,
        transparent 50%,
        rgba(255, 0, 110, 0.3) 75%,
        transparent 100%);
    animation: glitch-overlay-1 6s linear infinite;
}

.glitch-overlay-2 {
    background: linear-gradient(90deg, 
        transparent 0%, 
        rgba(255, 255, 0, 0.2) 30%,
        transparent 60%,
        rgba(0, 255, 255, 0.2) 90%,
        transparent 100%);
    animation: glitch-overlay-2 4s linear infinite reverse;
}

.glitch-overlay-3 {
    background: 
        repeating-linear-gradient(0deg, 
            transparent, 
            transparent 2px, 
            rgba(255, 0, 110, 0.1) 2px, 
            rgba(255, 0, 110, 0.1) 4px);
    animation: glitch-overlay-3 8s ease-in-out infinite;
}

@keyframes glitch-overlay-1 {
    0%, 85%, 100% {
        opacity: 0;
        transform: translateX(0);
    }
    5% {
        opacity: 0.8;
        transform: translateX(-5px);
    }
    6% {
        opacity: 0;
        transform: translateX(5px);
    }
    15% {
        opacity: 0.6;
        transform: translateX(-3px);
    }
    16% {
        opacity: 0;
        transform: translateX(0);
    }
    46% {
        opacity: 1;
        transform: translateX(-10px);
    }
    47% {
        opacity: 0.7;
        transform: translateX(10px);
    }
    48% {
        opacity: 0;
        transform: translateX(0);
    }
}

@keyframes glitch-overlay-2 {
    0%, 90%, 100% {
        opacity: 0;
        transform: translateX(0) translateY(0);
    }
    10% {
        opacity: 0.5;
        transform: translateX(3px) translateY(-3px);
    }
    11% {
        opacity: 0;
        transform: translateX(0) translateY(0);
    }
    50% {
        opacity: 0.4;
        transform: translateX(-3px) translateY(3px);
    }
    51% {
        opacity: 0;
        transform: translateX(0) translateY(0);
    }
}

@keyframes glitch-overlay-3 {
    0%, 88%, 100% {
        opacity: 0;
        transform: scaleY(1);
    }
    3% {
        opacity: 0.6;
        transform: scaleY(1.1) skew(2deg);
    }
    4% {
        opacity: 0;
        transform: scaleY(1);
    }
    45% {
        opacity: 0;
        transform: scaleY(1);
    }
    46% {
        opacity: 0.8;
        transform: scaleY(0.9) skew(-2deg);
    }
    47% {
        opacity: 0.5;
        transform: scaleY(1.05) skew(1deg);
    }
    48% {
        opacity: 0;
        transform: scaleY(1);
    }
}

.image-scanner {
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 100%;
    background: linear-gradient(90deg, 
        transparent, 
        rgba(0, 255, 255, 0.4), 
        transparent);
    animation: image-scan 4s linear infinite;
    z-index: 4;
    pointer-events: none;
    box-shadow: 0 0 30px rgba(0, 255, 255, 0.6);
}

@keyframes image-scan {
    0% { left: -100%; }
    100% { left: 100%; }
}

/* Статический шум эффект */
.character-static {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-image: 
        repeating-linear-gradient(0deg, 
            rgba(0, 255, 255, 0.03) 0px, 
            transparent 1px, 
            transparent 2px, 
            rgba(255, 0, 110, 0.03) 2px),
        repeating-linear-gradient(90deg, 
            rgba(255, 255, 0, 0.02) 0px, 
            transparent 1px, 
            transparent 2px, 
            rgba(0, 255, 255, 0.02) 2px);
    opacity: 0.3;
    animation: static-noise 0.1s linear infinite;
    pointer-events: none;
    z-index: 1;
    mix-blend-mode: overlay;
}

@keyframes static-noise {
    0% {
        background-position: 0 0, 0 0;
    }
    100% {
        background-position: 10px 10px, -10px -10px;
    }
}

@media (max-width: 980px) {
    .header-image-wrapper {
        left: 100px;
        right: unset;
        height: auto;
    }

    .character-container {
        height: 160%;
        top: unset;
        bottom: -600px;
        left: 0;
        right: unset;
        transform: none;
    }
    
    .header-image {
        filter: drop-shadow(0 0 15px rgba(0, 255, 255, 0.4));
        height: 160%;
    }
}

.pulse-button {
    animation: button-pulse 3s ease-in-out infinite;
}

@keyframes button-pulse {
    0%, 100% {
        box-shadow: 0 0 0 0 rgba(255, 0, 110, 0.7);
    }
    50% {
        box-shadow: 0 0 0 10px rgba(255, 0, 110, 0);
    }
}

.buttons {
    display: flex;
    gap: 20px;
    flex-wrap: wrap;
}

@media (max-width: 980px) {
    .buttons {
        flex-direction: column;
    }
    
    .buttons button {
        width: 100%;
    }
}
</style>
