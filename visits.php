<?php
session_start();
if (!isset($_SESSION['user_email'])) {
    header("Location: index.php");
    exit();
}
require_once 'db.php';

$user_email = $_SESSION['user_email'];
$success_msg = '';
$error_msg = '';

// Handle Add Visit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_visit'])) {
    $project_id = intval($_POST['project_id']);
    $user_id = intval($_POST['user_id']);
    $visit_date = $_POST['visit_date'];
    $priority = trim($_POST['priority']);
    $notes = trim($_POST['notes']);

    if ($project_id > 0 && $user_id > 0 && !empty($visit_date)) {
        try {
            $stmt = $conn->prepare("INSERT INTO visits (project_id, user_id, visit_date, priority, notes) 
                                    VALUES (:project_id, :user_id, :visit_date, :priority, :notes)");
            $stmt->execute([
                ':project_id' => $project_id,
                ':user_id' => $user_id,
                ':visit_date' => $visit_date,
                ':priority' => $priority,
                ':notes' => $notes
            ]);
            $success_msg = "Visit added successfully!";
        } catch (PDOException $e) {
            $error_msg = "Error adding visit: " . $e->getMessage();
        }
    } else {
        $error_msg = "Please fill in all required fields.";
    }
}

// Handle Edit Visit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_visit'])) {
    $visit_id = intval($_POST['visit_id']);
    $project_id = intval($_POST['project_id']);
    $user_id = intval($_POST['user_id']);
    $visit_date = $_POST['visit_date'];
    $priority = trim($_POST['priority']);
    $notes = trim($_POST['notes']);

    if ($visit_id > 0 && $project_id > 0 && $user_id > 0 && !empty($visit_date)) {
        try {
            $stmt = $conn->prepare("UPDATE visits SET 
                project_id = :project_id, 
                user_id = :user_id, 
                visit_date = :visit_date, 
                priority = :priority, 
                notes = :notes 
                WHERE id = :id");
            $stmt->execute([
                ':project_id' => $project_id,
                ':user_id' => $user_id,
                ':visit_date' => $visit_date,
                ':priority' => $priority,
                ':notes' => $notes,
                ':id' => $visit_id
            ]);
            $success_msg = "Visit updated successfully!";
        } catch (PDOException $e) {
            $error_msg = "Error updating visit: " . $e->getMessage();
        }
    } else {
        $error_msg = "Please fill in all required fields.";
    }
}

// Handle Delete Visit
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_visit'])) {
    $visit_id = intval($_POST['visit_id']);
    if ($visit_id > 0) {
        try {
            $stmt = $conn->prepare("DELETE FROM visits WHERE id = :id");
            $stmt->execute([':id' => $visit_id]);
            $success_msg = "Visit deleted successfully!";
        } catch (PDOException $e) {
            $error_msg = "Error deleting visit: " . $e->getMessage();
        }
    }
}

