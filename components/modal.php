<?php
// COMPONENTE: modal.php
// Props esperadas:
// $props = [
//   'id' => 'modalIdUnico',
//   'title' => 'Título da Modal',
//   'children' => '<form>...</form>', // HTML em string
//   'primary_label' => 'Save',
//   'secondary_label' => 'Close',
// ];

$id = $props['id'] ?? 'defaultModal';
$title = $props['title'] ?? 'Modal Title';
$children = $props['children'] ?? ''; // Conteúdo interno recebido
$primaryLabel = $props['primary_label'] ?? 'Confirm';
$secondaryLabel = $props['secondary_label'] ?? 'Close';
// opcional: id do form que o botão primário deve submeter
$primaryForm = $props['primary_form'] ?? null;
?>

<div class="modal fade" id="<?= $id ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h1 class="modal-title fs-5"><?= htmlspecialchars($title) ?></h1>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <!-- CHILDREN -->
                <?= $children ?>
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <?= htmlspecialchars($secondaryLabel) ?>
                </button>

                <?php if ($primaryForm): ?>
                    <button type="submit" class="btn btn-primary" form="<?= htmlspecialchars($primaryForm) ?>">
                        <?= htmlspecialchars($primaryLabel) ?>
                    </button>
                <?php else: ?>
                    <button type="button" class="btn btn-primary">
                        <?= htmlspecialchars($primaryLabel) ?>
                    </button>
                <?php endif; ?>
            </div>

        </div>
    </div>
</div>