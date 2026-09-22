<?php
require_once 'db.php';

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'add') {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $role = trim($_POST['role']);
    $status = isset($_POST['active']) ? 'Active' : 'Inactive';
    $tasks = intval($_POST['tasks']);

    if (!empty($name) && !empty($email)) {
        $stmt = $conn->prepare("INSERT INTO team_members (name, email, role, status, tasks) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssi", $name, $email, $role, $status, $tasks);
        
        if ($stmt->execute()) {
            echo "<script>alert('Member baru berhasil ditambahkan!'); window.location.href='index.php';</script>";
        }
        $stmt->close();
    }
}

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['action']) && $_POST['action'] == 'edit') {
    $id = intval($_POST['id']);
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $role = trim($_POST['role']);
    $status = isset($_POST['active']) ? 'Active' : 'Inactive';
    $tasks = intval($_POST['tasks']);

    if ($id > 0 && !empty($name) && !empty($email)) {
        $stmt = $conn->prepare("UPDATE team_members SET name = ?, email = ?, role = ?, status = ?, tasks = ? WHERE id = ?");
        $stmt->bind_param("ssssii", $name, $email, $role, $status, $tasks, $id);
        
        if ($stmt->execute()) {
            echo "<script>alert('Data berhasil diperbarui!'); window.location.href='index.php';</script>";
        }
        $stmt->close();
    }
}

if (isset($_GET['delete'])) {
    $id = intval($_GET['delete']);
    if ($id > 0) {
        $stmt = $conn->prepare("DELETE FROM team_members WHERE id = ?");
        $stmt->bind_param("i", $id);
        
        if ($stmt->execute()) {
            echo "<script>alert('Member berhasil dihapus!'); window.location.href='index.php';</script>";
        }
        $stmt->close();
    }
}

