<?php
// Export presentation assets only. Module constructors can access a shop database.
use Components\Configuration\Directory;
use Components\Data\Live\LiveModuleProvider;

if ($argc !== 3) {
    fwrite(STDERR, "Usage: php scripts/export-card-identities.php MAILHIVE_DIR HELIOS_CATALOG_JSON\n");
    exit(2);
}
$hive = realpath($argv[1]);
$app = $hive . '/app_dev';
require $app . '/components/Base.php';
require $app . '/components/Configuration/Directory.php';
require $app . '/components/Support/Palette.php';
require $app . '/components/ModuleLoader.php';
require $app . '/components/Data/Contracts/ModuleProvider.php';
require $app . '/components/Data/Live/LiveModuleProvider.php';
$catalog = json_decode(file_get_contents($argv[2]), true, 512, JSON_THROW_ON_ERROR);
$root = dirname(__DIR__) . '/pages/03.documentation';

require_once __DIR__ . '/module-identity-svg.php';

function targets(string $overview, string $root, array $catalog): array
{
    $folders = [];
    foreach ($catalog['pages'][$overview]['sources'] as $filename) {
        $file = $root . '/' . $overview . '/' . $filename;
        preg_match_all('/\[doc-link-card\b[^\]\n]*?\bhref="([^"]+)"/', file_get_contents($file), $links);
        foreach ($links[1] as $url) {
            if (!isset($catalog['canonical'][$url])) {
                throw new RuntimeException("Unknown card destination $url");
            }
            $folders[$catalog['canonical'][$url]] = true;
        }
    }
    return array_keys($folders);
}

// Use the same normalizer as the Extensions table and install catalog. Its public
// collection API scans an installed shop. Only the per-item step is needed offline.
$extensionItem = (new ReflectionMethod(LiveModuleProvider::class, 'buildExtensionItem'))
    ->getClosure(new LiveModuleProvider());
$beez = file_get_contents($hive . '/common/classes/beez.php');
preg_match_all("/\\bconst\\s+(GROUP_\\w+)\\s*=\\s*'([^']+)'/", $beez, $groupConstants, PREG_SET_ORDER);
$groups = array_column($groupConstants, 2, 1);

$sections = [
    'automatic-processing' => 'automation', 'appearance' => 'app_ui', 'sender-addresses' => 'config_senders',
    'tracking-codes' => 'config_analytics_custom', 'preview-test-data' => 'config_preview_data',
    'language-assignment' => 'language_assignment',
];
$palettes = palettes($app);
$images = [];
$overviews = ['04.mailbeez', '26.extensions/01.addons', '26.extensions/02.integrations', '06.configbeez'];
foreach ($overviews as $overview) {
    foreach (targets($overview, $root, $catalog) as $folder) {
        // The Automation overview also links to guides without a module identity.
        if ($folder === '04.mailbeez/60.custom-flows' || strpos($folder, '11.cookbook/') === 0) {
            continue;
        }
        $code = preg_replace('/^\d+\./', '', basename($folder));
        if ($overview === '06.configbeez') {
            $key = $sections[$code] ?? $code;
            $images[$folder] = tileImage(Directory::icon($key), Directory::iconClass($key), $palettes);
            continue;
        }
        // A filter can belong to another package. Use its own display metadata.
        $code = $code === 'sitezen' ? 'config_sitezen' : $code;
        $type = $overview === '04.mailbeez' ? 'mailbeez' : (strpos($code, 'filter_') === 0 ? 'filterbeez' : 'configbeez');
        $file = "$hive/$type/$code.php";
        $source = file_get_contents($file);
        $svg = literalProperty($source, 'svg_icon');
        $color = literalProperty($source, 'color');
        if ($type !== 'mailbeez') {
            // Read the module's declared group without running its database-backed constructor.
            if (preg_match('/\$this->group\s*=\s*(?:self|beez)::(GROUP_\w+)\s*;/', $source, $match)) {
                if (!isset($groups[$match[1]])) {
                    throw new RuntimeException("Unknown group $match[1] in $file");
                }
                $group = $groups[$match[1]];
            } else {
                $group = literalProperty($source, 'group');
            }
            // The app also recognizes older integrations by group when no type is declared.
            $extensionType = literalProperty($source, 'extension_type',
                $group === $groups['GROUP_INTEGRATIONS'] ? 'integration' : null);
            $item = $extensionItem([
                'key' => $code, 'group' => $group, 'svg_icon' => $svg, 'color' => $color,
                'title' => '', 'desc' => '', 'blueprint' => '', 'config_keys' => [],
            ], $extensionType);
            $svg = $item['svg_icon'];
            $color = $item['color'];
        }
        $images[$folder] = tileImage($svg, $color, $palettes);
    }
}
$newsletter = file_get_contents($hive . '/mailbeez/mb_newsletter.php');
$images['04.mailbeez/21.newsletter'] = tileImage(literalProperty($newsletter, 'svg_icon'), literalProperty($newsletter, 'color'), $palettes);

foreach ($images as $folder => $image) {
    $file = "$root/$folder/card-identity.svg";
    if (!is_file($file) || file_get_contents($file) !== $image) {
        if (file_put_contents($file, $image) === false) {
            throw new RuntimeException("Failed to write $file");
        }
    }
}
echo count($images) . " guide identities exported.\n";