// Fetch all visits with project and user names
$stmt = $conn->query("
    SELECT v.*, p.project_name, u.fullname as engineer_name 
    FROM visits v
    JOIN projects p ON v.project_id = p.id
    JOIN users u ON v.user_id = u.id
    ORDER BY v.visit_date DESC
");
$visits = $stmt->fetchAll(PDO::FETCH_ASSOC);

// Fetch projects and users for dropdowns
$projects = $conn->query("SELECT id, project_name FROM projects ORDER BY project_name")->fetchAll(PDO::FETCH_ASSOC);
$users = $conn->query("SELECT id, fullname, email FROM users ORDER BY fullname")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Visits - Field Visits Management</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
</head>
<body class="dashboard-body">

    <div class="dashboard-container">
        
        <!-- Sidebar Navigation -->
        <aside class="sidebar">
            <div class="sidebar-top">
                <div class="sidebar-brand">
                    <div class="brand-icon-shield">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <div class="brand-info">
                        <span class="brand-name">Eastern Province Municipality</span>
                        <span class="brand-sub">Field Visits System</span>
                    </div>
                </div>

                <nav class="sidebar-menu">
                    <a href="dashboard.php" class="menu-item">
                        <i class="fa-solid fa-border-all"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="projects.php" class="menu-item">
                        <i class="fa-regular fa-folder"></i>
                        <span>Projects</span>
                    </a>
                    <a href="visits.php" class="menu-item active">
                        <i class="fa-regular fa-calendar"></i>
                        <span>Field Visits</span>
                    </a>
                    <a href="notes.php" class="menu-item">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        <span>Non-Conformance Notes</span>
                    </a>
                    <a href="reports.php" class="menu-item">
                        <i class="fa-regular fa-file-lines"></i>
                        <span>Reports</span>
                    </a>
                </nav>
            </div>

            <div class="sidebar-footer">
                <div class="user-profile-info">
                    <span class="profile-label">Logged in as</span>
                    <span class="profile-email"><?php echo htmlspecialchars($user_email); ?></span>
                </div>
                <a href="logout.php" class="logout-btn">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                    <span>Logout</span>
                </a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-dashboard-content">
            
            <!-- Header -->
            <header class="dashboard-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                <div>
                    <h1>Field Visits</h1>
                    <p style="margin: 0; color: #64748b;">Manage all field visits to projects</p>
                </div>
                <button class="submit-btn" onclick="openAddModal()" style="width: auto; margin-top: 0; padding: 10px 20px; display: inline-flex; align-items: center; gap: 8px; white-space: nowrap;">
                    <i class="fa-solid fa-plus"></i>
                    <span>Add Visit</span>
                </button>
            </header>

            <!-- Alerts -->
            <?php if (!empty($success_msg)): ?>
                <div class="success-alert" style="margin-bottom: 16px;"><i class="fa-solid fa-circle-check"></i> <?php echo $success_msg; ?></div>
            <?php endif; ?>
            <?php if (!empty($error_msg)): ?>
                <div class="error-alert" style="margin-bottom: 16px;"><i class="fa-solid fa-triangle-exclamation"></i> <?php echo $error_msg; ?></div>
            <?php endif; ?>

            <!-- Search & Filter -->
            <section class="chart-card" style="margin-bottom: 20px; padding: 16px 20px;">
                <div style="display: flex; flex-direction: column; gap: 12px;">
                    <div class="input-group" style="margin-bottom: 0; position: relative; width: 100%;">
                        <input type="text" id="visitSearch" onkeyup="filterVisits()" placeholder="Search by project, engineer, or notes..." style="padding-left: 40px; text-align: left; width: 100%;">
                        <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94a3b8;"></i>
                    </div>
                    <div class="input-group" style="width: 200px; margin-bottom: 0;">
                        <select id="priorityFilter" onchange="filterVisits()" style="width: 100%; padding: 10px 14px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 14px; color: #334155; outline: none; background-color: #f8fafc; font-family: 'Cairo', sans-serif;">
                            <option value="all">All Priorities</option>
                            <option value="عالية">High</option>
                            <option value="متوسطة">Medium</option>
                            <option value="منخفضة">Low</option>
                        </select>
                    </div>
                </div>
            </section>

            <!-- Visits Table -->
            <section class="upcoming-visits-card">
                <?php if (!empty($visits)): ?>
                    <div style="overflow-x: auto;">
                        <table id="visitsTable" style="width: 100%; border-collapse: collapse; text-align: left; font-size: 14px;">
                            <thead>
                                <tr style="border-bottom: 2px solid #f1f5f9; color: #64748b; height: 45px;">
                                    <th style="padding: 12px 10px;">#</th>
                                    <th style="padding: 12px 10px;">Project</th>
                                    <th style="padding: 12px 10px;">Engineer</th>
                                    <th style="padding: 12px 10px;">Visit Date</th>
                                    <th style="padding: 12px 10px;">Priority</th>
                                    <th style="padding: 12px 10px;">Notes</th>
                                    <th style="padding: 12px 10px; text-align: center;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php $counter = 1; foreach ($visits as $visit): ?>
                                    <tr style="border-bottom: 1px solid #f8fafc; height: 55px;">
                                        <td style="padding: 10px; font-weight: 700; color: #0f172a;">
                                            <?php echo $counter++; ?>
                                        </td>
                                        <td style="padding: 10px; font-weight: 600; color: #0f172a;">
                                            <?php echo htmlspecialchars($visit['project_name']); ?>
                                        </td>
                                        <td style="padding: 10px; color: #475569;">
                                            <?php echo htmlspecialchars($visit['engineer_name']); ?>
                                        </td>
                                        <td style="padding: 10px; color: #475569;">
                                            <?php echo htmlspecialchars($visit['visit_date']); ?>
                                        </td>
                                        <td style="padding: 10px;">
                                            <?php
                                            $priority = $visit['priority'];
                                            if ($priority == 'عالية') {
                                                $bg = '#fecaca';
                                                $color = '#b91c1c';
                                            } elseif ($priority == 'متوسطة') {
                                                $bg = '#fed7aa';
                                                $color = '#b45309';
                                            } else {
                                                $bg = '#d1fae5';
                                                $color = '#065f46';
                                            }
                                            ?>
                                            <span class="priority-badge" style="padding: 4px 12px; border-radius: 20px; font-weight: 600; font-size: 13px; display: inline-block; background: <?php echo $bg; ?>; color: <?php echo $color; ?>;">
                                                <?php echo htmlspecialchars($priority); ?>
                                            </span>
                                        </td>
                                        <td style="padding: 10px; color: #475569; max-width: 300px; word-wrap: break-word;">
                                            <?php echo htmlspecialchars($visit['notes']); ?>
                                        </td>
                                        <td style="padding: 10px; text-align: center;">
                                            <button type="button" onclick='openEditModal(<?php echo json_encode($visit); ?>)' style="background: none; border: none; color: #0263b5; cursor: pointer; margin-right: 8px;">
                                                <i class="fa-regular fa-pen-to-square"></i>
                                            </button>
                                            <button type="button" onclick="confirmDelete(<?php echo $visit['id']; ?>)" style="background: none; border: none; color: #ef4444; cursor: pointer;">
                                                <i class="fa-regular fa-trash-can"></i>
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div style="padding: 50px 20px; text-align: center; color: #94a3b8;">
                        <i class="fa-regular fa-calendar" style="font-size: 48px; margin-bottom: 12px; opacity: 0.5;"></i>
                        <p style="margin: 0; font-size: 15px; font-weight: 600; color: #64748b;">No visits found</p>
                    </div>
                <?php endif; ?>
            </section>

        </main>

    </div>

    <!-- Add Visit Modal -->
    <div id="addModal" style="display: none; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background-color: rgba(15, 23, 42, 0.4); backdrop-filter: blur(4px); z-index: 1000; justify-content: center; align-items: center;">
        <div class="form-card" style="max-width: 600px; width: 90%; position: relative; padding: 28px;">
            <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                <h2 style="font-size: 20px; font-weight: 700; color: #0f172a; margin: 0;">Add New Visit</h2>
                <button type="button" onclick="closeAddModal()" style="background: none; border: none; font-size: 22px; color: #94a3b8; cursor: pointer;">&times;</button>
            </div>

            <form action="visits.php" method="POST">
                <div class="input-group" style="margin-bottom: 18px;">
                    <label style="display: block; font-size: 14px; font-weight: 600; color: #334155; margin-bottom: 6px;">Project *</label>
                    <select name="project_id" required style="width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; color: #334155;">
                        <option value="">-- Select Project --</option>
                        <?php foreach ($projects as $project): ?>
                            <option value="<?php echo $project['id']; ?>"><?php echo htmlspecialchars($project['project_name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="input-group" style="margin-bottom: 18px;">
                    <label style="display: block; font-size: 14px; font-weight: 600; color: #334155; margin-bottom: 6px;">Engineer *</label>
                    <select name="user_id" required style="width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; color: #334155;">
                        <option value="">-- Select Engineer --</option>
                        <?php foreach ($users as $user): ?>
                            <option value="<?php echo $user['id']; ?>"><?php echo htmlspecialchars($user['fullname']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="input-group" style="margin-bottom: 18px;">
                    <label style="display: block; font-size: 14px; font-weight: 600; color: #334155; margin-bottom: 6px;">Visit Date *</label>
                    <input type="date" name="visit_date" required style="width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px;">
                </div>

                <div class="input-group" style="margin-bottom: 18px;">
                    <label style="display: block; font-size: 14px; font-weight: 600; color: #334155; margin-bottom: 6px;">Priority</label>
                    <select name="priority" style="width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; color: #334155;">
                        <option value="عالية">High</option>
                        <option value="متوسطة" selected>Medium</option>
                        <option value="منخفضة">Low</option>
                    </select>
                </div>

                <div class="input-group" style="margin-bottom: 24px;">
                    <label style="display: block; font-size: 14px; font-weight: 600; color: #334155; margin-bottom: 6px;">Notes</label>
                    <textarea name="notes" placeholder="Enter visit notes..." style="width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; min-height: 80px; resize: vertical; font-family: 'Cairo', sans-serif;"></textarea>
                </div>

                <div style="display: flex; gap: 12px;">
                    <button type="submit" name="add_visit" class="submit-btn" style="width: auto; padding: 10px 28px;">Save</button>
                    <button type="button" onclick="closeAddModal()" class="submit-btn" style="width: auto; padding: 10px 24px; background-color: #f1f5f9; color: #475569; border: 1px solid #cbd5e1;">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Visit Modal -->
    <div id="editModal" style="display: none; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background-color: rgba(15, 23, 42, 0.4); backdrop-filter: blur(4px); z-index: 1000; justify-content: center; align-items: center;">
        <div class="form-card" style="max-width: 600px; width: 90%; position: relative; padding: 28px;">
            <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                <h2 style="font-size: 20px; font-weight: 700; color: #0f172a; margin: 0;">Edit Visit</h2>
                <button type="button" onclick="closeEditModal()" style="background: none; border: none; font-size: 22px; color: #94a3b8; cursor: pointer;">&times;</button>
            </div>

            <form action="visits.php" method="POST">
                <input type="hidden" name="visit_id" id="edit_visit_id">

                <div class="input-group" style="margin-bottom: 18px;">
                    <label style="display: block; font-size: 14px; font-weight: 600; color: #334155; margin-bottom: 6px;">Project *</label>
                    <select name="project_id" id="edit_project_id" required style="width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; color: #334155;">
                        <?php foreach ($projects as $project): ?>
                            <option value="<?php echo $project['id']; ?>"><?php echo htmlspecialchars($project['project_name']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="input-group" style="margin-bottom: 18px;">
                    <label style="display: block; font-size: 14px; font-weight: 600; color: #334155; margin-bottom: 6px;">Engineer *</label>
                    <select name="user_id" id="edit_user_id" required style="width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; color: #334155;">
                        <?php foreach ($users as $user): ?>
                            <option value="<?php echo $user['id']; ?>"><?php echo htmlspecialchars($user['fullname']); ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="input-group" style="margin-bottom: 18px;">
                    <label style="display: block; font-size: 14px; font-weight: 600; color: #334155; margin-bottom: 6px;">Visit Date *</label>
                    <input type="date" name="visit_date" id="edit_visit_date" required style="width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px;">
                </div>

                <div class="input-group" style="margin-bottom: 18px;">
                    <label style="display: block; font-size: 14px; font-weight: 600; color: #334155; margin-bottom: 6px;">Priority</label>
                    <select name="priority" id="edit_priority" style="width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; color: #334155;">
                        <option value="عالية">High</option>
                        <option value="متوسطة">Medium</option>
                        <option value="منخفضة">Low</option>
                    </select>
                </div>

                <div class="input-group" style="margin-bottom: 24px;">
                    <label style="display: block; font-size: 14px; font-weight: 600; color: #334155; margin-bottom: 6px;">Notes</label>
                    <textarea name="notes" id="edit_notes" placeholder="Enter visit notes..." style="width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; min-height: 80px; resize: vertical; font-family: 'Cairo', sans-serif;"></textarea>
                </div>

                <div style="display: flex; gap: 12px;">
                    <button type="submit" name="edit_visit" class="submit-btn" style="width: auto; padding: 10px 28px;">Update</button>
                    <button type="button" onclick="closeEditModal()" class="submit-btn" style="width: auto; padding: 10px 24px; background-color: #f1f5f9; color: #475569; border: 1px solid #cbd5e1;">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Form (Hidden) -->
    <form id="deleteForm" action="visits.php" method="POST" style="display: none;">
        <input type="hidden" name="visit_id" id="delete_visit_id">
        <input type="hidden" name="delete_visit" value="1">
    </form>

    <!-- JavaScript Actions -->
    <script>
        function openAddModal() {
            document.getElementById('addModal').style.display = 'flex';
        }

        function closeAddModal() {
            document.getElementById('addModal').style.display = 'none';
        }

        function openEditModal(visit) {
            document.getElementById('edit_visit_id').value = visit.id;
            document.getElementById('edit_project_id').value = visit.project_id;
            document.getElementById('edit_user_id').value = visit.user_id;
            document.getElementById('edit_visit_date').value = visit.visit_date;
            document.getElementById('edit_priority').value = visit.priority;
            document.getElementById('edit_notes').value = visit.notes || '';
            
            document.getElementById('editModal').style.display = 'flex';
        }

        function closeEditModal() {
            document.getElementById('editModal').style.display = 'none';
        }

        function confirmDelete(id) {
            if (confirm("Are you sure you want to delete this visit?")) {
                document.getElementById('delete_visit_id').value = id;
                document.getElementById('deleteForm').submit();
            }
        }

        function filterVisits() {
            let input = document.getElementById('visitSearch').value.toLowerCase();
            let selectedPriority = document.getElementById('priorityFilter').value;
            let rows = document.querySelectorAll('#visitsTable tbody tr');

            rows.forEach(row => {
                let text = row.innerText.toLowerCase();
                let priorityBadge = row.querySelector('.priority-badge');
                let priorityText = priorityBadge ? priorityBadge.innerText.trim() : '';

                let matchesSearch = text.includes(input);
                let matchesPriority = (selectedPriority === 'all') || priorityText === selectedPriority;

                row.style.display = (matchesSearch && matchesPriority) ? '' : 'none';
            });
        }
    </script>

</body>
</html> 