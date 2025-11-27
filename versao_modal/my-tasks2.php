<?php
require_once __DIR__ . "/config.php";

// só pode acessar se estiver logado
if (!isset($_SESSION['user_id'])) {
    header("Location: sign-in.php");
    exit();
}

$currentUserId = $_SESSION['user_id'];

// Busca tarefas do usuário com JOIN para pegar nome do usuário
$myTasks = $basedados->select("task", [
    "[>]users" => ["assigned_to" => "id"] // join users.id = task.assigned_to
], [
    "task.id",
    "task.title",
    "task.description",
    "task.priority",
    "task.final_date",
    "task.status",
    "users.name(assigned_user)", // nome do usuário como assigned_user
    "task.assigned_to"
], [
    "assigned_to" => $currentUserId,

]);

$totalTasks = count($myTasks);

// Obter tarefas por estado 
$tasksByStatus = [];
foreach (["To do", "In Progress", "Completed", "Cancelled"] as $status) {
    $tasksByStatus[$status] = count(array_filter($myTasks, fn($t) => $t["status"] === $status));
    //o array filter filtra o array de tarefas, busca no arraay de tarefas, faz callback function para cada tarefa(explicando : verifica se o estado da tarefa é igual ao estado atual do loop), se for igual adiciona essa tarefa ao novo array que o array_filter está a criar.
}


?>

<!doctype html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="https://getbootstrap.com/docs/5.3/assets/css/docs.css" rel="stylesheet">
    <title>Dashboard</title>
    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/utils.js"></script>

    <script>
        document.addEventListener("DOMContentLoaded", function () {
            // Se houver cards já renderizados pelo PHP no carregamento inicial, aplica classes
            if (typeof addClassExceptLast === "function") {
                addClassExceptLast(".task-list", ".card", "mb-3");
            } else {
                console.warn("addClassExceptLast não encontrada. Verifica js/utils.js");
            }
        });

        // Função de carregamento (fetch) que reaplica a classe após atualizar o HTML
        function loadTasks() {
            const text = document.getElementById("inputSearch")?.value ?? "";
            const status = document.getElementById("inputStatus")?.value ?? "";
            const priority = document.getElementById("inputPriority")?.value ?? "";

            // opcional: mostrar spinner simples
            const container = document.querySelector(".task-list");
            if (container) container.innerHTML = '<div class="text-center my-3"><div class="spinner-border" role="status"><span class="visually-hidden">Loading...</span></div></div>';

            fetch("ajax-search-tasks.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: new URLSearchParams({
                    text: text,
                    status: status,
                    priority: priority
                })
            })
                .then(res => res.text())
                .then(html => {
                    const list = document.querySelector(".task-list");

                    // Se não existir .task-list, cria-a
                    if (!list) {
                        const wrapper = document.querySelector(".row.mt-4") || document.body;
                        const newList = document.createElement("div");
                        newList.className = "task-list";
                        wrapper.appendChild(newList);
                    }

                    // Atualiza o HTML
                    document.querySelector(".task-list").innerHTML = html;

                    // **Reaplica** as classes aos cards NOVAMENTE (agora que o HTML novo já está na página)
                    if (typeof addClassExceptLast === "function") {
                        addClassExceptLast(".task-list", ".card", "mb-3");
                    }
                })
                .catch(err => {
                    console.error("Erro no loadTasks:", err);
                    const list = document.querySelector(".task-list");
                    if (list) list.innerHTML = "<p class='text-danger'>Erro ao carregar tarefas</p>";
                });
        }

        // Debounce simples para evitar requests a cada tecla
        function debounce(fn, wait = 200) {
            let t;
            return (...args) => {
                clearTimeout(t);
                t = setTimeout(() => fn.apply(this, args), wait);
            };
        }

        const debouncedLoad = debounce(loadTasks, 250);

        // Registar listeners depois do DOM pronto
        document.addEventListener("DOMContentLoaded", () => {
            const inputSearch = document.getElementById("inputSearch");
            const inputStatus = document.getElementById("inputStatus");
            const inputPriority = document.getElementById("inputPriority");

            if (inputSearch) inputSearch.addEventListener("input", debouncedLoad);
            if (inputStatus) inputStatus.addEventListener("change", debouncedLoad);
            if (inputPriority) inputPriority.addEventListener("change", debouncedLoad);

            // Carrega a lista inicial (reaplica classes no final do fetch)
            debouncedLoad();
        });

        document.addEventListener("click", (e) => {
            const editBtn = e.target.closest(".task-edit-btn");
            if (editBtn) {
                const id = editBtn.dataset.taskId;
                new bootstrap.Modal(document.getElementById("editTaskModal")).show();
            }


            const delBtn = e.target.closest(".task-delete-btn");
            if (delBtn) {
                const id = delBtn.dataset.taskId;
                alert("delete task " + id);
            }
        });
    </script>


