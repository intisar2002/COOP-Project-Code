<?php
session_start();
if (!isset($_SESSION['user_email'])) {
    header("Location: index.php");
    exit();
}
require_once 'db.php';

$success_msg = '';
$error_msg = '';

// Handle Add Note
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_note'])) {
    $visit_id = intval($_POST['visit_id']);
    $note_text = trim($_POST['note_text']);
    $status = trim($_POST['status']);

    if (!empty($note_text) && $visit_id > 0) {
        try {
            $stmt = $conn->prepare("INSERT INTO notes (visit_id, note_text, status) VALUES (:visit_id, :note_text, :status)");
            $stmt->execute([
                ':visit_id' => $visit_id,
                ':note_text' => $note_text,
                ':status' => $status
            ]);
            $success_msg = "Note added successfully!";
        } catch (PDOException $e) {
            $error_msg = "Error adding note: " . $e->getMessage();
        }
    } else {
        $error_msg = "Please fill in all required fields.";
    }
}

// Handle Edit Note
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_note'])) {
    $note_id = intval($_POST['note_id']);
    $visit_id = intval($_POST['visit_id']);
    $note_text = trim($_POST['note_text']);
    $status = trim($_POST['status']);

    if (!empty($note_text) && $visit_id > 0 && $note_id > 0) {
        try {
            $stmt = $conn->prepare("UPDATE notes SET visit_id = :visit_id, note_text = :note_text, status = :status WHERE id = :id");
            $stmt->execute([
                ':visit_id' => $visit_id,
                ':note_text' => $note_text,
                ':status' => $status,
                ':id' => $note_id
            ]);
            $success_msg = "Note updated successfully!";
        } catch (PDOException $e) {
            $error_msg = "Error updating note: " . $e->getMessage();
        }
    } else {
        $error_msg = "Please fill in all required fields.";
    }
}

// Handle Delete Note
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_note'])) {
    $note_id = intval($_POST['note_id']);
    if ($note_id > 0) {
        try {
            $stmt = $conn->prepare("DELETE FROM notes WHERE id = :id");
            $stmt->execute([':id' => $note_id]);
            $success_msg = "Note deleted successfully!";
        } catch (PDOException $e) {
            $error_msg = "Error deleting note: " . $e->getMessage();
        }
    }
}

