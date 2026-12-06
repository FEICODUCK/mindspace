<?php /* Form generik. Variabel: $title, $fields, $row, $errors, $action, $cancelUrl, $creating, $submit, $links */ ?>
<div class="card <?= auth() ? 'max-w-2xl' : '' ?>">
    <h1 class="text-2xl font-semibold mb-4"><?= e($title) ?></h1>

    <?php if ($errors): ?>
        <div class="alert alert-error">
            <ul class="list-disc ml-5">
                <?php foreach ($errors as $error): ?><li><?= e($error) ?></li><?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="POST" action="<?= e($action) ?>">
        <?= csrf_field() ?>
        <?php foreach ($fields as $name => $field): ?>
            <?php
                $type = $field['type'] ?? 'text';
                $value = $type === 'password' ? '' : ($row[$name] ?? '');
                $required = ($field['required'] ?? true) && !($type === 'password' && !$creating) ? 'required' : '';
                $max = isset($field['max']) && $type !== 'number' ? 'maxlength="' . (int) $field['max'] . '"' : '';
            ?>
            <div class="mb-4">
                <label class="label" for="<?= e($name) ?>"><?= e($field['label']) ?></label>

                <?php if ($type === 'select'): ?>
                    <select class="input" id="<?= e($name) ?>" name="<?= e($name) ?>" <?= $required ?>>
                        <option value="">-- Pilih --</option>
                        <?php foreach (option_map($field['options']) as $optValue => $optLabel): ?>
                            <option value="<?= e($optValue) ?>" <?= (string) $optValue === (string) $value ? 'selected' : '' ?>><?= e(ucfirst($optLabel)) ?></option>
                        <?php endforeach; ?>
                    </select>
                <?php elseif ($type === 'textarea'): ?>
                    <textarea class="input" rows="3" id="<?= e($name) ?>" name="<?= e($name) ?>" <?= $max ?> <?= $required ?>><?= e($value) ?></textarea>
                <?php else: ?>
                    <input class="input" type="<?= e($type) ?>" id="<?= e($name) ?>" name="<?= e($name) ?>" value="<?= e($value) ?>"
                        <?= $max ?> <?= $required ?>
                        <?= isset($field['min']) ? 'min="' . (int) $field['min'] . '"' : '' ?>
                        <?= $type === 'number' && isset($field['max']) ? 'max="' . (int) $field['max'] . '"' : '' ?>>
                <?php endif; ?>

                <?php if (!empty($field['hint'])): ?><div class="hint"><?= e($field['hint']) ?></div><?php endif; ?>
            </div>
        <?php endforeach; ?>

        <div class="flex items-center gap-2 mt-6">
            <button type="submit" class="btn btn-brand"><?= label_icon($submit) ?><?= e($submit) ?></button>
            <?php if ($cancelUrl): ?><a class="btn btn-gray" href="<?= e($cancelUrl) ?>"><?= label_icon('Batal') ?>Batal</a><?php endif; ?>
        </div>
    </form>

    <?php foreach ($links as $label => $href): ?>
        <p class="mt-4 text-sm"><a style="color: var(--brand); text-decoration: underline" href="<?= e($href) ?>"><?= e($label) ?></a></p>
    <?php endforeach; ?>
</div>
