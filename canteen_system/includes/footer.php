</div>

<footer class="site-footer mt-auto">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="brand"><span class="brand-mark">🍔</span> Campus Canteen</div>
                <p class="mb-0" style="max-width: 24rem;">Fresh food, fair prices and zero queues. Order from your class and pick it up when it's ready.</p>
            </div>
            <div class="col-6 col-lg-3 offset-lg-1">
                <h6>Quick Links</h6>
                <a href="<?php echo isset($path) ? $path : './'; ?>index.php">Home</a>
                <a href="<?php echo isset($path) ? $path : './'; ?>menu.php">Menu</a>
                <a href="<?php echo isset($path) ? $path : './'; ?>order_history.php">My Orders</a>
            </div>
            <div class="col-6 col-lg-3">
                <h6>Account</h6>
                <a href="<?php echo isset($path) ? $path : './'; ?>login.php">Login</a>
                <a href="<?php echo isset($path) ? $path : './'; ?>register.php">Register</a>
                <a href="<?php echo isset($path) ? $path : './'; ?>cart.php">Cart</a>
            </div>
        </div>
        <div class="copy">
            <p>&copy; <?php echo date('Y'); ?> College Canteen Management System. All Rights Reserved.</p>
        </div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
// ---- UI-only helpers (no backend interaction) ----
(function () {
    // active nav link
    var here = location.pathname.split('/').pop() || 'index.php';
    document.querySelectorAll('.navbar .nav-link').forEach(function (a) {
        var target = (a.getAttribute('href') || '').split('/').pop();
        if (target && target === here && !a.classList.contains('btn')) a.classList.add('active');
    });

    // navbar shadow on scroll
    var nav = document.querySelector('.navbar');
    function onScroll() { if (nav) nav.classList.toggle('scrolled', window.scrollY > 10); }
    window.addEventListener('scroll', onScroll, { passive: true }); onScroll();

    // reveal on scroll
    var items = document.querySelectorAll('.reveal');
    if ('IntersectionObserver' in window) {
        var io = new IntersectionObserver(function (entries) {
            entries.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } });
        }, { threshold: .12 });
        items.forEach(function (el, i) { el.style.transitionDelay = (i % 4) * 80 + 'ms'; io.observe(el); });
    } else { items.forEach(function (el) { el.classList.add('in'); }); }

    // quantity +/- buttons
    document.querySelectorAll('.qty-group').forEach(function (g) {
        var input = g.querySelector('input'), minus = g.querySelector('[data-qty="-1"]'), plus = g.querySelector('[data-qty="1"]');
        if (!input) return;
        minus && minus.addEventListener('click', function () { input.value = Math.max(1, (parseInt(input.value) || 1) - 1); });
        plus && plus.addEventListener('click', function () { input.value = (parseInt(input.value) || 1) + 1; });
    });

    // live menu search
    var search = document.getElementById('menuSearch');
    if (search) {
        var cards = document.querySelectorAll('.food-col'), empty = document.getElementById('noResults');
        search.addEventListener('input', function () {
            var q = search.value.trim().toLowerCase(), shown = 0;
            cards.forEach(function (c) {
                var t = c.querySelector('.card-title'), d = c.querySelector('.card-text');
                var ok = ((t ? t.textContent : '') + ' ' + (d ? d.textContent : '')).toLowerCase().indexOf(q) !== -1;
                c.style.display = ok ? '' : 'none'; if (ok) shown++;
            });
            if (empty) empty.style.display = shown ? 'none' : 'block';
        });
    }
})();
</script>
</body>
</html>
