<template>
    <transition name="preloader-fade">
        <div v-if="isLoading" class="preloader" :class="{ hiding: isHiding }">
            <!-- Фоновые кибер-эффекты -->
            <div class="cyber-grid"></div>
            <div class="scan-lines"></div>

            <!-- Текст бесконечной ленты -->
            <div class="text-ticker">
                <div class="ticker-content">
                    <span class="ticker-text" v-for="(text, index) in tickerTexts" :key="index">
                        {{ text }} • 
                    </span>
                </div>
                <div class="ticker-content">
                    <span class="ticker-text" v-for="(text, index) in tickerTexts" :key="index + 'dup'">
                        {{ text }} • 
                    </span>
                </div>
            </div>

            <!-- Основной контент -->
            <div class="preloader-content">
                <h1 class="preloader-title" :class="{ 'title-active': showTitle }">
                    <span class="title-line line-1">ASIAN</span>
                    <span class="title-line line-2">WAVE</span>
                </h1>

                <!-- Терминальные сообщения -->
                <div class="terminal-output" :class="{ 'terminal-active': showTerminal }">
                    <div 
                        class="terminal-line" 
                        v-for="(line, index) in visibleLines" 
                        :key="index"
                        :style="{ animationDelay: `${index * 0.1}s` }">
                        <span class="terminal-prompt">$</span>
                        <span class="terminal-text">{{ line }}</span>
                    </div>
                    <div class="terminal-cursor" v-if="showTerminal"></div>
                </div>

                <!-- Прогресс бар -->
                <div class="progress-section">
                    <div class="progress-bar-wrapper">
                        <div class="progress-bar" :style="{ width: progress + '%' }"></div>
                    </div>
                    <div class="progress-text">{{ Math.round(progress) }}%</div>
                </div>
            </div>

            <!-- Сканирующий луч -->
            <div class="scan-beam"></div>
        </div>
    </transition>
</template>

<script>
export default {
    name: 'Preloader',
    data() {
        return {
            isLoading: true,
            isHiding: false,
            showTitle: false,
            showTerminal: false,
            progress: 0,
            tickerTexts: [
                'ASIAN WAVE',
                'FESTIVAL',
                'KYIV',
                '2025',
                'COSPLAY',
                'K-POP',
                'ANIME'
            ],
            terminalLines: [
                'Завантаження косплеерів...',
                'Підтягую данні з вишки Арсака...',
                'Заходжу в систему...',
                'Синхронізую з базою айдолів...',
                'Завантаження K-POP треків...',
                'Ініціалізація фотозон...',
                'Підключення до ярмарку...',
                'Завантаження розкладу...',
                'Підготовка сцени...',
                'Система готова!'
            ],
            visibleLines: []
        }
    },
    mounted() {
        this.startLoading();
    },
    methods: {
        startLoading() {
            // Появление заголовка
            setTimeout(() => {
                this.showTitle = true;
            }, 300);

            // Появление терминала
            setTimeout(() => {
                this.showTerminal = true;
                this.showTerminalLines();
            }, 800);

            // Симуляция прогресса
            this.simulateProgress();
        },
        showTerminalLines() {
            this.terminalLines.forEach((line, index) => {
                setTimeout(() => {
                    this.visibleLines.push(line);
                    // Ограничиваем количество видимых строк
                    if (this.visibleLines.length > 5) {
                        this.visibleLines.shift();
                    }
                }, index * 800);
            });
        },
        simulateProgress() {
            const interval = setInterval(() => {
                if (this.progress < 100) {
                    this.progress += Math.random() * 10 + 2;
                    if (this.progress > 100) this.progress = 100;
                } else {
                    clearInterval(interval);
                    setTimeout(() => {
                        this.hidePreloader();
                    }, 500);
                }
            }, 150);
        },
        hidePreloader() {
            this.isHiding = true;
            setTimeout(() => {
                this.isLoading = false;
                this.$emit('loaded');
            }, 800);
        }
    }
}
</script>

<style scoped>
.preloader {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100vh;
    background: #000;
    z-index: 10000;
    display: flex;
    align-items: center;
    justify-content: center;
    overflow: hidden;
    font-family: mon, 'Montserrat Alternates', sans-serif;
}

.preloader.hiding {
    animation: preloader-hide 0.8s ease-out forwards;
}

@keyframes preloader-hide {
    to {
        opacity: 0;
        transform: scale(0.95);
    }
}

/* Кибер-сетка */
.cyber-grid {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background-image: 
        linear-gradient(rgba(255, 255, 255, 0.05) 1px, transparent 1px),
        linear-gradient(90deg, rgba(255, 255, 255, 0.05) 1px, transparent 1px);
    background-size: 50px 50px;
    animation: grid-move 20s linear infinite;
    opacity: 0.3;
}

@keyframes grid-move {
    0% {
        transform: translate(0, 0);
    }
    100% {
        transform: translate(50px, 50px);
    }
}

/* Сканирующие линии */
.scan-lines {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: repeating-linear-gradient(
        0deg,
        transparent,
        transparent 2px,
        rgba(255, 255, 255, 0.03) 2px,
        rgba(255, 255, 255, 0.03) 4px
    );
    pointer-events: none;
    animation: scan-lines-move 8s linear infinite;
}

