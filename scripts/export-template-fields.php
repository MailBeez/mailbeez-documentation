<?php
// php scripts/export-template-fields.php /path/to/catalog/mailhive [additional/mailhive ...]
$roots = array_slice($argv, 1);
if (!$roots || !is_file($roots[0] . '/common/classes/mailbeez_template_fields.php')) {
    throw new RuntimeException('Supply the assembled mailhive directory first.');
}
require_once $roots[0] . '/common/classes/mailbeez_template_fields.php';

$pages = dirname(__DIR__) . '/pages/03.documentation';
$flows = $pages . '/04.mailbeez';
$archive = glob($flows . '/*.community-modules', GLOB_ONLYDIR);
if (count($archive) !== 1) {
    throw new RuntimeException('Expected the Community module archive in the V5 flow directory.');
}
$community = [];
foreach (glob($archive[0] . '/*', GLOB_ONLYDIR) as $folder) {
    $community[preg_replace('/^\d+\./', '', basename($folder))] = true;
}

$contexts = [];
$moduleFolders = [];
foreach ($roots as $root) {
    $directory = $root . '/mailbeez';
    foreach (glob($directory . '/*.php') as $entry) {
        $module = basename($entry, '.php');
        if (!is_file($entry) || isset($community[$module])) {
            continue;
        }
        $files = array_merge([$entry], glob($directory . '/' . $module . '/submodules/*.php'));
        foreach ($files as $file) {
            $step = basename($file, '.php');
            $fields = mailbeez_template_fields::forModule($module, $step, $directory);
            if ($fields) {
                $contexts[$module][$step] = $fields;
                $moduleFolders[$module] = $directory . '/' . $module;
            }
        }
    }
}
ksort($contexts);

