<?php
/**
 * Demo only: loads optional local plugins from demo/local/ (a folder git ignores),
 * so private mock-ups can live next to the generic demo without being published.
 */

foreach ( glob( WP_CONTENT_DIR . '/demo/local/*-plugin.php' ) as $lystral_local_plugin ) {
	require $lystral_local_plugin;
}
