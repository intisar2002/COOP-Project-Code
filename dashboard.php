<?php
session_start();

if (!isset($_SESSION['user_email'])) {
    header("Location: index.php");
    exit();
}

$user_email = $_SESSION['user_email'];

require_once 'db.php';

$stmt_projects = $conn->query("SELECT COUNT(*) AS total FROM projects");
$total_projects = $stmt_projects->fetch(PDO::FETCH_ASSOC)['total'];

$stmt_visits = $conn->query("SELECT COUNT(*) AS total FROM visits");
$total_visits = $stmt_visits->fetch(PDO::FETCH_ASSOC)['total'];

$stmt_open_notes = $conn->query("SELECT COUNT(*) AS total FROM notes WHERE status = 'open'");
$open_notes = $stmt_open_notes->fetch(PDO::FETCH_ASSOC)['total'];

$stmt_closed_notes = $conn->query("SELECT COUNT(*) AS total FROM notes WHERE status = 'closed'");
$closed_notes = $stmt_closed_notes->fetch(PDO::FETCH_ASSOC)['total'];

$monthly_visits = array_fill(1, 12, 0);
$stmt_monthly = $conn->query("SELECT MONTH(visit_date) AS month, COUNT(*) AS count FROM visits WHERE YEAR(visit_date) = 2026 GROUP BY MONTH(visit_date)");
while ($row = $stmt_monthly->fetch(PDO::FETCH_ASSOC)) {
    $monthly_visits[$row['month']] = $row['count'];
}
$js_monthly_data = implode(", ", $monthly_visits);

$stmt_priorities = $conn->query("SELECT priority, COUNT(*) AS count FROM visits GROUP BY priority");
$priorities = ['Low' => 0, 'Medium' => 0, 'High' => 0];
while ($row = $stmt_priorities->fetch(PDO::FETCH_ASSOC)) {
    if ($row['priority'] == 'منخفضة' || strtolower($row['priority']) == 'low') {
        $priorities['Low'] = $row['count'];
    } elseif ($row['priority'] == 'متوسطة' || strtolower($row['priority']) == 'medium') {
        $priorities['Medium'] = $row['count'];
    } elseif ($row['priority'] == 'عالية' || strtolower($row['priority']) == 'high') {
        $priorities['High'] = $row['count'];
    }
}
$js_priority_data = $priorities['Low'] . ", " . $priorities['Medium'] . ", " . $priorities['High'];

$stmt_upcoming = $conn->query("SELECT v.visit_date, v.priority, p.project_name, u.fullname AS engineer_name 
                               FROM visits v 
                               JOIN projects p ON v.project_id = p.id 
                               JOIN users u ON v.user_id = u.id 
                               ORDER BY v.visit_date DESC LIMIT 5");
$upcoming_visits = $stmt_upcoming->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en" dir="ltr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Field Visits Management System</title>
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700;800&family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="style.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .priority-high {
            background-color: #fecaca !important;
            color: #b91c1c !important;
            padding: 4px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 12px;
            display: inline-block;
        }
        .priority-medium {
            background-color: #fed7aa !important;
            color: #b45309 !important;
            padding: 4px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 12px;
            display: inline-block;
        }
        .priority-low {
            background-color: #d1fae5 !important;
            color: #065f46 !important;
            padding: 4px 12px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 12px;
            display: inline-block;
        }
    </style>
