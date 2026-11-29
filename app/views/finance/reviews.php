<div class="page-heading">
    <div>
        <span class="eyebrow eyebrow-blue">EXPERIENCIA DEL CLIENTE</span>
        <h1>Reseñas</h1>
        <p>Comparte tu experiencia y consulta las valoraciones registradas.</p>
    </div>
</div>

<div class="content-grid content-grid-form">
    <section class="panel form-panel">
        <div class="panel-heading">
            <div>
                <h2>Dejar una reseña</h2>
                <p>Las reseñas solo están disponibles para citas completadas.</p>
            </div>
        </div>
        <?php if (!$reviewable): ?>
            <div class="notice-box">No hay citas completadas pendientes de reseña.</div>
        <?php else: ?>
            <form method="post" class="form-stack">
                <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                <label>
                    Cita
                    <select name="cita" required>
                        <option value="">Selecciona una cita</option>
                        <?php foreach ($reviewable as $row): ?>
                            <option value="<?= e($row['id_cita']) ?>">
                                <?= e(date('d/m/Y', strtotime($row['fecha_cita']))) ?>
                                · <?= e($row['servicio']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <label>
                    Calificación
                    <select name="calificacion" required>
                        <option value="">Selecciona una calificación</option>
                        <?php for ($score = 5; $score >= 1; $score--): ?>
                            <option value="<?= $score ?>"><?= $score ?> de 5 estrellas</option>
                        <?php endfor; ?>
                    </select>
                </label>
                <label>
                    Comentario
                    <textarea name="comentario" rows="4" maxlength="2000" placeholder="Cuéntanos cómo fue tu experiencia"></textarea>
                </label>
                <button class="button button-primary" type="submit">Enviar reseña</button>
            </form>
        <?php endif; ?>
    </section>

    <section class="panel table-panel">
        <div class="panel-heading">
            <div>
                <h2>Reseñas recientes</h2>
                <p><?= count($reviews) ?> valoración(es) registradas.</p>
            </div>
        </div>
        <?php if (!$reviews): ?>
            <div class="empty-inline">Aún no hay reseñas.</div>
        <?php else: ?>
            <div class="review-list">
                <?php foreach ($reviews as $review): ?>
                    <article class="review-item">
                        <div class="review-heading">
                            <div>
                                <strong><?= $isAdmin ? e($review['cliente']) : e($review['servicio']) ?></strong>
                                <small>
                                    <?= e(date('d/m/Y', strtotime($review['fecha_resena']))) ?>
                                    · <?= e($review['servicio']) ?>
                                </small>
                            </div>
                            <span class="rating">
                                <?= str_repeat('★', (int) $review['calificacion']) ?>
                                <span><?= str_repeat('☆', 5 - (int) $review['calificacion']) ?></span>
                            </span>
                        </div>
                        <?php if ($review['comentario']): ?>
                            <p><?= e($review['comentario']) ?></p>
                        <?php endif; ?>
                    </article>
                <?php endforeach; ?>
            </div>
        <?php endif; ?>
    </section>
</div>
