<?php
$services = be_get_services();

if ( empty( $services ) ) {
	return;
}

$total = count( $services );
?>
<style>
    /* ===== الباقات - سلايدر تلقائي ===== */
    #pricing .bxsl{position:relative;padding-inline:52px}
    #pricing .bxsl::before{content:"";position:absolute;inset:0 -52px;pointer-events:none;background:radial-gradient(45% 60% at 85% 20%,#14d6e61f,transparent),radial-gradient(40% 60% at 10% 90%,#ff8a1f1c,transparent)}
    #pricing .bxsl .wrap,#pricing .bxsl>.btr{position:relative}
    #pricing .btr{display:flex;gap:22px;overflow-x:auto;overflow-y:hidden;scroll-snap-type:x mandatory;scroll-behavior:smooth;scrollbar-width:none;-webkit-overflow-scrolling:touch;overscroll-behavior-x:contain;padding:14px 4px 18px;outline:0}
    #pricing .btr::-webkit-scrollbar{display:none}
    #pricing .btr:focus-visible{box-shadow:0 0 0 2px var(--cy,#14d6e6);border-radius:18px}
    #pricing .btr.mv{scroll-snap-type:none;scroll-behavior:auto}
    #pricing .btr .plan{flex:0 0 calc((100% - 44px)/3);scroll-snap-align:start}
    #pricing .btr .plan.ft{transform:none}
    #pricing .btr .plan.ft.in:hover{transform:translateY(-10px)}
    #pricing .bsb{position:absolute;top:calc(50% - 2px);translate:0 -50%;z-index:2;width:44px;height:44px;border-radius:50%;border:1px solid var(--line,#17405c);background:var(--bg2,#0a2236);color:#fff;font-size:24px;line-height:1;cursor:pointer;transition:.3s;padding:0}
    #pricing .bsb.pv{right:0}#pricing .bsb.nx{left:0}
    #pricing .bsb:hover{background:var(--or,#ff8a1f);border-color:var(--or,#ff8a1f);color:#1a1000}
    #pricing .bdt{display:flex;gap:8px;justify-content:center;margin-top:6px}
    #pricing .bdt button{width:10px;height:10px;border-radius:50%;border:0;background:#2b5470;cursor:pointer;padding:0;transition:.3s}
    #pricing .bdt button.on{background:var(--or,#ff8a1f);width:28px;border-radius:6px}
    @media(max-width:960px){#pricing .btr .plan{flex-basis:calc((100% - 22px)/2)}}
    @media(max-width:600px){#pricing .bxsl{padding-inline:0}#pricing .bxsl::before{inset:0}#pricing .btr .plan{flex-basis:88%}#pricing .bsb{width:38px;height:38px;font-size:20px;background:#06182acc}#pricing .bsb.pv{right:-6px}#pricing .bsb.nx{left:-6px}}
    @media(prefers-reduced-motion:reduce){#pricing .btr{scroll-behavior:auto}}
</style>
<section id="pricing">
    <div class="wrap">
        <p class="tag rv">الباقات</p>
        <h2 class="ttl rv">اختر الباقة المناسبة لمشروعك</h2>
        <div class="bxsl" role="region" aria-roledescription="carousel" aria-label="الباقات">
            <button class="bsb pv" id="bpv" type="button" aria-label="السابق">›</button>
            <div class="btr" id="btr" tabindex="0">
                <?php foreach ( $services as $index => $service ) : ?>
                    <?php
                    $featured = null;
                    foreach ( $service['packages'] as $package ) {
                        if ( $package['featured'] ) {
                            $featured = $package;
                            break;
                        }
                    }
                    ?>
                    <div class="plan rv<?php echo $featured ? ' ft' : ''; ?>" role="group" aria-roledescription="slide" aria-label="<?php echo esc_attr( ( $index + 1 ) . ' / ' . $total ); ?>">
                        <?php if ( $featured ) : ?>
                            <em><?php echo esc_html( $featured['badge'] ); ?></em>
                        <?php endif; ?>
                        <h3><?php echo esc_html( $service['name'] ); ?></h3>
                        <div class="pr"><b><?php echo esc_html( be_format_price( $service['price'] ) ); ?></b> <?php echo esc_html( $service['currency'] ); ?></div>
                        <ul>
                            <?php foreach ( $service['packages'] as $package ) : ?>
                                <li><?php echo esc_html( $package['name'] ); ?></li>
                            <?php endforeach; ?>
                        </ul>
                        <a class="btn <?php echo $featured ? 'pri' : 'out'; ?>" href="<?php echo esc_url( $service['url'] ); ?>"><?php echo esc_html( $featured ? $featured['cta_label'] : 'اطلب الباقة' ); ?></a>
                    </div>
                <?php endforeach; ?>
            </div>
            <button class="bsb nx" id="bnx" type="button" aria-label="التالي">‹</button>
        </div>
        <div class="bdt" id="bcdots"></div>
    </div>
</section>
<script>
    /* قسم الباقات - سلايدر تلقائي. الاتجاه RTL يُكتشف تلقائياً. */
    (function () {
        var track = document.getElementById('btr'),
            dots = document.getElementById('bcdots'),
            slides = [].slice.call(track.querySelectorAll('.plan')),
            count = slides.length,
            pad = 4, gap = 22, delay = 4500,
            reduce = window.matchMedia('(prefers-reduced-motion:reduce)').matches,
            hold = false, until = 0, timer, settle;

        if (!count) return;

        function rtl() { return getComputedStyle(track).direction === 'rtl'; }
        function edge(rect) { return rtl() ? rect.right : rect.left; }
        function origin() { return edge(track.getBoundingClientRect()) + (rtl() ? -pad : pad); }
        function perView() {
            var width = slides[0].getBoundingClientRect().width || 1;
            return Math.max(1, Math.round((track.clientWidth + gap) / (width + gap)));
        }
        function pages() { return Math.max(1, Math.ceil(count / perView())); }
        function maxScroll() { return track.scrollWidth - track.clientWidth; }
        function atStart() { return Math.abs(track.scrollLeft) <= 3; }
        function atEnd() { return Math.abs(track.scrollLeft) >= maxScroll() - 3; }
        function nearest() {
            var start = origin(), best = 0, distance = Infinity;
            slides.forEach(function (slide, i) {
                var d = Math.abs(edge(slide.getBoundingClientRect()) - start);
                if (d < distance) { distance = d; best = i; }
            });
            return best;
        }
        function mark() {
            var total = pages(),
                ratio = maxScroll() > 3 ? Math.min(Math.abs(track.scrollLeft) / maxScroll(), 1) : 0,
                active = Math.round(ratio * (total - 1));
            [].forEach.call(dots.children, function (button, i) {
                button.classList.toggle('on', i === active);
                button.setAttribute('aria-current', i === active ? 'true' : 'false');
            });
        }
        function go(i, instant) {
            i = Math.max(0, Math.min(count - 1, i));
            var delta = edge(slides[i].getBoundingClientRect()) - origin();
            clearTimeout(settle);
            track.classList.add('mv');
            track.scrollTo({ left: track.scrollLeft + delta, behavior: (reduce || instant) ? 'auto' : 'smooth' });
            settle = setTimeout(function () { track.classList.remove('mv'); mark(); }, (reduce || instant) ? 50 : 850);
        }
        function next() {
            if (atEnd()) { go(0, true); } else { go(Math.min(nearest() + 1, count - 1)); }
        }
        function prev() {
            if (atStart()) { go(count - 1, true); } else { go(Math.max(nearest() - 1, 0)); }
        }
        function build() {
            var total = pages();
            dots.innerHTML = '';
            for (var i = 0; i < total; i++) {
                (function (page) {
                    var button = document.createElement('button');
                    button.type = 'button';
                    button.setAttribute('aria-label', 'المجموعة ' + (page + 1) + ' من ' + total);
                    button.onclick = function () {
                        until = Date.now() + delay;
                        go(Math.round(page * (count - perView()) / Math.max(total - 1, 1)));
                    };
                    dots.appendChild(button);
                })(i);
            }
            dots.style.display = total > 1 ? 'flex' : 'none';
            mark();
        }
        function play() {
            clearInterval(timer);
            if (!reduce) timer = setInterval(function () {
                if (!hold && !document.hidden && Date.now() > until) next();
            }, delay);
        }
        function pause() { hold = true; }
        function resume() { hold = false; until = Date.now() + delay; }

        document.getElementById('bpv').onclick = function () { until = Date.now() + delay; prev(); };
        document.getElementById('bnx').onclick = function () { until = Date.now() + delay; next(); };
        track.addEventListener('scroll', function () {
            if (!track.classList.contains('mv')) mark();
        }, { passive: true });
        track.addEventListener('keydown', function (e) {
            if (e.key === 'ArrowLeft') { e.preventDefault(); until = Date.now() + delay; rtl() ? next() : prev(); }
            if (e.key === 'ArrowRight') { e.preventDefault(); until = Date.now() + delay; rtl() ? prev() : next(); }
        });
        var region = track.parentNode;
        region.addEventListener('mouseenter', pause);
        region.addEventListener('mouseleave', resume);
        region.addEventListener('focusin', pause);
        region.addEventListener('focusout', resume);
        window.addEventListener('resize', build);
        build();
        play();
    })();
</script>
