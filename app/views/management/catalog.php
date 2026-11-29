<div class="page-heading">
    <div>
        <span class="eyebrow eyebrow-blue">ADMINISTRACIÓN</span>
        <h1><?= e($title) ?></h1>
        <p>Configura la oferta que verán tus clientes al reservar.</p>
    </div>
</div>

<div class="content-grid content-grid-form">
    <section class="panel form-panel">
        <div class="panel-heading">
            <div>
                <h2><?= $editing ? 'Editar registro' : 'Agregar ' . ($isService ? 'servicio' : 'especialidad') ?></h2>
                <p>Completa la información para mantener tu catálogo actualizado.</p>
            </div>
        </div>
        <form method="post" class="form-stack">
            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
            <?php if ($editing): ?>
                <input
                    type="hidden"
                    name="id"
                    value="<?= e($editing[$isService ? 'id_servicio' : 'id_especialidad']) ?>"
                >
            <?php endif; ?>
            <label>
                Nombre
                <input
                    name="nombre"
                    required
                    maxlength="100"
                    value="<?= e($editing[$isService ? 'nombre' : 'nombre_especialidad'] ?? '') ?>"
                    placeholder="<?= $isService ? 'Ej. Consulta inicial' : 'Ej. Medicina general' ?>"
                >
            </label>
            <label>
                Descripción
                <textarea name="descripcion" rows="4" placeholder="Describe brevemente este elemento"><?= e($editing['descripcion'] ?? '') ?></textarea>
            </label>
            <?php if ($isService): ?>
                <label>
                    Categoría
                    <select name="categoria" required>
                        <option value="">Selecciona una categoría</option>
                        <?php foreach ($categories as $category): ?>
                            <option
                                value="<?= e($category['id_categoria']) ?>"
                                <?= (int) ($editing['id_categoria'] ?? 0) === (int) $category['id_categoria']
                                    ? 'selected'
                                    : '' ?>
                            >
                                <?= e($category['nombre']) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </label>
                <div class="form-row">
                    <label>
                        Precio
                        <input
                            type="number"
                            name="precio"
                            min="0"
                            step="0.01"
                            required
                            value="<?= e($editing['precio'] ?? '') ?>"
                            placeholder="0.00"
                        >
                    </label>
                    <label>
                        Duración (minutos)
                        <input
                            type="number"
                            name="duracion"
                            min="1"
                            step="1"
                            required
                            value="<?= e($editing['duracion_minutos'] ?? '') ?>"
                            placeholder="30"
                        >
                    </label>
                </div>
            <?php endif; ?>
            <div class="form-actions">
                <button class="button button-primary" type="submit">
                    <?= $editing ? 'Guardar cambios' : 'Agregar al catálogo' ?>
                </button>
                <?php if ($editing): ?>
                    <a class="button button-secondary" href="<?= e(url($type)) ?>">Cancelar</a>
                <?php endif; ?>
            </div>
        </form>
    </section>

    <section class="panel table-panel">
        <div class="panel-heading">
            <div>
                <h2>Catálogo actual</h2>
                <p><?= count($rows) ?> registro(s) disponibles.</p>
            </div>
        </div>
        <?php if (!$rows): ?>
            <div class="empty-inline">Aún no hay registros en el catálogo.</div>
        <?php else: ?>
            <div class="table-scroll">
                <table>
                    <thead>
                        <tr>
                            <th><?= $isService ? 'Servicio' : 'Especialidad' ?></th>
                            <?php if ($isService): ?>
                                <th>Categoría</th>
                                <th>Precio</th>
                                <th>Duración</th>
                            <?php endif; ?>
                            <th>Descripción</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rows as $row): ?>
                            <?php $id = (int) $row[$isService ? 'id_servicio' : 'id_especialidad']; ?>
                            <tr>
                                <td>
                                    <strong>
                                        <?= e($row[$isService ? 'nombre' : 'nombre_especialidad']) ?>
                                    </strong>
                                </td>
                                <?php if ($isService): ?>
                                    <td><?= e($row['categoria'] ?: 'General') ?></td>
                                    <td><?= e(format_money($row['precio'])) ?></td>
                                    <td><?= e($row['duracion_minutos']) ?> min</td>
                                <?php endif; ?>
                                <td class="description-cell"><?= e($row['descripcion'] ?: '—') ?></td>
                                <td>
                                    <div class="row-actions">
                                        <a class="action-link" href="<?= e(url($type, ['edit' => $id])) ?>">
                                            Editar
                                        </a>
                                        <form method="post" onsubmit="return confirm('¿Eliminar este registro?')">
                                            <input type="hidden" name="csrf_token" value="<?= e(csrf_token()) ?>">
                                            <input type="hidden" name="action" value="delete">
                                            <input type="hidden" name="id" value="<?= e($id) ?>">
                                            <button class="action-link action-danger" type="submit">Eliminar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>
</div>
