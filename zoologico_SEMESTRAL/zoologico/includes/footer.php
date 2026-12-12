        </section>

        <aside>
            <!-- Usuario conectado -->
            <div class="aside-bloque aside-usuario">
                <span class="avatar"><?= e(strtoupper(substr($_SESSION['usuario'], 0, 1))) ?></span>
                <div>
                    <strong><?= e($_SESSION['nombre']) ?></strong><br>
                    <small>@<?= e($_SESSION['usuario']) ?> · <?= t('rol_' . $_SESSION['rol']) ?></small>
                </div>
            </div>

            <!-- Cambio de idioma -->
            <div class="aside-bloque">
                <h3><?= t('idioma') ?></h3>
                <div class="idioma idioma-claro">
                    <a href="cambiar_idioma.php?lang=es" class="<?= $_SESSION['idioma'] === 'es' ? 'activo' : '' ?>">Español</a>
                    <a href="cambiar_idioma.php?lang=en" class="<?= $_SESSION['idioma'] === 'en' ? 'activo' : '' ?>">English</a>
                </div>
            </div>

            <!-- Accesos rápidos -->
            <div class="aside-bloque">
                <h3><?= t('accesos_rapidos') ?></h3>
                <ul class="aside-enlaces">
                    <?php foreach ($menu as [$url, $texto]): ?>
                        <li><a href="<?= $url ?>"><?= e($texto) ?></a></li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </aside>
    </main>

    <footer>
        <p><strong><?= t('app_nombre') ?></strong> · <?= t('pie') ?> · <?= date('Y') ?></p>
        <p class="pie-integrantes">
            <?= t('integrantes') ?>: Ana Hartmann, Arelis Mejia, Luis Preciado
            · <?= t('grupo') ?>: 1SG-131
        </p>
    </footer>

</div>

<script>
// Pide confirmación antes de enviar cualquier formulario de eliminación
document.querySelectorAll('form[data-confirmar]').forEach(function (f) {
    f.addEventListener('submit', function (ev) {
        if (!confirm(f.dataset.confirmar)) ev.preventDefault();
    });
});
// Filtro rápido de tablas
document.querySelectorAll('[data-filtro]').forEach(function (input) {
    var tabla = document.getElementById(input.dataset.filtro);
    input.addEventListener('input', function () {
        var q = input.value.toLowerCase();
        tabla.querySelectorAll('tbody tr').forEach(function (tr) {
            tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
        });
    });
});
</script>
</body>
</html>
