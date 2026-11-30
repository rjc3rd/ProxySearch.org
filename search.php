<?php
    require_once "misc/header.php";

    require_once "misc/tools.php";
    require_once "misc/search_engine.php";

    $opts = load_opts();
?>

<title>
<?php
    echo htmlspecialchars($opts->query);
    ?> - <?php printtext("page_title");?></title>
</head>
    <body class="bg-white text-zinc-900 dark:bg-zinc-900 dark:text-zinc-100">
        <form class="sticky top-0 z-10 flex flex-col gap-3 border-b border-zinc-200 bg-white/95 px-4 py-3 backdrop-blur-sm sm:flex-row sm:items-center sm:gap-4 dark:border-zinc-800 dark:bg-zinc-900/95" method="get" autocomplete="off">
            <a class="shrink-0" href="./">
                <img class="w-8 invert dark:invert-0" src="anonymous.svg" alt="ProxySearch"/>
            </a>
            <input class="w-full min-w-0 rounded-full border border-zinc-300 bg-white px-4 py-2 text-sm outline-none focus:border-accent-500 focus:ring-2 focus:ring-accent-500/40 sm:max-w-md dark:border-zinc-700 dark:bg-zinc-800"
                type="text" name="q"
                <?php
                    if (1 > strlen($opts->query) || strlen($opts->query) > 256)
                    {
                        header("Location: ./");
                        die();
                    }

                    echo "value=\"" . htmlspecialchars($opts->query) . "\"";
                ?>
            >
            <?php
                echo "<input type=\"hidden\" name=\"t\" value=\"$opts->type\"/>";
            ?>
            <button type="submit" class="hidden"></button>
            <input type="hidden" name="p" value="0">
            <div class="flex flex-wrap gap-1 text-sm">
                <?php
                    // Maps keeps number 3 so older links and API calls still work.
                    $categories = array(0 => "general", 1 => "torrents", 3 => "maps");

                    foreach ($categories as $category_index => $category)
                    {
                        if ($opts->disable_bittorrent_search && $category_index == 1)
                            continue;

                        $is_active = $category_index == $opts->type;
                        $classes = $is_active
                            ? "rounded-full bg-accent-600 px-3 py-1.5 font-medium text-white"
                            : "rounded-full px-3 py-1.5 text-zinc-600 hover:bg-zinc-100 dark:text-zinc-300 dark:hover:bg-zinc-800";

                        echo "<a class=\"$classes\" href=\"./search.php?q=" . urlencode($opts->query) . "&p=0&t=" . $category_index . "\">" . TEXTS["category_$category"]  . "</a>";
                    }
                ?>
            </div>
        </form>

        <div class="px-4 py-6 sm:px-8">
        <?php
            fetch_search_results($opts, true);
        ?>
        <div class="mb-24"></div>
        </div>

<?php require_once "misc/footer.php"; ?>
