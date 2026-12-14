<?php
/** edit.php (MEMBER A - UPDATE) */
require_once 'db.php';

$categories = ['Task', 'Event', 'Meeting', 'Deadline'];
$priorities = ['Low', 'Medium', 'High'];
$statuses   = ['Pending', 'In Progress', 'Completed'];

// ---- Validate the id (never trust a value coming from the URL or form) ----
$rawId = $_SERVER['REQUEST_METHOD'] === 'POST' ? ($_POST['id'] ?? null) : ($_GET['id'] ?? null);
$id = filter_var($rawId, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

// ---- Retrieve the selected record with a prepared SELECT ----
$record = null;
if ($id !== false && $id !== null) {
    try {
        $stmt = $pdo->prepare(
            'SELECT id, title, category, event_date, event_time, location, priority, description, status
             FROM tasks_events WHERE id = :id'
        );
        $stmt->execute([':id' => $id]);
        $record = $stmt->fetch() ?: null;
    } catch (PDOException $ex) {
        $record = null;
    }
}

// ---- Invalid or nonexistent id: show a suitable message ----
if ($record === null) {
    http_response_code(404);
    $pageTitle = 'Record Not Found';
    $active    = 'index';
    require 'includes/header.php';
    ?>
    <div class="mx-auto" style="max-width: 760px;">
        <div class="card card-body text-center py-5">
            <p class="fs-5 mb-1">Record not found.</p>
            <p class="text-muted">The record you are trying to edit does not exist or was already deleted.</p>
            <a href="index.php" class="btn btn-primary mx-auto">Back to Records</a>
        </div>
    </div>
    <?php
    require 'includes/footer.php';
    exit;
}

$errors = [];

// Pre-fill the form with the current values (the primary key is NOT part of this array).
$old = [
    'title'       => (string)$record['title'],
    'category'    => (string)$record['category'],
    'event_date'  => (string)$record['event_date'],
    'event_time'  => $record['event_time'] ? substr((string)$record['event_time'], 0, 5) : '',
    'location'    => (string)($record['location'] ?? ''),
    'priority'    => (string)$record['priority'],
    'status'      => (string)$record['status'],
    'description' => (string)($record['description'] ?? ''),
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    foreach ($old as $key => $_) {
        $old[$key] = trim($_POST[$key] ?? '');
    }

    // ---- Server-side validation ----
    if ($old['title'] === '') {
        $errors[] = 'Title is required.';
    } elseif (mb_strlen($old['title']) < 3 || mb_strlen($old['title']) > 100) {
        $errors[] = 'Title must be 3 to 100 characters.';
    }

    if (!in_array($old['category'], $categories, true)) {
        $errors[] = 'Please choose a valid category.';
    }

    if ($old['event_date'] === '') {
        $errors[] = 'Date is required.';
    } else {
        $d = DateTime::createFromFormat('Y-m-d', $old['event_date']);
        if (!$d || $d->format('Y-m-d') !== $old['event_date']) {
            $errors[] = 'Date must be a valid date (YYYY-MM-DD).';
        }
    }

    if ($old['event_time'] !== '' && !preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $old['event_time'])) {
        $errors[] = 'Time must be a valid time (HH:MM).';
    }

    if (mb_strlen($old['location']) > 100) {
        $errors[] = 'Location must not exceed 100 characters.';
    }

    if (!in_array($old['priority'], $priorities, true)) {
        $errors[] = 'Please choose a valid priority.';
    }

    if (!in_array($old['status'], $statuses, true)) {
        $errors[] = 'Please choose a valid status.';
    }

    if (mb_strlen($old['description']) > 500) {
        $errors[] = 'Description must not exceed 500 characters.';
    }

    // ---- Update with a prepared statement; the primary key is in the WHERE clause ----
    if (!$errors) {
        try {
            $stmt = $pdo->prepare(
                'UPDATE tasks_events
                    SET title = :title,
                        category = :category,
                        event_date = :event_date,
                        event_time = :event_time,
                        location = :location,
                        priority = :priority,
                        description = :description,
                        status = :status
                  WHERE id = :id'
            );
            $stmt->execute([
                ':title'       => $old['title'],
                ':category'    => $old['category'],
                ':event_date'  => $old['event_date'],
                ':event_time'  => $old['event_time'] !== '' ? $old['event_time'] : null,
                ':location'    => $old['location'] !== '' ? $old['location'] : null,
                ':priority'    => $old['priority'],
                ':description' => $old['description'] !== '' ? $old['description'] : null,
                ':status'      => $old['status'],
                ':id'          => $id,
            ]);

            $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Entry #' . $id . ' updated successfully!'];
            header('Location: index.php');
            exit;
        } catch (PDOException $ex) {
            $errors[] = 'Could not update the record. Please try again.';
        }
    }
}