</head>

<body class="bg-light">

    <!-- Example Code Start -->
    <main class="d-flex flex-nowrap">

        <!-- Navbar -->
        <?php require_once "components/navbar.php" ?>

        <div class="container text-start bg-light">

            <!-- Header -->
            <div class="row">
                <div class="col">
                    <h2>My Tasks</h2>
                    <p>Manage and track your tasks efficiently</p>
                </div>
            </div>

            <!-- Summary Cards -->
            <div class="row" style="display: flex; gap: 16px; height: auto; white-space: nowrap;">
                <div class="col">
                    <div class="card">
                        <div class="card-body d-grid">
                            <span>Total tasks</span>
                            <span><?= count($myTasks); ?></span>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card">
                        <div class="card-body d-grid">
                            <span>To Do</span>
                            <span><?= count(array_filter($myTasks, fn($t) => $t["status"] === "To do")); ?></span>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card">
                        <div class="card-body d-grid">
                            <span>In Progress</span>
                            <span><?= count(array_filter($myTasks, fn($t) => $t["status"] === "In Progress")); ?></span>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card">
                        <div class="card-body d-grid">
                            <span>Completed</span>
                            <span><?= count(array_filter($myTasks, fn($t) => $t["status"] === "Completed")); ?></span>
                        </div>
                    </div>
                </div>

                <div class="col">
                    <div class="card">
                        <div class="card-body d-grid">
                            <span>Cancelled</span>
                            <span><?= count(array_filter($myTasks, fn($t) => $t["status"] === "Cancelled")); ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filters -->
            <div class="row mt-4 gap-4">
                <div class="col">
                    <div class="card">
                        <div class="card-body d-flex gap-4 flex-wrap">
                            <div class="col-md-6">
                                <label for="inputSearch" class="form-label">Search</label>
                                <input type="search" class="form-control" id="inputSearch"
                                    placeholder="Search tasks...">
                            </div>

                            <div class="col-md-2">
                                <label for="inputStatus" class="form-label">Status</label>
                                <select id="inputStatus" class="form-select">
                                    <option selected>All Status</option>
                                    <!-- usar os mesmos valores que o backend espera (ex: "To do") -->
                                    <option value="To do">To do</option>
                                    <option value="In Progress">In Progress</option>
                                    <option value="Completed">Completed</option>
                                </select>
                            </div>

                            <div class="col-md-2">
                                <label for="inputPriority" class="form-label">Priority</label>
                                <select id="inputPriority" class="form-select">
                                    <option selected>All Priority</option>
                                    <option value="Low">Low</option>
                                    <option value="Medium">Medium</option>
                                    <option value="Normal">Normal</option>
                                    <option value="High">High</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Task Cards -->
            <div class="row mt-4 gap-4 ">

                <div class="">
                    <?php if (empty($myTasks)): ?>
                        <p>No tasks found.</p>
                    <?php else: ?>
                        <div class="task-list">
                            <?php foreach ($myTasks as $t): ?>

                                <?php
                                // Definindo cores por prioridade
                                $priorityColors = [
                                    "Low" => "primary",
                                    // aceitar tanto "Medium" quanto "Normal" se ambos aparecerem no DB
                                    "Medium" => "warning",
                                    "Normal" => "warning",
                                    "High" => "danger"
                                ];

                                $color = $priorityColors[$t["priority"]] ?? "primary";

                                // formatar final_date para mostrar no card e para o input date (YYYY-MM-DD)
                                $finalDateRaw = $t['final_date'] ?? '';
                                $finalDateForInput = '';
                                if (!empty($finalDateRaw)) {
                                    $ts = strtotime($finalDateRaw);
                                    if ($ts !== false) {
                                        $finalDateForInput = date('Y-m-d', $ts);
                                    }
                                }

                                // HTML do corpo do card (badge + data final)
                                $bodyHtml = '
                                <span class="badge mx-2 text-bg-' . $color . '">' . $t["priority"] . '</span>
                                <span style="font-size:14px;" class="text-body-tertiary">' . htmlspecialchars($finalDateRaw) . '</span>
                            ';

                                component("card-complete", [
                                    "header" => [
                                        "title" => $t["title"],
                                        "description" => $t["description"],
                                        "checkbox" => true
                                    ],
                                    "body" => $bodyHtml,
                                    "additional" => "
                                    <div class='mt-2'>
                                        <img src='./assets/favicon.ico' style='width: 24px; height: 24px;' class='rounded-circle'>
                                        <span style='font-size:14px;'>{$t['assigned_user']}</span>
                                    </div>
                                ",
                                    "task_id" => $t["id"], // Passando ID para o componente
                                    // passar propriedades explícitas para data-attributes
                                    "id" => $t["id"],
                                    "priority" => $t["priority"],
                                    "final_date" => $finalDateForInput,
                                    "assigned_user" => $t["assigned_user"],
                                    "assigned_to" => $t["assigned_to"],
                                    "status" => $t["status"],
                                ]);


                                ?>

                            <?php endforeach; ?>



                        </div>
                    <?php endif; ?>


                </div>

            </div>

        </div>

    </main>

    <!-- Modal única -->
    <?php
    // $task pode vir do servidor (ex: fetch via AJAX ou PHP direto)
    $task ??= [
        "id" => "",
        "title" => "",
        "description" => "",
        "final_date" => "",
        "priority" => "",
        "status" => "",
        "assigned_to" => ""
    ];

    // Carregar lista de utilizadores para o select (evita undefined variable)
    $userNames = $basedados->select("users", ["id", "name"]) ?: [];

    $form = <<<HTML
