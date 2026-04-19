<?php
require_once 'config/db_config.php';

$stmt = $pdo->query("SELECT * FROM cyber_engineer_applications ORDER BY date_applied DESC");
$applicants = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Cybersecurity Portal</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-8 text-slate-800">
    <div class="max-w-6xl mx-auto bg-white p-6 rounded-lg shadow-md border-t-4 border-slate-900">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold">Cybersecurity Engineer Applications</h2>
            <a href="create.php" class="bg-slate-800 text-white px-4 py-2 rounded hover:bg-slate-700 transition">Add Applicant</a>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-200">
                        <th class="p-3 border-b">ID</th>
                        <th class="p-3 border-b">Name</th>
                        <th class="p-3 border-b">Email</th>
                        <th class="p-3 border-b">Certifications</th>
                        <th class="p-3 border-b">Clearance</th>
                        <th class="p-3 border-b">Exp (Yrs)</th>
                        <th class="p-3 border-b">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if(count($applicants) > 0): ?>
                        <?php foreach ($applicants as $app): ?>
                        <tr class="hover:bg-slate-50">
                            <td class="p-3 border-b font-medium"><?= htmlspecialchars($app['applicant_id']) ?></td>
                            <td class="p-3 border-b"><?= htmlspecialchars($app['first_name'] . ' ' . $app['last_name']) ?></td>
                            <td class="p-3 border-b"><?= htmlspecialchars($app['email']) ?></td>
                            <td class="p-3 border-b"><?= htmlspecialchars($app['certifications']) ?></td>
                            <td class="p-3 border-b">
                                <span class="px-2 py-1 bg-green-100 text-green-800 rounded text-sm"><?= htmlspecialchars($app['clearance_level']) ?></span>
                            </td>
                            <td class="p-3 border-b"><?= htmlspecialchars($app['years_experience']) ?></td>
                            <td class="p-3 border-b">
                                <a href="update.php?id=<?= $app['applicant_id'] ?>" class="text-blue-600 hover:underline mr-3">Edit</a>
                                <a href="delete.php?id=<?= $app['applicant_id'] ?>" onclick="return confirm('Are you sure?')" class="text-red-600 hover:underline">Delete</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="7" class="p-4 text-center text-slate-500">No applications found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>