<?php
session_start();

if (!isset($_SESSION['user_email'])) {
    header("Location: index.php");
    exit();
}

$user_email = $_SESSION['user_email'];

require_once 'db.php';

$success_msg = '';
$error_msg = '';

// Handle Delete Project
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_project'])) {
    $delete_id = intval($_POST['project_id']);
    try {
        $stmt = $conn->prepare("DELETE FROM projects WHERE id = :id");
        $stmt->execute([':id' => $delete_id]);
        $success_msg = "Project deleted successfully!";
    } catch (PDOException $e) {
        $error_msg = "Error deleting project: " . $e->getMessage();
    }
}

// Handle Add New Project
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_project'])) {
    $project_name         = trim($_POST['project_name']);
    $contracting_company   = trim($_POST['contracting_company']);
    $responsible_engineer = trim($_POST['responsible_engineer']);
    $cost                 = !empty($_POST['cost']) ? $_POST['cost'] : 0;
    $status               = trim($_POST['status']);
    $start_date           = !empty($_POST['start_date']) ? $_POST['start_date'] : NULL;
    $end_date             = !empty($_POST['end_date']) ? $_POST['end_date'] : NULL;

    if (!empty($project_name)) {
        try {
            $stmt = $conn->prepare("INSERT INTO projects 
                (project_name, supervisor, contractor, cost, status, start_date, end_date) 
                VALUES (:pname, :eng, :contractor, :cost, :stat, :sdate, :edate)");
            
            $stmt->execute([
                ':pname'      => $project_name,
                ':eng'        => $responsible_engineer,
                ':contractor' => $contracting_company,
                ':cost'       => $cost,
                ':stat'       => $status,
                ':sdate'      => $start_date,
                ':edate'      => $end_date
            ]);
            $success_msg = "Project added successfully!";
        } catch (PDOException $e) {
            $error_msg = "Error adding project: " . $e->getMessage();
        }
    } else {
        $error_msg = "Please enter the project name.";
    }
}

