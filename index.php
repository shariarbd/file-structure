<?php
ini_set('max_execution_time', 300);

$ignoreFolders = ['.git', 'node_modules', 'vendor', '.svn', '.idea', '.vscode', '.gitattributes'];
$ignoreFiles   = ['.DS_Store', 'Thumbs.db'];

function generateTree($dir, $prefix = '', $ignoreFolders = [], $ignoreFiles = []) {
    $output = '';

    if (!is_dir($dir)) {
        return "Invalid directory path.";
    }

    $items = scandir($dir);
    $items = array_diff($items, ['.', '..']);

    // Remove ignored items
    $items = array_filter($items, function($item) use ($ignoreFolders, $ignoreFiles) {
        if (in_array($item, $ignoreFolders)) return false;
        if (in_array($item, $ignoreFiles)) return false;
        return true;
    });

    // Sort folders first
    usort($items, function($a, $b) use ($dir) {
        $aPath = $dir . DIRECTORY_SEPARATOR . $a;
        $bPath = $dir . DIRECTORY_SEPARATOR . $b;

        if (is_dir($aPath) && !is_dir($bPath)) return -1;
        if (!is_dir($aPath) && is_dir($bPath)) return 1;

        return strcasecmp($a, $b);
    });

    $items = array_values($items);
    $total = count($items);
    $count = 0;

    foreach ($items as $item) {
        $count++;
        $path = $dir . DIRECTORY_SEPARATOR . $item;
        $isLast = ($count === $total);

        $connector = $isLast ? '└── ' : '├── ';
        $displayName = is_dir($path) ? $item . '/' : $item;

        $output .= $prefix . $connector . $displayName . PHP_EOL;

        if (is_dir($path)) {
            $newPrefix = $prefix . ($isLast ? '    ' : '│   ');
            $output .= generateTree($path, $newPrefix, $ignoreFolders, $ignoreFiles);
        }
    }

    return $output;
}

$structure = '';
$folderPath = '';

if (isset($_POST['folder_path'])) {
    $folderPath = rtrim(trim($_POST['folder_path']), DIRECTORY_SEPARATOR);

    if (is_dir($folderPath)) {
        $rootName = basename($folderPath);
        $structure .= $rootName . '/' . PHP_EOL;
        $structure .= generateTree($folderPath, '', $ignoreFolders, $ignoreFiles);
    } else {
        $structure = "Invalid directory path.";
    }
}

// Download as TXT
if (isset($_POST['download_txt']) && !empty($_POST['folder_path'])) {
    $folderPath = rtrim(trim($_POST['folder_path']), DIRECTORY_SEPARATOR);

    if (is_dir($folderPath)) {
        $rootName = basename($folderPath);
        $structure  = $rootName . '/' . PHP_EOL;
        $structure .= generateTree($folderPath, '', $ignoreFolders, $ignoreFiles);

        header('Content-Type: text/plain');
        header('Content-Disposition: attachment; filename="file-structure.txt"');
        echo $structure;
        exit;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>PHP File Structure Generator</title>
    <style>
        body { font-family: monospace; padding: 20px; background:#f5f5f5; }
        textarea { width:100%; height:500px; }
        input[type=text] { width:70%; padding:8px; }
        button { padding:8px 15px; cursor:pointer; }
    </style>
</head>
<body>

<h2>File Structure Generator</h2>

<form method="post">
    <input type="text" name="folder_path" placeholder="Enter full folder path..." value="<?php echo htmlspecialchars($folderPath); ?>" required>
    <button type="submit">Generate</button>
    <button type="submit" name="download_txt">Download as TXT</button>
</form>

<br>

<textarea id="output"><?php echo htmlspecialchars($structure); ?></textarea>
<br><br>

<button onclick="copyText()">Copy to Clipboard</button>

<script>
function copyText() {
    var textarea = document.getElementById("output");
    textarea.select();
    textarea.setSelectionRange(0, 999999);
    document.execCommand("copy");
    alert("Copied to clipboard!");
}
</script>

</body>
</html>