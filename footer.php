</main>
<footer class="text-center text-muted py-3 small">&copy; <?= date('Y') ?> My Blog | PHP &amp; MySQL</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
(function () {
    var forms = document.querySelectorAll('.needs-validation');
    Array.prototype.forEach.call(forms, function (form) {
        var pw = form.querySelector('input[name="password"]');
        var cf = form.querySelector('input[name="confirm"]');

        function checkMatch() {
            if (pw && cf) {
                cf.setCustomValidity(cf.value !== pw.value ? 'Passwords do not match' : '');
            }
        }
        if (pw && cf) {
            pw.addEventListener('input', checkMatch);
            cf.addEventListener('input', checkMatch);
        }

        form.addEventListener('submit', function (e) {
            checkMatch();
            if (!form.checkValidity()) {
                e.preventDefault();
                e.stopPropagation();
            }
            form.classList.add('was-validated');
        });
    });
})();
</script>
</body>
</html>