function html($text) {
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function moduleTitle($module, $flows, $language, $folder) {
    $slug = $module === 'mb_newsletter' ? 'newsletter' : $module;
    $guide = glob($flows . '/*.' . $slug . '/default.' . $language . '.md');
    if ($guide && preg_match('/^title:\s*(.+)$/m', file_get_contents($guide[0]), $match)) {
        return trim(trim($match[1]), "\"'");
    }
    $file = $folder . '/languages/' . ($language === 'de' ? 'german' : 'english') . '.php';
    if (!is_file($file)) {
        $file = $folder . '/languages/english.php';
    }
    // Some separately distributed modules have a language file but no V5 guide.
    $title = "/mh_define\\('(?:MAILBEEZ_[A-Z_]+_TEXT_TITLE)',\\s*'([^']+)'\\)/";
    if (is_file($file) && preg_match($title, file_get_contents($file), $match)) {
        return html_entity_decode(trim($match[1]), ENT_QUOTES, 'UTF-8');
    }
    return $module;
}

function stepTitle($step, $module, $language) {
    if ($step === $module) {
        return $language === 'de' ? 'Modul' : 'Module';
    }
    $newsletter = [
        'mb_newsletter_optin' => ['Prospect opt-in', 'Opt-in Interessenten'],
        'mb_newsletter_optin_customers' => ['Customer opt-in', 'Opt-in Kunden'],
        'mb_newsletter_optin_coupon' => ['Prospect confirmation', 'Bestätigung Interessenten'],
        'mb_newsletter_optin_customers_coupon' => ['Customer confirmation', 'Bestätigung Kunden'],
    ];
    if (isset($newsletter[$step])) {
        return $newsletter[$step][$language === 'de' ? 1 : 0];
    }
    return $step;
}

$dictionary = array_map(static function ($line) {
    return explode("\t", $line);
}, file(__DIR__ . '/template-field-descriptions.tsv', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES));
array_shift($dictionary);
$fieldsInDocs = [];
foreach ($dictionary as $record) {
    $fieldsInDocs[preg_split('/[.\[]/', $record[0])[0]] = true;
}
foreach ($contexts as $steps) {
    foreach ($steps as $step => $fields) {
        $missing = array_diff($fields, array_keys($fieldsInDocs));
        if ($missing) {
            throw new RuntimeException($step . ' needs field descriptions for ' . implode(', ', $missing));
        }
    }
}

// Existing guide sprites are shared with cards. Additional modules use the compact
// app identity, including its default tile when the module supplies no artwork.
$app = $roots[0] . '/app_dev';
require_once $app . '/components/Base.php';
require_once $app . '/components/Ui/ModuleIdentity.php';
require_once $app . '/components/Support/Palette.php';
require_once __DIR__ . '/module-identity-svg.php';
$palette = palettes($app);
$defaultTile = \Components\Ui\ModuleIdentity::render([], ['size' => 'sm', 'plain_title' => true]);
if (!preg_match('~class="[^"]*? (bg-[^" ]+ text-[^" ]+)"[^>]*>\s*(<svg\b.*?</svg>)~s', $defaultTile, $match)) {
    throw new RuntimeException('Cannot read the default compact BeezUI identity.');
}
[, $defaultColor, $defaultSvg] = $match;
$referenceDir = $pages . '/25.content/04.template-fields';
$identities = [];
$fieldGroups = [];
foreach ($contexts as $module => $steps) {
    $groups = [];
    foreach ($steps as $step => $fields) {
        sort($fields, SORT_STRING);
        $groups[implode(' ', $fields)][] = $step;
    }
    // A module-level contract can match a later step. Keep the displayed steps in sequence.
    $ordered = [];
    foreach ($groups as $members) {
        $children = array_values(array_diff($members, [$module]));
        $ordered[$children[0] ?? ''] = $members;
    }
    ksort($ordered, SORT_NATURAL);
    $fieldGroups[$module] = array_values($ordered);

    $slug = $module === 'mb_newsletter' ? 'newsletter' : $module;
    if (glob($flows . '/*.' . $slug . '/card-identity.svg')) {
        $identities[$module] = ['guide' => '/mailbeez/' . $slug];
        continue;
    }
    $source = php_strip_whitespace($moduleFolders[$module] . '.php');
    $svg = literalProperty($source, 'svg_icon', $defaultSvg);
    $color = literalProperty($source, 'color', $defaultColor);
    $asset = ($svg === $defaultSvg && $color === $defaultColor ? 'module-default' : $module) . '.svg';
    $image = tileImage($svg, $color, $palette);
    $path = $referenceDir . '/' . $asset;
    if (!is_file($path) || file_get_contents($path) !== $image) {
        file_put_contents($path, $image);
    }
    $identities[$module] = ['asset' => $asset];
}

function groupTitle(array $steps, $module, $language) {
    $de = $language === 'de';
    if (count($steps) > 1) {
        $steps = array_values(array_diff($steps, [$module]));
    }
    $numbers = [];
    $names = [];
    foreach ($steps as $step) {
        if (preg_match('/_step(\d+)$/', $step, $match)) {
            $numbers[] = (int) $match[1];
        } else {
            $names[] = stepTitle($step, $module, $language);
        }
    }
    if ($numbers) {
        $plural = count($numbers) > 1;
        $range = $plural && $numbers === range(min($numbers), max($numbers));
        $names[] = ($de ? ($plural ? 'Schritte ' : 'Schritt ') : ($plural ? 'Steps ' : 'Step '))
            . ($range ? min($numbers) . '–' . max($numbers) : implode(', ', $numbers));
    }
    return implode(' / ', $names);
}

$aliases = [
    'firstname' => 'FIRSTNAME', 'lastname' => 'LASTNAME',
    'email_address' => 'EMAIL', 'customers_id' => 'CUSTOMER_ID',
];
$marker = '<!-- template-field-matrix -->';
foreach (['de', 'en'] as $language) {
    $de = $language === 'de';
    $path = $pages . '/25.content/04.template-fields/default.' . $language . '.md';
    $content = file_get_contents($path);
    if (substr_count($content, $marker) !== 1) {
        throw new RuntimeException('Missing field table marker in ' . $path);
    }

    $names = [];
    $options = [];
    foreach ($contexts as $module => $steps) {
        $names[$module] = moduleTitle($module, $flows, $language, $moduleFolders[$module]);
    }
    asort($names, SORT_NATURAL | SORT_FLAG_CASE);
    foreach ($names as $module => $name) {
        $option = ['code' => $module, 'name' => $name] + $identities[$module];
        if (count($fieldGroups[$module]) > 1) {
            foreach ($fieldGroups[$module] as $members) {
                $representative = $members[0] === $module ? 'base:' . $module : $members[0];
                $option['groups'][] = ['code' => $representative, 'name' => groupTitle($members, $module, $language)];
            }
        }
        $options[] = $option;
    }
    $intro = rtrim(explode($marker, $content, 2)[0]);
    $intro = preg_replace('/^field_modules:.*\n(?:  - .*\n)*/m', '', $intro);
    $metadata = '';
    foreach ($options as $option) {
        $metadata .= "\n  - " . json_encode($option, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    }
    $intro = preg_replace_callback('/^---$/m', static function () use ($metadata) {
        return "---\nfield_modules:" . $metadata;
    }, $intro, 1);
    $lines = [$intro, '', $marker, '',
        '<div class="field-filters compat-controls" hidden>',
        '<div class="compat-platform-field" data-picker-slot></div>',
        '<label>' . ($de ? 'Platzhalter suchen' : 'Find a placeholder') . '<input type="search" class="reference-field"></label>',
        '<output aria-live="polite"></output>', '</div>', '',
        '<table class="field-table">', '<thead><tr>'];
    $headers = $de ? ['Platzhalter', 'Beschreibung', 'Beispiel', 'Module']
                   : ['Placeholder', 'Description', 'Example', 'Modules'];
    foreach ($headers as $header) {
        $lines[] = '<th scope="col">' . $header . '</th>';
    }
    $lines[] = '</tr></thead><tbody>';
    foreach ($dictionary as $record) {
        [$field, $scope, $english, $german, $sample] = $record;
        $base = preg_split('/[.\[]/', $field)[0];
        $available = [];
        $labels = [];
        if ($scope === 'shared' || $scope === 'main') {
            $compatibility = $scope === 'main' ? ($de ? 'Hauptvorlage' : 'Main template')
                : ($de ? 'Alle Versandmodule' : 'All sending modules');
        } else {
            foreach ($names as $module => $name) {
                if ($scope !== 'module' && $scope !== $module) {
                    continue;
                }
                $steps = $contexts[$module];
                $supported = array_keys(array_filter($steps, static function ($fields) use ($base) {
                    return in_array($base, $fields, true);
                }));
                if (!$supported) {
                    continue;
                }
                // Selecting the family includes fields from any of its sending steps.
                $available[$module] = true;
                foreach ($supported as $step) {
                    $available[$step === $module ? 'base:' . $module : $step] = true;
                }
                $label = html($name);
                if (count($supported) !== count($steps)) {
                    $label .= ' (' . html(groupTitle($supported, $module, $language)) . ')';
                }
                $labels[] = $label;
            }
            if (!$labels) {
                continue;
            }
            $compatibility = implode('<br>', $labels);
            if (count($labels) > 2) {
                $summary = count($labels) . ($de ? ' Module' : ' modules');
                $compatibility = '<details><summary>' . $summary . '</summary>' . $compatibility . '</details>';
            }
        }
        $placeholder = '[[$' . $field . ']]';
        if ($scope === 'main' || strpos($field, '[product]') !== false) {
            $placeholder = '{$' . $field . '}';
        } elseif (in_array($field, ['products', 'coupon', 'coupon_data_array', 'addProductsData'], true)) {
            $placeholder = '[[if $' . $field . ']]…[[/if]]';
        }
        $code = '<code>' . html($placeholder) . '</code>';
        if (isset($aliases[$field])) {
            $code .= '<br><code>[[' . $aliases[$field] . ']]</code>';
        }
        $scopeIDs = $available ? implode(' ', array_keys($available)) : '*';
        $lines[] = '<tr data-contexts="' . html($scopeIDs) . '">';
        $lines[] = '<th scope="row">' . $code . '</th>';
        $lines[] = '<td>' . html($de ? $german : $english) . '</td>';
        $lines[] = '<td data-label="' . $headers[2] . '">' . html($de ? ($record[5] ?? $sample) : $sample) . '</td>';
        $lines[] = '<td data-label="' . $headers[3] . '">' . $compatibility . '</td></tr>';
    }
    $lines[] = '</tbody></table>';
    file_put_contents($path, implode("\n", $lines) . "\n");
}
