<?php
require_once 'config/db_config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $sql = "INSERT INTO cyber_engineer_applications (first_name, last_name, email, certifications, clearance_level, years_experience) 
            VALUES (:first_name, :last_name, :email, :certifications, :clearance_level, :years_experience)";
    
    $stmt = $pdo->prepare($sql);
    
    $stmt->execute([
        ':first_name' => $_POST['first_name'],
        ':last_name' => $_POST['last_name'],
        ':email' => $_POST['email'],
        ':certifications' => $_POST['certifications'],
        ':clearance_level' => $_POST['clearance_level'],
        ':years_experience' => $_POST['years_experience']
    ]);
    
    header("Location: index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Applicant</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-100 p-8 flex justify-center text-slate-800">
    <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-lg border-t-4 border-slate-900">
        <h2 class="text-2xl font-bold mb-6">New Application</h2>
        
        <form action="create.php" method="POST" class="space-y-4">
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">First Name</label>
                    <input type="text" name="first_name" required class="w-full border rounded p-2">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Last Name</label>
                    <input type="text" name="last_name" required class="w-full border rounded p-2">
                </div>
            </div>
            
            <div>
                <label class="block text-sm font-medium mb-1">Email</label>
                <input type="email" name="email" required class="w-full border rounded p-2">
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Certifications (e.g., CISSP, CEH)</label>
                <input type="text" name="certifications" required class="w-full border rounded p-2">
            </div>

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-medium mb-1">Clearance Level</label>
                    <select name="clearance_level" required class="w-full border rounded p-2">
                        <option value="None">None</option>
                        <option value="Secret">Secret</option>
                        <option value="Top Secret">Top Secret</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium mb-1">Years Experience</label>
                    <input type="number" name="years_experience" required min="0" class="w-full border rounded p-2">
                </div>
            </div>

            <div class="pt-4 flex justify-between">
                <a href="index.php" class="text-slate-500 hover:text-slate-800">Cancel</a>
                <button type="submit" class="bg-slate-800 text-white px-6 py-2 rounded hover:bg-slate-700">Submit</button>
            </div>
        </form>
    </div>
</body>
</html>