$pageTitle = 'Edit Entry';
$active    = 'index';
require 'includes/header.php';
?>
<div class="mx-auto" style="max-width: 760px;">
    <h1 class="h3 mb-1">Edit Entry <span class="text-muted">#<?= (int)$id ?></span></h1>
    <p class="text-muted">Fields marked <span class="text-danger">*</span> are required.</p>

    <?php if ($errors): ?>
        <div class="alert alert-danger" role="alert">
            <strong>Please fix the following:</strong>
            <ul class="mb-0 mt-1">
                <?php foreach ($errors as $err): ?>
                    <li><?= e($err) ?></li>
                <?php endforeach; ?>
            </ul>
        </div>
    <?php endif; ?>

    <form method="post" action="edit.php" class="card card-body shadow-sm" novalidate>
        <!-- The id identifies the record; it is validated again on the server and cannot be edited here. -->
        <input type="hidden" name="id" value="<?= (int)$id ?>">

        <div class="row g-3">
            <div class="col-12">
                <label for="record_id" class="form-label">ID</label>
                <input type="text" id="record_id" class="form-control" value="<?= (int)$id ?>" disabled>
            </div>

            <div class="col-12">
                <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                <input type="text" id="title" name="title" class="form-control" maxlength="100"
                       value="<?= e($old['title']) ?>" required>
            </div>

            <div class="col-sm-6">
                <label for="category" class="form-label">Category <span class="text-danger">*</span></label>
                <select id="category" name="category" class="form-select" required>
                    <?php foreach ($categories as $c): ?>
                        <option value="<?= e($c) ?>" <?= $old['category'] === $c ? 'selected' : '' ?>><?= e($c) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-sm-6">
                <label for="priority" class="form-label">Priority <span class="text-danger">*</span></label>
                <select id="priority" name="priority" class="form-select" required>
                    <?php foreach ($priorities as $p): ?>
                        <option value="<?= e($p) ?>" <?= $old['priority'] === $p ? 'selected' : '' ?>><?= e($p) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-sm-6">
                <label for="event_date" class="form-label">Date <span class="text-danger">*</span></label>
                <input type="date" id="event_date" name="event_date" class="form-control"
                       value="<?= e($old['event_date']) ?>" required>
            </div>

            <div class="col-sm-6">
                <label for="event_time" class="form-label">Time</label>
                <input type="time" id="event_time" name="event_time" class="form-control"
                       value="<?= e($old['event_time']) ?>">
            </div>

            <div class="col-sm-6">
                <label for="location" class="form-label">Location</label>
                <input type="text" id="location" name="location" class="form-control" maxlength="100"
                       value="<?= e($old['location']) ?>">
            </div>

            <div class="col-sm-6">
                <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                <select id="status" name="status" class="form-select" required>
                    <?php foreach ($statuses as $s): ?>
                        <option value="<?= e($s) ?>" <?= $old['status'] === $s ? 'selected' : '' ?>><?= e($s) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>

            <div class="col-12">
                <label for="description" class="form-label">Description</label>
                <textarea id="description" name="description" class="form-control" rows="3"
                          maxlength="500" placeholder="Optional notes (max 500 characters)"><?= e($old['description']) ?></textarea>
            </div>
        </div>

        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-primary px-4">Update Entry</button>
            <a href="index.php" class="btn btn-outline-secondary">Cancel</a>
        </div>
    </form>
</div>

<?php require 'includes/footer.php'; ?>