@keyframes scan-lines-move {
    0% {
        transform: translateY(0);
    }
    100% {
        transform: translateY(10px);
    }
}

/* Бесконечная лента текста */
.text-ticker {
    position: absolute;
    top: 10%;
    left: 0;
    width: 100%;
    height: 60px;
    overflow: hidden;
    white-space: nowrap;
    display: flex;
    border-top: 1px solid rgba(255, 255, 255, 0.2);
    border-bottom: 1px solid rgba(255, 255, 255, 0.2);
}

.ticker-content {
    display: inline-flex;
    animation: ticker-scroll 30s linear infinite;
    white-space: nowrap;
}

.ticker-content:nth-child(2) {
    animation-delay: -15s;
}

.ticker-text {
    font-size: 48px;
    font-weight: 900;
    text-transform: uppercase;
    letter-spacing: 8px;
    color: rgba(255, 255, 255, 0.15);
    margin-right: 40px;
    font-family: mon, 'Montserrat Alternates', sans-serif;
}

@keyframes ticker-scroll {
    0% {
        transform: translateX(0);
    }
    100% {
        transform: translateX(-50%);
    }
}

/* Заголовок */
.preloader-content {
    position: relative;
    z-index: 100;
    text-align: center;
    width: 100%;
    max-width: 900px;
    padding: 0 20px;
}

.preloader-title {
    font-size: clamp(60px, 15vw, 180px);
    font-weight: 900;
    text-transform: uppercase;
    letter-spacing: 20px;
    line-height: 1.1;
    margin-bottom: 80px;
    font-family: mon, 'Montserrat Alternates', sans-serif;
    color: #fff;
}

.title-line {
    display: block;
    opacity: 0;
    transform: translateY(50px);
    transition: all 1s cubic-bezier(0.68, -0.55, 0.265, 1.55);
}

.title-active .line-1 {
    opacity: 1;
    transform: translateY(0);
    transition-delay: 0.2s;
}

.title-active .line-2 {
    opacity: 1;
    transform: translateY(0);
    transition-delay: 0.4s;
}

/* Терминальные сообщения */
.terminal-output {
    margin-bottom: 50px;
    min-height: 200px;
    text-align: left;
    font-family: 'Courier New', monospace;
    font-size: 16px;
    opacity: 0;
    transform: translateY(20px);
    transition: all 0.6s ease;
}

.terminal-output.terminal-active {
    opacity: 1;
    transform: translateY(0);
}

.terminal-line {
    margin-bottom: 12px;
    opacity: 0;
    animation: terminal-appear 0.5s ease forwards;
    display: flex;
    align-items: center;
    gap: 10px;
}

@keyframes terminal-appear {
    from {
        opacity: 0;
        transform: translateX(-20px);
    }
    to {
        opacity: 1;
        transform: translateX(0);
    }
}

.terminal-prompt {
    color: var(--var-color-1, #00ffff);
    font-weight: bold;
}

.terminal-text {
    color: rgba(255, 255, 255, 0.9);
    letter-spacing: 1px;
}

.terminal-cursor {
    display: inline-block;
    width: 2px;
    height: 20px;
    background: var(--var-color-1, #00ffff);
    animation: cursor-blink 1s infinite;
    margin-left: 5px;
}

@keyframes cursor-blink {
    0%, 50% {
        opacity: 1;
    }
    51%, 100% {
        opacity: 0;
    }
}

/* Прогресс бар */
.progress-section {
    width: 100%;
}

.progress-bar-wrapper {
    width: 100%;
    height: 3px;
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.2);
    margin-bottom: 15px;
    position: relative;
    overflow: hidden;
}

.progress-bar {
    height: 100%;
    background: var(--var-color-1, #00ffff);
    transition: width 0.3s ease;
}

.progress-text {
    font-family: 'Courier New', monospace;
    font-size: 14px;
    letter-spacing: 2px;
    color: rgba(255, 255, 255, 0.7);
    text-align: center;
}

/* Сканирующий луч */
.scan-beam {
    position: absolute;
    top: 0;
    left: -100%;
    width: 100%;
    height: 1px;
    background: linear-gradient(90deg, 
        transparent, 
        rgba(255, 255, 255, 0.5), 
        transparent);
    animation: scan-beam-move 3s linear infinite;
}

@keyframes scan-beam-move {
    0% {
        left: -100%;
    }
    100% {
        left: 100%;
    }
}

/* Анимация появления/исчезания */
.preloader-fade-enter-active,
.preloader-fade-leave-active {
    transition: opacity 0.5s ease;
}

.preloader-fade-enter,
.preloader-fade-leave-to {
    opacity: 0;
}

@media (max-width: 768px) {
    .preloader-title {
        font-size: clamp(40px, 12vw, 120px);
        letter-spacing: 10px;
    }

    .ticker-text {
        font-size: 32px;
        letter-spacing: 4px;
    }

    .terminal-output {
        font-size: 14px;
    }
}
</style>