// Fetch all notes
$stmt = $conn->query("
    SELECT n.*, p.project_name 
    FROM notes n
    JOIN visits v ON n.visit_id = v.id
    JOIN projects p ON v.project_id = p.id
    ORDER BY n.created_at DESC
");
$notes = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch visits for dropdowns
$visits = $conn->query("
    SELECT v.id, p.project_name, v.visit_date 
    FROM visits v
    JOIN projects p ON v.project_id = p.id
    ORDER BY v.visit_date DESC
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notes - Field Visits Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background-color: rgba(15, 23, 42, 0.4); backdrop-filter: blur(4px); z-index: 1000; justify-content: center; align-items: center; }
        .modal-card { max-width: 600px; width: 90%; background: white; padding: 28px; border-radius: 16px; box-shadow: 0 10px 30px rgba(0,0,0,0.04); border: 1px solid #f1f5f9; }
        .modal-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px; }
        .modal-header h2 { font-size: 20px; font-weight: 700; color: #0f172a; margin: 0; }
        .modal-header .close-btn { background: none; border: none; font-size: 22px; color: #94a3b8; cursor: pointer; }
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; font-size: 14px; font-weight: 600; color: #334155; margin-bottom: 6px; }
        .form-group input, .form-group select, .form-group textarea { width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; font-family: 'Cairo', sans-serif; }
        .form-group textarea { min-height: 80px; resize: vertical; }
        .btn-primary { background: #0F3D66; color: white; border: none; padding: 10px 28px; border-radius: 8px; font-weight: 600; cursor: pointer; }
        .btn-secondary { background: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; padding: 10px 24px; border-radius: 8px; font-weight: 600; cursor: pointer; }
        .btn-delete-icon { color: #ef4444; background: none; border: none; cursor: pointer; font-size: 16px; }
        .btn-delete-icon:hover { color: #dc2626; }
        .btn-edit { color: #0F3D66; text-decoration: none; font-weight: 600; font-size: 13px; padding: 4px 12px; border-radius: 6px; background: none; border: none; cursor: pointer; }
        .btn-edit:hover { background: #eef2f6; }
        .success-alert { background: #d1fae5; color: #065f46; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; }
        .error-alert { background: #fef3c7; color: #b45309; padding: 12px 16px; border-radius: 8px; margin-bottom: 16px; }
        .table-wrapper { background: white; border-radius: 12px; padding: 20px 24px; border: 1px solid #e9edf4; box-shadow: 0 2px 8px rgba(0,0,0,0.04); overflow-x: auto; }
        .notes-table { width: 100%; border-collapse: collapse; font-size: 14px; }
        .notes-table th { padding: 14px 12px; color: #475569; font-weight: 700; border-bottom: 2px solid #e9edf4; text-align: center; }
        .notes-table td { padding: 14px 12px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; text-align: center; }
        .status-badge { padding: 4px 18px; border-radius: 30px; font-weight: 600; font-size: 12px; display: inline-block; }
        .status-badge.open { background: #fef3c7; color: #b45309; }
        .status-badge.closed { background: #d1fae5; color: #065f46; }
        .action-buttons { display: flex; gap: 8px; justify-content: center; align-items: center; }
        
        /* Search & Filter -   Projects */
        .search-card {
            background: white;
            border-radius: 12px;
            padding: 16px 20px;
            margin-bottom: 20px;
            border: 1px solid #e9edf4;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
        }
        .search-card .input-group {
            margin-bottom: 0;
            position: relative;
            width: 100%;
        }
        .search-card .input-group input,
        .search-card .input-group select {
            width: 100%;
            padding: 10px 14px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            font-size: 14px;
            color: #334155;
            outline: none;
            background-color: #f8fafc;
            font-family: 'Cairo', sans-serif;
        }
        .search-card .input-group input:focus,
        .search-card .input-group select:focus {
            border-color: #0F3D66;
            background: white;
            box-shadow: 0 0 0 3px rgba(15, 61, 102, 0.1);
        }
        .search-card .input-group input {
            padding-left: 40px;
        }
        .search-card .input-group .search-icon {
            position: absolute;
            left: 14px;
            top: 50%;
            transform: translateY(-50%);
            color: #94a3b8;
        }
    </style>
</head>
<body class="dashboard-body">
<div class="dashboard-container">
    <!-- Sidebar -->
    <aside class="sidebar">
        <div class="sidebar-top">
            <div class="sidebar-brand">
                <div class="brand-icon-shield"><i class="fa-solid fa-shield-halved"></i></div>
                <div class="brand-info">
                    <span class="brand-name">Eastern Province Municipality</span>
                    <span class="brand-sub">Field Visits System</span>
                </div>
            </div>
            <nav class="sidebar-menu">
                <a href="dashboard.php" class="menu-item"><i class="fa-solid fa-border-all"></i> Dashboard</a>
                <a href="projects.php" class="menu-item"><i class="fa-regular fa-folder"></i> Projects</a>
                <a href="visits.php" class="menu-item"><i class="fa-regular fa-calendar"></i> Field Visits</a>
                <a href="notes.php" class="menu-item active"><i class="fa-solid fa-triangle-exclamation"></i> Non-Conformance Notes</a>
                <a href="reports.php" class="menu-item"><i class="fa-regular fa-file-lines"></i> Reports</a>
            </nav>
        </div>
        <div class="sidebar-footer">
            <div class="user-profile-info">
                <span class="profile-label">Logged in as</span>
                <span class="profile-email"><?php echo htmlspecialchars($_SESSION['user_email']); ?></span>
            </div>
            <a href="logout.php" class="logout-btn"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a>
        </div>
    </aside>

    <!-- Main Content -->
    <main class="main-dashboard-content">
        <header style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
            <div>
                <h1 style="font-size: 24px; font-weight: 700; color: #0b2b4a;">Technical Notes</h1>
                <p style="color: #64748b;">Manage all notes from field visits</p>
            </div>
            <button class="submit-btn" onclick="openAddModal()" style="width: auto; margin-top: 0; padding: 10px 20px; display: inline-flex; align-items: center; gap: 8px;">
                <i class="fa-solid fa-plus"></i> Add Note
            </button>
        </header>

        <?php if ($success_msg): ?>
            <div class="success-alert"><i class="fa-solid fa-circle-check"></i> <?php echo $success_msg; ?></div>
        <?php endif; ?>
        <?php if ($error_msg): ?>
            <div class="error-alert"><i class="fa-solid fa-triangle-exclamation"></i> <?php echo $error_msg; ?></div>
        <?php endif; ?>

        <!-- Search & Filter -->
        <section class="search-card">
            <div style="display: flex; flex-direction: column; gap: 12px;">
                <div class="input-group">
                    <input type="text" id="notesSearch" onkeyup="filterNotes()" placeholder="Search by project, note, or status...">
                    <i class="fa-solid fa-magnifying-glass search-icon"></i>
                </div>
                <div class="input-group" style="width: 200px;">
                    <select id="statusFilter" onchange="filterNotes()">
                        <option value="all">All Statuses</option>
                        <option value="open">Open</option>
                        <option value="closed">Closed</option>
                    </select>
                </div>
            </div>
        </section>

        <div class="table-wrapper">
            <?php if (count($notes) > 0): ?>
            <table class="notes-table" id="notesTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Project</th>
                        <th>Note</th>
                        <th>Status</th>
                        <th>Date</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $counter = 1; foreach ($notes as $note): ?>
                    <tr>
                        <td><?php echo $counter++; ?></td>
                        <td style="text-align: left; font-weight: 600;"><?php echo htmlspecialchars($note['project_name']); ?></td>
                        <td style="text-align: left;"><?php echo htmlspecialchars($note['note_text']); ?></td>
                        <td><span class="status-badge <?php echo $note['status'] == 'open' ? 'open' : 'closed'; ?>"><?php echo $note['status']; ?></span></td>
                        <td><?php echo date('Y-m-d', strtotime($note['created_at'])); ?></td>
                        <td>
                            <div class="action-buttons">
                                <button class="btn-edit" onclick='openEditModal(<?php echo json_encode($note); ?>)'><i class="fa-regular fa-pen-to-square"></i></button>
                                <button class="btn-delete-icon" onclick="confirmDelete(<?php echo $note['id']; ?>)"><i class="fa-regular fa-trash-can"></i></button>
                            </div>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
            <?php else: ?>
            <div style="padding: 50px 20px; text-align: center; color: #94a3b8;">
                <i class="fa-regular fa-note-sticky" style="font-size: 48px; margin-bottom: 12px; opacity: 0.5;"></i>
                <p style="margin: 0; font-size: 15px; font-weight: 600; color: #64748b;">No notes found. Click "Add Note" to create one.</p>
            </div>
            <?php endif; ?>
        </div>
    </main>
</div>

<!-- ADD MODAL -->
<div id="addModal" class="modal">
    <div class="modal-card">
        <div class="modal-header">
            <h2><i class="fa-solid fa-plus"></i> Add Note</h2>
            <button class="close-btn" onclick="closeAddModal()">&times;</button>
        </div>
        <form method="POST">
            <div class="form-group">
                <label>Select Visit</label>
                <select name="visit_id" required>
                    <option value="">-- Choose a visit --</option>
                    <?php foreach ($visits as $visit): ?>
                        <option value="<?php echo $visit['id']; ?>"><?php echo htmlspecialchars($visit['project_name']); ?> (<?php echo $visit['visit_date']; ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Note Text</label>
                <textarea name="note_text" required placeholder="Write your note here..."></textarea>
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="status">
                    <option value="open">Open</option>
                    <option value="closed">Closed</option>
                </select>
            </div>
            <div style="display: flex; gap: 12px; margin-top: 8px;">
                <button type="button" class="btn-secondary" onclick="closeAddModal()">Cancel</button>
                <button type="submit" name="add_note" class="btn-primary">Save Note</button>
            </div>
        </form>
    </div>
</div>

<!-- EDIT MODAL -->
<div id="editModal" class="modal">
    <div class="modal-card">
        <div class="modal-header">
            <h2><i class="fa-regular fa-pen-to-square"></i> Edit Note</h2>
            <button class="close-btn" onclick="closeEditModal()">&times;</button>
        </div>
        <form method="POST">
            <input type="hidden" name="note_id" id="edit_note_id">
            <div class="form-group">
                <label>Select Visit</label>
                <select name="visit_id" id="edit_visit_id" required>
                    <?php foreach ($visits as $visit): ?>
                        <option value="<?php echo $visit['id']; ?>"><?php echo htmlspecialchars($visit['project_name']); ?> (<?php echo $visit['visit_date']; ?>)</option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div class="form-group">
                <label>Note Text</label>
                <textarea name="note_text" id="edit_note_text" required></textarea>
            </div>
            <div class="form-group">
                <label>Status</label>
                <select name="status" id="edit_status">
                    <option value="open">Open</option>
                    <option value="closed">Closed</option>
                </select>
            </div>
            <div style="display: flex; gap: 12px; margin-top: 8px;">
                <button type="button" class="btn-secondary" onclick="closeEditModal()">Cancel</button>
                <button type="submit" name="edit_note" class="btn-primary">Update Note</button>
            </div>
        </form>
    </div>
</div>

<!-- DELETE FORM -->
<form id="deleteForm" method="POST" style="display: none;">
    <input type="hidden" name="note_id" id="delete_note_id">
    <input type="hidden" name="delete_note" value="1">
</form>

<script>
    function openAddModal() {
        document.getElementById('addModal').style.display = 'flex';
    }
    function closeAddModal() {
        document.getElementById('addModal').style.display = 'none';
    }
    function openEditModal(note) {
        document.getElementById('edit_note_id').value = note.id;
        document.getElementById('edit_visit_id').value = note.visit_id;
        document.getElementById('edit_note_text').value = note.note_text;
        document.getElementById('edit_status').value = note.status;
        document.getElementById('editModal').style.display = 'flex';
    }
    function closeEditModal() {
        document.getElementById('editModal').style.display = 'none';
    }
    function confirmDelete(id) {
        if (confirm("Are you sure you want to delete this note?")) {
            document.getElementById('delete_note_id').value = id;
            document.getElementById('deleteForm').submit();
        }
    }

    function filterNotes() {
        let input = document.getElementById('notesSearch').value.toLowerCase();
        let selectedStatus = document.getElementById('statusFilter').value.toLowerCase();
        let rows = document.querySelectorAll('#notesTable tbody tr');

        rows.forEach(row => {
            let text = row.innerText.toLowerCase();
            let statusBadge = row.querySelector('.status-badge');
            let statusText = statusBadge ? statusBadge.innerText.toLowerCase().trim() : '';

            let matchesSearch = text.includes(input);
            let matchesStatus = (selectedStatus === 'all') || statusText.includes(selectedStatus);

            row.style.display = (matchesSearch && matchesStatus) ? '' : 'none';
        });
    }
</script>

</body>
</html>
