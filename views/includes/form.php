<?php /* Form generik. Variabel: $title, $fields, $row, $errors, $action, $cancelUrl, $creating, $submit, $links */ ?>
<?php $inputClass = 'w-full rounded border border-line-strong bg-white px-[.8rem] py-[.55rem] focus:outline focus:outline-2 focus:outline-brand focus:border-transparent'; ?>
<div class="bg-white border border-line rounded p-6 <?= auth() ? 'max-w-2xl' : '' ?>">
    <h1 class="font-display text-2xl font-semibold tracking-[-.01em] mb-4"><?= e($title) ?></h1>

    <?php if ($errors): ?>
        <div class="rounded px-4 py-3 mb-4 bg-[#fdeceb] text-[#9b2c2c]">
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
                <label class="block mb-1 font-medium text-[.9rem]" for="<?= e($name) ?>"><?= e($field['label']) ?></label>

                <?php if ($type === 'select'): ?>
                    <select class="<?= $inputClass ?>" id="<?= e($name) ?>" name="<?= e($name) ?>" <?= $required ?>>
                        <option value="">-- Pilih --</option>
                        <?php foreach (option_map($field['options']) as $optValue => $optLabel): ?>
                            <option value="<?= e($optValue) ?>" <?= (string) $optValue === (string) $value ? 'selected' : '' ?>><?= e(ucfirst($optLabel)) ?></option>
                        <?php endforeach; ?>
                    </select>
                <?php elseif ($type === 'textarea'): ?>
                    <textarea class="<?= $inputClass ?>" rows="3" id="<?= e($name) ?>" name="<?= e($name) ?>" <?= $max ?> <?= $required ?>><?= e($value) ?></textarea>
                <?php else: ?>
                    <input class="<?= $inputClass ?>" type="<?= e($type) ?>" id="<?= e($name) ?>" name="<?= e($name) ?>" value="<?= e($value) ?>"
                        <?= $max ?> <?= $required ?>
                        <?= isset($field['min']) ? 'min="' . (int) $field['min'] . '"' : '' ?>
                        <?= $type === 'number' && isset($field['max']) ? 'max="' . (int) $field['max'] . '"' : '' ?>>
                <?php endif; ?>

                <?php if (!empty($field['hint'])): ?><div class="text-[.8rem] text-muted mt-[.2rem]"><?= e($field['hint']) ?></div><?php endif; ?>
            </div>
        <?php endforeach; ?>

        <div class="flex items-center gap-2 mt-6">
            <button type="submit" class="<?= btn('brand') ?>"><?= label_icon($submit) ?><?= e($submit) ?></button>
            <?php if ($cancelUrl): ?><a class="<?= btn('gray') ?>" href="<?= e($cancelUrl) ?>"><?= label_icon('Batal') ?>Batal</a><?php endif; ?>
        </div>
    </form>

    <?php foreach ($links as $label => $href): ?>
        <p class="mt-4 text-sm"><a class="text-brand underline" href="<?= e($href) ?>"><?= e($label) ?></a></p>
    <?php endforeach; ?>
</div>
