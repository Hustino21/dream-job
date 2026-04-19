<?php
require_once 'config/db_config.php';

$id = $_GET['id'] ?? null;
if (!$id) {
    header("Location: index.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sql = "UPDATE cyber_engineer_applications 
            SET first_name = :first_name, last_name = :last_name, email = :email, 
                certifications = :certifications, clearance_level = :clearance_level, years_experience = :years_experience
            WHERE applicant_id = :id";
    
    $stmt = $pdo->prepare($sql);
    $stmt->execute([
        ':first_name' => $_POST['first_name'],
        ':last_name' => $_POST['last_name'],
        ':email' => $_POST['email'],
        ':certifications' => $_POST['certifications'],
        ':clearance_level' => $_POST['clearance_level'],
        ':years_experience' => $_POST['years_experience'],
        ':id' => $id
    ]);
    
    header("Location: index.php");
    exit();
}

$stmt = $pdo->prepare("SELECT * FROM cyber_engineer_applications WHERE applicant_id = :id");
$stmt->execute([':id' => $id]);
$app = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$app) {
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Applicant</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-8 flex justify-center text-slate-800">
    <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-lg border-t-4 border-slate-900">
        <h2 class="text-2xl font-bold mb-6">Update Record</h2>
        
        <form action="update.php?id=<?= $id ?>" method="POST" class="space-y-4">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">First Name</label>
                    <input type="text" name="first_name" value="<?= htmlspecialchars($app['first_name']) ?>" required class="w-full border rounded p-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Last Name</label>
                    <input type="text" name="last_name" value="<?= htmlspecialchars($app['last_name']) ?>" required class="w-full border rounded p-2">
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-medium mb-1">Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($app['email']) ?>" required class="w-full border rounded p-2">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Certifications</label>
                <input type="text" name="certifications" value="<?= htmlspecialchars($app['certifications']) ?>" required class="w-full border rounded p-2">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Clearance Level</label>
                    <select name="clearance_level" required class="w-full border rounded p-2">
                        <option value="None" <?= $app['clearance_level'] == 'None' ? 'selected' : '' ?>>None</option>
                        <option value="Secret" <?= $app['clearance_level'] == 'Secret' ? 'selected' : '' ?>>Secret</option>
                        <option value="Top Secret" <?= $app['clearance_level'] == 'Top Secret' ? 'selected' : '' ?>>Top Secret</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Years Experience</label>
                    <input type="number" name="years_experience" value="<?= htmlspecialchars($app['years_experience']) ?>" required min="0" class="w-full border rounded p-2">
                </div>
            </div>

            <div class="pt-4 flex justify-between">
                <a href="index.php" class="text-slate-500 hover:text-slate-800">Cancel</a>
                <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Update</button>
            </div>
        </form>
    </div>
</body>
</html>