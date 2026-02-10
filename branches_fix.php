<?php
ini_set('display_errors', 1);
error_reporting(E_ALL);

$dbHost = '127.0.0.1';
$dbName = 'al_saleh';
$dbUser = 'root';
$dbPass = 'Pa$$w0rd';

try {
    $pdo = new PDO(
        "mysql:host=$dbHost;dbname=$dbName;charset=utf8mb4",
        $dbUser,
        $dbPass,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        ]
    );
    echo "Connected to DB.\n";
} catch (PDOException $e) {
    die("DB connection failed: " . $e->getMessage());
}

// -------------------- BRANCH HEAD → ANCESTOR MAP --------------------
$branchHeadParentMap = [
    "B01-G04-M001" => "B00-G03-M002",
    "B03-G05-M001" => "B00-G04-M001",
    "B04-G07-M001" => "B00-G06-M001",
    "B05-G06-M001" => "B00-G05-M003",
    "B06-G06-M001" => "B00-G05-M002",
    "B07-G06-M001" => "B00-G05-M004",
    "B08-G07-M001" => "B00-G06-M002",
    "B09-G07-M001" => "B00-G06-M003",
    "B10-G07-M001" => "B00-G06-M004",
    "B11-G07-M001" => "B00-G06-M005",
    "B12-G04-M001" => "B00-G03-M001",
    "B13-G04-M001" => "B00-G03-M001"
];

// -------------------- STEP 1: Get all branch heads automatically --------------------
$branchHeads = $pdo->query("SELECT id, path FROM family_trees WHERE path LIKE 'B__-%-M001'")->fetchAll();

$insertBranch = $pdo->prepare("INSERT IGNORE INTO branches (name) VALUES (?)");
$getBranch = $pdo->prepare("SELECT id FROM branches WHERE name = ?");
$updateTreeBranch = $pdo->prepare("UPDATE family_trees SET branch_id = ?, model_type = IF(id = ?, 'branch', model_type) WHERE path LIKE ?");
$updateBranchAncestor = $pdo->prepare("UPDATE branches SET ancestor_id = ? WHERE id = ?");
$getTreeId = $pdo->prepare("SELECT id FROM family_trees WHERE path = ?");

foreach ($branchHeads as $head) {
    $branchHeadPath = $head['path'];
    $branchTreeId   = $head['id'];

    $branchNum = (int)substr($branchHeadPath, 1, 2);
    $branchName = "Branch " . $branchNum;

    // Ensure branch exists
    $insertBranch->execute([$branchName]);
    $getBranch->execute([$branchName]);
    $branchId = $getBranch->fetchColumn();

    echo "Processing $branchHeadPath → $branchName (branch_id=$branchId)\n";

    // Assign all descendants of this branch head
    $likePattern = substr($branchHeadPath, 0, 3) . "%";
    $updateTreeBranch->execute([$branchId, $branchTreeId, $likePattern]);

    // Handle ancestor if mapped
    if (isset($branchHeadParentMap[$branchHeadPath])) {
        $ancestorHeadPath = $branchHeadParentMap[$branchHeadPath];
        $getTreeId->execute([$ancestorHeadPath]);
        $ancestorTree = $getTreeId->fetch();
        if ($ancestorTree) {
            $ancestorNum = (int)substr($ancestorHeadPath, 1, 2);
            $ancestorName = "Branch " . $ancestorNum;
            $getBranch->execute([$ancestorName]);
            $ancestorBranchId = $getBranch->fetchColumn();
            if ($ancestorBranchId) {
                $updateBranchAncestor->execute([$ancestorBranchId, $branchId]);
                echo " ↳ ancestor set to $ancestorName\n";
            } else {
                echo " ⚠ ancestor branch $ancestorName not found\n";
            }
        } else {
            echo " ⚠ ancestor head $ancestorHeadPath not found in tree\n";
        }
    }
}

echo "✅ Branch relationships fixed.\n";
