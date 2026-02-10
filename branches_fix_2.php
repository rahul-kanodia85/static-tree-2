<?php
// branches_fix.php
$mysqli = new mysqli("127.0.0.1", "root", 'Pa$$w0rd', "al_saleh");
if ($mysqli->connect_errno) {
    die("Failed to connect: " . $mysqli->connect_error);
}
echo "Connected to DB.\n";

// Step 1: Truncate branches
//$mysqli->query("TRUNCATE TABLE branches");
//echo "Branches table truncated.\n";

// Step 2: Get all branch heads from tree
$heads = $mysqli->query("SELECT id, path FROM family_trees WHERE path LIKE 'B%-G%-M001'");
if (!$heads) {
    die("Error fetching branch heads: " . $mysqli->error);
}

$branchMap = [];

while ($head = $heads->fetch_assoc()) {
    $headId = $head['id'];
    $path   = $head['path'];

    echo "Processing branch head $path (family_trees.id=$headId)\n";

    // Step 3: Insert branch record (unique for each branch head)
    $stmt = $mysqli->prepare("INSERT INTO branches (name, ancestor_id) VALUES (?, ?)");
    $name = "Branch " . preg_replace('/\D/', '', substr($path, 0, strpos($path, '-')));
    $ancestor_id = $headId; // head node is the ancestor
    $stmt->bind_param("si", $name, $ancestor_id);
    $stmt->execute();
    $branchId = $stmt->insert_id;
    $stmt->close();

    $branchMap[$path] = $branchId;

    // Step 4: Update all descendants of this branch head
    $stmt = $mysqli->prepare("UPDATE family_trees SET branch_id = ? WHERE path LIKE CONCAT(?, '%')");
    $stmt->bind_param("is", $branchId, $path);
    $stmt->execute();
    $stmt->close();

    // Step 5: Mark the branch head itself
    $stmt = $mysqli->prepare("UPDATE family_trees SET model_type = 'branch', branch_id = ? WHERE id = ?");
    $stmt->bind_param("ii", $branchId, $headId);
    $stmt->execute();
    $stmt->close();
}

echo "✅ Branches and relationships rebuilt successfully.\n";
$mysqli->close();
