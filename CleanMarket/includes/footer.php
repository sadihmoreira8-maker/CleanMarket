</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // 1. Quitar ?msg= y ?error= de la URL sin recargar la página
    const url = new URL(window.location);
    if (url.searchParams.has('msg') || url.searchParams.has('error')) {
        url.searchParams.delete('msg');
        url.searchParams.delete('error');
        window.history.replaceState({}, '', url);
    }

    // 2. Ocultar automáticamente las alertas a los 4 segundos
    document.querySelectorAll('.alert').forEach(function (alerta) {
        setTimeout(function () {
            bootstrap.Alert.getOrCreateInstance(alerta).close();
        }, 4000);
    });
</script>
</body>
</html>