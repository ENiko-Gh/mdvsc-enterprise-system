<?php
$content = ob_start();
?>

<div class="row">
    <div class="col-12">
        <h2 class="mb-4">
            <i class="fas fa-user-clock"></i> Editar Visitante
        </h2>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <form method="POST" action="index.php?controller=visitantes&action=actualizar">
            <input type="hidden" name="id" value="<?php echo $visitante['id']; ?>">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label for="estado" class="form-label">Estado</label>
                    <select class="form-control" id="estado" name="estado">
                        <option value="pendiente" <?php echo $visitante['estado'] == 'pendiente' ? 'selected' : ''; ?>>Pendiente</option>
                        <option value="contactado" <?php echo $visitante['estado'] == 'contactado' ? 'selected' : ''; ?>>Contactado</option>
                        <option value="convertido" <?php echo $visitante['estado'] == 'convertido' ? 'selected' : ''; ?>>Convertido</option>
                        <option value="rechazado" <?php echo $visitante['estado'] == 'rechazado' ? 'selected' : ''; ?>>Rechazado</option>
                    </select>
                </div>
            </div>
            <div class="row">
                <div class="col-md-12 mb-3">
                    <label for="notas_internas" class="form-label">Notas internas</label>
                    <textarea class="form-control" id="notas_internas" name="notas_internas" rows="5"><?php echo htmlspecialchars($visitante['notas_internas'] ?? ''); ?></textarea>
                </div>
            </div>
            <button type="submit" class="btn btn-primary">Actualizar</button>
            <a href="index.php?controller=visitantes&action=ver&id=<?php echo $visitante['id']; ?>" class="btn btn-secondary">Cancelar</a>
        </form>
    </div>
</div>

<?php
$content = ob_get_clean();
require_once VIEWS_PATH . '/layouts/main.php';
?>