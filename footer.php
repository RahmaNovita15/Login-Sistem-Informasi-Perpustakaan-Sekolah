</main>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    function lihatSandi(cb) {
        document.querySelectorAll(".sandi").forEach(function (i) { i.type = cb.checked ? "text" : "password"; });
    }
</script>
</body>
</html>