<form id="editTaskForm" method="post" action="process-edit-task.php" enctype="multipart/form-data" 
      class="row g-4 needs-validation" novalidate>

    <input type="hidden" id="editTaskIdInput" name="id" value="{$task['id']}" />
    <input type="hidden" name="botaoEnvio" value="1" />

    <div class="col-md-12">
     <label for="editTaskTitle" class="form-label">Task Title</label>
     <input type="text" class="form-control" id="editTaskTitle" name="title" 
         value="{$task['title']}" required />
        <div class="invalid-feedback">Please enter a task title.</div>
    </div>

    <div class="col-md-12">
        <label for="editTaskDescription" class="form-label">Description</label>
        <textarea class="form-control" id="editTaskDescription" name="description" required>{$task['description']}</textarea>
        <div class="invalid-feedback">Please provide a description.</div>
    </div>

    <div class="col-md-6">
     <label for="editTaskFinalDate" class="form-label">Final Date</label>
     <input type="date" class="form-control" id="editTaskFinalDate" name="finalDate" 
         value="{$task['final_date']}" required />
        <div class="invalid-feedback">Please choose a final date.</div>
    </div>

    <div class="col-md-6">
        <label for="editTaskPriority" class="form-label">Priority</label>
        <select id="editTaskPriority" class="form-select" name="priority" required>
            <!--PRIORITY_OPTIONS-->
        </select>
        <div class="invalid-feedback">Please select a priority.</div>
    </div>

    <div class="col-md-6">
        <label for="editTaskStatus" class="form-label">Status</label>
        <select id="editTaskStatus" class="form-select" name="status" required>
            <!--STATUS_OPTIONS-->
        </select>
        <div class="invalid-feedback">Please select a status.</div>
    </div>

    <div class="col-md-6">
        <label for="editTaskAssignee" class="form-label">Assigned to</label>
        <select id="editTaskAssignee" class="form-select" name="assignee" required>
            <!--ASSIGNEE_OPTIONS-->
        </select>
        <div class="invalid-feedback">Please select who the task is assigned to.</div>
    </div>

