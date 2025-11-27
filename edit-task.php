<?php


session_start();
require_once "config.php";

if (!isset($_SESSION['user_id'])) {
    header("Location: sign-in.php");
    exit();
}

// Obter o id da URL
$id = $_GET['id'] ?? null;
if (!$id) {
    die("ID da tarefa não fornecido.");
}

// Buscar dados da tarefa

$dados = $basedados->get("task", "*", [
    "id" => $id
]);

// Buscar todos os usuários para o select de assignee
$userNames = $basedados->select("users", ["id", "name"]);

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style/style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link href="https://getbootstrap.com/docs/5.3/assets/css/docs.css" rel="stylesheet">
    <title>Edit Task</title>
    <script defer src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</head>

<body class="bg-light">


    <main class="d-flex flex-nowrap">


        <!-- Navbar -->
        <?php require_once "components/navbar.php" ?>

        <div class="px-4 container text-start  bg-light">
            <div>
                <h2>Edit my task</h2>
            </div>

            <div class="card col-md-6 p-3 m-0 bd-example d-flex justify-content-center">
                <div class="card-body">
                    <h2>My Task Detail</h2>

                    <!-- Formulário de Tarefa -->

                    <form method="post" action="process-edit-task.php" enctype="multipart/form-data"
                        class="row g-4 needs-validation" novalidate>
                        <!-- Campo oculto para o id da tarefa -->
                        <input type="hidden" name="id" value="<?php echo htmlspecialchars($id); ?>">

                        <!-- Task Title -->
                        <div class="col-md-12">
                            <label for="inputTaskTitle" class="form-label">Task Title</label>
                            <input value="<?php echo htmlspecialchars($dados["title"] ?? ""); ?>" type="text"
                                class="form-control" id="inputTaskTitle" name="title" required>
                            <div class="invalid-feedback">Please enter a task title.</div>
                        </div>

                        <!-- Description -->
                        <div class="col-md-12">
                            <label for="inputDescription" class="form-label">Description</label>
                            <textarea class="form-control" id="inputDescription" name="description"
                                required><?php echo htmlspecialchars($dados["description"] ?? ""); ?></textarea>
                            <div class="invalid-feedback">Please provide a description.</div>
                        </div>

                        <!-- Final Date -->
                        <div class="col-md-6">
                            <label for="inputFinalDate" class="form-label">Final Date</label>
                            <input
                                value="<?php echo isset($dados["final_date"]) ? date('Y-m-d', strtotime($dados["final_date"])) : ''; ?>"
                                type="date" class="form-control" id="inputFinalDate" name="finalDate" required>
                            <div class="invalid-feedback">Please choose a final date.</div>
                        </div>

                        <!-- Priority, Status, Assignee -->
                        <div class="col-md-6">
                            <label for="inputPriority" class="form-label">Priority</label>
                            <select id="inputPriority" class="form-select" name="priority" required>
                                <option value="" selected disabled>Select priority</option>
                                <option value="Low" <?php if (($dados["priority"] ?? '') == "Low")
                                    echo 'selected'; ?>>Low
                                </option>
                                <option value="Normal" <?php if (($dados["priority"] ?? '') == "Normal")
                                    echo 'selected'; ?>>Normal</option>
                                <option value="High" <?php if (($dados["priority"] ?? '') == "High")
                                    echo 'selected'; ?>>
                                    High</option>
                            </select>
                            <div class="invalid-feedback">Please select a priority.</div>
                        </div>

                        <!-- Status -->
                        <div class="col-md-6">
                            <label for="inputStatus" class="form-label">Status</label>
                            <select id="inputStatus" class="form-select" name="status" required>
                                <option value="" selected disabled>Select status</option>
                                <option value="To do" <?php if (($dados["status"] ?? '') == "To do")
                                    echo 'selected'; ?>>
                                    To do</option>
                                <option value="In Progress" <?php if (($dados["status"] ?? '') == "In Progress")
                                    echo 'selected'; ?>>In Progress</option>
                                <option value="Completed" <?php if (($dados["status"] ?? '') == "Completed")
                                    echo 'selected'; ?>>Completed</option>
                                <option value="Cancelled" <?php if (($dados["status"] ?? '') == "Cancelled")
                                    echo 'selected'; ?>>Cancelled</option>
                            </select>
                            <div class="invalid-feedback">Please select a status.</div>
                        </div>

                        <!-- Assignee -->
                        <div class="col-md-6">
                            <label for="inputAssignee" class="form-label">Assigned to</label>
                            <select id="inputAssignee" class="form-select" name="assignee" required>
                                <option value="" selected disabled>Select assignee</option>
                                <?php foreach ($userNames as $user): ?>
                                    <option value="<?php echo $user['id']; ?>" <?php if (($dados['assigned_to'] ?? '') == $user['id'])
                                           echo 'selected'; ?>>
                                        <?php echo htmlspecialchars($user['name']); ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback">Please select who the task is assigned to.</div>
                        </div>

                        <!-- Botões -->
                        <div class="col-6">
                            <button type="submit" class="btn btn-primary" name="botaoEnvio">Save changes</button>
                            <button type="reset" class="btn btn-secondary" name="botaoLimpar">Clear</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>


    </main>

    <!-- Bootstrap validation script -->
    <script>
        (() => {
            'use strict'

            // Seleciona todos os formulários que precisam de validação
            const forms = document.querySelectorAll('.needs-validation')

            Array.from(forms).forEach(form => {
                form.addEventListener('submit', event => {
                    if (!form.checkValidity()) {
                        event.preventDefault()
                        event.stopPropagation()
                    }

                    form.classList.add('was-validated')
                }, false)
            })
        })()
    </script>

</body>

</html>