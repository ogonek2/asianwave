<template>
    <section class="cta-block" :class="variant">
        <div class="cta-bg-pattern"></div>
        <div class="container">
            <div class="cta-content">
                <div class="cta-icon" v-if="icon">
                    <i :class="icon"></i>
                </div>
                <h2 class="cta-title">{{ title }}</h2>
                <p class="cta-description" v-if="description">{{ description }}</p>
                <div class="cta-buttons">
                    <router-link v-if="to" :to="to">
                        <button class="cyber-button-small bg-red fg-white">
                            {{ buttonText }}
                            <span class="glitchtext">Вперед</span>
                            <span class="tag fg-white">AW</span>
                        </button>
                    </router-link>
                    <a v-if="externalLink" :href="externalLink" target="_blank">
                        <button class="cyber-button-small bg-blue fg-white">
                            {{ buttonText }}
                            <span class="glitchtext">Вперед</span>
                            <span class="tag fg-white">AW</span>
                        </button>
                    </a>
                </div>
                <div class="cta-decoration">
                    <span class="decoration-line"></span>
                    <span class="decoration-dot"></span>
                    <span class="decoration-line"></span>
                </div>
            </div>
        </div>
    </section>
</template>

<script>
export default {
    name: 'CTABlock',
    props: {
        title: {
            type: String,
            required: true
        },
        description: {
            type: String,
            default: ''
        },
        buttonText: {
            type: String,
            default: 'Дізнатися більше'
        },
        to: {
            type: String,
            default: ''
        },
        externalLink: {
            type: String,
            default: ''
        },
        icon: {
            type: String,
            default: ''
        },
        variant: {
            type: String,
            default: 'default'
        }
    }
}
</script>

<style scoped>
.cta-block {
    position: relative;
    padding: 80px 15px;
    background: linear-gradient(135deg, rgba(0, 0, 0, 0.9), rgba(26, 10, 48, 0.9));
    border-top: 2px solid var(--var-color-1, #00ffff);
    border-bottom: 2px solid var(--var-color-1, #00ffff);
    overflow: hidden;
}

.cta-bg-pattern {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    bottom: 0;
    background-image: 
        repeating-linear-gradient(0deg, transparent, transparent 2px, rgba(0, 255, 255, 0.03) 2px, rgba(0, 255, 255, 0.03) 4px),
        repeating-linear-gradient(90deg, transparent, transparent 2px, rgba(0, 255, 255, 0.03) 2px, rgba(0, 255, 255, 0.03) 4px);
    pointer-events: none;
    z-index: 0;
}

.cta-content {
    position: relative;
    z-index: 1;
    text-align: center;
    max-width: 800px;
    margin: 0 auto;
}

.cta-icon {
    font-size: 60px;
    color: var(--var-color-1, #00ffff);
    margin-bottom: 20px;
    animation: icon-pulse 2s ease-in-out infinite;
}

@keyframes icon-pulse {
    0%, 100% {
        transform: scale(1);
        filter: drop-shadow(0 0 10px var(--var-color-1, #00ffff));
    }
    50% {
        transform: scale(1.1);
        filter: drop-shadow(0 0 20px var(--var-color-1, #00ffff));
    }
}

.cta-title {
    font-size: clamp(28px, 4vw, 48px);
    color: var(--var-color-1, #00ffff);
    margin-bottom: 20px;
    text-transform: uppercase;
    letter-spacing: 3px;
    position: relative;
    display: inline-block;
}

.cta-title::before,
.cta-title::after {
    content: '<';
    position: absolute;
    color: var(--var-color-3, #ff006e);
    font-size: 0.6em;
    animation: bracket-blink 1.5s infinite;
}

.cta-title::before {
    left: -30px;
}

.cta-title::after {
    right: -30px;
    content: '>';
}

@keyframes bracket-blink {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.3; }
}

.cta-description {
    font-size: 18px;
    color: rgba(255, 255, 255, 0.8);
    line-height: 1.6;
    margin-bottom: 30px;
}

.cta-buttons {
    display: flex;
    justify-content: center;
    gap: 20px;
    flex-wrap: wrap;
}

.cta-decoration {
    display: flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    margin-top: 40px;
}

.decoration-line {
    width: 40px;
    height: 2px;
    background: var(--var-color-1, #00ffff);
    position: relative;
}

.decoration-line::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: var(--var-color-3, #ff006e);
    animation: line-scan 2s linear infinite;
}

@keyframes line-scan {
    0% { transform: translateX(-100%); }
    100% { transform: translateX(100%); }
}

.decoration-dot {
    width: 8px;
    height: 8px;
    background: var(--var-color-3, #ff006e);
    border-radius: 50%;
    animation: dot-pulse 1.5s ease-in-out infinite;
    box-shadow: 0 0 10px var(--var-color-3, #ff006e);
}

@keyframes dot-pulse {
    0%, 100% {
        transform: scale(1);
        opacity: 1;
    }
    50% {
        transform: scale(1.5);
        opacity: 0.7;
    }
}

.cta-block.variant-alt {
    background: linear-gradient(135deg, rgba(26, 10, 48, 0.9), rgba(0, 0, 0, 0.9));
    border-color: var(--var-color-3, #ff006e);
}

.cta-block.variant-alt .cta-title {
    color: var(--var-color-3, #ff006e);
}

@media (max-width: 768px) {
    .cta-block {
        padding: 60px 15px;
    }
    
    .cta-title::before,
    .cta-title::after {
        display: none;
    }
}
</style>