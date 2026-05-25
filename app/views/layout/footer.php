<footer class="site-footer">
    <div>
        <strong><?= e(SITE_NAME) ?></strong>
        <p>Учебный информационный ресурс для практики по разработке сайта без CMS.</p>
    </div>
    <nav>
        <a href="<?= e(url('/sitemap')) ?>">Карта сайта</a>
        <a href="<?= e(url('/404')) ?>">404</a>
        <?php if (current_user()): ?>
            <a href="<?= e(url('/logout')) ?>">Выход</a>
        <?php endif; ?>
    </nav>
</footer>
<script src="<?= e(url('/assets/js/app.js')) ?>"></script>
</body>
</html>
