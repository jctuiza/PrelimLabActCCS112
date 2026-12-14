<?php
/** delete.php (MEMBER B - DELETE) */
require_once 'db.php';

// Deleting is only allowed through POST (never through a plain GET link).
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    $_SESSION['flash'] = ['type' => 'warning', 'msg' => 'Records can only be deleted from the records page.'];
    header('Location: index.php');
    exit;
}

// Never trust the id: validate it on the server.
$id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);

if ($id === false || $id === null) {
    $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'Invalid record id. Nothing was deleted.'];
    header('Location: index.php');
    exit;
}

try {
    // Verify the record exists before deleting.
    $stmt = $pdo->prepare('SELECT title FROM tasks_events WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $record = $stmt->fetch();

    if (!$record) {
        $_SESSION['flash'] = ['type' => 'warning', 'msg' => 'Record not found. It may have already been deleted.'];
    } else {
        // Delete only the selected record: prepared statement, primary key in WHERE.
        $del = $pdo->prepare('DELETE FROM tasks_events WHERE id = :id');
        $del->execute([':id' => $id]);

        $_SESSION['flash'] = ['type' => 'success', 'msg' => 'Entry "' . $record['title'] . '" was deleted successfully.'];
    }
} catch (PDOException $ex) {
    $_SESSION['flash'] = ['type' => 'danger', 'msg' => 'Could not delete the record. Please try again.'];
}

header('Location: index.php');
exit;
