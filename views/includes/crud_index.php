<?php /* Tabel generik. Variabel: $title, $rows, $columns, $actions, $links, $createUrl */ ?>
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-semibold"><?= e($title) ?></h1>
    <div class="flex gap-2">
        <?php foreach ($links as $label => $href): ?>
            <a class="btn btn-gray" href="<?= e($href) ?>"><?= e($label) ?></a>
        <?php endforeach; ?>
        <?php if ($createUrl): ?>
            <a class="btn btn-brand" href="<?= e($createUrl) ?>"><?= icon('plus') ?>Tambah</a>
        <?php endif; ?>
    </div>
</div>

<div class="overflow-x-auto">
    <table class="data-table">
        <thead>
            <tr>
                <?php foreach ($columns as $label): ?><th><?= e($label) ?></th><?php endforeach; ?>
                <?php if (array_filter($actions)): ?><th>Aksi</th><?php endif; ?>
            </tr>
        </thead>
        <tbody>
            <?php foreach ($rows as $i => $row): ?>
                <tr>
                    <?php foreach ($columns as $key => $label): ?>
                        <td>
                            <?php if (str_starts_with($key, 'status_')): ?>
                                <?= badge((string) $row[$key]) ?>
                            <?php else: ?>
                                <?= e(mb_strimwidth((string) $row[$key], 0, 80, '...')) ?>
                            <?php endif; ?>
                        </td>
                    <?php endforeach; ?>
                    <?php if (array_filter($actions)): ?>
                        <td>
                            <div class="flex flex-wrap gap-2">
                            <?php foreach ($actions[$i] as $action): ?>
                                <?php if ($action['post']): ?>
                                    <form method="POST" action="<?= e($action['url']) ?>" onsubmit="return confirm('<?= e($action['confirm']) ?>')">
                                        <?= csrf_field() ?>
                                        <button type="submit" class="btn btn-<?= e($action['color']) ?>"><?= label_icon($action['label']) ?><?= e($action['label']) ?></button>
                                    </form>
                                <?php else: ?>
                                    <a class="btn btn-<?= e($action['color']) ?>" href="<?= e($action['url']) ?>"><?= label_icon($action['label']) ?><?= e($action['label']) ?></a>
                                <?php endif; ?>
                            <?php endforeach; ?>
                            </div>
                        </td>
                    <?php endif; ?>
                </tr>
            <?php endforeach; ?>
            <?php if (!$rows): ?>
                <tr><td colspan="<?= count($columns) + 1 ?>" class="muted text-center">Belum ada data.</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>
