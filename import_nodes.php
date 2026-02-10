<?php

// --- 1. CONFIGURE YOUR DATABASE CONNECTION ---
$dbHost = '127.0.0.1';
$dbName = 'al_saleh';
$dbUser = 'root';
$dbPass = 'Pa$$w0rd';
$jsonFile = 'Seed.json';
// -------------------------------------------

// ----------------- 2. CONNECT TO DB -----------------
try {
    $pdo = new PDO("mysql:host=$dbHost;dbname=$dbName;charset=utf8mb4", $dbUser, $dbPass, [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    echo "-> Connected to DB '$dbName'.\n";
} catch (PDOException $e) {
    die("-> DB CONNECTION FAILED: " . $e->getMessage() . "\n");
}

try {
    // ----------------- 3. PREPARE SCHEMA -----------------
    echo "-> Preparing schema...\n";
    $pdo->exec("CREATE TABLE IF NOT EXISTS `generations` (
        `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        `level` INT UNSIGNED,
        `leaf_template` VARCHAR(191)
    );");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `branches` (
        `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        `name` VARCHAR(191),
        `ancestor_id` BIGINT UNSIGNED
    );");

    $pdo->exec("CREATE TABLE IF NOT EXISTS `family_trees` (
        `id` BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
        `parent_id` BIGINT UNSIGNED NULL,
        `name` VARCHAR(191),
        `nickname` VARCHAR(191),
        `position` VARCHAR(191),
        `path` VARCHAR(191),
        `branch_id` BIGINT UNSIGNED NULL,
        `generation_id` BIGINT UNSIGNED NULL,
        `is_live` TINYINT,
        `gender` TINYINT,
        `model_type` VARCHAR(50),
        `status` TINYINT,
        `marital_status` TINYINT,
        `created_at` DATETIME,
        `updated_at` DATETIME
    );");

    // ----------------- 4. CLEAR TABLES -----------------
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 0;");
    $pdo->exec("TRUNCATE TABLE `family_trees`");
    $pdo->exec("TRUNCATE TABLE `branches`");
    $pdo->exec("TRUNCATE TABLE `generations`");
    $pdo->exec("SET FOREIGN_KEY_CHECKS = 1;");
    echo "-> Tables cleared.\n";

    // ----------------- 5. LOAD JSON -----------------
    $jsonString = file_get_contents($jsonFile);
    if ($jsonString === false) throw new Exception("$jsonFile not found.");
    $jsonData = json_decode($jsonString, true);
    echo "-> Loaded JSON.\n";

    // ----------------- 6. FLATTEN JSON & CAPTURE PARENTS -----------------
    function flattenTree(array $nodes, ?string $parentId, array &$out) {
        foreach ($nodes as $node) {
            $id = $node['memberId']; // Already in Bxx-Gxx-Mxxx format
            $out[$id] = [
                'id' => $id,
                'firstName' => $node['firstName'] ?? '',
                'branch' => (int)substr($id, 1, 2),
                'generation' => (int)substr($id, 5, 2),
                'memberNum' => (int)substr($id, 9, 3),
                'isAlive' => $node['isAlive'] ?? 1,
                'parent' => $parentId
            ];
            if (!empty($node['children'])) {
                flattenTree($node['children'], $id, $out);
            }
        }
    }
    $flatNodes = [];
    flattenTree($jsonData, null, $flatNodes);
    echo "-> Flattened tree: " . count($flatNodes) . " nodes.\n";

    // ----------------- 7. POPULATE GENERATIONS -----------------
    $genLevelToDbId = [];
    $uniqueGens = array_unique(array_column($flatNodes, 'generation'));
    sort($uniqueGens);
    $stmtGen = $pdo->prepare("INSERT INTO generations (level, leaf_template) VALUES (?, ?)");
    foreach ($uniqueGens as $g) {
        $stmtGen->execute([$g, 'gen'.$g]);
        $genLevelToDbId[$g] = $pdo->lastInsertId();
    }
    echo "-> Populated generations.\n";

    // ----------------- 8. POPULATE BRANCHES -----------------
    $branchNumToDbId = [];
    // Insert empty branches
    $stmtBranch = $pdo->prepare("INSERT INTO branches () VALUES ()");
    // Prepare branch_translations insert
    $stmtTranslation = $pdo->prepare("
    INSERT INTO branches_translations (branch_id, translation_id, name)
    VALUES (?, ?, ?)
    ");

    // Get unique branches from your data
    $uniqueBranches = array_unique(array_column($flatNodes, 'branch'));

    foreach ($uniqueBranches as $b) {
        // 1️⃣ Insert empty branch
        $stmtBranch->execute();
        $branchId = $pdo->lastInsertId();
        $branchNumToDbId[$b] = $branchId;

        // 2️⃣ Insert two translations (Arabic/English for example)
        $translations = [
            ['translation_id' => 1, 'name' => 'Branch ' . $b],
            ['translation_id' => 2, 'name' => 'Branch ' . $b], // or another language
        ];

        foreach ($translations as $t) {
            $stmtTranslation->execute([$branchId, $t['translation_id'], $t['name']]);
        }
    }
    echo "-> Populated branches.\n";

    // ----------------- 9. BRANCH HEAD → PARENT MAP -----------------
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

    // ----------------- 10. INSERT TREE NODES -----------------
    $pdo->beginTransaction();
    $stmtTree = $pdo->prepare("
        INSERT INTO family_trees (id, parent_id, name, nickname, position, path, branch_id, generation_id, is_live, gender, model_type, status, marital_status, created_at, updated_at)
        VALUES (:id, :parent_id, :name, :nickname, :position, :path, :branch_id, :generation_id, :is_live, 1, 'member', 1, 5, NOW(), NOW())
    ");

    $finalPathToDbId = [];
    $dbIdToPosition = [];
    $parentChildCounters = [];
    $branchAncestor = [];

    $idCounter = 1;
    foreach ($flatNodes as $node) {
        $parentFinalPath = $node['parent'];

        // Handle branch head parents via explicit map
        if (isset($branchHeadParentMap[$node['id']])) {
            $parentFinalPath = $branchHeadParentMap[$node['id']];
        }

        $parentDbId = null;
        $parentPosition = '';
        if ($parentFinalPath) {
            if (!isset($finalPathToDbId[$parentFinalPath])) {
                throw new Exception("Parent '$parentFinalPath' not found for '{$node['id']}'");
            }
            $parentDbId = $finalPathToDbId[$parentFinalPath];
            $parentPosition = $dbIdToPosition[$parentDbId];
        }

        $newPosition = ($parentDbId === null) ? '0' : $parentPosition . ($parentChildCounters[$parentDbId] = ($parentChildCounters[$parentDbId] ?? -1) + 1);

        $branchDbId = $branchNumToDbId[$node['branch']];
        if (!isset($branchAncestor[$branchDbId])) {
            $branchAncestor[$branchDbId] = $idCounter;
        }

        $stmtTree->execute([
            ':id' => $idCounter,
            ':parent_id' => $parentDbId,
            ':name' => $node['firstName'],
            ':nickname' => $node['id'],
            ':position' => $newPosition,
            ':path' => $node['id'],
            ':branch_id' => $branchDbId,
            ':generation_id' => $genLevelToDbId[$node['generation']],
            ':is_live' => $node['isAlive']
        ]);

        $finalPathToDbId[$node['id']] = $idCounter;
        $dbIdToPosition[$idCounter] = $newPosition;
        $idCounter++;
    }
    $pdo->commit();
    echo "-> Inserted all tree nodes.\n";

    // ----------------- 11. LINK BRANCHES TO ANCESTORS -----------------
    $stmtUpdateBranch = $pdo->prepare("UPDATE branches SET ancestor_id = ? WHERE id = ?");
    foreach ($branchAncestor as $branchId => $ancestorId) {
        $stmtUpdateBranch->execute([$ancestorId, $branchId]);
    }
    echo "-> Linked branches to ancestors.\n";

    // ----------------- 12. FOREIGN KEYS -----------------
    //$pdo->exec("ALTER TABLE `family_trees` ADD CONSTRAINT `tree_branch_id_foreign` FOREIGN KEY (`branch_id`) REFERENCES `branches` (`id`) ON DELETE SET NULL");
    //$pdo->exec("ALTER TABLE `family_trees` ADD CONSTRAINT `tree_generation_id_foreign` FOREIGN KEY (`generation_id`) REFERENCES `generations` (`id`) ON DELETE SET NULL");

    echo "Script finished successfully!\n";

} catch (Exception $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    die("-> !! ERROR: " . $e->getMessage() . "\n");
}

?>