</form>
HTML;


    // Gerar opções dinamicamente (agora fora do HEREDOC)
    $priorityValues = ["Low", "Medium", "Normal", "High"];
    $priorityOptions = '<option value="" disabled>Select priority</option>';
    foreach ($priorityValues as $val) {
        $sel = ($task['priority'] === $val) ? ' selected' : '';
        $priorityOptions .= "<option value=\"" . htmlspecialchars($val) . "\"$sel>" . htmlspecialchars($val) . "</option>";
    }

    $statusValues = ["To do", "In Progress", "Completed", "Cancelled"];
    $statusOptions = '<option value="" disabled>Select status</option>';
    foreach ($statusValues as $val) {
        $sel = ($task['status'] === $val) ? ' selected' : '';
        $statusOptions .= "<option value=\"" . htmlspecialchars($val) . "\"$sel>" . htmlspecialchars($val) . "</option>";
    }

    $assigneeOptions = '';
    foreach ($userNames as $user) {
        $selected = ($task['assigned_to'] == $user['id']) ? ' selected' : '';
        $assigneeOptions .= '<option value="' . htmlspecialchars($user['id']) . '"' . $selected . '>' . htmlspecialchars($user['name']) . '</option>';
    }

    // Substituir marcadores no form
    $form = str_replace('<!--PRIORITY_OPTIONS-->', $priorityOptions, $form);
    $form = str_replace('<!--STATUS_OPTIONS-->', $statusOptions, $form);
    $form = str_replace('<!--ASSIGNEE_OPTIONS-->', $assigneeOptions, $form);

    // Agora sim: passar corretamente
    // Ajustar o formulário para usar os names que o backend espera (ver process-edit-task.php)
    // Acrescentar hidden input botaoEnvio para validação no endpoint
    if (strpos($form, '<form') !== false) {
        // garantir que o form tem o action e o id correto
        $form = preg_replace('/<form([^>]*)>/', '<form$1 id="editTaskForm" method="post" action="process-edit-task.php">', $form, 1);
        // adicionar hidden input botaoEnvio e garantir nome do id do task
        $inserts = '<input type="hidden" name="botaoEnvio" value="1">\n';
        $inserts .= '<input type="hidden" name="id" id="editTaskIdInput" value="">\n';
        $form = preg_replace('/(<form[^>]*>)/', "$1\n" . $inserts, $form, 1);
    }

    component("modal", [
        "id" => "editTaskModal",
        "title" => "Edit Task",
        "children" => $form,
        "primary_label" => "Save",
        "primary_form" => "editTaskForm",
    ]);
    ?>

</body>
<script>
    // Eventos para botões do card
    document.addEventListener("click", function (e) {
        const editBtn = e.target.closest(".task-edit-btn");
        const deleteBtn = e.target.closest(".task-delete-btn");


        if (editBtn) {
            // Ler atributos da task e popular o form
            const id = editBtn.dataset.taskId ?? '';
            const title = editBtn.dataset.taskTitle ?? '';
            const desc = editBtn.dataset.taskDesc ?? '';
            const priority = editBtn.dataset.taskPriority ?? '';
            const final_date = editBtn.dataset.taskFinalDate ?? '';
            const assigned_user = editBtn.dataset.taskAssignedUser ?? '';
            const assigneeId = editBtn.dataset.taskAssigneeId ?? '';
            const status = editBtn.dataset.taskStatus ?? '';

            // Preencher inputs do form
            const form = document.getElementById('editTaskForm');
            if (form) {
                document.getElementById('editTaskIdInput').value = id;
                const titleInput = document.getElementById('editTaskTitle');
                const descInput = document.getElementById('editTaskDescription');
                const finalDateInput = document.getElementById('editTaskFinalDate');
                const prioritySelect = document.getElementById('editTaskPriority');
                const statusSelect = document.getElementById('editTaskStatus');
                const assigneeSelect = document.getElementById('editTaskAssignee');

                if (titleInput) titleInput.value = title;
                if (descInput) descInput.value = desc;
                if (finalDateInput) finalDateInput.value = final_date;
                if (prioritySelect && priority) prioritySelect.value = priority;
                if (statusSelect && status) statusSelect.value = status;
                // Preencher assignee pelo id, se disponível
                if (assigneeId && assigneeSelect) {
                    assigneeSelect.value = assigneeId;
                }
            }

            // Abrir a modal manualmente (Bootstrap)
            const modalEl = document.getElementById('editTaskModal');
            if (modalEl) {
                const modal = new bootstrap.Modal(modalEl);
                modal.show();
            }
        }


        if (deleteBtn) {
            const id = deleteBtn.dataset.taskId;
            console.log("DELETE TASK", id);
        }
    });
</script>

</html>