$result = $conn->query("SELECT * FROM team_members ORDER BY id DESC");
$total_members = $result ? $result->num_rows : 0;
?>
<!doctype html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TaskFlow Dashboard</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <div class="app-container">
        <aside class="sidebar">
            <div class="brand">
                <h2>TaskFlow</h2>
            </div>
            
            <div class="sidebar-group">
                <span class="group-title">WORKSPACE</span>
                <nav class="sidebar-nav">
                    <a href="#dashboard" class="nav-item active">📊 Dashboard</a>
                    <a href="#mytasks" class="nav-item">✅ My Tasks</a>
                    <a href="#team" class="nav-item">👥 Team Members</a>
                    <a href="#register" class="nav-item">➕ Add Member</a>
                </nav>
            </div>
        </aside>

        <div class="main-wrapper">
            <header class="top-navbar">
                <div class="top-nav-links">
                    <a href="#" class="top-link active">Dashboard</a>
                    <a href="#mytasks" class="top-link">Tasks</a>
                    <a href="#team" class="top-link">Team</a>
                    <a href="#" class="top-link">Reports</a>
                </div>
            </header>

            <main class="content-area">
                <div class="welcome-header">
                    <div>
                        <h1>Good morning! 👋</h1>
                        <p>Here's what's happening with your tasks and team today.</p>
                    </div>
                    <span class="system-status-badge">● All systems ready</span>
                </div>

                <div class="stats-grid">
                    <div class="stat-card">
                        <span class="stat-title">Total Team</span>
                        <p class="stat-value"><?= $total_members ?></p>
                    </div>
                    <div class="stat-card">
                        <span class="stat-title">In Progress</span>
                        <p class="stat-value">12</p>
                    </div>
                    <div class="stat-card">
                        <span class="stat-title">Completed</span>
                        <p class="stat-value">8</p>
                    </div>
                </div>

                <section id="team" class="card-section">
                    <div class="section-header">
                        <h2>Team Members</h2>
                        <input type="text" id="searchInput" onkeyup="filterTable()" placeholder="Cari nama atau email..." class="search-bar">
                    </div>

                    <div class="table-responsive">
                        <table id="teamTable">
                            <thead>
                                <tr>
                                    <th>Member Info</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Tasks</th>
                                    <th style="text-align: center;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if ($result && $result->num_rows > 0): ?>
                                    <?php while($row = $result->fetch_assoc()): ?>
                                        <tr class="table-row">
                                            <td class="user-cell">
                                                <div class="avatar"><?= strtoupper(substr($row['name'], 0, 1)) ?></div>
                                                <div>
                                                    <strong class="user-name"><?= htmlspecialchars($row['name']) ?></strong><br>
                                                    <small class="text-muted"><?= htmlspecialchars($row['email']) ?></small>
                                                </div>
                                            </td>
                                            <td><span class="role-badge"><?= htmlspecialchars($row['role']) ?></span></td>
                                            <td>
                                                <span class="status-badge <?= $row['status'] === 'Active' ? 'status-active' : 'status-inactive' ?>">
                                                    <span class="dot"></span> <?= htmlspecialchars($row['status']) ?>
                                                </span>
                                            </td>
                                            <td><strong><?= htmlspecialchars($row['tasks']) ?></strong> tasks</td>
                                            <td>
                                                <div class="action-btns">
                                                    <button class="btn-edit" onclick='openEditModal(<?= json_encode($row) ?>)'>Edit</button>
                                                    <a href="index.php?delete=<?= $row['id'] ?>" class="btn-delete" onclick="return confirm('Apakah Anda yakin ingin menghapus member ini?')">Hapus</a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endwhile; ?>
                                <?php else: ?>
                                    <tr id="noDataRow">
                                        <td colspan="5" style="text-align: center; color: var(--text-muted);">Belum ada anggota tim.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </section>

                <section id="register" class="card-section">
                    <h2>Add New Member</h2>
                    <form action="index.php" method="POST" class="interactive-form">
                        <input type="hidden" name="action" value="add">
                        
                        <div class="form-row">
                            <div class="form-group">
                                <label for="name">NAME</label>
                                <input id="name" name="name" type="text" placeholder="e.g. Jordan Lee" required>
                            </div>
                            
                            <div class="form-group">
                                <label for="email">EMAIL</label>
                                <input id="email" name="email" type="email" placeholder="jordan@email.com" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group">
                                <label for="role">ROLE</label>
                                <select id="role" name="role">
                                    <option value="Developer">Developer</option>
                                    <option value="Designer">Designer</option>
                                    <option value="UI/UX Designer">UI/UX Designer</option>
                                    <option value="Project Manager">Project Manager</option>
                                </select>
                            </div>

                            <div class="form-group">
                                <label for="tasks">TOTAL TASKS</label>
                                <input id="tasks" name="tasks" type="number" min="0" value="0" placeholder="0" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-group flex-checkbox">
                                <label class="checkbox-group">
                                    <input type="checkbox" name="active" value="1" checked>
                                    <span>Set sebagai Active Member</span>
                                </label>
                            </div>
                        </div>

                        <button type="submit" class="btn-submit">+ Add Member</button>
                    </form>
                </section>
            </main>
        </div>
    </div>

    <div id="editModal" class="modal-overlay">
        <div class="modal-content">
            <div class="modal-header">
                <h3>Edit Member Info</h3>
                <button class="close-modal" onclick="closeEditModal()">&times;</button>
            </div>
            <form action="index.php" method="POST">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" id="edit_id" name="id">

                <div class="form-group">
                    <label for="edit_name">Full Name</label>
                    <input id="edit_name" name="name" type="text" required>
                </div>
                
                <div class="form-group" style="margin-top: 1rem;">
                    <label for="edit_email">Email Address</label>
                    <input id="edit_email" name="email" type="email" required>
                </div>
                
                <div class="form-group" style="margin-top: 1rem;">
                    <label for="edit_role">Role</label>
                    <select id="edit_role" name="role">
                        <option value="Developer">Developer</option>
                        <option value="Designer">Designer</option>
                        <option value="UI/UX Designer">UI/UX Designer</option>
                        <option value="Project Manager">Project Manager</option>
                    </select>
                </div>

                <div class="form-group" style="margin-top: 1rem;">
                    <label for="edit_tasks">Total Tasks</label>
                    <input id="edit_tasks" name="tasks" type="number" min="0" required>
                </div>
                
                <div class="form-group" style="margin-top: 1rem;">
                    <label class="checkbox-group">
                        <input type="checkbox" id="edit_active" name="active" value="1">
                        <span>Set sebagai Active Member</span>
                    </label>
                </div>

                <div class="modal-actions">
                    <button type="button" class="btn-cancel" onclick="closeEditModal()">Batal</button>
                    <button type="submit" class="btn-submit">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <script>
        function openEditModal(data) {
            document.getElementById('edit_id').value = data.id;
            document.getElementById('edit_name').value = data.name;
            document.getElementById('edit_email').value = data.email;
            document.getElementById('edit_role').value = data.role;
            document.getElementById('edit_tasks').value = data.tasks;
            document.getElementById('edit_active').checked = (data.status === 'Active');
            document.getElementById('editModal').classList.add('active');
        }

        function closeEditModal() {
            document.getElementById('editModal').classList.remove('active');
        }

        function filterTable() {
            let input = document.getElementById("searchInput").value.toLowerCase();
            let rows = document.querySelectorAll("#teamTable tbody tr.table-row");

            rows.forEach(row => {
                let text = row.innerText.toLowerCase();
                row.style.display = text.includes(input) ? "" : "none";
            });
        }
    </script>
</body>
</html>