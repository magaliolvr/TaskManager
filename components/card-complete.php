<?php
// Reusable card-complete component
// Props expected: id, header[title,description,checkbox], body, additional

extract($props);

$header = $header ?? [];
$title = $header['title'] ?? '';
$description = $header['description'] ?? '';
$checkbox = $header['checkbox'] ?? false;
$body = $body ?? '';
$additional = $additional ?? '';
$id = $id ?? null;
$editNavigateTo = $editNavigateTo ?? null;
$trashNavigateTo = $trashNavigateTo ?? null;
?>

<div class="card">
    <div class="card-body d-grid">

        <?php if ($title || $description || $checkbox): ?>
            <div class="d-flex mb-2">
                <?php if ($checkbox): ?>
                    <input type="checkbox" class="align-self-baseline me-2">
                <?php endif; ?>

                <div class="align-self-baseline">
                    <?php if ($title): ?>
                        <p><span><?= $title ?></span></p>
                    <?php endif; ?>
                </div>

                <div class="align-self-baseline ms-auto">
                    <button 
                        type="button" 
                        class="btn fs-4 align-self-baseline task-edit-btn" 
                        data-task-id="<?= $id ?>" 
                        <?php if (!empty($editNavigateTo)): ?>
                            onclick="window.location.href='<?= $editNavigateTo ?>'"
                        <?php endif; ?>
                    >
                        <i class="bi bi-pencil-square"></i>
                    </button>
                    <button class="btn fs-4 align-self-baseline task-delete-btn" 
                        data-task-id="<?= $id ?>" 
                        <?php if (!empty($trashNavigateTo)): ?>
                            onclick="window.location.href='<?= $trashNavigateTo ?>'"
                        <?php endif; ?>>
                        <i class="bi bi-trash3"></i>
                    </button>
                </div>
            </div>
        <?php endif; ?>

        <?php if ($description): ?>
            <p style="font-size:14px;" class="text-body-tertiary">
                <span><?= $description ?></span>
            </p>
        <?php endif; ?>

        <?php if ($body): ?>
            <div class="d-flex justify-content-between mb-2">
                <?= $body ?>
            </div>
        <?php endif; ?>

        <?php if ($additional): ?>
            <div class="mt-2">
                <?= $additional ?>
            </div>
        <?php endif; ?>
    </div>
</div>