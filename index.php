<?php
/** index.php (MEMBER B - READ) */
require_once 'db.php';

try {
    $records = $pdo->query(
        'SELECT id, title, category, event_date, event_time, location, priority, description, status, created_at
         FROM tasks_events
         ORDER BY event_date ASC, event_time ASC, id ASC'
    )->fetchAll();
} catch (PDOException $ex) {
    $records = [];
    $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'Unable to load records. Check that the table exists.'];
}

$priorityClass = ['High' => 'danger', 'Medium' => 'warning', 'Low' => 'secondary'];
$statusClass   = ['Pending' => 'secondary', 'In Progress' => 'info', 'Completed' => 'success'];

$pageTitle = 'Records';
$active    = 'index';
require 'includes/header.php';
?>
<div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
    <div>
        <h1 class="h3 mb-0">Tasks &amp; Events</h1>
        <small class="text-muted"><?= count($records) ?> record(s)</small>
    </div>
    <a href="create.php" class="btn btn-primary">+ Add New</a>
</div>

<?php if (!$records): ?>
    <div class="card card-body text-center text-muted py-5">
        <p class="mb-2 fs-5">No records found.</p>
        <a href="create.php" class="btn btn-outline-primary mx-auto">Add your first entry</a>
    </div>
<?php else: ?>
    <div class="card shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>#</th><th>Title</th><th>Category</th><th>Date</th><th>Time</th>
                        <th>Location</th><th>Priority</th><th>Status</th><th>Added</th><th class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php foreach ($records as $r): ?>
                    <tr>
                        <td><?= (int)$r['id'] ?></td>
                        <td>
                            <div class="fw-semibold"><?= e($r['title']) ?></div>
                            <?php if ($r['description']): ?>
                                <div class="small text-muted"><?= e($r['description']) ?></div>
                            <?php endif; ?>
                        </td>
                        <td><?= e($r['category']) ?></td>
                        <td class="text-nowrap"><?= e(date('M d, Y', strtotime($r['event_date']))) ?></td>
                        <td class="text-nowrap"><?= $r['event_time'] ? e(date('g:i A', strtotime($r['event_time']))) : '—' ?></td>
                        <td><?= e($r['location'] ?: '—') ?></td>
                        <td><span class="badge text-bg-<?= e($priorityClass[$r['priority']] ?? 'secondary') ?>"><?= e($r['priority']) ?></span></td>
                        <td><span class="badge text-bg-<?= e($statusClass[$r['status']] ?? 'secondary') ?>"><?= e($r['status']) ?></span></td>
                        <td class="small text-muted text-nowrap"><?= e(date('M d, Y', strtotime($r['created_at']))) ?></td>
                        <td class="text-end text-nowrap">
                            <a href="edit.php?id=<?= (int)$r['id'] ?>" class="btn btn-sm btn-outline-primary">Edit</a>
                            <button type="button" class="btn btn-sm btn-outline-danger"
                                    data-bs-toggle="modal" data-bs-target="#deleteModal"
                                    data-id="<?= (int)$r['id'] ?>" data-title="<?= e($r['title']) ?>">Delete</button>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </div>
<?php endif; ?>

<!-- Delete confirmation. The id is sent by POST to delete.php. -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="post" action="delete.php" class="modal-content">
            <div class="modal-header">
                <h2 class="modal-title fs-5" id="deleteModalLabel">Confirm Delete</h2>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p class="mb-1">Are you sure you want to delete <strong id="deleteTitle"></strong>?</p>
                <p class="text-danger small mb-0">This action cannot be undone.</p>
                <input type="hidden" name="id" id="deleteId" value="">
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-danger">Delete</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var modal = document.getElementById('deleteModal');
    if (!modal) return;
    modal.addEventListener('show.bs.modal', function (event) {
        var btn = event.relatedTarget;
        document.getElementById('deleteId').value = btn.getAttribute('data-id');
        document.getElementById('deleteTitle').textContent = btn.getAttribute('data-title');
    });
});
</script>

<?php require 'includes/footer.php'; ?>
