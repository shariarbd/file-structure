# PHP File Structure Generator

A lightweight PHP tool that generates a clean, tree-style file structure
of any server directory.

Perfect for developers who need to:

-   Document WordPress plugins
-   Share project structure
-   Generate folder tree previews
-   Create README file structures
-   Audit project directories

------------------------------------------------------------------------

## 🚀 Features

-   ✅ Generates full directory tree structure
-   ✅ Shows root folder name
-   ✅ Folders displayed first
-   ✅ Adds `/` after directory names
-   ✅ Ignores unnecessary folders like:
    -   `.git`
    -   `node_modules`
    -   `vendor`
    -   `.svn`
    -   `.idea`
    -   `.vscode`
-   ✅ Ignores system files like:
    -   `.DS_Store`
    -   `Thumbs.db`
-   ✅ Copy to clipboard button
-   ✅ Download as `.txt`
-   ✅ Clean monospace developer UI

------------------------------------------------------------------------

## 📂 Example Output

### Example 1

Input path:

    H:\xmp8\htdocs\wordpress\wp-content\plugins\wpdm-dealer-manager

Output:

    wpdm-dealer-manager/
    ├── assets/
    │   ├── css/
    │   │   └── admin.css
    │   └── js/
    │       └── admin.js
    └── index.php

------------------------------------------------------------------------

### Example 2

Input path:

    H:\xmp8\htdocs\file-structure

Output Structure:

    file-structure/
    ├── index.php
    ├── LICENSE
    └── README.md

------------------------------------------------------------------------

## 🛠 Installation

1.  Save the PHP file as:

```{=html}
<!-- -->
```
    file-structure-generator.php

2.  Place it inside your local server directory:
    -   XAMPP → `htdocs`
    -   WAMP → `www`
    -   Any PHP-enabled hosting
3.  Open in browser:

```{=html}
<!-- -->
```
    http://localhost/file-structure-generator.php

------------------------------------------------------------------------

## 🧠 How It Works

-   Uses `scandir()` to read directory contents
-   Filters ignored folders/files
-   Sorts directories first
-   Recursively generates tree format
-   Outputs in Unicode tree style

------------------------------------------------------------------------

## 🔧 Customization

To add more ignored folders or files:

``` php
$ignoreFolders = ['.git', 'node_modules', 'vendor'];
$ignoreFiles   = ['.DS_Store', 'Thumbs.db'];
```

Simply edit the arrays in the script.

------------------------------------------------------------------------

## ⚠️ Security Note

This tool is intended for local development use.

If deploying on a live server: - Add password protection - Restrict
access via IP - Prevent public usage

------------------------------------------------------------------------

## 📦 Use Cases

-   WordPress plugin documentation
-   GitHub README structure generation
-   Client project documentation
-   Project audits
-   Developer reports

------------------------------------------------------------------------

## 📄 License

Free for personal and commercial use.

------------------------------------------------------------------------

## 👨‍💻 Author

Developed for fast and clean file structure generation.
