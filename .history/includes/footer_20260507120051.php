    </main>
    
    <?php if (isLoggedIn()): ?>
    <footer class="main-footer">
        <p>&copy; <?= date('Y') ?> Gestion Traiteur Pro. Tous droits réservés.</p>
    </footer>
    <?php endif; ?>
    
    <script src="<?= BASE_URL ?>/assets/js/main.js"></script>
</body>
</html>