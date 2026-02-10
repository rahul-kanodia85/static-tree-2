<?php

namespace App\Console\Commands;

use App\Models\Branch;
use App\Models\FamilyTree;
use App\Models\Generation;
use App\Models\OrphanRecord;
use App\Models\Person;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Maatwebsite\Excel\Facades\Excel;

class ImportFamilyDataCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'import:family-data {tree}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Import family data from Excel file to the database';

    /**
     * The path to the Excel file.
     *
     * @var string
     */
    protected $filePath = 'family-tree.xlsx';

    /**
     * The loaded data from Excel.
     *
     * @var array
     */
    protected $excelData = [];

    /**
     * The branch mapping (name => id).
     *
     * @var array
     */
    protected $branchMapping = [];

    /**
     * The generation mapping (name => id).
     *
     * @var array
     */
    protected $generationMapping = [];

    /**
     * The default generation ID.
     *
     * @var int|null
     */
    protected $defaultGenerationId = null;

    /**
     * The default branch ID.
     *
     * @var int|null
     */
    protected $defaultBranchId = null;

    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Validate the tree parameter
        $tree = $this->argument('tree');
        if (!in_array($tree, ['structural', 'static'])) {
            $this->error('The tree parameter must be either "structural" or "static".');
            return 1;
        }

        $this->info('Starting import process...');

        try {
            // Check if the Excel package is installed
            if (!class_exists('Maatwebsite\Excel\Facades\Excel')) {
                $this->error('The maatwebsite/excel package is not installed. Please install it using:');
                $this->line('composer require maatwebsite/excel');
                return 1;
            }

            // Check if the Excel file exists
            if (!Storage::disk('public')->exists($this->filePath)) {
                $this->error("Excel file not found at: storage/{$this->filePath}");
                return 1;
            }

            // Load the Excel file
            $this->info('Loading Excel file...');
            $this->loadExcelData();

            // Rebuild branches table
            $this->checkBranchesTable();

            // Rebuild generations table
            $this->checkGenerationsTable();

            // Import data based on the tree parameter
            if ($tree === 'structural') {
                $this->importStructuralData();
            } else {
                $this->importStaticData();
            }

            $this->info('Import completed successfully!');
            return 0;
        } catch (\Exception $e) {
            $this->error('An error occurred during import: ' . $e->getMessage());
            $this->error($e->getTraceAsString());
            return 1;
        }
    }

    /**
     * Load data from the Excel file.
     */
    protected function loadExcelData()
    {
        $this->excelData = Excel::toArray(null, storage_path('app/public/' . $this->filePath))[0];

        // Remove header row
        array_shift($this->excelData);

        $this->info('Excel data loaded: ' . count($this->excelData) . ' rows found.');
    }

    /**
     * Rebuild the branches table.
     */
    protected function checkBranchesTable()
    {
        $this->info('Rebuilding branches table...');

        // Extract unique branch names from Excel
        $branches = collect($this->excelData)
            ->pluck(3)
            ->filter()
            ->unique()
            ->values()
            ->all();

        $this->info('Found ' . count($branches) . ' unique branches.');

        // Create branch records
        $bar = $this->output->createProgressBar(count($branches));
        $bar->start();

        foreach ($branches as $branchName) {
            $branchExists = DB::table('branches_translations')
                ->where('name', $branchName)
                ->first();
            if (!$branchExists) {
                $branch = Branch::create();

                // Add translations for the branch name
                $branch->translations()->sync([
                    2 => ['name' => $branchName], // arabic
                    1 => ['name' => $branchName], // Using the same name for English as a fallback
                ]);

                $branch->save();

                // Store branch mapping for later use
                $this->branchMapping[$branchName] = $branch->id;
            } else {
                // Store branch mapping for later use
                $this->branchMapping[$branchName] = $branchExists->branch_id;
            }

            $bar->advance();
        }


        $defaultBranchTranslations = DB::table('branches_translations')
            ->where('name', 'Default Branch')
            ->first();
        if (!$defaultBranchTranslations) {
            $defaultBranch = Branch::create();

            // Add translations for the default branch
            $defaultBranch->translations()->sync([
                1 => ['name' => 'Default Branch'], // English
                2 => ['name' => 'الفرع الاساسي'], // arabic
            ]);
        } else {
            $defaultBranch = Branch::where('id', $defaultBranchTranslations->branch_id)->first();
        }

        $this->defaultBranchId = $defaultBranch->id;

        $bar->finish();
        $this->newLine();
        $this->info('Branches table rebuilt successfully.');
    }

    /**
     * Rebuild the generations table.
     */
    protected function checkGenerationsTable()
    {
        $this->info('Rebuilding generations table...');

        // Check if generation column exists in Excel
        $hasGenerationColumn = false;
        if (count($this->excelData) > 0) {
            $firstRow = $this->excelData[0];
            $hasGenerationColumn = isset($firstRow[4]) || array_key_exists(4, $firstRow);
        }

        if ($hasGenerationColumn) {
            // Extract unique generation names from Excel
            $generations = collect($this->excelData)
                ->pluck(4)
                ->filter()
                ->unique()
                ->values()
                ->all();

            $this->info('Found ' . count($generations) . ' unique generations.');

            // Create generation records
            $bar = $this->output->createProgressBar(count($generations));
            $bar->start();

            foreach ($generations as $generationName) {
                $generationExists = DB::table('generations_translations')
                    ->where('name', $generationName)
                    ->first();
                if (!$generationExists) {
                    $generation = Generation::create([
                        'color' => '#' . str_pad(dechex(mt_rand(0, 0xFFFFFF)), 6, '0', STR_PAD_LEFT),
                    ]);
                    // Add translations for the generation name
                    $generation->translations()->sync([
                        2 => ['name' => $generationName], // arabic
                        1 => ['name' => $generationName], // Using the same name for English as a fallback
                    ]);

                    // Store generation mapping for later use
                    $this->generationMapping[$generationName] = $generation->id;
                } else {
                    // Store generation mapping for later use
                    $this->generationMapping[$generationName] = $generationExists->generation_id;
                }

                $bar->advance();
            }

            $bar->finish();
            $this->newLine();
        }

        // Create default generation
        $this->info('Creating default generation.');

        $defaultGenerationTranslations = DB::table('generations_translations')
            ->where('name', 'Default Generation')
            ->first();

        if (!$defaultGenerationTranslations) {
            $defaultGeneration = Generation::create([
                'color' => '#' . str_pad(dechex(mt_rand(0, 0xFFFFFF)), 6, '0', STR_PAD_LEFT),
            ]);

            // Add translations for the default generation
            $defaultGeneration->translations()->sync([
                1 => ['name' => 'Default Generation'], // English
                2 => ['name' => 'الجيل الاساسي'], // arabic
            ]);
        } else {
            $defaultGeneration = Generation::where('id', $defaultGenerationTranslations->generation_id)->first();
        }

        $this->defaultGenerationId = $defaultGeneration->id;

        $this->info('Generations table rebuilt successfully.');
    }

    /**
     * Import data into the people table.
     */
    protected function importStructuralData()
    {
        $this->info('Importing data into people table...');

        $bar = $this->output->createProgressBar(count($this->excelData));
        $bar->start();

        $importedPeople = [];

        foreach ($this->excelData as $row) {
            // Skip rows with empty name
            if (empty($row[2])) {
                $bar->advance();
                continue;
            }

            // Map Excel data to database fields
            $personData = [
                'name' => $this->normalizeName($row[2] ?? ''),
                'sex' => $this->mapGender($row[5] ?? null),
                'condition' => $this->mapCondition($row[7] ?? null),
                'branch_id' => $this->getBranchId($row[3] ?? null),
                'generation_id' => $this->getGenerationId($row[4] ?? null),
                'birth_year' => $row[8] ?? (1900 + rand(30, 90)),
                'city_id' => isset($row[6]) && $row[6] && DB::table('cities_translations')->where('name', $row[6])->first()?->city_id ?: null
            ];

            if (!Person::where('name', $personData['name'])->exists()) {
                // Create the person record
                $person = Person::create($personData);

                // Store the person for parent detection
                $importedPeople[$person->name] = $person->id;
            } else {
                $existingPerson = Person::where('name', $personData['name'])->first();
                $existingPerson->update([
                    'name' => $this->normalizeName($row[2] ?? ''),
                    'sex' => $this->mapGender($row[5] ?? null) ?: $existingPerson->sex,
                    'condition' => $this->mapCondition($row[7] ?? null) ?: $existingPerson->condition,
                    'branch_id' => $this->getBranchId($row[3] ?? null) ?: $existingPerson->branch_id,
                    'generation_id' => $this->getGenerationId($row[4] ?? null) ?: $existingPerson->generation_id,
                    'birth_year' => $row[8] ?? (1900 + rand(30, 90)) ?: $existingPerson->birth_year,
                    'city_id' => isset($row[6]) && $row[6] && DB::table('cities_translations')->where('name', $row[6])->first()?->city_id ?: $existingPerson->city_id
                ]);
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine();

        // Detect and assign parents
        $this->detectAndAssignParents($importedPeople, Person::class);

        // Clean up orphaned records
        $this->cleanupOrphanedRecords(Person::class);

        $this->info('Data imported into people table successfully.');
    }

    /**
     * Import data into the family_trees table.
     */
    protected function importStaticData()
    {
        $this->info('Importing data into family_trees table...');

        $bar = $this->output->createProgressBar(count($this->excelData));
        $bar->start();

        foreach ($this->excelData as $row) {
            // Skip rows with empty path or name
            if (empty($row[1]) || empty($row[2])) {
                $bar->advance();
                continue;
            }

            $path = $row[1];
            $name = $this->normalizeName($row[2] ?? '');

            // Check if a record with this path already exists
            $existingRecord = FamilyTree::where('path', $path)->first();

            if ($existingRecord) {
                // Update the existing record with the new name
                $existingRecord->update([
                    'name' => $name,
                    'gender' => $this->mapGender(($row[5] ?? null), true) ?: $existingRecord->gender,
                    'is_live' => $this->mapCondition(($row[7] ?? null), true) ?: $existingRecord->is_live,
                    'branch_id' => $this->getBranchId($row[3] ?? null) ?: $existingRecord->branch_id,
                    'generation_id' => $this->getGenerationId($row[4] ?? null) ?: $existingRecord->generation_id,
                    'birth_year' => $row[8] ?? (1900 + rand(30, 90)) ?: $existingRecord->birth_year,
                    'city_id' => isset($row[6]) && $row[6] && DB::table('cities_translations')->where('name', $row[6])->first()?->city_id ?: $existingRecord->city_id
                ]);
            } else {
                // Create new record with default values
                $familyTreeData = [
                    'name' => $name,
                    'gender' => $this->mapGender(($row[5] ?? null), true), // Default gender (male)
                    'is_live' => $this->mapCondition(($row[7] ?? null), true), // Default is_live (alive)
                    'branch_id' => $this->defaultBranchId,
                    'generation_id' => $this->defaultGenerationId,
                    'birth_year' => $row[8] ?? (1900 + rand(30, 90)),
                    'city_id' => isset($row[6]) && $row[6] && DB::table('cities_translations')->where('name', $row[6])->first()?->city_id ?: null,
                    'marital_status' => 1, // Married by default
                    'status' => 1, // Default status
                ];

                // Create the family tree record
                FamilyTree::create($familyTreeData);
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine();

        $this->info('Data imported into family_trees table successfully.');
    }

    /**
     * Detect and assign parents based on name matching.
     *
     * @param array $importedRecords
     * @param string $modelClass
     */
    protected function detectAndAssignParents($importedRecords, $modelClass)
    {
        $this->info('Detecting and assigning parents...');

        DB::table('orphan_records')->truncate();

        $bar = $this->output->createProgressBar(count($importedRecords));
        $bar->start();

        foreach ($importedRecords as $name => $id) {
            // Normalize name to collapse multiple spaces and trim
            $name = $this->normalizeName($name);

            // Split the name into parts
            $nameParts = explode(' ', $name);

            $parentFound = false;

            // Method 1: Find parent using "بن" format
            $firstBenIndex = array_search('بن', $nameParts);

            if ($firstBenIndex !== false && isset($nameParts[$firstBenIndex + 1])) {
                // Keep everything after the first "بن"
                $trimmedParts = array_slice($nameParts, $firstBenIndex + 1);

                // Try to find a parent by matching the remaining parts
                $potentialParentName = $this->normalizeName(implode(' ', $trimmedParts));
                foreach ($importedRecords as $parentFullName => $parentId) {
                    $parentFullNameNormalized = $this->normalizeName($parentFullName);
                    if (Str::startsWith($parentFullNameNormalized, $potentialParentName)) {
                        // Update the record with the parent_id
                        $modelClass::where('id', $id)->update(['parent_id' => $parentId]);
                        $parentFound = true;
                        break;
                    }
                }
            }

            // Method 2: If no parent found using "بن" format, try without "بن" format
            if (!$parentFound && count($nameParts) > 1) {
                // Assume format without "بن": first name is the person, rest could be ancestors
                // Skip the first name (person's own name) and use the second name as potential parent's first name
                $potentialParentFirstName = $this->normalizeName($nameParts[1]);

                // If there are more parts, include them to form a more complete potential parent name
                $potentialParentName = $potentialParentFirstName;
                if (count($nameParts) > 2) {
                    $potentialParentName = $this->normalizeName(implode(' ', array_slice($nameParts, 1)));
                }

                foreach ($importedRecords as $parentFullName => $parentId) {
                    $parentFullNameNormalized = $this->normalizeName($parentFullName);

                    // Check if the parent's name starts with the potential parent name
                    // This is more flexible and consistent with how we handle the "بن" format
                    if (Str::startsWith($parentFullNameNormalized, $potentialParentName)) {
                        // Update the record with the parent_id
                        $modelClass::where('id', $id)->update(['parent_id' => $parentId]);
                        $parentFound = true;
                        break;
                    }
                }
            }

            // If no parent was found, store the name in the orphan_records table
            if (!$parentFound) {
                OrphanRecord::create(['name' => $name]);
            }

            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info('Parent detection completed.');
    }

    /**
     * Map gender value from Excel to database value.
     *
     * @param string|null $gender
     * @return string
     */
    protected function mapGender($gender, $isFamilyTree = false)
    {
        if (!$gender) {
            return $isFamilyTree ? 1 : 'male'; // Default to male
        }

        return strtolower(trim($gender)) === 'ذكر' || strtolower(trim($gender)) === 'male'
            ? match ($isFamilyTree) {
                true => 1,
                false => 'male'
            }
            : match ($isFamilyTree) {
                true => 2,
                false => 'female'
            };
    }

    /**
     * Map condition value from Excel to database value.
     *
     * @param string|null $condition
     * @return string
     */
    protected function mapCondition($condition, $isFamilyTree = false)
    {
        if (!$condition) {
            return $isFamilyTree ? 1 : 'alive'; // Default to alive
        }

        return strtolower(trim($condition)) === 'حي' || strtolower(trim($condition)) === 'حى' || strtolower($condition) === 'alive'
            ? match ($isFamilyTree) {
                true => 1,
                false => 'alive'
            }
            : match ($isFamilyTree) {
                true => 0,
                false => 'deceased'
            };
    }

    /**
     * Get branch ID from branch name.
     *
     * @param string|null $branchName
     * @return int|null
     */
    protected function getBranchId($branchName)
    {
        if (!$branchName) {
            return $this->defaultBranchId;
        }

        return $this->branchMapping[$branchName] ?? null;
    }

    /**
     * Get generation ID from generation name.
     *
     * @param string|null $generationName
     * @return int|null
     */
    protected function getGenerationId($generationName)
    {
        if (!$generationName) {
            return $this->defaultGenerationId;
        }

        return $this->generationMapping[$generationName] ?? $this->defaultGenerationId;
    }

    /**
     * Normalize a name string: trim, replace non-breaking spaces, and collapse multiple whitespace to a single space.
     *
     * @param string|null $name
     * @return string
     */
    protected function normalizeName($name)
    {
        if (!$name) {
            return '';
        }

        // Replace common non-breaking space bytes (if present) with a normal space
        $name = str_replace(["\xc2\xa0", "\u{00A0}"], ' ', $name);

        // Trim and collapse any sequence of whitespace (including tabs/newlines) into a single space
        $name = preg_replace('/\s+/u', ' ', trim($name));

        // Remove spaces after the word "عبد"
        $name = preg_replace('/عبد\s+/u', 'عبد', $name);

        return $name;
    }

    /**
     * Clean up orphaned records (records with null parent_id except the root) and their children.
     *
     * @param string $modelClass
     */
    protected function cleanupOrphanedRecords($modelClass)
    {
        $this->info('Cleaning up orphaned records...');

        // Find all records with null parent_id
        $recordsWithNullParent = $modelClass::whereNull('parent_id')->get();

        if ($recordsWithNullParent->count() <= 1) {
            $this->info('No orphaned records found.');
            return;
        }

        // Keep the first record as the root
        $root = $recordsWithNullParent->first();

        // Get orphaned records (all records with null parent_id except the root)
        $orphanedRecords = $recordsWithNullParent->where('id', '!=', $root->id);

        if ($orphanedRecords->isEmpty()) {
            $this->info('No orphaned records found.');
            return;
        }

        $this->info('Found ' . $orphanedRecords->count() . ' orphaned records. Deleting them and their children...');

        $bar = $this->output->createProgressBar($orphanedRecords->count());
        $bar->start();

        foreach ($orphanedRecords as $orphanedRecord) {
            // Delete the orphaned record and all its children recursively
            $this->deleteRecordAndChildren($modelClass, $orphanedRecord->id);
            $bar->advance();
        }

        $bar->finish();
        $this->newLine();
        $this->info('Orphaned records cleanup completed.');
    }

    /**
     * Recursively delete a record and all its children.
     *
     * @param string $modelClass
     * @param int $recordId
     */
    protected function deleteRecordAndChildren($modelClass, $recordId)
    {
        // Find all children of this record
        $children = $modelClass::where('parent_id', $recordId)->get();

        // Recursively delete all children
        foreach ($children as $child) {
            $this->deleteRecordAndChildren($modelClass, $child->id);
        }

        // Delete the record itself
        $modelClass::where('id', $recordId)->delete();
    }
}
