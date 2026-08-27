<?php
session_start();
if (!isset($_SESSION['user_email'])) {
    header("Location: index.php");
    exit();
}
require_once 'db.php';

$user_email = $_SESSION['user_email'];

// Get statistics
$total_projects = $conn->query("SELECT COUNT(*) FROM projects")->fetchColumn();
$total_visits = $conn->query("SELECT COUNT(*) FROM visits")->fetchColumn();
$total_notes = $conn->query("SELECT COUNT(*) FROM notes")->fetchColumn();
$open_notes = $conn->query("SELECT COUNT(*) FROM notes WHERE status = 'open'")->fetchColumn();
$closed_notes = $conn->query("SELECT COUNT(*) FROM notes WHERE status = 'closed'")->fetchColumn();

// Priority distribution
$priority_stats = $conn->query("
    SELECT priority, COUNT(*) as count 
    FROM visits 
    GROUP BY priority
")->fetchAll(PDO::FETCH_ASSOC);

// Monthly visits (for chart)
$monthly_visits = array_fill(1, 12, 0);
$stmt_monthly = $conn->query("
    SELECT MONTH(visit_date) as month, COUNT(*) as count 
    FROM visits 
    WHERE YEAR(visit_date) = YEAR(CURDATE())
    GROUP BY MONTH(visit_date)
");
while ($row = $stmt_monthly->fetch(PDO::FETCH_ASSOC)) {
    $monthly_visits[$row['month']] = $row['count'];
}
$js_monthly_data = implode(", ", $monthly_visits);

// Status distribution for notes
$status_stats = $conn->query("
    SELECT status, COUNT(*) as count 
    FROM notes 
    GROUP BY status
")->fetchAll(PDO::FETCH_ASSOC);

// Top 5 most visited projects
$top_projects = $conn->query("
    SELECT p.project_name, COUNT(v.id) as visit_count 
    FROM projects p
    JOIN visits v ON p.id = v.project_id
    GROUP BY p.id
    ORDER BY visit_count DESC
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);

// Recent visits (last 5)
$recent_visits = $conn->query("
    SELECT v.*, p.project_name, u.fullname as engineer_name 
    FROM visits v
    JOIN projects p ON v.project_id = p.id
    JOIN users u ON v.user_id = u.id
    ORDER BY v.visit_date DESC
    LIMIT 5
")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports - Field Visits Management</title>
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .chart-container {
            background: white;
            border-radius: 12px;
            padding: 20px;
            border: 1px solid #e9edf4;
            box-shadow: 0 2px 8px rgba(0,0,0,0.04);
            margin-bottom: 20px;
        }
        .chart-container h3 {
            font-size: 16px;
            font-weight: 700;
            color: #0b2b4a;
            margin-bottom: 16px;
        }
        .chart-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
        }
        .chart-grid .chart-container {
            margin-bottom: 0;
        }
        .top-project-item {
            display: flex;
            justify-content: space-between;
            padding: 8px 0;
            border-bottom: 1px solid #f1f5f9;
        }
        .top-project-item:last-child {
            border-bottom: none;
        }
        @media (max-width: 768px) {
            .chart-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body class="dashboard-body">
    <div class="dashboard-container">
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
                    <a href="notes.php" class="menu-item"><i class="fa-solid fa-triangle-exclamation"></i> NCR Notes</a>
                    <a href="reports.php" class="menu-item active"><i class="fa-regular fa-file-lines"></i> Reports</a>
                </nav>
            </div>
            <div class="sidebar-footer">
                <div class="user-profile-info">
                    <span class="profile-label">Logged in as</span>
                    <span class="profile-email"><?php echo htmlspecialchars($user_email); ?></span>
                </div>
                <a href="logout.php" class="logout-btn"><i class="fa-solid fa-arrow-right-from-bracket"></i> Logout</a>
            </div>
        </aside>

        <main class="main-dashboard-content">
            <header class="dashboard-header" style="text-align: left;">
    <h1>Reports & Analytics</h1>
    <p>Advanced statistics and insights for decision making</p>
</header>

            <!-- Stats Cards -->
            <section class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon icon-blue"><i class="fa-regular fa-folder-open"></i></div>
                    <div class="stat-details">
                        <span class="stat-title">Total Projects</span>
                        <span class="stat-number"><?php echo $total_projects; ?></span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon icon-cyan"><i class="fa-regular fa-calendar"></i></div>
                    <div class="stat-details">
                        <span class="stat-title">Total Visits</span>
                        <span class="stat-number"><?php echo $total_visits; ?></span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon icon-orange"><i class="fa-solid fa-triangle-exclamation"></i></div>
                    <div class="stat-details">
                        <span class="stat-title">Open Notes</span>
                        <span class="stat-number"><?php echo $open_notes; ?></span>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon icon-green"><i class="fa-regular fa-circle-check"></i></div>
                    <div class="stat-details">
                        <span class="stat-title">Closed Notes</span>
                        <span class="stat-number"><?php echo $closed_notes; ?></span>
                    </div>
                </div>
            </section>

            <!-- Charts -->
            <div class="chart-grid">
                <div class="chart-container">
                    <h3><i class="fa-regular fa-calendar"></i> Monthly Visits</h3>
                    <canvas id="monthlyVisitsChart"></canvas>
                </div>
                <div class="chart-container">
                    <h3><i class="fa-solid fa-chart-pie"></i> Notes Status</h3>
                    <canvas id="notesStatusChart"></canvas>
                </div>
            </div>

            <!-- Priority Distribution & Top Projects -->
            <div class="chart-grid">
                <div class="chart-container">
                    <h3><i class="fa-solid fa-chart-bar"></i> Priority Distribution</h3>
                    <canvas id="priorityChart"></canvas>
                </div>
                <div class="chart-container">
                    <h3><i class="fa-solid fa-trophy"></i> Top 5 Most Visited Projects</h3>
                    <?php if (count($top_projects) > 0): ?>
                        <?php foreach ($top_projects as $project): ?>
                            <div class="top-project-item">
                                <span style="font-weight: 600; color: #0b2b4a;"><?php echo htmlspecialchars($project['project_name']); ?></span>
                                <span style="color: #0F3D66; font-weight: 700;"><?php echo $project['visit_count']; ?> visits</span>
                            </div>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <p style="color: #94a3b8; text-align: center;">No visits recorded yet.</p>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Recent Visits Table -->
            <section class="upcoming-visits-card" style="margin-top: 20px;">
                <div class="card-title-area">
                    <i class="fa-regular fa-clock"></i>
                    <h3>Recent Visits</h3>
                </div>
                <?php if (count($recent_visits) > 0): ?>
                    <div style="overflow-x: auto;">
                        <table style="width: 100%; border-collapse: collapse; font-size: 14px; text-align: left;">
                            <thead>
                                <tr style="border-bottom: 2px solid #f1f5f9; color: #64748b;">
                                    <th style="padding: 10px;">Project</th>
                                    <th style="padding: 10px;">Engineer</th>
                                    <th style="padding: 10px;">Date</th>
                                    <th style="padding: 10px;">Priority</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_visits as $visit): ?>
                                    <tr style="border-bottom: 1px solid #f8fafc;">
                                        <td style="padding: 10px; font-weight: 600;"><?php echo htmlspecialchars($visit['project_name']); ?></td>
                                        <td style="padding: 10px;"><?php echo htmlspecialchars($visit['engineer_name']); ?></td>
                                        <td style="padding: 10px;"><?php echo htmlspecialchars($visit['visit_date']); ?></td>
                                        <td style="padding: 10px;">
                                            <span style="padding: 4px 12px; border-radius: 20px; font-weight: 600; font-size: 12px; 
                                                background: <?php echo strtolower($visit['priority']) == 'عالية' ? '#fecaca' : (strtolower($visit['priority']) == 'متوسطة' ? '#fed7aa' : '#d1fae5'); ?>;
                                                color: <?php echo strtolower($visit['priority']) == 'عالية' ? '#b91c1c' : (strtolower($visit['priority']) == 'متوسطة' ? '#b45309' : '#065f46'); ?>;">
                                                <?php echo htmlspecialchars($visit['priority']); ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <p style="color: #94a3b8; text-align: center;">No visits recorded yet.</p>
                <?php endif; ?>
            </section>
        </main>
    </div>

    <script>
        // Monthly Visits Chart
        const ctxMonthly = document.getElementById('monthlyVisitsChart').getContext('2d');
        const labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        const dataValues = [<?php echo $js_monthly_data; ?>];

        new Chart(ctxMonthly, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Visits',
                    data: dataValues,
                    backgroundColor: function(context) {
                        const value = context.dataset.data[context.dataIndex];
                        return value > 0 ? '#0F3D66' : '#e2e8f0';
                    },
                    borderRadius: 6,
                    borderSkipped: false,
                    barPercentage: 0.6
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#ffffff',
                        titleColor: '#1e293b',
                        bodyColor: '#0F3D66',
                        borderColor: '#e2e8f0',
                        borderWidth: 1,
                        padding: 10,
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                return 'Visits: ' + context.parsed.y;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 },
                        grid: { color: '#f1f5f9' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });

        // Notes Status Chart
        const ctxStatus = document.getElementById('notesStatusChart').getContext('2d');
        const statusLabels = [];
        const statusData = [];

        <?php foreach ($status_stats as $status): ?>
            statusLabels.push('<?php echo $status['status']; ?>');
            statusData.push(<?php echo $status['count']; ?>);
        <?php endforeach; ?>

        new Chart(ctxStatus, {
            type: 'doughnut',
            data: {
                labels: statusLabels,
                datasets: [{
                    data: statusData,
                    backgroundColor: ['#fef3c7', '#d1fae5'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 12,
                            font: { size: 12 }
                        }
                    }
                },
                cutout: '70%'
            }
        });

        // Priority Chart
        const ctxPriority = document.getElementById('priorityChart').getContext('2d');
        const priorityLabels = [];
        const priorityData = [];

        <?php foreach ($priority_stats as $p): ?>
            priorityLabels.push('<?php echo $p['priority']; ?>');
            priorityData.push(<?php echo $p['count']; ?>);
        <?php endforeach; ?>

        new Chart(ctxPriority, {
            type: 'bar',
            data: {
                labels: priorityLabels,
                datasets: [{
                    label: 'Visits',
                    data: priorityData,
                    backgroundColor: ['#fecaca', '#fed7aa', '#d1fae5'],
                    borderRadius: 6,
                    borderSkipped: false,
                    barPercentage: 0.6
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        backgroundColor: '#ffffff',
                        titleColor: '#1e293b',
                        bodyColor: '#0F3D66',
                        borderColor: '#e2e8f0',
                        borderWidth: 1,
                        padding: 10,
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                return 'Visits: ' + context.parsed.y;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: { stepSize: 1 },
                        grid: { color: '#f1f5f9' }
                    },
                    x: {
                        grid: { display: false }
                    }
                }
            }
        });
    </script>

</body>
</html>