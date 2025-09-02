<!-- Infinite horizontal slider (vanilla JS) -->
<style>
    .infinite-slider {
        --gap: 16px;
        width: 100%;
        max-width: 1200px;
        margin: 30px auto;
        overflow: hidden;
        border-radius: 10px;
        box-shadow: 0 8px 30px rgba(0, 0, 0, 0.08);
        background: #fff;
        position: relative;
        font-family: Arial, sans-serif;
    }

    .infinite-track {
        display: flex;
        gap: var(--gap);
        align-items: center;
        will-change: transform;
    }

    .slide {
        flex: 0 0 auto;
        width: 260px;
        /* slide width */
        height: 160px;
        /* slide height */
        border-radius: 8px;
        overflow: hidden;
        background: #f2f2f2;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .slide img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    /* Controls */
    .slider-controls {
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: calc(100% + 40px);
        left: -20px;
        pointer-events: none;
    }

    .btn {
        pointer-events: auto;
        background: rgba(0, 0, 0, 0.6);
        color: #fff;
        border: none;
        padding: 8px 10px;
        border-radius: 6px;
        cursor: pointer;
        margin: 0 8px;
    }

    .btn:active {
        transform: translateY(1px);
    }

    .controls-inner {
        display: flex;
        justify-content: flex-end;
        padding-right: 12px;
    }

    /* small screens */
    @media (max-width:720px) {
        .slide {
            width: 200px;
            height: 130px;
        }
    }

    @media (max-width:420px) {
        .slide {
            width: 150px;
            height: 100px;
        }
    }
</style>

<section class="infinite-slider" aria-label="Infinite image slider">
    <div id="sliderViewport" style="overflow:hidden;">
        <div id="sliderTrack" class="infinite-track">
            <!-- Add your slides here (replace images) -->
            <div class="slide"><img src="assets/images/gallery/1.jpg" alt="Slide 1"></div>
            <div class="slide"><img src="assets/images/gallery/2.avif" alt="Slide 2"></div>
            <div class="slide"><img src="assets/images/gallery/3.jpg" alt="Slide 3"></div>
            <div class="slide"><img src="assets/images/gallery/4.jpg" alt="Slide 4"></div>
            <div class="slide"><img src="assets/images/gallery/5.jpg" alt="Slide 5"></div>
            <div class="slide"><img src="assets/images/gallery/6.jpg" alt="Slide 6"></div>
            <div class="slide"><img src="assets/images/gallery/7.jpg" alt="Slide 7"></div>
            <div class="slide"><img src="assets/images/gallery/8.jpg" alt="Slide 8"></div>
            <div class="slide"><img src="assets/images/gallery/9.jpg" alt="Slide 9"></div>

        </div>
    </div>

    <div class="slider-controls" aria-hidden="false">
        <div class="controls-inner">
            <button id="prevBtn" class="btn" aria-label="Scroll left">&#9664;</button>
            <button id="nextBtn" class="btn" aria-label="Scroll right">&#9654;</button>
        </div>
    </div>
</section>

<script>
    (function () {
        const track = document.getElementById('sliderTrack');
        const slides = Array.from(track.children);
        if (!slides.length) return;

        // Settings
        const speed = 0.6; // pixels per frame (adjust to make faster/slower)
        let direction = -1; // -1 = move left, 1 = move right
        let pxOffset = 0; // current transform offset
        let rafId = null;
        let isPaused = false;

        // Clone slides to ensure seamless loop (we need enough clones to cover viewport)
        const totalWidth = slides.reduce((sum, s) => sum + s.getBoundingClientRect().width, 0) +
            (parseFloat(getComputedStyle(track).gap || 0) * (slides.length - 1));

        // number of times to replicate the slide set so track length > viewport + totalWidth
        const viewportWidth = document.getElementById('sliderViewport').getBoundingClientRect().width;
        let repeatCount = Math.ceil((viewportWidth + totalWidth) / totalWidth) + 1;

        // Duplicate nodes
        for (let i = 0; i < repeatCount; i++) {
            slides.forEach(node => {
                const clone = node.cloneNode(true);
                clone.classList.add('clone');
                track.appendChild(clone);
            });
        }

        // After cloning, compute single-set width for reset logic
        function computeUnitWidth() {
            // width of original set (without clones)
            const originalSlides = Array.from(track.querySelectorAll('.slide')).slice(0, slides.length);
            return originalSlides.reduce((sum, s) => sum + s.getBoundingClientRect().width, 0) +
                (parseFloat(getComputedStyle(track).gap || 0) * (originalSlides.length - 1));
        }

        let unitWidth = computeUnitWidth();

        // animation loop
        function step() {
            if (!isPaused) {
                pxOffset += speed * direction;
                // move the track
                track.style.transform = `translateX(${pxOffset}px)`;
                // reset logic: whenever offset passes -unitWidth or +unitWidth, reset by +/- unitWidth
                if (pxOffset <= -unitWidth) {
                    pxOffset += unitWidth;
                    track.style.transform = `translateX(${pxOffset}px)`;
                } else if (pxOffset >= unitWidth) {
                    pxOffset -= unitWidth;
                    track.style.transform = `translateX(${pxOffset}px)`;
                }
            }
            rafId = requestAnimationFrame(step);
        }

        // Start animation
        rafId = requestAnimationFrame(step);

        // Pause on hover
        const sliderEl = document.querySelector('.infinite-slider');
        sliderEl.addEventListener('mouseenter', () => {
            isPaused = true;
        });
        sliderEl.addEventListener('mouseleave', () => {
            isPaused = false;
        });

        // Controls (manual nudge)
        document.getElementById('nextBtn').addEventListener('click', () => {
            // nudge to left
            pxOffset -= 260; // nudge amount ~= one slide width
            track.style.transform = `translateX(${pxOffset}px)`;
        });
        document.getElementById('prevBtn').addEventListener('click', () => {
            pxOffset += 260;
            track.style.transform = `translateX(${pxOffset}px)`;
        });

        // Responsive: recalc unitWidth on resize
        let resizeTimer;
        window.addEventListener('resize', () => {
            clearTimeout(resizeTimer);
            resizeTimer = setTimeout(() => {
                unitWidth = computeUnitWidth();
            }, 150);
        });

        // Accessibility: stop animation when page hidden
        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                isPaused = true;
            } else {
                isPaused = false;
            }
        });
    })();
</script>