</head>
<body class="dashboard-body">

    <div class="dashboard-container">
        
        <aside class="sidebar">
            <div class="sidebar-top">
                <div class="sidebar-brand">
                    <div class="brand-icon-shield">
                        <i class="fa-solid fa-shield-halved"></i>
                    </div>
                    <div class="brand-info">
                        <span class="brand-name">E-Amanah</span>
                        <span class="brand-sub">Field Visits System</span>
                    </div>
                </div>

                <nav class="sidebar-menu">
                    <a href="dashboard.php" class="menu-item active">
                        <i class="fa-solid fa-grip"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="projects.php" class="menu-item">
                        <i class="fa-regular fa-folder"></i>
                        <span>Projects</span>
                    </a>
                    <a href="visits.php" class="menu-item">
                        <i class="fa-regular fa-calendar"></i>
                        <span>Field Visits</span>
                    </a>
                    <a href="notes.php" class="menu-item">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                        <span>NCR Notes</span>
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
                    <span class="profile-email" title="<?php echo htmlspecialchars($user_email); ?>">
                        <?php echo htmlspecialchars($user_email); ?>
                    </span>
                </div>
                <a href="logout.php" class="logout-btn">
                    <i class="fa-solid fa-arrow-right-from-bracket"></i>
                    <span>Logout</span>
                </a>
            </div>
        </aside>

        <main class="main-dashboard-content">
            <!-- Header with left alignment -->
            <header class="dashboard-header" style="text-align: left;">
                <h1>Dashboard</h1>
                <p>Overview of projects, visits, and technical notes</p>
            </header>

            <section class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon icon-blue">
                        <i class="fa-regular fa-folder-open"></i>
                    </div>
                    <div class="stat-details">
                        <span class="stat-title">Total Projects</span>
                        <span class="stat-number"><?php echo $total_projects; ?></span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon icon-cyan">
                        <i class="fa-regular fa-clipboard"></i>
                    </div>
                    <div class="stat-details">
                        <span class="stat-title">Total Visits</span>
                        <span class="stat-number"><?php echo $total_visits; ?></span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon icon-orange">
                        <i class="fa-solid fa-triangle-exclamation"></i>
                    </div>
                    <div class="stat-details">
                        <span class="stat-title">Open Notes</span>
                        <span class="stat-number"><?php echo $open_notes; ?></span>
                    </div>
                </div>

                <div class="stat-card">
                    <div class="stat-icon icon-green">
                        <i class="fa-regular fa-circle-check"></i>
                    </div>
                    <div class="stat-details">
                        <span class="stat-title">Closed Notes</span>
                        <span class="stat-number"><?php echo $closed_notes; ?></span>
                    </div>
                </div>
            </section>

            <section class="charts-grid">
                <div class="chart-card main-chart">
                    <h3>Monthly Visits (2026)</h3>
                    <div class="chart-canvas-wrapper" style="position: relative; height:220px; width:100%;">
                        <canvas id="monthlyVisitsChart"></canvas>
                    </div>
                </div>

                <div class="chart-card priority-chart">
                    <h3>Visits by Priority</h3>
                    <div class="chart-canvas-wrapper" style="position: relative; height:180px; width:100%;">
                        <canvas id="priorityDoughnutChart"></canvas>
                    </div>
                </div>
            </section>

            <section class="upcoming-visits-card">
                <div class="card-title-area">
                    <i class="fa-regular fa-calendar-check"></i>
                    <h3>Upcoming & Recent Visits</h3>
                </div>
                <?php if (count($upcoming_visits) > 0): ?>
                    <div class="table-responsive" style="margin-top: 15px;">
                        <table class="visits-table" style="width: 100%; border-collapse: collapse; text-align: left;">
                            <thead>
                                <tr style="border-bottom: 2px solid #f1f5f9; padding-bottom: 10px;">
                                    <th style="padding: 10px 5px; color: #64748b;">Project</th>
                                    <th style="padding: 10px 5px; color: #64748b;">Engineer</th>
                                    <th style="padding: 10px 5px; color: #64748b;">Date</th>
                                    <th style="padding: 10px 5px; color: #64748b;">Priority</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($upcoming_visits as $visit): ?>
                                    <tr style="border-bottom: 1px solid #f8fafc;">
                                        <td style="padding: 12px 5px; font-weight: 500; font-family: 'Cairo', sans-serif;"><?php echo htmlspecialchars($visit['project_name']); ?></td>
                                        <td style="padding: 12px 5px; font-family: 'Cairo', sans-serif;"><?php echo htmlspecialchars($visit['engineer_name']); ?></td>
                                        <td style="padding: 12px 5px; color: #64748b;"><?php echo htmlspecialchars($visit['visit_date']); ?></td>
                                        <td style="padding: 12px 5px;">
                                            <?php
                                            $priority = $visit['priority'];
                                            if ($priority == 'عالية') {
                                                $class = 'priority-high';
                                            } elseif ($priority == 'متوسطة') {
                                                $class = 'priority-medium';
                                            } else {
                                                $class = 'priority-low';
                                            }
                                            ?>
                                            <span class="<?php echo $class; ?>" style="font-family: 'Cairo', sans-serif;">
                                                <?php echo htmlspecialchars($priority); ?>
                                            </span>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php else: ?>
                    <div class="table-empty-state">
                        <p>No upcoming visits available</p>
                    </div>
                <?php endif; ?>
            </section>
        </main>

    </div>

    <script>
        const ctx = document.getElementById('monthlyVisitsChart').getContext('2d');
        const labels = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
        const dataValues = [<?php echo $js_monthly_data; ?>]; 

        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Visits Count',
                    data: dataValues,
                    backgroundColor: function(context) {
                        const value = context.dataset.data[context.dataIndex];
                        return value > 0 ? '#1e3a8a' : '#e2e8f0';
                    },
                    borderRadius: 4,
                    borderSkipped: false,
                    barPercentage: 0.6
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { display: false },
                    tooltip: {
                        enabled: true,
                        backgroundColor: '#ffffff',
                        titleColor: '#1e293b',
                        titleFont: { family: 'Roboto', size: 12, weight: 'bold' },
                        bodyColor: '#1e3a8a',
                        bodyFont: { family: 'Roboto', size: 11, weight: 'bold' },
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
                        ticks: {
                            stepSize: 1,
                            font: { family: 'Roboto', size: 11 }
                        },
                        grid: { color: '#f1f5f9' }
                    },
                    x: {
                        grid: { display: false },
                        ticks: { font: { family: 'Roboto', size: 10 } }
                    }
                }
            }
        });

        const ctxPriority = document.getElementById('priorityDoughnutChart').getContext('2d');
        new Chart(ctxPriority, {
            type: 'doughnut',
            data: {
                labels: ['Low', 'Medium', 'High'],
                datasets: [{
                    data: [<?php echo $js_priority_data; ?>],
                    backgroundColor: ['#d1fae5', '#fed7aa', '#fecaca'],
                    borderWidth: 2,
                    borderColor: '#ffffff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            boxWidth: 12,
                            font: { family: 'Roboto', size: 11 }
                        }
                    }
                },
                cutout: '70%'
            }
        });
    </script>
</body>
</html>