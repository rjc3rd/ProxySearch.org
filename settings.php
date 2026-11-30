<?php
        require_once "misc/search_engine.php";

        $opts = load_opts();
        $cookie_options = array(
            "expires" => time() + (86400 * 90), // 90 days
            "path" => "/",
            "secure" => true,
            "httponly" => true,
            "samesite" => "Strict"
        );
        $setting_names = array_merge(array("disable_special", "disable_frontends"), array_keys($opts->frontends));

        // Reset clears every setting; Save first clears them, then stores the new values.
        if (isset($_REQUEST["reset"]) || isset($_REQUEST["save"])) {
            foreach ($_COOKIE as $name => $value)
                setcookie($name, "", array_merge($cookie_options, array("expires" => time() - 1000)));
        }

        if (isset($_REQUEST["save"])) {
            foreach ($setting_names as $name) {
                $value = trim($_POST[$name] ?? "");
                // A front end address must be a plain web address.
                if (array_key_exists($name, $opts->frontends) && !preg_match('#^https?://[^\s"\'<>]+$#', $value))
                    $value = "";
                if ($value !== "")
                    setcookie($name, rtrim($value, "/"), $cookie_options);
            }
        }

        if (isset($_REQUEST["save"]) || isset($_REQUEST["reset"])) {
            header("Location: ./");
            die();
        }

        $page_noindex = true;
        require_once "misc/header.php";
?>

    <title>ProxySearch - <?php printtext("settings_title");?></title>
    </head>
    <body class="bg-white text-zinc-900 dark:bg-zinc-900 dark:text-zinc-100">
        <div class="mx-auto max-w-2xl px-4 pb-28 pt-10 sm:pt-16">
            <h1 class="text-3xl font-bold tracking-tight"><?php printtext("settings_title");?></h1>

            <form method="post" enctype="multipart/form-data" autocomplete="off" class="mt-8 flex flex-col gap-10">

                <section class="flex flex-col gap-4">
                    <h2 class="text-lg font-semibold"><?php printtext("settings_search_settings");?></h2>

                    <label class="flex items-center gap-2 text-sm">
                        <input type="checkbox" name="disable_special" <?php echo $opts->disable_special ? "checked" : ""; ?>
                               class="h-4 w-4 accent-accent-600">
                        <?php printtext("settings_special_disabled");?>
                    </label>
                    <p class="-mt-2 text-xs text-zinc-500 dark:text-zinc-400"><?php printtext("settings_special_warning");?></p>
                </section>

                <section class="flex flex-col gap-4 border-t border-zinc-200 pt-8 dark:border-zinc-800">
                    <div>
                        <h2 class="text-lg font-semibold"><?php printtext("settings_frontends");?></h2>
                        <p class="mt-1 text-sm text-zinc-500 dark:text-zinc-400"><?php printtext("settings_frontends_description");?></p>
                    </div>

                    <label class="flex items-center gap-2 text-sm">
                        <input type="checkbox" name="disable_frontends" <?php echo $opts->disable_frontends ? "checked" : ""; ?>
                               class="h-4 w-4 accent-accent-600">
                        <?php printtext("settings_frontends_disable");?>
                    </label>

                    <div class="grid gap-4 sm:grid-cols-2">
                          <?php
                               function print_frontend_row($frontend, $data, $opts) {
                                    echo '<div class="flex items-center gap-2">';
                                    echo '<a class="w-40 shrink-0 text-sm font-medium text-accent-600 hover:underline dark:text-accent-400" href="' . $data["project_url"] . '" target="_blank">' . ucfirst($frontend) . '</a>';
                                    echo '<input type="text" name="' . $frontend . '" placeholder="Replace ' . $data["original_name"] . '" value="' . htmlspecialchars($opts->frontends["$frontend"]["instance_url"] ?? "") . '"';
                                    echo ' class="w-full rounded-lg border border-zinc-300 bg-white px-3 py-1.5 text-sm outline-none placeholder:text-zinc-400 focus:border-accent-500 focus:ring-2 focus:ring-accent-500/40 dark:border-zinc-700 dark:bg-zinc-800">';
                                    echo '</div>';
                               }

                               $halves = array_chunk($opts->frontends, (int) ceil(count($opts->frontends) / 2), true);

                               foreach ($halves as $half) {
                                    echo '<div class="flex flex-col gap-4 rounded-xl border border-zinc-200 bg-zinc-50 p-4 dark:border-zinc-800 dark:bg-zinc-800/50">';
                                    foreach ($half as $frontend => $data) {
                                         print_frontend_row($frontend, $data, $opts);
                                    }
                                    echo '</div>';
                               }
                          ?>
                    </div>
                </section>

                <div class="flex gap-3">
                  <button type="submit" name="save" value="1"
                          class="rounded-full bg-accent-600 px-5 py-2 text-sm font-medium text-white shadow-sm transition hover:bg-accent-700 focus:outline-none focus:ring-2 focus:ring-accent-500/40"><?php printtext("settings_save");?></button>
                  <button type="submit" name="reset" value="1"
                          class="rounded-full border border-zinc-300 px-5 py-2 text-sm font-medium text-zinc-700 shadow-sm transition hover:bg-zinc-100 focus:outline-none focus:ring-2 focus:ring-accent-500/40 dark:border-zinc-700 dark:text-zinc-200 dark:hover:bg-zinc-800"><?php printtext("settings_reset");?></button>
                </div>
            </form>
        </div>

<?php require_once "misc/footer.php"; ?>
