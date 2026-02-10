<?php

// Get all PHP files in the app/Filament/Resources directory
$files = glob('app/Filament/Resources/*.php');

// Define the mapping of navigation group names to translation keys
$navigationGroupMap = [
    'Aid Management' => 'aid_management',
    'Media' => 'media',
    'Categories' => 'categories',
    'Member Management' => 'member_management',
    'Comments Management' => 'comments_management',
    'Coupons' => 'coupons',
    'Family Management' => 'family_management',
    'Settings' => 'settings',
    'Communication' => 'communication',
    'News Management' => 'news_management',
    'Services' => 'services',
    'Volunteer Management' => 'volunteer_management',
];

// Process each file
foreach ($files as $file) {
    // Skip files that don't exist
    if (!file_exists($file)) {
        echo "File does not exist: $file\n";
        continue;
    }

    // Read the file content
    $content = file_get_contents($file);

    // Skip files that don't have a navigationGroup property
    if (!preg_match('/protected static \?string \$navigationGroup = \'([^\']+)\';/', $content, $matches)) {
        continue;
    }

    // Get the navigation group name
    $navigationGroupName = $matches[1];

    // Skip files that already have a getNavigationGroup method
    if (strpos($content, 'function getNavigationGroup') !== false) {
        echo "File already has getNavigationGroup method: $file\n";
        continue;
    }

    // Get the translation key for the navigation group name
    $translationKey = $navigationGroupMap[$navigationGroupName] ?? strtolower(str_replace(' ', '_', $navigationGroupName));

    // Add the getNavigationGroup method
    $newMethod = <<<EOT
    /**
     * @return string|null
     */
    public static function getNavigationGroup(): ?string
    {
        return __('aks.$translationKey');
    }

EOT;

    // Insert the new method after the navigationGroup property
    $pattern = '/(protected static \?string \$navigationGroup = \'[^\']+\';[\r\n]+)/';
    $replacement = '$1' . $newMethod;
    $newContent = preg_replace($pattern, $replacement, $content);

    // Write the updated content back to the file
    file_put_contents($file, $newContent);

    echo "Updated file: $file\n";
}

echo "Done!\n";