// Handle Update Project
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['edit_project'])) {
    $project_id           = intval($_POST['project_id']);
    $project_name         = trim($_POST['project_name']);
    $contracting_company   = trim($_POST['contracting_company']);
    $responsible_engineer = trim($_POST['responsible_engineer']);
    $cost                 = !empty($_POST['cost']) ? $_POST['cost'] : 0;
    $status               = trim($_POST['status']);
    $start_date           = !empty($_POST['start_date']) ? $_POST['start_date'] : NULL;
    $end_date             = !empty($_POST['end_date']) ? $_POST['end_date'] : NULL;

    if (!empty($project_name)) {
        try {
            $stmt = $conn->prepare("UPDATE projects SET 
                project_name = :pname, 
                supervisor = :eng, 
                contractor = :contractor, 
                cost = :cost, 
                status = :stat, 
                start_date = :sdate, 
                end_date = :edate 
                WHERE id = :id");
            
            $stmt->execute([
                ':pname'      => $project_name,
                ':eng'        => $responsible_engineer,
                ':contractor' => $contracting_company,
                ':cost'       => $cost,
                ':stat'       => $status,
                ':sdate'      => $start_date,
                ':edate'      => $end_date,
                ':id'         => $project_id
            ]);
            $success_msg = "Project updated successfully!";
        } catch (PDOException $e) {
            $error_msg = "Error updating project: " . $e->getMessage();
        }
    } else {
        $error_msg = "Please enter the project name.";
    }
}

// Fetch all projects
try {
    $stmt = $conn->query("SELECT * FROM projects ORDER BY id DESC");
    $projects = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    $projects = [];
}
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Projects - Field Visits System</title>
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
                    <a href="projects.php" class="menu-item active">
                        <i class="fa-regular fa-folder"></i>
                        <span>Projects</span>
                    </a>
                    <a href="visits.php" class="menu-item">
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
                    <h1>Projects</h1>
                    <p style="margin: 0; color: #64748b;">Manage construction and field projects</p>
                </div>
                <button class="submit-btn" onclick="openAddModal()" style="width: auto; margin-top: 0; padding: 10px 20px; display: inline-flex; align-items: center; gap: 8px; white-space: nowrap;">
                    <i class="fa-solid fa-plus"></i>
                    <span>Add New Project</span>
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
                        <input type="text" id="projectSearch" onkeyup="filterProjects()" placeholder="Search project name, contractor, or engineer..." style="padding-left: 40px; text-align: left; width: 100%;">
                        <i class="fa-solid fa-magnifying-glass" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: #94a3b8;"></i>
                    </div>
                    <div class="input-group" style="width: 200px; margin-bottom: 0;">
                        <select id="statusFilter" onchange="filterProjects()" style="width: 100%; padding: 10px 14px; border: 1px solid #e2e8f0; border-radius: 8px; font-size: 14px; color: #334155; outline: none; background-color: #f8fafc; font-family: 'Cairo', sans-serif;">
                            <option value="all">All Statuses</option>
                            <option value="قيد التخطيط">Planning / قيد التخطيط</option>
                            <option value="قيد التنفيذ">In Progress / قيد التنفيذ</option>
                            <option value="مكتمل">Completed / مكتمل</option>
                        </select>
                    </div>
                </div>
            </section>

            <!-- Projects Table -->
            <section class="upcoming-visits-card">
                <?php if (!empty($projects)): ?>
                    <div style="overflow-x: auto;">
                        <table id="projectsTable" style="width: 100%; border-collapse: collapse; text-align: left; font-size: 14px;">
                            <thead>
                                <tr style="border-bottom: 2px solid #f1f5f9; color: #64748b; height: 45px;">
                                    <th style="padding: 12px 10px;">Project Name</th>
                                    <th style="padding: 12px 10px;">Contractor</th>
                                    <th style="padding: 12px 10px;">Responsible Engineer</th>
                                    <th style="padding: 12px 10px;">Cost (SAR)</th>
                                    <th style="padding: 12px 10px;">Status</th>
                                    <th style="padding: 12px 10px;">Start Date</th>
                                    <th style="padding: 12px 10px;">End Date</th>
                                    <th style="padding: 12px 10px; text-align: center;">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($projects as $project): 
                                    $st = $project['status'] ?? 'قيد التنفيذ';
                                    if ($st == 'قيد التخطيط') $display = 'Planning';
                                    elseif ($st == 'قيد التنفيذ') $display = 'In Progress';
                                    elseif ($st == 'مكتمل') $display = 'Completed';
                                    else $display = $st;
                                ?>
                                    <tr style="border-bottom: 1px solid #f8fafc; height: 55px;">
                                        <td style="padding: 10px; font-weight: 700; color: #0f172a;">
                                            <?php echo htmlspecialchars($project['project_name']); ?>
                                        </td>
                                        <td style="padding: 10px; color: #475569;">
                                            <?php echo htmlspecialchars($project['contractor'] ?? '-'); ?>
                                        </td>
                                        <td style="padding: 10px; color: #475569;">
                                            <?php echo htmlspecialchars($project['supervisor'] ?? '-'); ?>
                                        </td>
                                        <td style="padding: 10px; color: #0f172a; font-weight: 600;">
                                            <?php echo number_format($project['cost'] ?? 0, 2); ?>
                                        </td>
                                        <td style="padding: 10px;">
                                            <span class="indicator-item status-badge" style="padding: 4px 12px; border-radius: 20px; width: fit-content; font-size: 13px;">
                                                <?php echo htmlspecialchars($display); ?>
                                            </span>
                                        </td>
                                        <td style="padding: 10px; color: #64748b;">
                                            <?php echo htmlspecialchars($project['start_date'] ?? '-'); ?>
                                        </td>
                                        <td style="padding: 10px; color: #64748b;">
                                            <?php echo htmlspecialchars($project['end_date'] ?? '-'); ?>
                                        </td>
                                        <td style="padding: 10px; text-align: center;">
                                            <button type="button" onclick='openEditModal(<?php echo json_encode($project); ?>)' style="background: none; border: none; color: #0263b5; cursor: pointer; margin-right: 8px;">
                                                <i class="fa-regular fa-pen-to-square"></i>
                                            </button>
                                            <button type="button" onclick="confirmDelete(<?php echo $project['id']; ?>)" style="background: none; border: none; color: #ef4444; cursor: pointer;">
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
                        <i class="fa-solid fa-building-user" style="font-size: 48px; margin-bottom: 12px; opacity: 0.5;"></i>
                        <p style="margin: 0; font-size: 15px; font-weight: 600; color: #64748b;">No projects found</p>
                    </div>
                <?php endif; ?>
            </section>

        </main>

    </div>

    <!-- Add Project Modal -->
    <div id="addProjectModal" style="display: none; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background-color: rgba(15, 23, 42, 0.4); backdrop-filter: blur(4px); z-index: 1000; justify-content: center; align-items: center;">
        <div class="form-card" style="max-width: 600px; width: 90%; position: relative; padding: 28px;">
            <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                <h2 style="font-size: 20px; font-weight: 700; color: #0f172a; margin: 0;">Add New Project</h2>
                <button type="button" onclick="closeAddModal()" style="background: none; border: none; font-size: 22px; color: #94a3b8; cursor: pointer;">&times;</button>
            </div>

            <form action="projects.php" method="POST">
                <div class="input-group" style="margin-bottom: 18px;">
                    <label style="display: block; font-size: 14px; font-weight: 600; color: #334155; margin-bottom: 6px;">Project Name *</label>
                    <input type="text" name="project_name" required placeholder="أدخل اسم المشروع" style="width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px;">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 18px;">
                    <div class="input-group" style="margin-bottom: 0;">
                        <label style="display: block; font-size: 14px; font-weight: 600; color: #334155; margin-bottom: 6px;">Contracting Company</label>
                        <input type="text" name="contracting_company" placeholder="أدخل الشركة المقاولة" style="width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px;">
                    </div>
                    <div class="input-group" style="margin-bottom: 0;">
                        <label style="display: block; font-size: 14px; font-weight: 600; color: #334155; margin-bottom: 6px;">Responsible Engineer</label>
                        <input type="text" name="responsible_engineer" placeholder="أدخل اسم المهندس المسؤول" style="width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px;">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 18px;">
                    <div class="input-group" style="margin-bottom: 0;">
                        <label style="display: block; font-size: 14px; font-weight: 600; color: #334155; margin-bottom: 6px;">Cost (SAR)</label>
                        <input type="number" step="0.01" name="cost" value="0" style="width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px;">
                    </div>
                    <div class="input-group" style="margin-bottom: 0;">
                        <label style="display: block; font-size: 14px; font-weight: 600; color: #334155; margin-bottom: 6px;">Status</label>
                        <select name="status" style="width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; color: #334155;">
                            <option value="قيد التخطيط">Planning</option>
                            <option value="قيد التنفيذ">In Progress</option>
                            <option value="مكتمل">Completed</option>
                        </select>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 24px;">
                    <div class="input-group" style="margin-bottom: 0;">
                        <label style="display: block; font-size: 14px; font-weight: 600; color: #334155; margin-bottom: 6px;">Start Date</label>
                        <input type="date" name="start_date" style="width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px;">
                    </div>
                    <div class="input-group" style="margin-bottom: 0;">
                        <label style="display: block; font-size: 14px; font-weight: 600; color: #334155; margin-bottom: 6px;">End Date</label>
                        <input type="date" name="end_date" style="width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px;">
                    </div>
                </div>

                <div style="display: flex; gap: 12px;">
                    <button type="submit" name="add_project" class="submit-btn" style="width: auto; padding: 10px 28px;">Save</button>
                    <button type="button" onclick="closeAddModal()" class="submit-btn" style="width: auto; padding: 10px 24px; background-color: #f1f5f9; color: #475569; border: 1px solid #cbd5e1;">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Edit Project Modal -->
    <div id="editProjectModal" style="display: none; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; background-color: rgba(15, 23, 42, 0.4); backdrop-filter: blur(4px); z-index: 1000; justify-content: center; align-items: center;">
        <div class="form-card" style="max-width: 600px; width: 90%; position: relative; padding: 28px;">
            <div class="card-header" style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;">
                <h2 style="font-size: 20px; font-weight: 700; color: #0f172a; margin: 0;">Edit Project</h2>
                <button type="button" onclick="closeEditModal()" style="background: none; border: none; font-size: 22px; color: #94a3b8; cursor: pointer;">&times;</button>
            </div>

            <form action="projects.php" method="POST">
                <input type="hidden" name="project_id" id="edit_id">

                <div class="input-group" style="margin-bottom: 18px;">
                    <label style="display: block; font-size: 14px; font-weight: 600; color: #334155; margin-bottom: 6px;">Project Name *</label>
                    <input type="text" name="project_name" id="edit_pname" required style="width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px;">
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 18px;">
                    <div class="input-group" style="margin-bottom: 0;">
                        <label style="display: block; font-size: 14px; font-weight: 600; color: #334155; margin-bottom: 6px;">Contracting Company</label>
                        <input type="text" name="contracting_company" id="edit_contractor" style="width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px;">
                    </div>
                    <div class="input-group" style="margin-bottom: 0;">
                        <label style="display: block; font-size: 14px; font-weight: 600; color: #334155; margin-bottom: 6px;">Responsible Engineer</label>
                        <input type="text" name="responsible_engineer" id="edit_supervisor" style="width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px;">
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 18px;">
                    <div class="input-group" style="margin-bottom: 0;">
                        <label style="display: block; font-size: 14px; font-weight: 600; color: #334155; margin-bottom: 6px;">Cost (SAR)</label>
                        <input type="number" step="0.01" name="cost" id="edit_cost" style="width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px;">
                    </div>
                    <div class="input-group" style="margin-bottom: 0;">
                        <label style="display: block; font-size: 14px; font-weight: 600; color: #334155; margin-bottom: 6px;">Status</label>
                        <select name="status" id="edit_status" style="width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px; color: #334155;">
                            <option value="قيد التخطيط">Planning</option>
                            <option value="قيد التنفيذ">In Progress</option>
                            <option value="مكتمل">Completed</option>
                        </select>
                    </div>
                </div>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px; margin-bottom: 24px;">
                    <div class="input-group" style="margin-bottom: 0;">
                        <label style="display: block; font-size: 14px; font-weight: 600; color: #334155; margin-bottom: 6px;">Start Date</label>
                        <input type="date" name="start_date" id="edit_sdate" style="width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px;">
                    </div>
                    <div class="input-group" style="margin-bottom: 0;">
                        <label style="display: block; font-size: 14px; font-weight: 600; color: #334155; margin-bottom: 6px;">End Date</label>
                        <input type="date" name="end_date" id="edit_edate" style="width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 14px;">
                    </div>
                </div>

                <div style="display: flex; gap: 12px;">
                    <button type="submit" name="edit_project" class="submit-btn" style="width: auto; padding: 10px 28px;">Update</button>
                    <button type="button" onclick="closeEditModal()" class="submit-btn" style="width: auto; padding: 10px 24px; background-color: #f1f5f9; color: #475569; border: 1px solid #cbd5e1;">Cancel</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Delete Form (Hidden) -->
    <form id="deleteForm" action="projects.php" method="POST" style="display: none;">
        <input type="hidden" name="project_id" id="delete_id">
        <input type="hidden" name="delete_project" value="1">
    </form>

    <!-- JavaScript Actions -->
    <script>
        function openAddModal() {
            document.getElementById('addProjectModal').style.display = 'flex';
        }

        function closeAddModal() {
            document.getElementById('addProjectModal').style.display = 'none';
        }

        function openEditModal(project) {
            document.getElementById('edit_id').value = project.id;
            document.getElementById('edit_pname').value = project.project_name || '';
            document.getElementById('edit_contractor').value = project.contractor || '';
            document.getElementById('edit_supervisor').value = project.supervisor || '';
            document.getElementById('edit_cost').value = project.cost || 0;
            document.getElementById('edit_status').value = project.status || 'قيد التنفيذ';
            document.getElementById('edit_sdate').value = project.start_date || '';
            document.getElementById('edit_edate').value = project.end_date || '';
            
            document.getElementById('editProjectModal').style.display = 'flex';
        }

        function closeEditModal() {
            document.getElementById('editProjectModal').style.display = 'none';
        }

        function confirmDelete(id) {
            if (confirm("Are you sure you want to delete this project?")) {
                document.getElementById('delete_id').value = id;
                document.getElementById('deleteForm').submit();
            }
        }

        function filterProjects() {
            let input = document.getElementById('projectSearch').value.toLowerCase();
            let selectedStatus = document.getElementById('statusFilter').value;
            let rows = document.querySelectorAll('#projectsTable tbody tr');

            rows.forEach(row => {
                let text = row.innerText.toLowerCase();
                let statusBadge = row.querySelector('.status-badge');
                let statusText = statusBadge ? statusBadge.innerText.trim() : '';

                // تحويل القيمة المعروضة إلى العربية للمقارنة مع الفلتر
                let statusArabic = '';
                if (statusText === 'Planning') statusArabic = 'قيد التخطيط';
                else if (statusText === 'In Progress') statusArabic = 'قيد التنفيذ';
                else if (statusText === 'Completed') statusArabic = 'مكتمل';
                else statusArabic = statusText;

                let matchesSearch = text.includes(input);
                let matchesStatus = (selectedStatus === 'all') || statusArabic === selectedStatus;

                row.style.display = (matchesSearch && matchesStatus) ? '' : 'none';
            });
        }
    </script>

</body>
</html>