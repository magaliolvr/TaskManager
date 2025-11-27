<div class="card">
    <div class="card-body d-flex justify-content-between">

        <div class="d-flex gap-2">
            <input type="checkbox">

            <div>
                <p class="m-0">
                    <span><?= $title ?></span>
                </p>
                <p style="font-size:14px;" class="text-body-tertiary m-0">
                    <span>Assigned to <?= $assigned_to ?></span>
                </p>
            </div>
        </div>

        <div class="d-flex justify-content-between mt-2">

            <div>
                <?php
                // Renderiza a tag dentro do card
                component("tag", ["text" => $priority, "type" => strtolower($type)]);
                ?>
            </div>

            <div>
                <span style="font-size:14px;" class="text-body-tertiary">
                    <i class="bi bi-calendar2 me-1"></i><?= $final_date ?>
                </span>
            </div>

        </div>

    </div>
</div>